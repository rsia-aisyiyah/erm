<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('rsia_surgical_safety_checklists', function (Blueprint $table) {
            $table->dropUnique('rsia_surgical_safety_checklists_no_rawat_unique');
            $table->index('no_rawat', 'rsia_ssc_no_rawat_idx');
        });
    }

    public function down(): void
    {
        Schema::table('rsia_surgical_safety_checklists', function (Blueprint $table) {
            $table->dropIndex('rsia_ssc_no_rawat_idx');
            $table->unique('no_rawat', 'rsia_surgical_safety_checklists_no_rawat_unique');
        });
    }
};
