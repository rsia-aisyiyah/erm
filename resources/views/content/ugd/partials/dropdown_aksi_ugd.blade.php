{{--
==========================================================================
KOMPONEN DROPDOWN AKSI UGD / IGD (BERTINGKAT PER KATEGORI + MENU LANGSUNG)
==========================================================================
Cara mudah menambah item menu baru:
1) Langsung tambah 1 object di `window.UgdDropdownMenu.getConfig(ctx)` pada bagian:
   - `quick`  : tombol cepat paling atas
   - `stages` : submenu bertingkat (key: 'asesmen' | 'asuhan' | 'obat' | 'transfer', atau tambah kategori baru)
   - `direct` : menu langsung 1 klik (Riwayat Pemeriksaan, ICare, dll.)
2) Atau daftar secara dinamis dari file Blade/JS lain tanpa edit file ini:
   UgdDropdownMenu.registerItem('asuhan', (ctx) => ({
       label: 'Nama Menu Baru',
       icon: 'bi bi-star text-warning',
       onclick: `fungsiModalBaru('${ctx.noRawat}')`,
       show: true,            // opsional (default: true)
       checked: ctx.row.xxx,  // opsional (tampilkan centang hijau bila data sudah ada)
   }));
==========================================================================
--}}
@push('style')
    <style>
        /* ======================================================
           MULTI-LEVEL STAGE DROPDOWN MENU UGD (#tb_ugd)
           ====================================================== */
        .ugd-stage-menu {
            min-width: 245px !important;
            padding: 6px !important;
            border-radius: 10px !important;
            border: 1px solid rgba(15, 23, 42, 0.1) !important;
            box-shadow: 0 12px 32px rgba(15, 23, 42, 0.16) !important;
            overflow: visible !important;
            max-height: none !important;
            font-size: 11.5px;
            z-index: 1050;
        }

        .ugd-stage-quick {
            border-radius: 7px;
            background: #eff6ff;
            color: #1d4ed8 !important;
            font-weight: 700;
            padding: 6px 10px !important;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }

        .ugd-stage-quick:hover {
            background: #dbeafe !important;
            color: #1e40af !important;
        }

        .ugd-stage-direct {
            display: flex !important;
            align-items: center;
            gap: 8px;
            padding: 6px 10px !important;
            border-radius: 7px;
            font-weight: 600;
            color: #1e293b;
            transition: background 0.15s ease, color 0.15s ease;
        }

        .ugd-stage-direct:hover {
            background: #eff6ff !important;
            color: #1d4ed8 !important;
        }

        .ugd-stage-direct-hdr {
            font-size: 9.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            color: #94a3b8;
            padding: 2px 10px 3px 10px;
            user-select: none;
        }

        .ugd-stage-item {
            position: relative;
        }

        .ugd-stage-toggle {
            display: flex !important;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            padding: 7px 10px !important;
            border-radius: 7px;
            font-weight: 600;
            color: #1e293b;
            cursor: pointer;
            transition: background 0.15s ease, color 0.15s ease;
        }

        .ugd-stage-toggle .stage-left {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            min-width: 0;
        }

        .ugd-stage-icon {
            width: 22px;
            height: 22px;
            border-radius: 6px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            flex-shrink: 0;
        }

        .ugd-stage-icon.is-asesmen {
            background: #fef2f2;
            color: #dc2626;
        }

        .ugd-stage-icon.is-asuhan {
            background: #eff6ff;
            color: #2563eb;
        }

        .ugd-stage-icon.is-obat {
            background: #f0fdf4;
            color: #16a34a;
        }

        .ugd-stage-icon.is-transfer {
            background: #fffbeb;
            color: #d97706;
        }

        .ugd-stage-arrow {
            font-size: 10px;
            color: #94a3b8;
            transition: transform 0.15s ease, color 0.15s ease;
        }

        .ugd-stage-item:hover>.ugd-stage-toggle,
        .ugd-stage-item.is-sub-open>.ugd-stage-toggle {
            background: #f1f5f9;
            color: #0f172a;
        }

        .ugd-stage-item.is-sub-open>.ugd-stage-toggle .ugd-stage-arrow {
            color: #2563eb;
            transform: translateX(2px);
        }

        .ugd-submenu {
            display: none;
            position: absolute !important;
            top: -4px;
            left: calc(100% - 2px);
            right: auto;
            bottom: auto;
            inset: auto;
            transform: none !important;
            min-width: 265px;
            max-height: 75vh;
            overflow-y: auto;
            padding: 6px;
            margin: 0 !important;
            border-radius: 10px;
            border: 1px solid rgba(15, 23, 42, 0.1);
            background: #ffffff;
            box-shadow: 0 14px 36px rgba(15, 23, 42, 0.18);
            font-size: 11.5px;
            z-index: 1052;
        }

        .ugd-stage-item.is-sub-open>.ugd-submenu {
            display: block;
        }

        .ugd-submenu-hdr {
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 4px 9px 6px 9px;
            margin-bottom: 4px;
            border-bottom: 1px dashed #e2e8f0;
            color: #64748b;
        }

        .ugd-submenu .dropdown-item {
            border-radius: 6px;
            padding: 5px 9px !important;
            display: flex;
            align-items: center;
            gap: 6px;
            white-space: nowrap;
        }

        .ugd-submenu .dropdown-item:hover {
            background: #eff6ff;
            color: #1d4ed8;
        }

        @media (max-width: 991.98px) {
            .ugd-stage-menu {
                max-height: 72vh !important;
                overflow-y: auto !important;
            }

            .ugd-submenu {
                position: static !important;
                box-shadow: none;
                border: 0;
                border-left: 2px solid #cbd5e1;
                border-radius: 0;
                margin: 2px 0 4px 14px;
                padding: 2px 0 2px 6px;
                min-width: 0;
                max-height: none;
            }

            .ugd-stage-item.is-sub-open>.ugd-stage-toggle .ugd-stage-arrow {
                transform: rotate(90deg);
            }
        }
    </style>
@endpush

@push('script')
    <script>
        (function (window, $) {
            'use strict';

            // Registry tambahan dinamis (opsional jika ingin menyuntikkan item dari file Blade lain)
            const extraItems = {
                quick: [],
                direct: [],
                stages: {},
            };

            function escapeSingleQuote(str) {
                return String(str || '').replace(/\\/g, '\\\\').replace(/'/g, "\\'");
            }

            function renderCheckIcon(val, useAltIcon) {
                if (!val) return '';
                if (useAltIcon) {
                    return '<i class="bi bi-check-circle text-success ms-1"></i>';
                }
                return typeof cekList === 'function' ? cekList(val) : '<i class="bi bi-check-circle text-success ms-1"></i>';
            }

            function resolveUnitIntensifByAge(tglLahir, umurDaftar, sttsUmur) {
                if (tglLahir && !String(tglLahir).startsWith('0000')) {
                    const parts = String(tglLahir).slice(0, 10).split('-').map(Number);
                    if (parts.length === 3 && parts[0] > 1900 && parts[1] >= 1 && parts[2] >= 1) {
                        const dob = new Date(parts[0], parts[1] - 1, parts[2]);
                        const now = new Date();
                        const today = new Date(now.getFullYear(), now.getMonth(), now.getDate());
                        if (!isNaN(dob.getTime())) {
                            const diffDays = Math.max(0, Math.floor((today - dob) / 86400000));
                            if (diffDays <= 28) return 'NICU';

                            let years = today.getFullYear() - dob.getFullYear();
                            const mDiff = today.getMonth() - dob.getMonth();
                            if (mDiff < 0 || (mDiff === 0 && today.getDate() < dob.getDate())) {
                                years--;
                            }
                            return years < 17 ? 'PICU' : 'ICU';
                        }
                    }
                }

                const umur = parseInt(umurDaftar, 10);
                const stts = String(sttsUmur || '').trim();
                if (!isNaN(umur) && stts) {
                    if (stts === 'Hr') return umur <= 28 ? 'NICU' : 'PICU';
                    if (stts === 'Bl') return 'PICU';
                    if (stts === 'Th') return umur < 17 ? 'PICU' : 'ICU';
                }
                return null;
            }

            function renderMenuItem(item, isDirect) {
                if (!item || item.show === false) return '';
                if (item.rawHtml) return item.rawHtml;

                const isDisabled = !!item.disabled;
                const linkClass = isDirect
                    ? `dropdown-item ugd-stage-direct ${item.className || ''} ${isDisabled ? 'disabled text-muted opacity-50' : ''}`.trim()
                    : `dropdown-item py-1 ${item.className || ''} ${isDisabled ? 'disabled text-muted opacity-50' : ''}`.trim();
                const iconHtml = item.icon ? `<i class="${item.icon}${isDirect ? '' : ' me-1'}"></i>` : '';
                const checkHtml = item.checked !== undefined ? ` ${renderCheckIcon(item.checked, item.altCheckIcon)}` : '';
                const badgeHtml = item.badgeText
                    ? `<span class="badge ${item.badgeClass || 'bg-light text-secondary border'} ms-auto" style="font-size:9px;">${item.badgeText}</span>`
                    : '';
                const attrs = item.extraAttrs ? ` ${item.extraAttrs}` : '';
                const labelHtml = isDirect ? `<span>${item.label}${checkHtml}</span>` : `${item.label}${checkHtml}`;

                if (isDisabled) {
                    const tip = item.disabledTitle ? ` title="${String(item.disabledTitle).replace(/"/g, '&quot;')}"` : '';
                    return `<li${tip} style="cursor:not-allowed;"><a class="${linkClass}" href="javascript:void(0)" aria-disabled="true" tabindex="-1" style="pointer-events:none;"${attrs}>${iconHtml}${labelHtml}${badgeHtml}</a></li>`;
                }

                return `<li><a class="${linkClass}" href="javascript:void(0)" onclick="${item.onclick}"${attrs}>${iconHtml}${labelHtml}${badgeHtml}</a></li>`;
            }

            /**
             * KONFIGURASI TERPUSAT MENU DROPDOWN UGD / IGD
             * ------------------------------------------------------------
             * Dikelompokkan berdasarkan kategori pemeriksaan & input
             * agar konsisten dengan komponen Dropdown Aksi Rawat Inap.
             */
            function getConfig(ctx) {
                const { row, pasien, dokter, noRawat, noRm, isDewasa, isPerempuan, isBpjs, safeNmPasien, unitIntensif } = ctx;
                const isIcuEligible = !unitIntensif || unitIntensif === 'ICU';
                const isPicuEligible = !unitIntensif || unitIntensif === 'PICU';
                const isNicuEligible = !unitIntensif || unitIntensif === 'NICU';

                return {
                    // 1) TOMBOL CEPAT PALING ATAS
                    quick: [
                        {
                            label: 'CPPT (SOAP UGD)',
                            icon: 'bi bi-journal-medical me-1',
                            badge: 'Cepat',
                            onclick: `modalSoapUgd('${noRawat}')`,
                        },
                    ],

                    // 2) STAGE BERTINGKAT BERDASARKAN KATEGORI PEMERIKSAAN / INPUT
                    stages: [
                        {
                            key: 'asesmen',
                            title: 'Asesmen & Skrining',
                            icon: 'bi-clipboard2-pulse',
                            iconClass: 'is-asesmen',
                            items: [
                                {
                                    label: 'Asesmen Medis UGD',
                                    icon: 'bi bi-hospital text-danger',
                                    onclick: `modalAsmedUgd('${noRawat}')`,
                                    checked: row.asmed_igd,
                                },
                                {
                                    label: 'Asesmen Keperawatan UGD',
                                    icon: 'bi bi-clipboard-pulse text-info',
                                    onclick: `modalAskepUgd('${noRawat}')`,
                                    checked: row.askep_igd,
                                },
                                {
                                    label: 'Asesmen Keperawatan Kebidanan',
                                    icon: 'bi bi-gender-female text-danger',
                                    onclick: `modalAskepKebidananUgd('${noRawat}')`,
                                    show: isPerempuan,
                                    checked: row.askep_kebidanan,
                                },
                                {
                                    rawHtml: (pasien.tgl_lahir && typeof renderListsAsesmenNyeri === 'function')
                                        ? renderListsAsesmenNyeri(pasien.tgl_lahir, row.tgl_registrasi, noRawat)
                                        : '',
                                },
                                {
                                    label: 'Asesmen Resiko Jatuh Dewasa',
                                    icon: 'bi bi-person-exclamation text-danger',
                                    onclick: `showModalAsesmenResikoJatuhDewasa('${noRawat}')`,
                                    show: isDewasa,
                                },
                                {
                                    label: 'Asesmen Resiko Jatuh Anak',
                                    icon: 'bi bi-person-exclamation text-danger',
                                    onclick: `showModalAsesmenResikoJatuhAnak('${noRawat}')`,
                                    show: !isDewasa,
                                },
                                {
                                    label: 'Asesmen Awal Geriatri',
                                    icon: 'bi bi-person-heart text-success',
                                    onclick: `showModalAsesmenGeriatri('${noRawat}')`,
                                    checked: row.asesmen_geriatri,
                                },
                                {
                                    label: 'Asesmen Pra Anestesi & Sedasi (RM 14c)',
                                    icon: 'bi bi-clipboard2-pulse text-info',
                                    onclick: `showModalAsesmenPraAnestesi('${noRawat}')`,
                                },
                                {
                                    label: 'Skoring & Skrining TB',
                                    icon: 'bi bi-lungs text-danger',
                                    onclick: `skoringTb('${noRawat}')`,
                                    checked: row.skrining_tb,
                                },
                            ],
                        },
                        {
                            key: 'asuhan',
                            title: 'Asuhan & Penunjang',
                            icon: 'bi-journal-medical',
                            iconClass: 'is-asuhan',
                            items: [
                                {
                                    label: 'CPPT (SOAP UGD)',
                                    icon: 'bi bi-journal-medical text-primary',
                                    className: 'fw-bold text-primary',
                                    onclick: `modalSoapUgd('${noRawat}')`,
                                },
                                {
                                    label: 'Pemeriksaan Penunjang',
                                    icon: 'bi bi-file-earmark-medical text-primary',
                                    onclick: `modalPemeriksaanPenunjang('${noRawat}')`,
                                },
                                {
                                    label: 'Hasil Kritis',
                                    icon: 'bi bi-exclamation-triangle text-danger',
                                    onclick: `hasilKritis('${noRawat}')`,
                                    extraAttrs: `data-id="${noRawat}"`,
                                },
                                {
                                    label: 'Upload Berkas Penunjang',
                                    icon: 'bi bi-upload text-secondary',
                                    onclick: `detailPeriksa('${noRawat}', 'Ralan')`,
                                },
                                {
                                    label: 'Permintaan Jadwal Operasi',
                                    icon: 'bi bi-calendar2-plus text-danger',
                                    onclick: `showModalPermintaanOperasi('${noRawat}')`,
                                    checked: Array.isArray(row.booking_operasi) && row.booking_operasi.length > 0,
                                },
                            ],
                        },
                        {
                            key: 'obat',
                            title: 'Terapi & Obat',
                            icon: 'bi-capsule-pill',
                            iconClass: 'is-obat',
                            items: [
                                {
                                    label: 'Permintaan Obat Pasien (UGD)',
                                    icon: 'bi bi-cart-plus text-success',
                                    onclick: `modalPermintaanObatRanap('${noRawat}')`,
                                },
                                {
                                    label: 'Jadwal & Pemberian Obat (E-MAR)',
                                    icon: 'bi bi-capsule-pill text-primary',
                                    onclick: `modalPemberianObatRanap('${noRawat}')`,
                                },
                            ],
                        },
                        {
                            key: 'transfer',
                            title: 'Transfer & Triase',
                            icon: 'bi-arrow-left-right',
                            iconClass: 'is-transfer',
                            items: [
                                {
                                    label: 'Transfer Pasien Antar Ruang',
                                    icon: 'bi bi-arrow-left-right text-primary',
                                    onclick: `showModalTransferPasien('${noRawat}')`,
                                },
                                {
                                    label: 'Kriteria Masuk ICU (RM 4P1)',
                                    icon: 'bi bi-hospital-fill text-danger',
                                    onclick: `showModalKriteriaMasukIcu('${noRawat}')`,
                                    disabled: !isIcuEligible,
                                    disabledTitle: `Khusus pasien usia ≥ 17 tahun (pasien ini kategori ${unitIntensif})`,
                                    badgeText: unitIntensif ? (isIcuEligible ? 'Sesuai Usia' : '≥17 Th') : '',
                                    badgeClass: isIcuEligible ? 'bg-danger-subtle text-danger border border-danger-subtle' : 'bg-light text-secondary border',
                                },
                                {
                                    label: 'Kriteria Masuk PICU (RM 4P2)',
                                    icon: 'bi bi-heart-pulse-fill text-info',
                                    onclick: `showModalKriteriaMasukPicu('${noRawat}')`,
                                    disabled: !isPicuEligible,
                                    disabledTitle: `Khusus pasien usia 29 hari – <17 tahun (pasien ini kategori ${unitIntensif})`,
                                    badgeText: unitIntensif ? (isPicuEligible ? 'Sesuai Usia' : '29 Hr–<17 Th') : '',
                                    badgeClass: isPicuEligible ? 'bg-info-subtle text-info border border-info-subtle' : 'bg-light text-secondary border',
                                },
                                {
                                    label: 'Kriteria Masuk NICU (RM 4P3)',
                                    icon: 'bi bi-bandaid-fill text-warning',
                                    onclick: `showModalKriteriaMasukNicu('${noRawat}')`,
                                    disabled: !isNicuEligible,
                                    disabledTitle: `Khusus pasien usia 0 – 28 hari (pasien ini kategori ${unitIntensif})`,
                                    badgeText: unitIntensif ? (isNicuEligible ? 'Sesuai Usia' : '0–28 Hr') : '',
                                    badgeClass: isNicuEligible ? 'bg-warning-subtle text-warning-emphasis border border-warning-subtle' : 'bg-light text-secondary border',
                                },
                                {
                                    label: 'Lepas Tautan Triase Pre-Reg',
                                    icon: 'bi bi-link-45deg text-danger',
                                    className: 'text-danger',
                                    onclick: `unlinkTriasePreReg('${noRawat}', '${safeNmPasien}')`,
                                    show: !!row.triase_pre_reg,
                                },
                            ],
                        },
                    ],

                    // 3) MENU LANGSUNG TERPISAH (1 KLIK)
                    directHeader: 'Riwayat &amp; Integrasi',
                    direct: [
                        {
                            label: 'Riwayat Pemeriksaan',
                            icon: 'bi bi-clock-history text-secondary',
                            onclick: `listRiwayatPasien('${noRm}')`,
                            extraAttrs: `data-id="${noRm}"`,
                        },
                        {
                            label: 'Riwayat Perawatan ICare',
                            icon: 'bi bi-card-checklist text-primary',
                            onclick: `riwayatIcare('${pasien.no_peserta || ''}', '${dokter.mapping_dokter?.kd_dokter_bpjs || ''}')`,
                            show: isBpjs,
                        },
                    ],
                };
            }

            function buildMenuHtml(row) {
                const pasien = row.pasien || {};
                const dokter = row.dokter || {};
                const ctx = {
                    row,
                    pasien,
                    dokter,
                    noRawat: row.no_rawat,
                    noRm: row.no_rkm_medis,
                    isDewasa: (row.umurdaftar > 13 && row.sttsumur === 'Th'),
                    isPerempuan: ((pasien.jk || '').toUpperCase() === 'P'),
                    isBpjs: (row.kd_pj == 'A01' || row.kd_pj == 'A05'),
                    safeNmPasien: escapeSingleQuote(pasien.nm_pasien || ''),
                    unitIntensif: resolveUnitIntensifByAge(pasien.tgl_lahir, row.umurdaftar, row.sttsumur),
                };

                const cfg = getConfig(ctx);
                let html = '';

                // A. Quick Access Items
                const quickList = [...cfg.quick, ...extraItems.quick.map((fn) => fn(ctx))];
                quickList.forEach((q) => {
                    if (!q || q.show === false) return;
                    const badge = q.badge ? `<span class="badge text-bg-primary" style="font-size:9px;">${q.badge}</span>` : '';
                    const attrs = q.extraAttrs ? ` ${q.extraAttrs}` : '';
                    html += `
                        <li class="mb-1">
                            <a class="dropdown-item ugd-stage-quick" href="javascript:void(0)" onclick="${q.onclick}"${attrs}>
                                <span><i class="${q.icon || ''}"></i> ${q.label}</span>
                                ${badge}
                            </a>
                        </li>
                    `;
                });

                html += `<li><hr class="dropdown-divider my-1"></li>`;

                // B. Stage Submenus
                cfg.stages.forEach((st) => {
                    const dynamicSub = (extraItems.stages[st.key] || []).map((fn) => fn(ctx));
                    const subHtml = [...st.items, ...dynamicSub].map((it) => renderMenuItem(it, false)).join('');
                    if (!subHtml.trim()) return;

                    html += `
                        <li class="ugd-stage-item" data-stage="${st.key}">
                            <a class="dropdown-item ugd-stage-toggle" href="javascript:void(0)" role="button" aria-expanded="false">
                                <span class="stage-left">
                                    <span class="ugd-stage-icon ${st.iconClass || ''}"><i class="bi ${st.icon || 'bi-folder'}"></i></span>
                                    <span>${st.title}</span>
                                </span>
                                <i class="bi bi-chevron-right ugd-stage-arrow"></i>
                            </a>
                            <ul class="dropdown-menu ugd-submenu">
                                <li class="ugd-submenu-hdr"><i class="bi ${st.icon || 'bi-folder'} me-1"></i>${st.title}</li>
                                ${subHtml}
                            </ul>
                        </li>
                    `;
                });

                // C. Direct Standalone Items
                const directList = [...cfg.direct, ...extraItems.direct.map((fn) => fn(ctx))];
                const directHtml = directList.map((it) => renderMenuItem(it, true)).join('');
                if (directHtml.trim()) {
                    html += `
                        <li><hr class="dropdown-divider my-1"></li>
                        <li class="ugd-stage-direct-hdr">${cfg.directHeader || 'Riwayat &amp; Integrasi'}</li>
                        ${directHtml}
                    `;
                }

                return html;
            }

            function buildButtonHtml(rowIndex, noRawat, listItems) {
                return `
                    <div class="dropdown ugd-stage-dropdown">
                        <button class="btn btn-primary btn-sm dropdown-toggle shadow-sm px-2 py-1" type="button" data-bs-toggle="dropdown" data-bs-auto-close="outside" data-bs-popper-config='{"strategy":"fixed"}' aria-expanded="false" id="dropdownAksiUgd${rowIndex}" data-id="${noRawat}">
                            <i class="bi bi-list-task"></i>
                        </button>
                        <ul class="dropdown-menu ugd-stage-menu">
                            ${listItems}
                        </ul>
                    </div>
                `;
            }

            // Smart submenu positioning relatif terhadap .ugd-stage-item (bebas dari bug transform Popper.js)
            function positionSubmenu($stageItem) {
                const $sub = $stageItem.children('.ugd-submenu');
                if (!$sub.length) return;

                if (window.innerWidth < 992) {
                    $sub.removeAttr('style');
                    return;
                }

                const rect = $stageItem[0].getBoundingClientRect();
                const vw = window.innerWidth;
                const vh = window.innerHeight;

                $sub.css({
                    left: 'calc(100% - 2px)',
                    right: 'auto',
                    top: '-4px',
                    bottom: 'auto',
                    visibility: 'hidden',
                    display: 'block',
                });

                const subW = $sub.outerWidth();
                const subH = $sub.outerHeight();
                const flipLeft = (rect.right - 2 + subW) > (vw - 10);

                let relTop = -4;
                const overflowBottom = (rect.top + relTop + subH) - (vh - 10);
                if (overflowBottom > 0) {
                    relTop -= overflowBottom;
                    if (rect.top + relTop < 10) {
                        relTop = 10 - rect.top;
                    }
                }

                $sub.css({
                    left: flipLeft ? 'auto' : 'calc(100% - 2px)',
                    right: flipLeft ? 'calc(100% - 2px)' : 'auto',
                    top: `${Math.round(relTop)}px`,
                    bottom: 'auto',
                    visibility: 'visible',
                    display: '',
                });
            }

            // Public API agar mudah menambah item dari mana saja
            window.UgdDropdownMenu = {
                getConfig: getConfig,
                buildMenu: buildMenuHtml,
                buildButton: buildButtonHtml,
                registerItem: function (target, itemFactory) {
                    if (typeof itemFactory !== 'function') return;
                    if (target === 'quick') {
                        extraItems.quick.push(itemFactory);
                    } else if (target === 'direct') {
                        extraItems.direct.push(itemFactory);
                    } else {
                        if (!extraItems.stages[target]) extraItems.stages[target] = [];
                        extraItems.stages[target].push(itemFactory);
                    }
                },
            };

            // Global helpers dipakai oleh #tb_ugd
            window.buildCategorizedMenuUgd = buildMenuHtml;
            window.buildDropdownButtonUgd = buildButtonHtml;

            // Delegated Event Handlers
            $(document).on('mouseenter', '.ugd-stage-menu .ugd-stage-item', function () {
                if (window.innerWidth < 992) return;
                const $item = $(this);
                $item.siblings('.ugd-stage-item').removeClass('is-sub-open').children('.ugd-stage-toggle').attr('aria-expanded', 'false');
                $item.addClass('is-sub-open').children('.ugd-stage-toggle').attr('aria-expanded', 'true');
                positionSubmenu($item);
            });

            $(document).on('click', '.ugd-stage-menu .ugd-stage-toggle', function (e) {
                e.preventDefault();
                e.stopPropagation();
                const $item = $(this).closest('.ugd-stage-item');
                const isOpen = $item.hasClass('is-sub-open');
                $item.siblings('.ugd-stage-item').removeClass('is-sub-open').children('.ugd-stage-toggle').attr('aria-expanded', 'false');
                if (!isOpen) {
                    $item.addClass('is-sub-open').children('.ugd-stage-toggle').attr('aria-expanded', 'true');
                    positionSubmenu($item);
                } else {
                    $item.removeClass('is-sub-open').children('.ugd-stage-toggle').attr('aria-expanded', 'false');
                }
            });

            $(document).on('mouseenter', '.ugd-stage-menu .ugd-stage-direct, .ugd-stage-menu .ugd-stage-quick', function () {
                if (window.innerWidth < 992) return;
                $(this).closest('.ugd-stage-menu').find('.ugd-stage-item').removeClass('is-sub-open').children('.ugd-stage-toggle').attr('aria-expanded', 'false');
            });

            $(document).on('click', '.ugd-stage-menu .ugd-submenu .dropdown-item, .ugd-stage-menu .ugd-stage-quick, .ugd-stage-menu .ugd-stage-direct', function () {
                const $dropdown = $(this).closest('.ugd-stage-dropdown');
                const toggleBtn = $dropdown.find('> button[data-bs-toggle="dropdown"]')[0];
                if (toggleBtn) {
                    bootstrap.Dropdown.getOrCreateInstance(toggleBtn).hide();
                }
            });

            $(document).on('hide.bs.dropdown', '.ugd-stage-dropdown', function () {
                $(this).find('.ugd-stage-item').removeClass('is-sub-open');
                $(this).find('.ugd-stage-toggle').attr('aria-expanded', 'false');
                $(this).find('.ugd-submenu').removeAttr('style');
            });
        })(window, jQuery);
    </script>
@endpush
