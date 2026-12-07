<?php

namespace App\Http\Controllers;

use App\Models\Pasien;
use App\Models\RegPeriksa;
use App\Models\RsiaErmMenu;
use App\Models\RsiaKategoriBerkasPenunjang;
use App\Models\Upload;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class UploadController extends Controller
{
    public function index()
    {
        $pasien = Pasien::where(
            'no_rkm_medis',
            request('no_rkm_medis')
        )->first();

        if (!$pasien) {
            return redirect('/');
        }
        return view('content.upload', [
            'upload' => Upload::where('no_rawat', request('no_rawat'))->first(),
            'no_rawat' => request('no_rawat'),
            'tgl_masuk' => request('tgl_masuk'),
            'no_rkm_medis' => $pasien->no_rkm_medis,
            'nm_pasien' => $pasien->nm_pasien,
            'tgl_lahir' => $pasien->tgl_lahir,
            'alamat' => $pasien->alamat,
        ]);
    }

    public function showUpload(Request $request)
    {
        $upload = Upload::where('no_rawat', $request->no_rawat)
            ->where('kategori', $request->kategori)
            ->first();
        return response()->json($upload);
    }

    /**
     * Endpoint terpadu untuk modal Berkas Pemeriksaan Penunjang:
     * Mengembalikan identitas pasien, daftar kategori dinamis + jumlah file per kategori,
     * serta seluruh item berkas yang sudah di-upload agar langsung terbaca tanpa klik satu per satu.
     */
    public function summary(Request $request): JsonResponse
    {
        $noRawat = trim((string) $request->input('no_rawat', ''));
        $statusReq = trim((string) $request->input('status', ''));

        if ($noRawat === '') {
            return response()->json(['status' => false, 'message' => 'Parameter no_rawat wajib diisi.'], 422);
        }

        $reg = RegPeriksa::with([
            'pasien',
            'poliklinik',
            'dokter',
            'kamarInap' => function ($q) {
                $q->orderByDesc('tgl_masuk')->orderByDesc('jam_masuk')->with('kamar.bangsal');
            },
        ])->where('no_rawat', $noRawat)->first();

        if (!$reg) {
            return response()->json(['status' => false, 'message' => 'Data registrasi pasien tidak ditemukan.'], 404);
        }

        $effectiveScope = $statusReq !== '' ? strtolower($statusReq) : strtolower((string) $reg->status_lanjut);
        if (!in_array($effectiveScope, ['ralan', 'ranap'], true)) {
            $effectiveScope = 'ranap';
        }

        // 1. Ambil daftar kategori dinamis dari database (fallback aman bila tabel belum dimigrasi)
        $masterCats = $this->getMasterCategories($effectiveScope);

        // Index lookup case-insensitive (kode => master row)
        $catLookup = [];
        foreach ($masterCats as $c) {
            $catLookup[strtolower($c['kode'])] = $c;
        }

        // 2. Ambil seluruh berkas upload pasien untuk no_rawat ini
        $uploadRows = Upload::where('no_rawat', $noRawat)
            ->orderByDesc('updated_at')
            ->orderByDesc('id')
            ->get();

        // Resolve nama pengupload (pegawai/dokter)
        $usernames = $uploadRows->pluck('username')->filter()->unique()->values()->all();
        $pegawaiMap = [];
        if (!empty($usernames)) {
            $pegawaiMap = DB::table('pegawai')
                ->whereIn('nik', $usernames)
                ->pluck('nama', 'nik')
                ->all();
            $missing = array_diff($usernames, array_keys($pegawaiMap));
            if (!empty($missing)) {
                $dokMap = DB::table('dokter')
                    ->whereIn('kd_dokter', $missing)
                    ->pluck('nm_dokter', 'kd_dokter')
                    ->all();
                $pegawaiMap = $pegawaiMap + $dokMap;
            }
        }

        $countsByKode = [];
        $extraCats = [];
        $allFiles = [];
        $baseAssetUrl = rtrim(asset('erm'), '/');

        foreach ($uploadRows as $row) {
            $rawKat = trim((string) $row->kategori);
            $katKey = strtolower($rawKat);
            if ($katKey === '') {
                $katKey = 'lainnya';
                $rawKat = 'lainnya';
            }

            if (isset($catLookup[$katKey])) {
                $catMeta = $catLookup[$katKey];
            } else {
                // Kategori historis yang belum ada di master tetap ditampilkan agar 0 berkas lama hilang
                if (!isset($extraCats[$katKey])) {
                    $extraCats[$katKey] = [
                        'id' => null,
                        'kode' => $rawKat,
                        'nama' => Str::title(str_replace(['-', '_'], ' ', $rawKat)),
                        'icon' => 'bi-file-earmark',
                        'warna' => 'secondary',
                        'lingkup' => 'all',
                        'urutan' => 950,
                        'is_legacy' => true,
                    ];
                }
                $catMeta = $extraCats[$katKey];
            }

            $files = array_values(array_filter(array_map('trim', explode(',', (string) $row->file))));
            foreach ($files as $fileName) {
                $safeFile = basename($fileName);
                if ($safeFile === '') {
                    continue;
                }
                $ext = strtolower(pathinfo($safeFile, PATHINFO_EXTENSION));
                $isPdf = ($ext === 'pdf');
                $isImage = in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp'], true);
                $physPath = public_path('erm/' . $safeFile);

                $normKode = $catMeta['kode'];
                $countsByKode[$normKode] = ($countsByKode[$normKode] ?? 0) + 1;

                $allFiles[] = [
                    'upload_id' => $row->id,
                    'kategori_raw' => (string) $row->kategori,
                    'kategori_kode' => $normKode,
                    'kategori_nama' => $catMeta['nama'],
                    'kategori_warna' => $catMeta['warna'],
                    'kategori_icon' => $catMeta['icon'],
                    'file' => $safeFile,
                    'url' => $baseAssetUrl . '/' . rawurlencode($safeFile),
                    'ext' => $ext,
                    'is_pdf' => $isPdf,
                    'is_image' => $isImage,
                    'exists' => File::exists($physPath),
                    'uploader_nik' => (string) ($row->username ?? ''),
                    'uploader_nama' => $pegawaiMap[$row->username] ?? ($row->username ?: '-'),
                    'created_at' => $row->created_at ? $row->created_at->format('Y-m-d H:i') : null,
                    'updated_at' => $row->updated_at ? $row->updated_at->format('Y-m-d H:i') : null,
                ];
            }
        }

        // Gabungkan master + kategori historis dan pasang counter file per kategori
        $categoriesOut = [];
        foreach (array_merge($masterCats, array_values($extraCats)) as $c) {
            $c['count'] = $countsByKode[$c['kode']] ?? 0;
            $categoriesOut[] = $c;
        }

        $kamarFirst = ($reg->kamarInap && $reg->kamarInap->count()) ? $reg->kamarInap->first() : null;
        $bangsalPoli = $kamarFirst
            ? ($kamarFirst->kamar->bangsal->nm_bangsal ?? $kamarFirst->kd_kamar ?? 'Rawat Inap')
            : ($reg->poliklinik->nm_poli ?? '-');

        $pegawaiLogin = session()->get('pegawai');

        return response()->json([
            'status' => true,
            'registrasi' => [
                'no_rawat' => $reg->no_rawat,
                'no_rkm_medis' => $reg->no_rkm_medis,
                'tgl_registrasi' => $reg->tgl_registrasi,
                'status_lanjut' => $reg->status_lanjut,
                'umurdaftar' => $reg->umurdaftar,
                'sttsumur' => $reg->sttsumur,
                'bangsal_poli' => $bangsalPoli,
                'nm_dokter' => $reg->dokter->nm_dokter ?? '-',
                'pasien' => [
                    'nm_pasien' => $reg->pasien->nm_pasien ?? '-',
                    'jk' => $reg->pasien->jk ?? '-',
                    'tgl_lahir' => $reg->pasien->tgl_lahir ?? null,
                ],
            ],
            'scope' => $effectiveScope,
            'categories' => $categoriesOut,
            'files' => $allFiles,
            'total_files' => count($allFiles),
            'filled_categories' => count(array_filter($categoriesOut, fn ($c) => $c['count'] > 0)),
            'can_manage_kategori' => RsiaErmMenu::canAccessAudit($pegawaiLogin),
        ]);
    }

    /**
     * Upload berkas penunjang (mendukung multipart FormData `files[]` modern
     * serta fallback legacy `images[]` Base64 agar 100% backward-compatible).
     */
    public function upload(Request $request): JsonResponse
    {
        $noRawat = trim((string) $request->input('no_rawat', ''));
        $noRm = trim((string) $request->input('no_rkm_medis', ''));
        $tglMasuk = trim((string) $request->input('tgl_masuk', '')) ?: date('Y-m-d');
        $kategori = trim((string) $request->input('kategori', ''));
        $username = trim((string) ($request->input('username') ?: (session()->get('pegawai')->nik ?? '')));

        if ($noRawat === '' || $noRm === '') {
            return response()->json(['status' => false, 'message' => 'Identitas pasien (No. Rawat & No. RM) wajib diisi.'], 422);
        }

        if ($kategori === '' || in_array(strtolower($kategori), ['baik', 'belum pulang', 'tidak'], true)) {
            return response()->json(['status' => false, 'message' => 'Silakan pilih kategori berkas yang valid terlebih dahulu.'], 422);
        }

        $hasMultipart = $request->hasFile('files');
        $hasBase64 = is_array($request->input('images')) && count($request->input('images')) > 0;

        if (!$hasMultipart && !$hasBase64) {
            return response()->json(['status' => false, 'message' => 'Tidak ada file yang dipilih untuk di-upload.'], 422);
        }

        $txtNoRawat = str_replace('/', '', $noRawat);
        $safeKatSlug = preg_replace('/[^a-zA-Z0-9_-]+/', '-', strtolower($kategori));
        $safeKatSlug = trim($safeKatSlug, '-') ?: 'berkas';

        $targetDir = public_path('erm');
        if (!File::isDirectory($targetDir)) {
            File::makeDirectory($targetDir, 0755, true);
        }

        $arrNama = [];
        $allowedExts = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'pdf'];

        // A. Mode Modern: Multipart FormData (`files[]`)
        if ($hasMultipart) {
            $uploadedFiles = $request->file('files');
            if (!is_array($uploadedFiles)) {
                $uploadedFiles = [$uploadedFiles];
            }

            foreach ($uploadedFiles as $fileObj) {
                if (!$fileObj || !$fileObj->isValid()) {
                    continue;
                }

                $ext = strtolower($fileObj->getClientOriginalExtension() ?: $fileObj->guessExtension() ?: '');
                if ($ext === 'jfif') {
                    $ext = 'jpg';
                }
                if (!in_array($ext, $allowedExts, true)) {
                    return response()->json([
                        'status' => false,
                        'message' => "Format file .{$ext} tidak didukung. Gunakan JPG, PNG, WEBP, GIF, atau PDF.",
                    ], 422);
                }

                if ($fileObj->getSize() > 15 * 1024 * 1024) {
                    return response()->json([
                        'status' => false,
                        'message' => 'Ukuran file melebihi batas maksimal 15 MB per file.',
                    ], 422);
                }

                $unique = date('YmdHis') . '-' . random_int(100, 9999);
                $name = "{$txtNoRawat}-{$safeKatSlug}-{$unique}.{$ext}";

                $fileObj->move($targetDir, $name);

                // Kompresi aman & tetap tajam hanya untuk gambar raster berukuran besar (> 700 KB)
                if ($ext !== 'pdf') {
                    $this->compressImageSafely($targetDir . DIRECTORY_SEPARATOR . $name, $ext);
                }

                $arrNama[] = $name;
            }
        }

        // B. Mode Fallback Legacy: Base64 (`images[]`) — diperbaiki tanpa bug nested loop
        if ($hasBase64) {
            foreach ($request->input('images') as $rawDataUri) {
                if (!is_string($rawDataUri) || !str_contains($rawDataUri, ';base64,')) {
                    continue;
                }
                [$header, $payload] = explode(';base64,', $rawDataUri, 2);
                $binary = base64_decode($payload, true);
                if ($binary === false || strlen($binary) === 0) {
                    continue;
                }

                $ext = '';
                if (preg_match('#^data:application/(pdf)#i', $header, $m)) {
                    $ext = 'pdf';
                } elseif (preg_match('#^data:image/([a-z0-9+.-]+)#i', $header, $m)) {
                    $ext = strtolower($m[1]);
                    if ($ext === 'jpeg') {
                        $ext = 'jpg';
                    }
                }
                if (!in_array($ext, $allowedExts, true)) {
                    continue;
                }

                $unique = date('YmdHis') . '-' . random_int(100, 9999);
                $name = "{$txtNoRawat}-{$safeKatSlug}-{$unique}.{$ext}";

                Storage::disk('public_upload')->put('erm/' . $name, $binary);

                if ($ext !== 'pdf') {
                    $this->compressImageSafely($targetDir . DIRECTORY_SEPARATOR . $name, $ext);
                }

                $arrNama[] = $name;
            }
        }

        if (empty($arrNama)) {
            return response()->json(['status' => false, 'message' => 'Gagal memproses file yang dikirim.'], 422);
        }

        $existing = Upload::where('no_rawat', $noRawat)
            ->where('kategori', $kategori)
            ->first();

        if (!$existing) {
            $upload = Upload::create([
                'file' => implode(',', $arrNama),
                'no_rkm_medis' => $noRm,
                'no_rawat' => $noRawat,
                'tgl_masuk' => $tglMasuk,
                'username' => $username,
                'kategori' => $kategori,
            ]);
        } else {
            $currentFiles = array_values(array_filter(array_map('trim', explode(',', (string) $existing->file))));
            $mergedFiles = array_merge($currentFiles, $arrNama);
            $existing->update([
                'file' => implode(',', $mergedFiles),
                'username' => $username ?: $existing->username,
            ]);
            $upload = $existing->fresh();
        }

        return response()->json([
            'status' => true,
            'message' => count($arrNama) . ' berkas berhasil di-upload.',
            'uploaded_count' => count($arrNama),
            'files' => $arrNama,
            'data' => $upload,
        ]);
    }

    /**
     * Kompresi gambar aman dengan menjaga ekstensi & kualitas tajam untuk dokumen medis.
     */
    protected function compressImageSafely(string $fullPath, string $ext): void
    {
        try {
            if (!File::exists($fullPath) || !function_exists('getimagesize')) {
                return;
            }
            $size = filesize($fullPath);
            if ($size === false || $size <= 700 * 1024) {
                return; // File <= 700 KB tidak perlu dikompresi ulang
            }

            $info = @getimagesize($fullPath);
            if (!$info || empty($info['mime'])) {
                return;
            }

            $img = null;
            if ($info['mime'] === 'image/jpeg' && function_exists('imagecreatefromjpeg')) {
                $img = @imagecreatefromjpeg($fullPath);
                if ($img) {
                    @imagejpeg($img, $fullPath, 78);
                    @imagedestroy($img);
                }
            } elseif ($info['mime'] === 'image/png' && function_exists('imagecreatefrompng')) {
                $img = @imagecreatefrompng($fullPath);
                if ($img) {
                    @imagesavealpha($img, true);
                    @imagepng($img, $fullPath, 7);
                    @imagedestroy($img);
                }
            } elseif ($info['mime'] === 'image/webp' && function_exists('imagecreatefromwebp')) {
                $img = @imagecreatefromwebp($fullPath);
                if ($img) {
                    @imagewebp($img, $fullPath, 80);
                    @imagedestroy($img);
                }
            }
        } catch (\Throwable $e) {
            // Biarkan file asli tetap tersimpan jika GD gagal
        }
    }

    public function delete($id, Request $request): JsonResponse
    {
        $upload = Upload::find($id);
        if (!$upload) {
            return response()->json(['status' => false, 'message' => 'Data berkas tidak ditemukan.'], 404);
        }

        $targetFile = basename(trim((string) $request->input('image', '')));
        if ($targetFile === '') {
            return response()->json(['status' => false, 'message' => 'Nama file wajib disertakan.'], 422);
        }

        $fullPath = public_path('erm/' . $targetFile);
        if (File::exists($fullPath)) {
            @File::delete($fullPath);
        }

        $remaining = array_values(array_filter(
            array_map('trim', explode(',', (string) $upload->file)),
            fn ($f) => $f !== '' && basename($f) !== $targetFile
        ));

        if (empty($remaining)) {
            $upload->delete();
        } else {
            $upload->update(['file' => implode(',', $remaining)]);
        }

        return response()->json([
            'status' => true,
            'message' => 'Berkas berhasil dihapus.',
            'remaining_count' => count($remaining),
        ]);
    }

    public function ambilPeriksa(Request $request)
    {
        $upload = Upload::where('no_rawat', $request->no_rawat)->with('regPeriksa.pasien')->get();
        return response()->json($upload);
    }

    // =========================================================================
    // MANAJEMEN KATEGORI BERKAS PENUNJANG DINAMIS (KHUSUS IT & REKAM MEDIS)
    // =========================================================================

    protected function canManageKategori(): bool
    {
        return RsiaErmMenu::canAccessAudit(session()->get('pegawai'));
    }

    protected function getMasterCategories(?string $scope = null): array
    {
        if (Schema::hasTable('rsia_kategori_berkas_penunjang')) {
            return RsiaKategoriBerkasPenunjang::getActiveForScope($scope)
                ->map(fn ($c) => [
                    'id' => $c->id,
                    'kode' => $c->kode,
                    'nama' => $c->nama,
                    'icon' => $c->icon ?: 'bi-file-earmark-medical',
                    'warna' => $c->warna ?: 'primary',
                    'lingkup' => $c->lingkup ?: 'all',
                    'urutan' => (int) $c->urutan,
                    'is_legacy' => false,
                ])->all();
        }

        // Fallback default jika migrasi belum dijalankan
        $fallback = [
            ['kode' => 'klaim', 'nama' => 'Berkas Klaim', 'icon' => 'bi-file-earmark-check', 'warna' => 'primary', 'lingkup' => 'all', 'urutan' => 10],
            ['kode' => 'surat rujukan', 'nama' => 'Surat Rujukan', 'icon' => 'bi-envelope-paper', 'warna' => 'info', 'lingkup' => 'all', 'urutan' => 20],
            ['kode' => 'usg', 'nama' => 'USG', 'icon' => 'bi-soundwave', 'warna' => 'purple', 'lingkup' => 'all', 'urutan' => 30],
            ['kode' => 'laborat', 'nama' => 'Laboratorium', 'icon' => 'bi-eyedropper', 'warna' => 'success', 'lingkup' => 'all', 'urutan' => 40],
            ['kode' => 'radiologi', 'nama' => 'Radiologi', 'icon' => 'bi-radioactive', 'warna' => 'warning', 'lingkup' => 'all', 'urutan' => 50],
            ['kode' => 'ekg', 'nama' => 'Berkas EKG', 'icon' => 'bi-activity', 'warna' => 'danger', 'lingkup' => 'all', 'urutan' => 60],
            ['kode' => 'cardiotokografi', 'nama' => 'Berkas CTG', 'icon' => 'bi-heart-pulse', 'warna' => 'danger', 'lingkup' => 'all', 'urutan' => 70],
            ['kode' => 'cppt', 'nama' => 'CPPT', 'icon' => 'bi-journal-medical', 'warna' => 'primary', 'lingkup' => 'all', 'urutan' => 80],
            ['kode' => 'resume', 'nama' => 'Resume Medis', 'icon' => 'bi-file-medical', 'warna' => 'success', 'lingkup' => 'ranap', 'urutan' => 90],
            ['kode' => 'operasi', 'nama' => 'Operasi', 'icon' => 'bi-bandaid', 'warna' => 'danger', 'lingkup' => 'ranap', 'urutan' => 100],
            ['kode' => 'icu', 'nama' => 'ICU', 'icon' => 'bi-hospital', 'warna' => 'warning', 'lingkup' => 'ranap', 'urutan' => 110],
            ['kode' => 'skl', 'nama' => 'SKL', 'icon' => 'bi-award', 'warna' => 'info', 'lingkup' => 'ranap', 'urutan' => 120],
            ['kode' => 'legalisasi', 'nama' => 'Surat Legalisasi', 'icon' => 'bi-patch-check', 'warna' => 'secondary', 'lingkup' => 'all', 'urutan' => 130],
            ['kode' => 'km', 'nama' => 'Foto KM', 'icon' => 'bi-camera', 'warna' => 'secondary', 'lingkup' => 'all', 'urutan' => 140],
            ['kode' => 'form-rujukan', 'nama' => 'Form Rujukan', 'icon' => 'bi-send-check', 'warna' => 'info', 'lingkup' => 'all', 'urutan' => 150],
            ['kode' => 'lainnya', 'nama' => 'Lainnya', 'icon' => 'bi-folder2-open', 'warna' => 'secondary', 'lingkup' => 'all', 'urutan' => 999],
        ];
        return array_values(array_filter(array_map(fn ($r) => array_merge(['id' => null, 'is_legacy' => false], $r), $fallback), function ($r) use ($scope) {
            return !$scope || $r['lingkup'] === 'all' || $r['lingkup'] === $scope;
        }));
    }

    public function kategoriIndex(): JsonResponse
    {
        if (!Schema::hasTable('rsia_kategori_berkas_penunjang')) {
            return response()->json(['status' => true, 'data' => $this->getMasterCategories(), 'can_manage' => $this->canManageKategori()]);
        }

        $usageMap = DB::table('rsia_upload')
            ->select(DB::raw('LOWER(CAST(kategori AS CHAR)) as kat'), DB::raw('COUNT(*) as cnt'))
            ->groupBy('kat')
            ->pluck('cnt', 'kat')
            ->all();

        $list = RsiaKategoriBerkasPenunjang::orderBy('urutan')->orderBy('nama')->get()->map(function ($c) use ($usageMap) {
            return [
                'id' => $c->id,
                'kode' => $c->kode,
                'nama' => $c->nama,
                'icon' => $c->icon,
                'warna' => $c->warna,
                'lingkup' => $c->lingkup,
                'urutan' => $c->urutan,
                'is_active' => (bool) $c->is_active,
                'usage_count' => (int) ($usageMap[strtolower($c->kode)] ?? 0),
            ];
        });

        return response()->json([
            'status' => true,
            'data' => $list,
            'can_manage' => $this->canManageKategori(),
        ]);
    }

    public function kategoriStore(Request $request): JsonResponse
    {
        if (!$this->canManageKategori()) {
            return response()->json(['status' => false, 'message' => 'Akses ditolak. Pengelolaan kategori berkas khusus Unit IT & Rekam Medis.'], 403);
        }

        $nama = trim((string) $request->input('nama', ''));
        if ($nama === '') {
            return response()->json(['status' => false, 'message' => 'Nama kategori wajib diisi.'], 422);
        }

        $rawKode = trim((string) $request->input('kode', ''));
        $kode = $rawKode !== '' ? strtolower(preg_replace('/[^a-zA-Z0-9\s_-]+/', '', $rawKode)) : Str::slug($nama, '-');
        $kode = trim(preg_replace('/\s+/', ' ', $kode));

        if ($kode === '') {
            return response()->json(['status' => false, 'message' => 'Kode kategori tidak valid.'], 422);
        }

        if (RsiaKategoriBerkasPenunjang::whereRaw('LOWER(kode) = ?', [strtolower($kode)])->exists()) {
            return response()->json(['status' => false, 'message' => "Kategori dengan kode '{$kode}' sudah ada."], 422);
        }

        $lingkup = in_array($request->input('lingkup'), ['all', 'ralan', 'ranap'], true) ? $request->input('lingkup') : 'all';
        $warna = in_array($request->input('warna'), ['primary', 'success', 'danger', 'warning', 'info', 'secondary', 'purple'], true)
            ? $request->input('warna') : 'primary';
        $icon = preg_replace('/[^a-zA-Z0-9_-]/', '', (string) ($request->input('icon') ?: 'bi-file-earmark-medical')) ?: 'bi-file-earmark-medical';
        $urutan = max(0, min(999, (int) $request->input('urutan', 160)));

        $kat = RsiaKategoriBerkasPenunjang::create([
            'kode' => $kode,
            'nama' => $nama,
            'icon' => $icon,
            'warna' => $warna,
            'lingkup' => $lingkup,
            'urutan' => $urutan,
            'is_active' => true,
            'created_by' => session()->get('pegawai')->nik ?? 'system',
        ]);

        return response()->json(['status' => true, 'message' => "Kategori '{$kat->nama}' berhasil ditambahkan.", 'data' => $kat], 201);
    }

    public function kategoriUpdate($id, Request $request): JsonResponse
    {
        if (!$this->canManageKategori()) {
            return response()->json(['status' => false, 'message' => 'Akses ditolak. Pengelolaan kategori berkas khusus Unit IT & Rekam Medis.'], 403);
        }

        $kat = RsiaKategoriBerkasPenunjang::find($id);
        if (!$kat) {
            return response()->json(['status' => false, 'message' => 'Kategori tidak ditemukan.'], 404);
        }

        $nama = trim((string) $request->input('nama', $kat->nama));
        if ($nama === '') {
            return response()->json(['status' => false, 'message' => 'Nama kategori wajib diisi.'], 422);
        }

        $lingkup = in_array($request->input('lingkup'), ['all', 'ralan', 'ranap'], true) ? $request->input('lingkup') : $kat->lingkup;
        $warna = in_array($request->input('warna'), ['primary', 'success', 'danger', 'warning', 'info', 'secondary', 'purple'], true)
            ? $request->input('warna') : $kat->warna;
        $icon = preg_replace('/[^a-zA-Z0-9_-]/', '', (string) ($request->input('icon') ?: $kat->icon)) ?: 'bi-file-earmark-medical';
        $urutan = max(0, min(999, (int) $request->input('urutan', $kat->urutan)));
        $isActive = $request->has('is_active') ? filter_var($request->input('is_active'), FILTER_VALIDATE_BOOLEAN) : $kat->is_active;

        $kat->update([
            'nama' => $nama,
            'icon' => $icon,
            'warna' => $warna,
            'lingkup' => $lingkup,
            'urutan' => $urutan,
            'is_active' => $isActive,
        ]);

        return response()->json(['status' => true, 'message' => "Kategori '{$kat->nama}' berhasil diperbarui.", 'data' => $kat]);
    }

    public function kategoriDestroy($id): JsonResponse
    {
        if (!$this->canManageKategori()) {
            return response()->json(['status' => false, 'message' => 'Akses ditolak. Pengelolaan kategori berkas khusus Unit IT & Rekam Medis.'], 403);
        }

        $kat = RsiaKategoriBerkasPenunjang::find($id);
        if (!$kat) {
            return response()->json(['status' => false, 'message' => 'Kategori tidak ditemukan.'], 404);
        }

        $usedCount = DB::table('rsia_upload')
            ->whereRaw('LOWER(CAST(kategori AS CHAR)) = ?', [strtolower($kat->kode)])
            ->count();

        if ($usedCount > 0) {
            $kat->update(['is_active' => false]);
            return response()->json([
                'status' => true,
                'deactivated' => true,
                'message' => "Kategori '{$kat->nama}' sudah dipakai di {$usedCount} berkas historis, sehingga dinonaktifkan (tidak dihapus) agar data lama tetap aman.",
            ]);
        }

        $nama = $kat->nama;
        $kat->delete();

        return response()->json([
            'status' => true,
            'deactivated' => false,
            'message' => "Kategori '{$nama}' berhasil dihapus.",
        ]);
    }
}
