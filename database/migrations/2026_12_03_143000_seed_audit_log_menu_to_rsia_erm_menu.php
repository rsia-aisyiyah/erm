<?php

use App\Models\RsiaErmMenu;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class SeedAuditLogMenuToRsiaErmMenu extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('rsia_erm_menu') || !Schema::hasTable('rsia_erm_menu_akses')) {
            return;
        }

        $now = date('Y-m-d H:i:s');

        $existing = DB::table('rsia_erm_menu')
            ->whereIn('url', ['/erm/audit-log', '/audit-log', 'audit-log'])
            ->first();

        if (!$existing) {
            $maxUrutan = (int) DB::table('rsia_erm_menu')->max('urutan');
            $menuId = DB::table('rsia_erm_menu')->insertGetId([
                'nama_menu' => 'Analisis Audit Log',
                'url' => '/erm/audit-log',
                'icon' => 'bi-shield-lock-fill',
                'icon_bg' => 'icon-audit',
                'kategori' => 'Sistem',
                'urutan' => max($maxUrutan + 1, 95),
                'target' => '_self',
                'title' => 'Dashboard Analisis & Audit Log Sistem (IT & Rekam Medis)',
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        } else {
            $menuId = $existing->id;
        }

        // Default akses dinamis: Unit IT dan Unit Rekam Medis (DNM2) — tanpa Direksi
        foreach (['IT', 'DNM2'] as $depId) {
            $existsAkses = DB::table('rsia_erm_menu_akses')
                ->where('menu_id', $menuId)
                ->where('tipe_akses', 'dep')
                ->where('target_id', $depId)
                ->exists();

            if (!$existsAkses) {
                DB::table('rsia_erm_menu_akses')->insert([
                    'menu_id' => $menuId,
                    'tipe_akses' => 'dep',
                    'target_id' => $depId,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }

        RsiaErmMenu::clearCache();
    }

    public function down()
    {
        if (!Schema::hasTable('rsia_erm_menu')) {
            return;
        }

        DB::table('rsia_erm_menu')
            ->whereIn('url', ['/erm/audit-log', '/audit-log', 'audit-log'])
            ->delete();

        RsiaErmMenu::clearCache();
    }
}
