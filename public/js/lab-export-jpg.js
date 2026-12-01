(function (window, $) {
    'use strict';

    window._ermLabOrderCache = window._ermLabOrderCache || {};

    function fmtTgl(tgl) {
        if (!tgl || tgl === '0000-00-00') return '-';
        if (typeof window.formatTanggal === 'function') {
            try {
                return window.formatTanggal(tgl);
            } catch (e) {}
        }
        const parts = String(tgl).split('-');
        return parts.length === 3 ? `${parts[2]}-${parts[1]}-${parts[0]}` : String(tgl);
    }

    function resolveUmur(pasien, reg) {
        if (reg && reg.umurdaftar) {
            return `${reg.umurdaftar} ${reg.sttsumur || 'Th'}`;
        }
        if (pasien && pasien.tgl_lahir && typeof window.hitungUmur === 'function') {
            try {
                return window.hitungUmur(pasien.tgl_lahir);
            } catch (e) {}
        }
        return '';
    }

    function resolveDiagnosisText(item) {
        const reg = item.reg_periksa || {};
        const parts = [];

        const klinis = String(item.diagnosa_klinis || '').trim();
        if (klinis && klinis !== '-') {
            parts.push(klinis);
        }

        if (Array.isArray(reg.diagnosa_pasien) && reg.diagnosa_pasien.length) {
            const icd = reg.diagnosa_pasien
                .map((d) => [d.kd_penyakit, d.penyakit?.nm_penyakit].filter(Boolean).join(' - '))
                .filter(Boolean);
            if (icd.length) {
                parts.push(icd.join('; '));
            }
        } else if (Array.isArray(reg.kamar_inap) && reg.kamar_inap.length) {
            const aktif = reg.kamar_inap.find((k) => k.stts_pulang !== 'Pindah Kamar') || reg.kamar_inap[0];
            const awal = String(aktif?.diagnosa_awal || '').trim();
            if (awal && awal !== '-' && awal.toLowerCase() !== klinis.toLowerCase()) {
                parts.push(awal);
            }
        } else {
            const domDiag = String($('#formInfoPasien input[name="diagnosa_awal"]').val() || $('#formInfoPasienPenunjang input[name="diagnosa_awal"]').val() || '').trim();
            if (domDiag && domDiag !== '-' && domDiag.toLowerCase() !== klinis.toLowerCase()) {
                parts.push(domDiag);
            }
        }

        return parts.length ? parts.join(' | ') : '-';
    }

    function getStatusInfo(keterangan) {
        const raw = String(keterangan || '').trim();
        const code = raw.toUpperCase();
        if (!raw || raw === '-') {
            return { bg: '#ffffff', color: '#0f172a', label: 'Normal', bold: false };
        }
        if (code === 'K' || code.includes('KRITIS') || code.includes('CRITICAL') || code === 'HH' || code === 'LL') {
            return { bg: '#fee2e2', color: '#b91c1c', label: `${raw} (Kritis)`, bold: true };
        }
        if (code === 'H' || code.includes('HIGH') || code.includes('TINGGI')) {
            return { bg: '#ffedd5', color: '#c2410c', label: `${raw} (Tinggi)`, bold: true };
        }
        if (code === 'L' || code.includes('LOW') || code.includes('RENDAH')) {
            return { bg: '#dbeafe', color: '#1d4ed8', label: `${raw} (Rendah)`, bold: true };
        }
        return { bg: '#fef9c3', color: '#854d0e', label: raw, bold: true };
    }

    function wrapLines(ctx, text, maxWidth) {
        const str = String(text === null || text === undefined ? '-' : text).trim() || '-';
        const paragraphs = str.split(/\r?\n/);
        const lines = [];

        paragraphs.forEach((para) => {
            const words = para.split(/\s+/);
            let current = '';
            words.forEach((word) => {
                const candidate = current ? `${current} ${word}` : word;
                if (ctx.measureText(candidate).width <= maxWidth) {
                    current = candidate;
                } else {
                    if (current) lines.push(current);
                    // Jika satu kata lebih panjang dari maxWidth, potong aman
                    if (ctx.measureText(word).width > maxWidth) {
                        let chunk = '';
                        for (let i = 0; i < word.length; i++) {
                            if (ctx.measureText(chunk + word[i]).width > maxWidth && chunk) {
                                lines.push(chunk);
                                chunk = word[i];
                            } else {
                                chunk += word[i];
                            }
                        }
                        current = chunk;
                    } else {
                        current = word;
                    }
                }
            });
            if (current) lines.push(current);
        });

        return lines.length ? lines : ['-'];
    }

    function sanitizeFilePart(str) {
        return String(str || '')
            .trim()
            .replace(/[^a-zA-Z0-9_-]+/g, '_')
            .replace(/^_+|_+$/g, '')
            .substring(0, 36);
    }

    function renderLabCanvasJpg(item) {
        const pasien = item.pasien || {};
        const reg = item.reg_periksa || {};

        const nmPasien = pasien.nm_pasien || $('#formInfoPasien input[name="pasien"]').val() || '-';
        const noRm = pasien.no_rkm_medis || reg.no_rkm_medis || $('#formInfoPasien input[name="no_rkm_medis"]').val() || '-';
        const noRawat = item.no_rawat || '-';
        const jk = pasien.jk === 'L' ? 'L' : (pasien.jk === 'P' ? 'P' : (pasien.jk || '-'));
        const tglLahir = fmtTgl(pasien.tgl_lahir);
        const umur = resolveUmur(pasien, reg);
        const tglUmur = umur ? `${tglLahir} (${umur})` : tglLahir;
        const dokterPerujuk = item.dokter?.nm_dokter || $('#formInfoPasien input[name="dokter_dpjp"]').val() || '-';
        const tglOrder = `${fmtTgl(item.tgl_permintaan)} ${item.jam_permintaan || ''}`.trim();
        const diagnosis = resolveDiagnosisText(item);
        const dokterPj = item.hasil?.[0]?.dokter?.nm_dokter || '-';
        const saran = item.saran_kesan?.saran || item.detail_saran?.saran || '-';
        const kesan = item.saran_kesan?.kesan || item.detail_saran?.kesan || '-';

        // Konfigurasi layout ringkas & mudah dibaca
        const W = 820;
        const PAD = 20;
        const CONTENT_W = W - PAD * 2;
        const SCALE = 1.5; // Tajam di layar & HP, tetap ringan dan instan
        const FONT_FAMILY = 'Arial, "Segoe UI", sans-serif';
        const LINE_H = 17;

        const colW = [
            Math.round(CONTENT_W * 0.38), // Pemeriksaan
            Math.round(CONTENT_W * 0.21), // Hasil
            Math.round(CONTENT_W * 0.25), // Nilai Rujukan
            CONTENT_W - Math.round(CONTENT_W * 0.38) - Math.round(CONTENT_W * 0.21) - Math.round(CONTENT_W * 0.25) // Ket
        ];
        const colX = [
            PAD,
            PAD + colW[0],
            PAD + colW[0] + colW[1],
            PAD + colW[0] + colW[1] + colW[2]
        ];

        // Canvas ukur dulu untuk menghitung tinggi total yang presisi
        const measureCanvas = document.createElement('canvas');
        const mCtx = measureCanvas.getContext('2d');

        // Hitung baris identitas & diagnosis
        mCtx.font = `600 12.5px ${FONT_FAMILY}`;
        const diagLines = wrapLines(mCtx, diagnosis, CONTENT_W - 110);
        const saranLines = wrapLines(mCtx, `Saran : ${saran}`, CONTENT_W - 16);
        const kesanLines = wrapLines(mCtx, `Kesan : ${kesan}`, CONTENT_W - 16);

        // Siapkan baris tabel hasil
        const tableRows = [];
        const hasilList = Array.isArray(item.hasil) ? item.hasil : [];
        if (!hasilList.length) {
            tableRows.push({ type: 'empty', height: 32, text: 'Belum ada hasil pemeriksaan laboratorium.' });
        } else {
            hasilList.forEach((group) => {
                tableRows.push({
                    type: 'group',
                    height: 26,
                    title: group?.jns_perawatan_lab?.nm_perawatan || '-'
                });

                (group.detail || []).forEach((d) => {
                    const st = getStatusInfo(d.keterangan);
                    const satuan = d.template?.satuan ? ` ${d.template.satuan}` : '';
                    const c0Text = d.template?.Pemeriksaan || '-';
                    const c1Text = `${d.nilai || '-'}${satuan}`;
                    const c2Text = `${d.nilai_rujukan || '-'}${satuan}`;
                    const c3Text = st.label;

                    mCtx.font = `400 12px ${FONT_FAMILY}`;
                    const l0 = wrapLines(mCtx, c0Text, colW[0] - 14);
                    const l2 = wrapLines(mCtx, c2Text, colW[2] - 14);
                    mCtx.font = `700 12px ${FONT_FAMILY}`;
                    const l1 = wrapLines(mCtx, c1Text, colW[1] - 14);
                    const l3 = wrapLines(mCtx, c3Text, colW[3] - 12);

                    const maxLines = Math.max(l0.length, l1.length, l2.length, l3.length);
                    tableRows.push({
                        type: 'data',
                        height: Math.max(25, maxLines * LINE_H + 8),
                        lines: [l0, l1, l2, l3],
                        style: st
                    });
                });
            });
        }

        // Hitung total tinggi kanvas
        const headerH = 44;
        const infoBoxH = 66 + (diagLines.length * LINE_H) + 12;
        const tableHeaderH = 28;
        const tableBodyH = tableRows.reduce((sum, r) => sum + r.height, 0);
        const footerBoxH = 28 + (saranLines.length + kesanLines.length) * LINE_H + 16;
        const totalH = PAD + headerH + 10 + infoBoxH + 12 + tableHeaderH + tableBodyH + 10 + footerBoxH + PAD;

        // Buat kanvas utama
        const canvas = document.createElement('canvas');
        canvas.width = Math.ceil(W * SCALE);
        canvas.height = Math.ceil(totalH * SCALE);

        const ctx = canvas.getContext('2d');
        ctx.scale(SCALE, SCALE);

        // Background putih solid
        ctx.fillStyle = '#ffffff';
        ctx.fillRect(0, 0, W, totalH);

        let y = PAD;

        // === 1. HEADER RINGKAS ===
        ctx.fillStyle = '#1e3a8a';
        ctx.font = `700 16px ${FONT_FAMILY}`;
        ctx.fillText('HASIL PEMERIKSAAN LABORATORIUM', PAD, y + 18);

        ctx.fillStyle = '#475569';
        ctx.font = `400 11.5px ${FONT_FAMILY}`;
        ctx.fillText(`No. Order: ${item.noorder || '-'}   |   Tgl: ${tglOrder}`, PAD, y + 36);

        ctx.fillStyle = '#1e3a8a';
        ctx.fillRect(PAD, y + headerH - 2, CONTENT_W, 2);
        y += headerH + 10;

        // === 2. IDENTITAS PASIEN & DIAGNOSIS ===
        ctx.fillStyle = '#f8fafc';
        ctx.fillRect(PAD, y, CONTENT_W, infoBoxH);
        ctx.strokeStyle = '#cbd5e1';
        ctx.lineWidth = 1;
        ctx.strokeRect(PAD, y, CONTENT_W, infoBoxH);

        const leftX = PAD + 10;
        const rightX = PAD + Math.round(CONTENT_W * 0.52);
        let iy = y + 18;

        const leftValMaxW = rightX - (leftX + 88) - 12;
        const rightValMaxW = (PAD + CONTENT_W - 10) - (rightX + 88);

        const drawKv = (x, yy, label, val, boldVal, maxValW) => {
            ctx.fillStyle = '#475569';
            ctx.font = `400 12px ${FONT_FAMILY}`;
            ctx.fillText(label, x, yy);
            ctx.fillStyle = '#0f172a';
            ctx.font = `${boldVal ? '700' : '600'} 12px ${FONT_FAMILY}`;
            ctx.fillText(`: ${val}`, x + 88, yy, maxValW);
        };

        drawKv(leftX, iy, 'Pasien', `${nmPasien} (${jk})`, true, leftValMaxW);
        drawKv(rightX, iy, 'No. Rawat', noRawat, false, rightValMaxW);
        iy += 18;

        drawKv(leftX, iy, 'No. RM', noRm, true, leftValMaxW);
        drawKv(rightX, iy, 'Dokter', dokterPerujuk, false, rightValMaxW);
        iy += 18;

        drawKv(leftX, iy, 'Tgl. Lahir', tglUmur, false, leftValMaxW);
        iy += 8;

        // Garis pemisah tipis sebelum Diagnosis
        ctx.strokeStyle = '#e2e8f0';
        ctx.beginPath();
        ctx.moveTo(PAD + 8, iy);
        ctx.lineTo(PAD + CONTENT_W - 8, iy);
        ctx.stroke();
        iy += 16;

        ctx.fillStyle = '#1e40af';
        ctx.font = `700 12px ${FONT_FAMILY}`;
        ctx.fillText('Diagnosis', leftX, iy);

        ctx.fillStyle = '#0f172a';
        ctx.font = `600 12.5px ${FONT_FAMILY}`;
        diagLines.forEach((line, idx) => {
            const prefix = idx === 0 ? ': ' : '  ';
            ctx.fillText(prefix + line, leftX + 88, iy + idx * LINE_H);
        });

        y += infoBoxH + 12;

        // === 3. TABEL HASIL LABORATORIUM ===
        // Header tabel
        ctx.fillStyle = '#1e3a8a';
        ctx.fillRect(PAD, y, CONTENT_W, tableHeaderH);
        ctx.fillStyle = '#ffffff';
        ctx.font = `700 12px ${FONT_FAMILY}`;
        const headers = ['Pemeriksaan', 'Hasil', 'Nilai Rujukan', 'Keterangan'];
        headers.forEach((h, i) => {
            ctx.fillText(h, colX[i] + 7, y + 18);
        });
        y += tableHeaderH;

        // Baris tabel
        tableRows.forEach((row) => {
            if (row.type === 'empty') {
                ctx.fillStyle = '#ffffff';
                ctx.fillRect(PAD, y, CONTENT_W, row.height);
                ctx.strokeStyle = '#cbd5e1';
                ctx.strokeRect(PAD, y, CONTENT_W, row.height);
                ctx.fillStyle = '#64748b';
                ctx.font = `400 12px ${FONT_FAMILY}`;
                ctx.fillText(row.text, PAD + 10, y + 20);
            } else if (row.type === 'group') {
                ctx.fillStyle = '#e2e8f0';
                ctx.fillRect(PAD, y, CONTENT_W, row.height);
                ctx.strokeStyle = '#cbd5e1';
                ctx.strokeRect(PAD, y, CONTENT_W, row.height);
                ctx.fillStyle = '#0f172a';
                ctx.font = `700 12px ${FONT_FAMILY}`;
                ctx.fillText(row.title, PAD + 7, y + 17);
            } else {
                ctx.fillStyle = row.style.bg;
                ctx.fillRect(PAD, y, CONTENT_W, row.height);
                ctx.strokeStyle = '#cbd5e1';
                ctx.strokeRect(PAD, y, CONTENT_W, row.height);

                // Garis kolom vertikal
                for (let c = 1; c < 4; c++) {
                    ctx.beginPath();
                    ctx.moveTo(colX[c], y);
                    ctx.lineTo(colX[c], y + row.height);
                    ctx.stroke();
                }

                // Tulis teks tiap kolom
                row.lines.forEach((lines, cIdx) => {
                    if (cIdx === 0) {
                        ctx.fillStyle = '#0f172a';
                        ctx.font = `400 12px ${FONT_FAMILY}`;
                    } else if (cIdx === 1) {
                        ctx.fillStyle = row.style.color;
                        ctx.font = `700 12px ${FONT_FAMILY}`;
                    } else if (cIdx === 2) {
                        ctx.fillStyle = '#334155';
                        ctx.font = `400 12px ${FONT_FAMILY}`;
                    } else {
                        ctx.fillStyle = row.style.color;
                        ctx.font = `${row.style.bold ? '700' : '400'} 11.5px ${FONT_FAMILY}`;
                    }

                    lines.forEach((txt, lIdx) => {
                        ctx.fillText(txt, colX[cIdx] + 7, y + 16 + lIdx * LINE_H);
                    });
                });
            }
            y += row.height;
        });

        y += 10;

        // === 4. FOOTER: DOKTER PJ, SARAN, KESAN ===
        ctx.fillStyle = '#f8fafc';
        ctx.fillRect(PAD, y, CONTENT_W, footerBoxH);
        ctx.strokeStyle = '#cbd5e1';
        ctx.strokeRect(PAD, y, CONTENT_W, footerBoxH);

        let fy = y + 18;
        ctx.fillStyle = '#0f172a';
        ctx.font = `700 12px ${FONT_FAMILY}`;
        ctx.fillText(`Dokter PJ. Lab : ${dokterPj}`, PAD + 10, fy);
        fy += 20;

        ctx.font = `400 12px ${FONT_FAMILY}`;
        ctx.fillStyle = '#1e293b';
        saranLines.forEach((line) => {
            ctx.fillText(line, PAD + 10, fy);
            fy += LINE_H;
        });

        fy += 4;
        kesanLines.forEach((line) => {
            ctx.fillText(line, PAD + 10, fy);
            fy += LINE_H;
        });

        // Export JPG instan
        const jpgDataUrl = canvas.toDataURL('image/jpeg', 0.88);
        const filename = `Hasil_Lab_${sanitizeFilePart(noRm)}_${sanitizeFilePart(nmPasien)}_${sanitizeFilePart(item.noorder || 'Lab')}.jpg`;

        const link = document.createElement('a');
        link.href = jpgDataUrl;
        link.download = filename;
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);

        if (typeof window.Swal !== 'undefined') {
            Swal.fire({
                icon: 'success',
                title: 'Export JPG Berhasil',
                text: filename,
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 2000
            });
        }
    }

    window.registerLabExportData = function (items) {
        if (!items) return;
        const list = Array.isArray(items) ? items : [items];
        list.forEach((item) => {
            if (item && item.noorder) {
                window._ermLabOrderCache[item.noorder] = item;
            }
        });
    };

    window.exportHasilLabToJpg = function (noorder) {
        if (!noorder) return;
        const cached = window._ermLabOrderCache[noorder];
        if (cached) {
            try {
                renderLabCanvasJpg(cached);
            } catch (err) {
                if (typeof window.Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal Export JPG',
                        text: err?.message || 'Terjadi kesalahan saat membuat JPG.'
                    });
                }
            }
            return;
        }

        $.get('/erm/lab/permintaan', { noorder: noorder })
            .done((response) => {
                const item = Array.isArray(response) ? response[0] : response;
                if (!item || !item.noorder) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Data Tidak Ditemukan',
                        text: `Data hasil lab untuk No. Order ${noorder} tidak ditemukan.`
                    });
                    return;
                }
                window.registerLabExportData(item);
                renderLabCanvasJpg(item);
            })
            .fail(() => {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal Memuat Data',
                    text: 'Tidak dapat mengambil data hasil laboratorium.'
                });
            });
    };
})(window, window.jQuery);
