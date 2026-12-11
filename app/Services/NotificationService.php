<?php

namespace App\Services;

use App\Models\AsesmenMedisAnak;
use App\Models\AsesmenMedisIgd;
use App\Models\AsesmenMedisRanapKandungan;
use App\Models\Dokter;
use App\Models\PemeriksaanRanap;
use App\Models\PermintaanLab;
use App\Models\RsiaHasilKritis;
use App\Models\RsiaKriteriaKeluarIcu;
use App\Models\RsiaKriteriaKeluarNicu;
use App\Models\RsiaKriteriaKeluarPicu;
use App\Models\RsiaTransfusiDarah;
use App\Models\RsiaVerifikasiLokasiPraoperasi;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

class NotificationService
{
    public function getSbarCount()
    {
        if (!Auth::check())
            return 0;

        return PemeriksaanRanap::with(
            'sbar.dokterKonsul',
            'verifikasi'
        )->whereDoesntHave('verifikasi')
            ->whereHas('sbar.dokterKonsul', function ($query) {
                $query->where('dokter', session()->get('pegawai')->nik);

            })
            ->whereMonth('tgl_perawatan', date('m'))
            ->whereYear('tgl_perawatan', date('Y'))
            ->count();
    }

    public function getSbar()
    {
        if (!Auth::check())
            return 0;

        return PemeriksaanRanap::whereHas('verifikasi')
            ->with(
                'sbar.dokterKonsul',
                'verifikasi'
            )
            ->whereHas('sbar', function ($query) {
                $query->where('nip', session()->get('pegawai')->nik);
            })
            ->get();
    }

    public function getHasilKritisCount()
    {
        // 1. Cek apakah user sudah login
        if (!Auth::check() || !session()->has('pegawai')) {
            return 0;
        }

        $pegawai = session()->get('pegawai');
        $nik = $pegawai->nik;

        // 2. Notifikasi HANYA muncul untuk user spesifik (Petugas Ruang, DPJP, atau PJ Lab)
        //    yang tercatat pada data hasil kritis tersebut DAN belum melakukan verifikasi.
        return RsiaHasilKritis::whereMonth('tgl', date('m'))
            ->whereYear('tgl', date('Y'))
            ->where(function ($q) use ($nik) {
                // Petugas Ruangan belum verifikasi
                $q->where(function ($sub) use ($nik) {
                    $sub->where('petugas_ruang', $nik)
                        ->where(function ($empty) {
                            $empty->whereNull('tgl_ruang')
                                ->orWhere('tgl_ruang', '0000-00-00 00:00:00');
                        });
                })
                // Dokter DPJP belum verifikasi
                ->orWhere(function ($sub) use ($nik) {
                    $sub->where('dokter', $nik)
                        ->where(function ($empty) {
                            $empty->whereNull('tgl_dokter')
                                ->orWhere('tgl_dokter', '0000-00-00 00:00:00');
                        });
                })
                // Dokter PJ Lab/Rad belum verifikasi
                ->orWhere(function ($sub) use ($nik) {
                    $sub->where('dokter_pj', $nik)
                        ->where(function ($empty) {
                            $empty->whereNull('tgl_drpj')
                                ->orWhere('tgl_drpj', '0000-00-00 00:00:00');
                        });
                });
            })
            ->count();
    }

    function getPermintaanLabDoesntHaveSaran()
    {
        $query = PermintaanLab::whereDoesntHave('detailSaran')
            ->whereHas('hasil')
            ->whereMonth('tgl_permintaan', date('m'))
            ->whereYear('tgl_permintaan', date('Y'))
            ->count();

        return $query;

    }

    public function getTransfusiDarahCount()
    {
        if (!Auth::check() || !session()->has('pegawai')) {
            return 0;
        }

        $nik = session()->get('pegawai')->nik;

        return RsiaTransfusiDarah::where(function ($q) {
                $q->whereNull('status_konfirmasi_dokter')
                  ->orWhere('status_konfirmasi_dokter', '!=', 'Telah Dikonfirmasi Dokter');
            })
            ->where(function ($q) use ($nik) {
                $q->where('kd_dokter_konfirmasi', $nik)
                  ->orWhere(function ($sub) use ($nik) {
                      $sub->where(function ($empty) {
                              $empty->whereNull('kd_dokter_konfirmasi')
                                    ->orWhere('kd_dokter_konfirmasi', '');
                          })
                          ->whereHas('regPeriksa', function ($reg) use ($nik) {
                              $reg->where('kd_dokter', $nik);
                          });
                  });
            })
            ->count();
    }

    /**
     * Hitung jumlah Asesmen Medis (UGD, Ranap Anak, Ranap Ibu/Kandungan) bulan berjalan
     * yang belum diverifikasi/ditandatangani oleh dokter yang sedang login.
     */
    public function getAsesmenMedisUnverifiedCount(): int
    {
        if (!Auth::check() || !session()->has('pegawai')) {
            return 0;
        }

        if (!Schema::hasTable('rsia_verif_asesmen_medis')) {
            return 0;
        }

        $pegawai = session()->get('pegawai');
        $nik = trim((string) ($pegawai->nik ?? ''));
        if ($nik === '') {
            return 0;
        }

        $isDokter = !empty($pegawai->dokter) || Dokter::where('kd_dokter', $nik)->exists();
        if (!$isDokter) {
            return 0;
        }

        $month = (int) date('m');
        $year = (int) date('Y');

        $countFor = function (string $modelClass) use ($nik, $month, $year): int {
            return $modelClass::whereDoesntHave('verifikasi')
                ->whereMonth('tanggal', $month)
                ->whereYear('tanggal', $year)
                ->where(function ($q) use ($nik) {
                    $q->where('kd_dokter', $nik)
                      ->orWhereHas('regPeriksa', function ($reg) use ($nik) {
                          $reg->where('kd_dokter', $nik);
                      });
                })
                ->count();
        };

        return $countFor(AsesmenMedisIgd::class)
            + $countFor(AsesmenMedisAnak::class)
            + $countFor(AsesmenMedisRanapKandungan::class);
    }

    /**
     * Helper hitung Checklist Pasien Keluar (ICU/PICU/NICU) yang belum divalidasi dokter login.
     */
    protected function countKriteriaKeluarByModel(string $tableName, string $modelClass): int
    {
        if (!Auth::check() || !session()->has('pegawai')) {
            return 0;
        }

        if (!Schema::hasTable($tableName)) {
            return 0;
        }

        $pegawai = session()->get('pegawai');
        $nik = trim((string) ($pegawai->nik ?? ''));
        if ($nik === '') {
            return 0;
        }

        $isDokter = !empty($pegawai->dokter) || Dokter::where('kd_dokter', $nik)->exists();
        if (!$isDokter) {
            return 0;
        }

        return $modelClass::where(function ($q) {
                $q->whereNull('status_validasi_dokter')
                  ->orWhere('status_validasi_dokter', '!=', 'Telah Divalidasi Dokter');
            })
            ->where(function ($q) use ($nik) {
                $q->where('kd_dokter_pj', $nik)
                  ->orWhere(function ($sub) use ($nik) {
                      $sub->where(function ($empty) {
                              $empty->whereNull('kd_dokter_pj')->orWhere('kd_dokter_pj', '');
                          })
                          ->whereHas('regPeriksa', function ($reg) use ($nik) {
                              $reg->where('kd_dokter', $nik);
                          });
                  });
            })
            ->count();
    }

    /**
     * Hitung jumlah Checklist Pasien Keluar ICU (RM 4Q1) yang belum divalidasi oleh Dokter PJ ICU / DPJP login.
     */
    public function getKriteriaKeluarIcuCount(): int
    {
        return $this->countKriteriaKeluarByModel('rsia_kriteria_keluar_icu', RsiaKriteriaKeluarIcu::class);
    }

    /**
     * Hitung jumlah Checklist Pasien Keluar PICU (RM 4Q2) yang belum divalidasi oleh Dokter PJ PICU / DPJP login.
     */
    public function getKriteriaKeluarPicuCount(): int
    {
        return $this->countKriteriaKeluarByModel('rsia_kriteria_keluar_picu', RsiaKriteriaKeluarPicu::class);
    }

    /**
     * Hitung jumlah Checklist Pasien Keluar NICU (RM 4Q3) yang belum divalidasi oleh Dokter PJ NICU / DPJP login.
     */
    public function getKriteriaKeluarNicuCount(): int
    {
        return $this->countKriteriaKeluarByModel('rsia_kriteria_keluar_nicu', RsiaKriteriaKeluarNicu::class);
    }

    /**
     * Total gabungan Checklist Pasien Keluar ICU + PICU + NICU yang belum divalidasi dokter login.
     */
    public function getKriteriaKeluarIntensifCount(): int
    {
        return $this->getKriteriaKeluarIcuCount()
            + $this->getKriteriaKeluarPicuCount()
            + $this->getKriteriaKeluarNicuCount();
    }

    /**
     * Hitung jumlah Lembar Verifikasi & Penandaan Lokasi Praoperasi yang belum diverifikasi oleh DPJP Operator / Anestesi login.
     */
    public function getVerifLokasiPraopCount(): int
    {
        if (!Auth::check() || !session()->has('pegawai')) {
            return 0;
        }
        $nik = trim((string) (session()->get('pegawai')->nik ?? ''));
        if ($nik === '' || !Schema::hasTable('rsia_verifikasi_lokasi_praoperasis')) {
            return 0;
        }

        return RsiaVerifikasiLokasiPraoperasi::where(function ($q) use ($nik) {
            $q->where(function ($sub) use ($nik) {
                $sub->where('kd_dokter_operator', $nik)->where('status_verif_operator', 'Belum');
            })->orWhere(function ($sub) use ($nik) {
                $sub->where('kd_dokter_anestesi', $nik)->where('status_verif_anestesi', 'Belum');
            });
        })->count();
    }
}