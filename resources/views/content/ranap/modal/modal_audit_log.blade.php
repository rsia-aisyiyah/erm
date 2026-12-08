@push('style')
    <style>
        #modalAuditLog .modal-content {
            border: none;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.12);
            overflow: hidden;
        }

        #modalAuditLog .modal-header {
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            padding: 14px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            width: 100%;
        }

        #modalAuditLog .modal-header .btn-close {
            margin: 0 0 0 auto !important;
            padding: 8px !important;
            opacity: 0.7;
            transition: opacity 0.2s ease;
        }

        #modalAuditLog .modal-header .btn-close:hover {
            opacity: 1;
        }

        #modalAuditLog .modal-body {
            background-color: #f8fafc;
            padding: 20px;
            max-height: calc(85vh - 130px);
        }

        #modalAuditLog .modal-footer {
            background: #ffffff;
            border-top: 1px solid #e2e8f0;
            padding: 10px 20px;
        }

        /* Timeline Container */
        .erm-timeline {
            position: relative;
            padding-left: 36px;
            margin: 4px 0;
        }

        .erm-timeline::before {
            content: '';
            position: absolute;
            top: 14px;
            bottom: 14px;
            left: 17px;
            width: 2px;
            background: #cbd5e1;
            border-radius: 2px;
        }

        .erm-timeline-item {
            position: relative;
            padding-bottom: 16px;
        }

        .erm-timeline-item:last-child {
            padding-bottom: 2px;
        }

        /* Timeline Marker / Node */
        .erm-timeline-marker {
            position: absolute;
            left: -36px;
            top: 2px;
            width: 34px;
            height: 34px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            box-shadow: 0 0 0 4px #f8fafc, 0 2px 5px rgba(0, 0, 0, 0.08);
            z-index: 2;
            transition: transform 0.2s ease;
        }

        .erm-timeline-item:hover .erm-timeline-marker {
            transform: scale(1.06);
        }

        .erm-timeline-marker.is-insert {
            background: #10b981;
            color: #ffffff;
        }

        .erm-timeline-marker.is-update {
            background: #3b82f6;
            color: #ffffff;
        }

        .erm-timeline-marker.is-delete {
            background: #ef4444;
            color: #ffffff;
        }

        .erm-timeline-marker.is-default {
            background: #64748b;
            color: #ffffff;
        }

        /* Timeline Card */
        .erm-timeline-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 10px 14px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
            transition: all 0.2s ease;
        }

        .erm-timeline-card:hover {
            border-color: #cbd5e1;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.07);
        }

        /* Header section inside card */
        .erm-timeline-card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 6px;
            margin-bottom: 6px;
        }

        /* Actor / Diubah Oleh bar */
        .erm-timeline-actor-bar {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 6px 12px;
            padding-bottom: 6px;
            margin-bottom: 8px;
            border-bottom: 1px dashed #e2e8f0;
            font-size: 11.5px;
            color: #64748b;
        }

        /* Diff Comparison Container */
        .erm-diff-list {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .erm-diff-item {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            padding: 6px 10px;
        }

        .erm-diff-field {
            font-size: 11.5px;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 4px;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .erm-diff-compare {
            display: flex;
            align-items: flex-start;
            gap: 6px;
        }

        .erm-diff-box {
            flex: 1 1 0;
            padding: 4px 8px;
            border-radius: 5px;
            font-size: 11.5px;
            /* line-height: 1.35; */
            /* white-space: pre-wrap; */
            word-break: break-word;
            height: auto;
            min-height: 0;
        }

        .erm-diff-box.is-old {
            background: #fff1f2;
            border: 1px solid #fecdd3;
            color: #9f1239;
        }

        .erm-diff-box.is-new {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            color: #166534;
        }

        .erm-diff-box-label {
            font-size: 9.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            margin-bottom: 2px;
            display: flex;
            align-items: center;
            gap: 3px;
            line-height: 1.2;
            opacity: 0.9;
        }

        .erm-diff-box-val {
            font-size: 11.5px;
            word-break: break-word;
        }

        .erm-diff-arrow {
            display: flex;
            align-items: center;
            justify-content: center;
            color: #94a3b8;
            font-size: 13px;
            padding: 0 2px;
            flex-shrink: 0;
            margin-top: 6px;
        }

        @media (max-width: 640px) {
            .erm-diff-compare {
                flex-direction: column;
            }

            .erm-diff-arrow {
                transform: rotate(90deg);
                padding: 2px 0;
                margin-top: 0;
                align-self: center;
            }
        }
    </style>
@endpush

<div class="modal fade" id="modalAuditLog" tabindex="-1" aria-labelledby="modalAuditLogLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">

            <div class="modal-header d-flex align-items-center justify-content-between w-100">
                <div class="d-flex align-items-center gap-2">
                    <div class="bg-primary-subtle text-primary rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                        style="width: 36px; height: 36px; font-size: 18px;">
                        <i class="bi bi-clock-history"></i>
                    </div>
                    <div>
                        <div class="d-flex align-items-center gap-2">
                            <h5 class="modal-title fw-bold text-dark fs-6 mb-0" id="modalAuditLogLabel">
                                Detail Log Perubahan
                            </h5>
                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-0.5" id="auditCountBadge" style="font-size: 11px;">
                                0 Riwayat
                            </span>
                        </div>
                        <div class="small text-muted mt-0.5" id="auditMetaContainer">
                            <span class="me-2"><i class="bi bi-person-vcard me-1"></i>No. Rawat: <strong class="text-dark" id="auditMetaNoRawat">-</strong></span>
                            <span><i class="bi bi-calendar3 me-1"></i>Pemeriksaan: <strong class="text-dark" id="auditMetaTglJam">-</strong></span>
                        </div>
                    </div>
                </div>

                <button type="button" class="btn-close ms-auto flex-shrink-0" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <div id="auditTimeline"></div>
            </div>

            <div class="modal-footer d-flex justify-content-between align-items-center">
                <small class="text-muted">
                    <i class="bi bi-info-circle me-1"></i>Riwayat audit otomatis tercatat setiap kali ada aksi tambah, ubah, atau hapus.
                </small>
                <button type="button" class="btn btn-secondary btn-sm px-3 ms-auto" data-bs-dismiss="modal">
                    <i class="bi bi-x me-1"></i>Tutup
                </button>
            </div>

        </div>
    </div>
</div>

@push('script')
    <script>
        $(document).ready(function() {
            if ($('#modalAuditLog').parent().prop('tagName') !== 'BODY') {
                $('#modalAuditLog').appendTo('body');
            }
        });

        $(document).on('show.bs.modal', '#modalAuditLog', function() {
            if ($(this).parent().prop('tagName') !== 'BODY') {
                $(this).appendTo('body');
            }
            const numOpen = $('.modal.show').not(this).length;
            if (numOpen > 0) {
                const zIndex = 1055 + (numOpen * 20);
                $(this).css('z-index', zIndex);
            }
        });

        $(document).on('shown.bs.modal', '#modalAuditLog', function() {
            const numOpen = $('.modal.show').not(this).length;
            if (numOpen > 0) {
                const modalZ = 1055 + (numOpen * 20);
                const backdropZ = modalZ - 5;
                $(this).css('z-index', modalZ);
                const backdrops = $('.modal-backdrop');
                if (backdrops.length > 1) {
                    backdrops.last().css('z-index', backdropZ);
                }
            }
        });

        $(document).on('hidden.bs.modal', '#modalAuditLog', function() {
            $(this).css('z-index', '');
            if ($('.modal.show').length > 0) {
                $('body').addClass('modal-open');
                const openModals = $('.modal.show');
                const backdrops = $('.modal-backdrop');
                if (backdrops.length > openModals.length) {
                    backdrops.slice(openModals.length).remove();
                }
            }
        });

        function formatAuditFieldName(field) {
            const labels = {
                keluhan: 'Keluhan (Subjek)',
                pemeriksaan: 'Pemeriksaan (Objek)',
                penilaian: 'Penilaian (Asesmen)',
                rtl: 'Rencana Tindak Lanjut (Plan)',
                instruksi: 'Instruksi Tenaga Kesehatan',
                evaluasi: 'Evaluasi',
                suhu_tubuh: 'Suhu Tubuh (°C)',
                tensi: 'Tekanan Darah / Tensi (mmHg)',
                nadi: 'Nadi (/mnt)',
                respirasi: 'Respirasi (/mnt)',
                tinggi: 'Tinggi Badan (cm)',
                berat: 'Berat Badan (kg)',
                gcs: 'GCS',
                kesadaran: 'Kesadaran',
                alergi: 'Alergi',
                lingkar_perut: 'Lingkar Perut (cm)',
                spo2: 'SpO2 (%)',
                kd_dokter: 'Kode Dokter DPJP',
                nip: 'NIP Petugas',
                tgl_perawatan: 'Tanggal Perawatan',
                jam_rawat: 'Jam Rawat',
                td_sistolik: 'TD Sistolik (mmHg)',
                td_diastolik: 'TD Diastolik (mmHg)',
                gas_o2: 'Gas O₂ (L/mnt)',
                gas_n2o: 'Gas N₂O (L/mnt)',
                gas_f: 'Gas F / Inhalasi (%)',
                gas_e: 'Gas E',
                anestesi_x: 'Marker Anestesi (X)',
                intubasi_ekstubasi_t: 'Marker Intubasi/Ekstubasi (T)',
                operasi_o: 'Marker Operasi (◀O▶)',
                pra_td: 'Pratindakan TD',
                pra_hr: 'Pratindakan HR',
                pra_rr: 'Pratindakan RR',
                pra_suhu: 'Pratindakan Suhu',
                pra_asa: 'Pratindakan ASA',
                aldrete_score: 'Skor Aldrete (Dewasa)',
                steward_score: 'Skor Steward (Anak)',
                bromage_score: 'Skor Bromage',
                kategori_unit: 'Kategori Unit Intensif',
                usia_saat_masuk: 'Usia Saat Masuk',
                usia_saat_keluar: 'Usia Saat Keluar',
                kondisi_pasien: 'Kondisi Pasien',
                diagnosis_medis: 'Diagnosis Medis',
                kd_dokter_pengaju: 'Kode Dokter Pengaju',
                nm_dokter_pengaju: 'Nama Dokter Pengaju',
                prioritas: 'Prioritas Masuk ICU',
                kelompok: 'Kelompok Kriteria',
                kode_kriteria: 'Kode Kriteria',
                uraian_kriteria: 'Uraian Kriteria Checklist',
                kondisi_lain_teks: 'Kondisi Lain (Isian Bebas)',
                keterangan: 'Keterangan',
                kesimpulan: 'Kesimpulan',
                dipindahkan_ke_ruang: 'Dipindahkan ke Ruang',
                tanggal_persetujuan: 'Tanggal Persetujuan',
                jam_persetujuan: 'Jam Persetujuan',
                kd_dokter_pj: 'Kode Dokter PJ ICU',
                nm_dokter_pj: 'Nama Dokter PJ ICU',
                nip_petugas: 'NIK / NIP PPA Pembuat',
                nm_petugas: 'Nama PPA Pembuat',
                status_validasi_dokter: 'Status Validasi Dokter',
                waktu_validasi_dokter: 'Waktu Validasi Dokter',
                kd_dokter_validasi: 'Kode Dokter Validator',
                nm_dokter_validasi: 'Nama Dokter Validator',
                catatan_validasi_dokter: 'Catatan Validasi Dokter',
                // Pengiriman Berkas Penunjang
                file: 'Daftar File Berkas',
                kategori: 'Kategori Berkas',
                tgl_masuk: 'Tanggal Masuk',
                username: 'Petugas Pengunggah',
                // Radiologi & Laboratorium
                hasil: 'Hasil Pemeriksaan',
                tgl_periksa: 'Tanggal Periksa',
                jam: 'Jam Periksa',
                noorder: 'Nomor Order',
                kd_jenis_prw: 'Kode Jenis Pemeriksaan',
                proyeksi: 'Proyeksi Radiologi',
                kV: 'Tegangan (kV)',
                inak: 'INAK',
                jml_penyinaran: 'Jumlah Penyinaran',
                dosis: 'Dosis Radiasi',
                lokasi_gambar: 'Lokasi Gambar Radiologi/PA',
                nilai: 'Nilai Hasil Lab',
                nilai_rujukan: 'Nilai Rujukan Lab',
                saran: 'Saran Dokter Lab',
                kesan: 'Kesan Dokter Lab',
                diagnosa_klinis: 'Diagnosa Klinis',
                informasi_tambahan: 'Informasi Tambahan',
                tgl_hasil: 'Tanggal Hasil',
                jam_hasil: 'Jam Hasil',
                // Asesmen Medis, Keperawatan, Nyeri, Risiko Jatuh, Gizi, Triase
                keluhan_utama: 'Keluhan Utama',
                rps: 'Riwayat Penyakit Sekarang (RPS)',
                rpd: 'Riwayat Penyakit Dahulu (RPD)',
                rpk: 'Riwayat Penyakit Keluarga (RPK)',
                rpo: 'Riwayat Penggunaan Obat (RPO)',
                diagnosis: 'Diagnosis',
                tata: 'Tata Laksana',
                anamnesis: 'Anamnesis',
                skala_nyeri: 'Skala Nyeri',
                skala_triase: 'Skala Triase',
                kategori_triase: 'Kategori Triase',
                total_skor: 'Total Skor',
                penilaian_jatuhmorse_nilai1: 'Skor Morse 1',
                penilaian_humpty_nilai1: 'Skor Humpty Dumpty 1',
                asesmen: 'Asesmen Gizi (ADIME)',
                intervensi: 'Intervensi Gizi',
                monitoring: 'Monitoring Gizi',
                // Permintaan / Booking Jadwal Operasi
                kode_paket: 'Kode Paket Operasi',
                tanggal: 'Tanggal Operasi',
                jam_mulai: 'Jam Mulai Operasi',
                jam_selesai: 'Jam Selesai Operasi',
                status: 'Status Jadwal',
            };

            if (labels[field]) {
                return labels[field];
            }

            return field
                .replace(/_/g, ' ')
                .replace(/\b\w/g, function(l) {
                    return l.toUpperCase();
                });
        }

        function escapeAuditHtml(text) {
            if (text === null || text === undefined) return '';
            return String(text)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        function getAuditActionMeta(action) {
            const act = (action || '').toUpperCase();
            switch (act) {
                case 'INSERT':
                    return {
                        cls: 'is-insert',
                        badgeCls: 'bg-success-subtle text-success border-success-subtle',
                        icon: 'bi-plus-lg',
                        label: 'DATA DIBUAT (INSERT)'
                    };
                case 'UPDATE':
                    return {
                        cls: 'is-update',
                        badgeCls: 'bg-primary-subtle text-primary border-primary-subtle',
                        icon: 'bi-pencil-fill',
                        label: 'PERUBAHAN DATA (UPDATE)'
                    };
                case 'DELETE':
                    return {
                        cls: 'is-delete',
                        badgeCls: 'bg-danger-subtle text-danger border-danger-subtle',
                        icon: 'bi-trash3-fill',
                        label: 'DATA DIHAPUS (DELETE)'
                    };
                default:
                    return {
                        cls: 'is-default',
                        badgeCls: 'bg-secondary-subtle text-secondary border-secondary-subtle',
                        icon: 'bi-activity',
                        label: act || 'AKTIVITAS'
                    };
            }
        }

        function renderAuditTimelineContent(response) {
            if (!response || !response.length) {
                $('#auditCountBadge').text('0 Riwayat');
                $('#auditTimeline').html(`
                    <div class="text-center py-5">
                        <i class="bi bi-clock-history fs-1 d-block text-secondary opacity-50 mb-2"></i>
                        <h6 class="fw-bold text-dark mb-1">Belum Ada Riwayat Perubahan</h6>
                        <p class="small text-muted mb-0">Tidak ditemukan catatan audit perubahan untuk data ini.</p>
                    </div>
                `);
                return;
            }

            $('#auditCountBadge').text(`${response.length} Riwayat`);

            let html = '<div class="erm-timeline">';

            response.forEach(function(log) {
                const actionMeta = getAuditActionMeta(log.audit_action);
                const formattedDate = moment(log.created_at).format('DD MMM YYYY, HH:mm:ss');
                const relativeTime = moment(log.created_at).fromNow();

                html += `
                    <div class="erm-timeline-item">
                        <span class="erm-timeline-marker ${actionMeta.cls}" title="${actionMeta.label}">
                            <i class="bi ${actionMeta.icon}"></i>
                        </span>

                        <div class="erm-timeline-card">
                            <div class="erm-timeline-card-header">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="badge border ${actionMeta.badgeCls} px-2 py-1 fw-bold" style="font-size: 11px;">
                                        <i class="bi ${actionMeta.icon} me-1"></i>${actionMeta.label}
                                    </span>
                                    ${log.module ? `<span class="badge bg-light text-secondary border" style="font-size: 10px;">${escapeAuditHtml(log.module)}</span>` : ''}
                                </div>
                                <div class="small text-muted">
                                    <i class="bi bi-clock me-1"></i><strong class="text-dark">${formattedDate}</strong>
                                    <span class="badge bg-light text-muted border ms-1" style="font-size: 10.5px;">${relativeTime}</span>
                                </div>
                            </div>

                            <div class="erm-timeline-actor-bar">
                                <span>
                                    <i class="bi bi-person-circle text-primary me-1"></i>Oleh:
                                    <strong class="text-dark ms-1">${escapeAuditHtml(log.username || '-')}</strong>
                                </span>
                                ${log.user_id ? `<span class="badge bg-light text-secondary border" style="font-size: 10.5px;">ID: ${escapeAuditHtml(log.user_id)}</span>` : ''}
                                ${log.ip_address ? `<span class="ms-auto text-muted small"><i class="bi bi-laptop me-1"></i>${escapeAuditHtml(log.ip_address)}</span>` : ''}
                            </div>
                `;

                if (log.details && log.details.length) {
                    html += `
                        <div class="erm-diff-list">
                    `;

                    const actUpper = (log.audit_action || '').toUpperCase();
                    log.details.forEach(function(detail) {
                        const fieldLabel = formatAuditFieldName(detail.field_name);
                        const oldVal = detail.old_value !== null && detail.old_value !== undefined && detail.old_value !== ''
                            ? escapeAuditHtml(detail.old_value)
                            : '<span class="text-muted fst-italic">(kosong)</span>';
                        const newVal = detail.new_value !== null && detail.new_value !== undefined && detail.new_value !== ''
                            ? escapeAuditHtml(detail.new_value)
                            : '<span class="text-muted fst-italic">(dikosongkan)</span>';

                        let compareHtml = '';
                        if (actUpper === 'INSERT') {
                            compareHtml = `
                                <div class="erm-diff-compare">
                                    <div class="erm-diff-box is-new">
                                        <div class="erm-diff-box-label text-success">
                                            <i class="bi bi-plus-circle"></i>Nilai Diinput
                                        </div>
                                        <div class="erm-diff-box-val">${newVal}</div>
                                    </div>
                                </div>
                            `;
                        } else if (actUpper === 'DELETE') {
                            compareHtml = `
                                <div class="erm-diff-compare">
                                    <div class="erm-diff-box is-old">
                                        <div class="erm-diff-box-label text-danger">
                                            <i class="bi bi-trash3"></i>Nilai Dihapus
                                        </div>
                                        <div class="erm-diff-box-val">${oldVal}</div>
                                    </div>
                                </div>
                            `;
                        } else {
                            compareHtml = `
                                <div class="erm-diff-compare">
                                    <div class="erm-diff-box is-old">
                                        <div class="erm-diff-box-label text-danger">
                                            <i class="bi bi-dash-circle"></i>Sebelumnya
                                        </div>
                                        <div class="erm-diff-box-val">${oldVal}</div>
                                    </div>
                                    <div class="erm-diff-arrow">
                                        <i class="bi bi-arrow-right"></i>
                                    </div>
                                    <div class="erm-diff-box is-new">
                                        <div class="erm-diff-box-label text-success">
                                            <i class="bi bi-check-circle"></i>Menjadi
                                        </div>
                                        <div class="erm-diff-box-val">${newVal}</div>
                                    </div>
                                </div>
                            `;
                        }

                        html += `
                            <div class="erm-diff-item">
                                <div class="erm-diff-field">
                                    <i class="bi ${actUpper === 'INSERT' ? 'bi-plus-square text-success' : (actUpper === 'DELETE' ? 'bi-trash3 text-danger' : 'bi-pencil-square text-primary')}"></i>
                                    <span>${fieldLabel}</span>
                                    <span class="text-muted small fw-normal">(${escapeAuditHtml(detail.field_name)})</span>
                                </div>
                                ${compareHtml}
                            </div>
                        `;
                    });

                    html += `
                        </div>
                    `;
                } else {
                    let noticeText = 'Data dicatat.';
                    if (log.audit_action === 'INSERT') {
                        noticeText = 'Data pertama kali ditambahkan ke sistem.';
                    } else if (log.audit_action === 'UPDATE') {
                        noticeText = 'Data diperbarui tanpa perubahan nilai kolom spesifik.';
                    } else if (log.audit_action === 'DELETE') {
                        noticeText = 'Data telah dihapus dari sistem.';
                    }

                    html += `
                        <div class="alert alert-light border py-2 px-3 mb-0 small text-muted d-flex align-items-center gap-2">
                            <i class="bi bi-info-circle text-primary"></i>
                            <span>${noticeText}</span>
                        </div>
                    `;
                }

                html += `
                        </div>
                    </div>
                `;
            });

            html += '</div>';

            $('#auditTimeline').html(html);
        }

        function getTrackerLog(table, e) {
            const keys = {
                no_rawat: $(e).data('no_rawat'),
                tgl_perawatan: $(e).data('tgl_perawatan'),
                jam_rawat: $(e).data('jam_rawat')
            };

            const tglDisplay = typeof splitTanggal === 'function' && keys.tgl_perawatan
                ? `${splitTanggal(keys.tgl_perawatan)} ${keys.jam_rawat || ''}`
                : `${keys.tgl_perawatan || '-'} ${keys.jam_rawat || ''}`;

            showAuditLog({
                table: table,
                keys: keys
            }, {
                no_rawat: keys.no_rawat,
                title: tglDisplay
            });
        }

        function showAuditLog(params, meta = {}) {
            if (typeof window.ERM_CAN_ACCESS_AUDIT !== 'undefined' && !window.ERM_CAN_ACCESS_AUDIT) {
                if (typeof Swal !== 'undefined') {
                    Swal.fire('Akses Dibatasi', 'Fitur Audit Log hanya dapat diakses oleh unit IT, Rekam Medis, atau akun yang diberi hak akses.', 'warning');
                }
                return;
            }
            $('#auditMetaNoRawat').text(meta.no_rawat || '-');
            $('#auditMetaTglJam').text(meta.title || meta.pemeriksaan || 'Log Perubahan');
            $('#auditCountBadge').text('Memuat...');

            $('#auditTimeline').html(`
                <div class="text-center py-5 text-muted">
                    <div class="spinner-border text-primary spinner-border-sm me-2" role="status"></div>
                    <span>Memuat riwayat perubahan...</span>
                </div>
            `);

            $('#modalAuditLog').modal('show');

            $.get("{{ route('audit-logs.get') }}", params).done(function(response) {
                renderAuditTimelineContent(response);
            }).fail(function(err) {
                $('#auditCountBadge').text('Gagal');
                $('#auditTimeline').html(`
                    <div class="alert alert-danger py-3 px-3 mb-0">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        Gagal memuat log perubahan. Terjadi kesalahan pada server.
                    </div>
                `);
            });
        }
    </script>
@endpush
