<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaketOperasi extends Model
{
    use HasFactory;

    protected $table = 'paket_operasi';
    protected $primaryKey = 'kode_paket';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    public const TARIF_COMPONENTS = [
        'operator1' => 'Operator 1',
        'operator2' => 'Operator 2',
        'operator3' => 'Operator 3',
        'asisten_operator1' => 'Asisten Operator 1',
        'asisten_operator2' => 'Asisten Operator 2',
        'asisten_operator3' => 'Asisten Operator 3',
        'instrumen' => 'Instrumen',
        'dokter_anak' => 'Dokter Anak',
        'perawaat_resusitas' => 'Perawat Resusitas',
        'dokter_anestesi' => 'Dokter Anestesi',
        'asisten_anestesi' => 'Asisten Anestesi',
        'asisten_anestesi2' => 'Asisten Anestesi 2',
        'bidan' => 'Bidan 1',
        'bidan2' => 'Bidan 2',
        'bidan3' => 'Bidan 3',
        'perawat_luar' => 'Perawat Luar',
        'sewa_ok' => 'Sewa OK',
        'alat' => 'Alat',
        'akomodasi' => 'Akomodasi / Sewa VK',
        'bagian_rs' => 'Bagian RS',
        'omloop' => 'Omloop 1',
        'omloop2' => 'Omloop 2',
        'omloop3' => 'Omloop 3',
        'omloop4' => 'Omloop 4',
        'omloop5' => 'Omloop 5',
        'sarpras' => 'Sarpras',
        'dokter_pjanak' => 'Dokter PJ Anak',
        'dokter_umum' => 'Dokter Umum',
    ];

    public function penjab()
    {
        return $this->belongsTo(Penjab::class, 'kd_pj', 'kd_pj');
    }

    public function rsiaPaketOperasi()
    {
        return $this->hasOne(RsiaPaketOperasi::class, 'kode_paket', 'kode_paket');
    }

    /**
     * Hitung total tarif paket operasi dari seluruh komponen biaya pada tabel paket_operasi.
     */
    public function getTotalTarif(): float
    {
        $total = 0.0;
        foreach (array_keys(self::TARIF_COMPONENTS) as $col) {
            $total += (float) ($this->getAttribute($col) ?? 0);
        }

        return $total;
    }

    /**
     * Ambil daftar rincian komponen tarif paket operasi.
     */
    public function getKomponenTarif(bool $onlyPositive = false): array
    {
        $items = [];
        foreach (self::TARIF_COMPONENTS as $col => $label) {
            $nominal = (float) ($this->getAttribute($col) ?? 0);
            if ($onlyPositive && $nominal <= 0) {
                continue;
            }
            $items[] = [
                'field' => $col,
                'label' => $label,
                'nominal' => $nominal,
            ];
        }

        return $items;
    }
}
