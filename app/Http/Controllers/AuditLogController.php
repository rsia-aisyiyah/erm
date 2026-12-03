<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\DataTables;

class AuditLogController extends Controller
{
    public function get(Request $request)
    {
        $keys = $request->query('keys', []);
        $table = $request->query('table');
        $noRawat = $request->query('no_rawat');
        $module = $request->query('module');

        $query = AuditLog::query();

        if ($table) {
            if (is_array($table)) {
                $query->whereIn('table_name', $table);
            } else {
                $query->where('table_name', $table);
            }
        }

        if ($noRawat) {
            $query->where('no_rawat', $noRawat);
        }

        if ($module) {
            if (is_array($module)) {
                $query->whereIn('module', $module);
            } else {
                $query->where('module', $module);
            }
        }

        if (!empty($keys) && is_array($keys)) {
            $filteredKeys = array_filter($keys, fn($v) => !is_null($v) && $v !== '');
            if (!empty($filteredKeys)) {
                if (isset($filteredKeys['no_rawat']) && count($filteredKeys) === 1 && !$noRawat) {
                    $query->where('no_rawat', $filteredKeys['no_rawat']);
                } elseif (isset($filteredKeys['id']) && is_numeric($filteredKeys['id']) && count($filteredKeys) === 1) {
                    $idVal = (int) $filteredKeys['id'];
                    $query->where(function ($q) use ($idVal) {
                        $q->where('entity_keys', json_encode(['id' => $idVal]))
                          ->orWhere('entity_keys', json_encode(['id' => (string) $idVal]))
                          ->orWhere('entity_keys', 'like', '%"id":' . $idVal . '%')
                          ->orWhere('entity_keys', 'like', '%"id":"' . $idVal . '"%');
                    });
                } else {
                    $query->where('entity_keys', json_encode($filteredKeys));
                }
            }
        }

        return $query->with('details')->orderBy('id', 'desc')->get();
    }

    public function dashboard()
    {
        $modules = AuditLog::select('module', 'table_name')
            ->whereNotNull('module')
            ->distinct()
            ->orderBy('module', 'asc')
            ->get();

        $users = AuditLog::select('user_id', 'username')
            ->whereNotNull('user_id')
            ->where('user_id', '!=', '')
            ->groupBy('user_id', 'username')
            ->orderBy('username', 'asc')
            ->limit(300)
            ->get();

        return view('content.audit.dashboard', [
            'modules' => $modules,
            'users' => $users,
            'defaultStart' => Carbon::now()->subDays(6)->toDateString(),
            'defaultEnd' => Carbon::now()->toDateString(),
        ]);
    }

    private function resolveDateRange(Request $request): array
    {
        $endStr = trim((string) $request->get('tgl_akhir', ''));
        $startStr = trim((string) $request->get('tgl_awal', ''));

        try {
            $end = $endStr !== '' ? Carbon::parse($endStr)->endOfDay() : Carbon::now()->endOfDay();
        } catch (\Throwable $e) {
            $end = Carbon::now()->endOfDay();
        }

        try {
            $start = $startStr !== '' ? Carbon::parse($startStr)->startOfDay() : $end->copy()->subDays(6)->startOfDay();
        } catch (\Throwable $e) {
            $start = $end->copy()->subDays(6)->startOfDay();
        }

        if ($start->gt($end)) {
            [$start, $end] = [$end->copy()->startOfDay(), $start->copy()->endOfDay()];
        }

        return [$start, $end];
    }

    private function applyDashboardFilters($query, Request $request, Carbon $start, Carbon $end)
    {
        $query->whereBetween('created_at', [$start->toDateTimeString(), $end->toDateTimeString()]);

        if ($request->filled('module')) {
            $mod = trim((string) $request->get('module'));
            $query->where(function ($q) use ($mod) {
                $q->where('module', $mod)->orWhere('table_name', $mod);
            });
        }

        if ($request->filled('action')) {
            $query->where('audit_action', strtoupper(trim((string) $request->get('action'))));
        }

        if ($request->filled('user_id')) {
            $query->where('user_id', trim((string) $request->get('user_id')));
        }

        if ($request->filled('ip_address')) {
            $query->where('ip_address', 'like', '%' . trim((string) $request->get('ip_address')) . '%');
        }

        if ($request->filled('keyword')) {
            $kw = trim((string) $request->get('keyword'));
            $query->where(function ($q) use ($kw) {
                $q->where('no_rawat', 'like', "%{$kw}%")
                  ->orWhere('no_rkm_medis', 'like', "%{$kw}%")
                  ->orWhere('username', 'like', "%{$kw}%")
                  ->orWhere('user_id', 'like', "%{$kw}%")
                  ->orWhere('module', 'like', "%{$kw}%")
                  ->orWhere('table_name', 'like', "%{$kw}%")
                  ->orWhere('ip_address', 'like', "%{$kw}%");
            });
        }

        return $query;
    }

    public function analytics(Request $request)
    {
        [$start, $end] = $this->resolveDateRange($request);
        $daysSpan = max(1, $start->diffInDays($end) + 1);
        $prevEnd = $start->copy()->subSecond();
        $prevStart = $prevEnd->copy()->subDays($daysSpan - 1)->startOfDay();

        $baseQuery = fn () => $this->applyDashboardFilters(AuditLog::query(), $request, $start, $end);
        $prevQuery = $this->applyDashboardFilters(AuditLog::query(), $request, $prevStart, $prevEnd);

        // 1. KPI Summary
        $kpiRow = $baseQuery()->selectRaw("
            COUNT(*) as total,
            SUM(CASE WHEN audit_action = 'INSERT' THEN 1 ELSE 0 END) as insert_count,
            SUM(CASE WHEN audit_action = 'UPDATE' THEN 1 ELSE 0 END) as update_count,
            SUM(CASE WHEN audit_action = 'DELETE' THEN 1 ELSE 0 END) as delete_count,
            COUNT(DISTINCT NULLIF(user_id, '')) as unique_users,
            COUNT(DISTINCT NULLIF(ip_address, '')) as unique_ips,
            COUNT(DISTINCT NULLIF(no_rawat, '')) as unique_patients
        ")->first();

        $prevTotal = (int) $prevQuery->count();
        $currTotal = (int) ($kpiRow->total ?? 0);
        $deltaPct = $prevTotal > 0 ? round((($currTotal - $prevTotal) / $prevTotal) * 100, 1) : ($currTotal > 0 ? 100.0 : 0.0);

        // 2. Tren Harian (lengkapi tanggal kosong agar grafik mulus)
        $dailyRaw = $baseQuery()->selectRaw("
            DATE(created_at) as tgl,
            COUNT(*) as total,
            SUM(CASE WHEN audit_action = 'INSERT' THEN 1 ELSE 0 END) as insert_count,
            SUM(CASE WHEN audit_action = 'UPDATE' THEN 1 ELSE 0 END) as update_count,
            SUM(CASE WHEN audit_action = 'DELETE' THEN 1 ELSE 0 END) as delete_count
        ")->groupBy(DB::raw('DATE(created_at)'))
          ->orderBy('tgl', 'asc')
          ->get()
          ->keyBy('tgl');

        $dailyTrend = [];
        $cursor = $start->copy()->startOfDay();
        $endDay = $end->copy()->startOfDay();
        $maxLoopDays = 95;
        $loopCnt = 0;
        while ($cursor->lte($endDay) && $loopCnt < $maxLoopDays) {
            $key = $cursor->toDateString();
            $row = $dailyRaw->get($key);
            $dailyTrend[] = [
                'tanggal' => $key,
                'label' => $cursor->format('d/m'),
                'total' => (int) ($row->total ?? 0),
                'insert' => (int) ($row->insert_count ?? 0),
                'update' => (int) ($row->update_count ?? 0),
                'delete' => (int) ($row->delete_count ?? 0),
            ];
            $cursor->addDay();
            $loopCnt++;
        }

        // 3. Distribusi Per Jam (00 - 23)
        $hourlyRaw = $baseQuery()->selectRaw("
            HOUR(created_at) as jam,
            COUNT(*) as total,
            SUM(CASE WHEN audit_action = 'DELETE' THEN 1 ELSE 0 END) as delete_count
        ")->groupBy(DB::raw('HOUR(created_at)'))
          ->get()
          ->keyBy('jam');

        $hourlyDist = [];
        for ($h = 0; $h < 24; $h++) {
            $row = $hourlyRaw->get($h);
            $hourlyDist[] = [
                'jam' => sprintf('%02d:00', $h),
                'total' => (int) ($row->total ?? 0),
                'delete' => (int) ($row->delete_count ?? 0),
            ];
        }

        // 4. Top 10 Modul / Tabel
        $topModules = $baseQuery()->selectRaw("
            COALESCE(NULLIF(module, ''), table_name) as module_name,
            table_name,
            COUNT(*) as total,
            SUM(CASE WHEN audit_action = 'INSERT' THEN 1 ELSE 0 END) as insert_count,
            SUM(CASE WHEN audit_action = 'UPDATE' THEN 1 ELSE 0 END) as update_count,
            SUM(CASE WHEN audit_action = 'DELETE' THEN 1 ELSE 0 END) as delete_count
        ")->groupBy('module_name', 'table_name')
          ->orderByDesc('total')
          ->limit(10)
          ->get();

        // 5. Top 10 Pengguna Paling Aktif
        $topUsers = $baseQuery()->selectRaw("
            COALESCE(NULLIF(user_id, ''), '-') as user_id,
            COALESCE(NULLIF(username, ''), 'System / Unknown') as username,
            COUNT(*) as total,
            SUM(CASE WHEN audit_action = 'INSERT' THEN 1 ELSE 0 END) as insert_count,
            SUM(CASE WHEN audit_action = 'UPDATE' THEN 1 ELSE 0 END) as update_count,
            SUM(CASE WHEN audit_action = 'DELETE' THEN 1 ELSE 0 END) as delete_count
        ")->groupBy('user_id', 'username')
          ->orderByDesc('total')
          ->limit(10)
          ->get();

        // 6. Deteksi Anomali & Peringatan Audit
        // 6a. Aktivitas DELETE terbaru
        $recentDeletes = $baseQuery()
            ->where('audit_action', 'DELETE')
            ->withCount('details')
            ->orderByDesc('id')
            ->limit(15)
            ->get(['id', 'module', 'table_name', 'no_rawat', 'no_rkm_medis', 'user_id', 'username', 'ip_address', 'created_at']);

        // 6b. Rekam Medis / No. Rawat dengan UPDATE berulang (>= 3x)
        $frequentEdits = $baseQuery()
            ->where('audit_action', 'UPDATE')
            ->whereNotNull('no_rawat')
            ->where('no_rawat', '!=', '')
            ->selectRaw("
                no_rawat,
                MAX(no_rkm_medis) as no_rkm_medis,
                COUNT(*) as update_count,
                COUNT(DISTINCT user_id) as editor_count,
                MAX(created_at) as last_edited_at
            ")
            ->groupBy('no_rawat')
            ->havingRaw('COUNT(*) >= 3')
            ->orderByDesc('update_count')
            ->limit(10)
            ->get();

        // 6c. Akun yang digunakan dari lebih dari 1 IP berbeda dalam periode terpilih
        $multiIpUsers = $baseQuery()
            ->whereNotNull('user_id')
            ->where('user_id', '!=', '')
            ->whereNotNull('ip_address')
            ->where('ip_address', '!=', '')
            ->selectRaw("
                user_id,
                MAX(username) as username,
                COUNT(DISTINCT ip_address) as ip_count,
                GROUP_CONCAT(DISTINCT ip_address ORDER BY ip_address SEPARATOR ', ') as ip_list,
                COUNT(*) as total_actions
            ")
            ->groupBy('user_id')
            ->havingRaw('COUNT(DISTINCT ip_address) > 1')
            ->orderByDesc('ip_count')
            ->limit(10)
            ->get();

        // 6d. Aktivitas Dini Hari (00:00 - 04:59)
        $afterHours = $baseQuery()
            ->whereRaw('HOUR(created_at) BETWEEN 0 AND 4')
            ->orderByDesc('id')
            ->limit(15)
            ->get(['id', 'module', 'table_name', 'audit_action', 'no_rawat', 'user_id', 'username', 'ip_address', 'created_at']);

        $afterHoursCount = (int) $baseQuery()->whereRaw('HOUR(created_at) BETWEEN 0 AND 4')->count();

        return response()->json([
            'range' => [
                'start' => $start->toDateString(),
                'end' => $end->toDateString(),
                'days' => $daysSpan,
            ],
            'kpi' => [
                'total' => $currTotal,
                'prev_total' => $prevTotal,
                'delta_pct' => $deltaPct,
                'insert' => (int) ($kpiRow->insert_count ?? 0),
                'update' => (int) ($kpiRow->update_count ?? 0),
                'delete' => (int) ($kpiRow->delete_count ?? 0),
                'unique_users' => (int) ($kpiRow->unique_users ?? 0),
                'unique_ips' => (int) ($kpiRow->unique_ips ?? 0),
                'unique_patients' => (int) ($kpiRow->unique_patients ?? 0),
            ],
            'daily_trend' => $dailyTrend,
            'hourly_dist' => $hourlyDist,
            'top_modules' => $topModules,
            'top_users' => $topUsers,
            'anomalies' => [
                'recent_deletes' => $recentDeletes,
                'frequent_edits' => $frequentEdits,
                'multi_ip_users' => $multiIpUsers,
                'after_hours' => $afterHours,
                'after_hours_count' => $afterHoursCount,
            ],
        ]);
    }

    public function table(Request $request)
    {
        [$start, $end] = $this->resolveDateRange($request);
        $query = $this->applyDashboardFilters(
            AuditLog::query()->withCount('details'),
            $request,
            $start,
            $end
        )->orderByDesc('id');

        return DataTables::of($query)
            ->filter(function ($q) use ($request) {
                $searchVal = trim((string) ($request->get('search')['value'] ?? ''));
                if ($searchVal !== '') {
                    $q->where(function ($sub) use ($searchVal) {
                        $sub->where('module', 'like', "%{$searchVal}%")
                            ->orWhere('table_name', 'like', "%{$searchVal}%")
                            ->orWhere('no_rawat', 'like', "%{$searchVal}%")
                            ->orWhere('no_rkm_medis', 'like', "%{$searchVal}%")
                            ->orWhere('username', 'like', "%{$searchVal}%")
                            ->orWhere('user_id', 'like', "%{$searchVal}%")
                            ->orWhere('ip_address', 'like', "%{$searchVal}%")
                            ->orWhere('audit_action', 'like', "%{$searchVal}%");
                    });
                }
            })
            ->make(true);
    }

    public function detail($id)
    {
        $log = AuditLog::with('details')->findOrFail($id);
        return response()->json($log);
    }

    public function exportCsv(Request $request)
    {
        [$start, $end] = $this->resolveDateRange($request);
        $rows = $this->applyDashboardFilters(
            AuditLog::query()->with('details'),
            $request,
            $start,
            $end
        )->orderByDesc('id')->limit(10000)->get();

        $filename = 'audit-log-erm-' . $start->format('Ymd') . '-' . $end->format('Ymd') . '.csv';

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            // UTF-8 BOM agar Excel membaca karakter Indonesia dengan sempurna
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, [
                'ID',
                'Waktu',
                'Aksi',
                'Modul',
                'Tabel',
                'No. Rawat',
                'No. RM',
                'NIK / User ID',
                'Nama Petugas',
                'IP Address',
                'Jumlah Field Berubah',
                'Ringkasan Perubahan',
            ]);

            foreach ($rows as $row) {
                $diffSummary = $row->details->map(function ($d) {
                    $old = $d->old_value === null ? 'null' : mb_strimwidth((string) $d->old_value, 0, 60, '...');
                    $new = $d->new_value === null ? 'null' : mb_strimwidth((string) $d->new_value, 0, 60, '...');
                    return "{$d->field_name}: [{$old} -> {$new}]";
                })->implode(' | ');

                fputcsv($out, [
                    $row->id,
                    optional($row->created_at)->format('Y-m-d H:i:s'),
                    $row->audit_action,
                    $row->module,
                    $row->table_name,
                    $row->no_rawat ?: '-',
                    $row->no_rkm_medis ?: '-',
                    $row->user_id ?: '-',
                    $row->username ?: '-',
                    $row->ip_address ?: '-',
                    $row->details->count(),
                    $diffSummary ?: '-',
                ]);
            }

            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
