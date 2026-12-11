{{--
==========================================================================
KOMPONEN DROPDOWN AKSI KAMAR OPERASI (GAYA BERTINGKAT SEPERTI RAWAT INAP)
==========================================================================
Mencakup CPPT (SOAP), Laporan Operasi, Anestesi, Transfusi Darah,
Checklist Unit Intensif (ICU/PICU/NICU sesuai usia), Riwayat Pasien,
Cetak PDF, dan Hapus Jadwal Operasi.
==========================================================================
--}}
@push('style')
    <style>
        .operasi-stage-menu {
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

        .operasi-stage-quick {
            border-radius: 7px;
            background: #eff6ff;
            color: #1d4ed8 !important;
            font-weight: 700;
            padding: 6px 10px !important;
            display: flex !important;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }

        .operasi-stage-quick:hover {
            background: #dbeafe !important;
            color: #1e40af !important;
        }

        .operasi-stage-direct {
            display: flex !important;
            align-items: center;
            gap: 8px;
            padding: 6px 10px !important;
            border-radius: 7px;
            font-weight: 600;
            color: #1e293b;
            transition: background 0.15s ease, color 0.15s ease;
        }

        .operasi-stage-direct:hover {
            background: #eff6ff !important;
            color: #1d4ed8 !important;
        }

        .operasi-stage-direct.text-danger:hover {
            background: #fef2f2 !important;
            color: #dc2626 !important;
        }

        .operasi-stage-direct-hdr {
            font-size: 9.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            color: #94a3b8;
            padding: 2px 10px 3px 10px;
            user-select: none;
        }

        .operasi-stage-item {
            position: relative;
        }

        .operasi-stage-toggle {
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

        .operasi-stage-toggle .stage-left {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            min-width: 0;
        }

        .operasi-stage-icon {
            width: 22px;
            height: 22px;
            border-radius: 6px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            flex-shrink: 0;
        }

        .operasi-stage-icon.is-operasi {
            background: #fef2f2;
            color: #dc2626;
        }

        .operasi-stage-icon.is-intensif {
            background: #eff6ff;
            color: #2563eb;
        }

        .operasi-stage-arrow {
            font-size: 10px;
            color: #94a3b8;
            transition: transform 0.15s ease, color 0.15s ease;
        }

        .operasi-stage-item:hover>.operasi-stage-toggle,
        .operasi-stage-item.is-sub-open>.operasi-stage-toggle {
            background: #f1f5f9;
            color: #0f172a;
        }

        .operasi-stage-item.is-sub-open>.operasi-stage-toggle .operasi-stage-arrow {
            color: #2563eb;
            transform: translateX(2px);
        }

        .operasi-submenu {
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

        .operasi-stage-item.is-sub-open>.operasi-submenu {
            display: block;
        }

        .operasi-submenu-hdr {
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 4px 9px 6px 9px;
            margin-bottom: 4px;
            border-bottom: 1px dashed #e2e8f0;
            color: #64748b;
        }

        .operasi-submenu .dropdown-item {
            border-radius: 6px;
            padding: 5px 9px !important;
            display: flex;
            align-items: center;
            gap: 6px;
            white-space: nowrap;
        }

        .operasi-submenu .dropdown-item:hover {
            background: #eff6ff;
            color: #1d4ed8;
        }

        @media (max-width: 991.98px) {
            .operasi-stage-menu {
                max-height: 72vh !important;
                overflow-y: auto !important;
            }

            .operasi-submenu {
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

            .operasi-stage-item.is-sub-open>.operasi-stage-toggle .operasi-stage-arrow {
                transform: rotate(90deg);
            }
        }
    </style>
@endpush

@push('script')
    <script>
        (function(window, $) {
            'use strict';

            const printLaporanBaseUrl = "{{ url('/operasi/laporan/cetak') }}";

            function renderOpMenuItem(item, isDirect) {
                if (!item || item.show === false) return '';

                const isDisabled = !!item.disabled;
                const linkClass = isDirect ?
                    `dropdown-item operasi-stage-direct ${item.className || ''} ${isDisabled ? 'disabled text-muted opacity-50' : ''}`
                    .trim() :
                    `dropdown-item py-1 ${item.className || ''} ${isDisabled ? 'disabled text-muted opacity-50' : ''}`
                    .trim();
                const iconHtml = item.icon ? `<i class="${item.icon}${isDirect ? '' : ' me-1'}"></i>` : '';
                const checkHtml = item.checked ? ' <i class="bi bi-check-circle-fill text-success ms-1"></i>' : '';
                const badgeHtml = item.badgeText ?
                    `<span class="badge ${item.badgeClass || 'bg-light text-secondary border'} ms-auto" style="font-size:9px;">${item.badgeText}</span>` :
                    '';
                const labelHtml = isDirect ? `<span>${item.label}${checkHtml}</span>` : `${item.label}${checkHtml}`;

                if (isDisabled) {
                    const tip = item.disabledTitle ? ` title="${String(item.disabledTitle).replace(/"/g, '&quot;')}"` :
                        '';
                    return `<li${tip} style="cursor:not-allowed;"><a class="${linkClass}" href="javascript:void(0)" aria-disabled="true" tabindex="-1" style="pointer-events:none;">${iconHtml}${labelHtml}${badgeHtml}</a></li>`;
                }

                if (item.href) {
                    const targetAttr = item.target ? ` target="${item.target}"` : '';
                    return `<li><a class="${linkClass}" href="${item.href}"${targetAttr}>${iconHtml}${labelHtml}${badgeHtml}</a></li>`;
                }

                return `<li><a class="${linkClass}" href="javascript:void(0)" onclick="${item.onclick}">${iconHtml}${labelHtml}${badgeHtml}</a></li>`;
            }

            function buildMenuOperasi(ctx) {
                const {
                    rowIndex,
                    noRawat,
                    noRm,
                    tanggal,
                    kodePaket,
                    jamMulai,
                    hasLaporan,
                    unitIntensif,
                    opIcuOk,
                    opPicuOk,
                    opNicuOk,
                } = ctx;

                const printUrl = `${printLaporanBaseUrl}/${encodeURIComponent(noRawat.replace(/\//g, '-'))}`;

                const quickItems = [{
                    label: 'CPPT (SOAP)',
                    icon: 'bi bi-journal-medical me-1',
                    badge: 'Cepat',
                    onclick: `showModalSoapRanap('${noRawat}')`,
                }, ];

                const stages = [{
                        key: 'operasi_anestesi',
                        title: 'Operasi &amp; Anestesi',
                        icon: 'bi-heart-pulse',
                        iconClass: 'is-operasi',
                        items: [{
                                label: hasLaporan ? 'Edit Laporan Operasi' : 'Isi Laporan Operasi',
                                icon: `bi ${hasLaporan ? 'bi-pencil-square text-primary' : 'bi-plus-circle text-primary'}`,
                                onclick: `bukaModalLaporanOperasi('${noRawat}')`,
                                checked: hasLaporan,
                            },
                            {
                                label: 'Surgical Safety Checklist',
                                icon: 'bi bi-shield-check text-primary',
                                onclick: `showModalSurgicalSafetyChecklist('${noRawat}')`,
                            },
                            {
                                label: 'Verifikasi & Penandaan Lokasi Praoperasi',
                                icon: 'bi bi-geo-alt-fill text-warning',
                                onclick: `showModalVerifikasiLokasiPraoperasi('${noRawat}')`,
                            },
                            {
                                label: 'Askep Perioperatif Instalasi Bedah',
                                icon: 'bi bi-clipboard2-pulse text-success',
                                onclick: `showModalAskepPerioperatif('${noRawat}')`,
                            },
                            {
                                label: 'Asesmen Pra Anestesi (RM 14c)',
                                icon: 'bi bi-clipboard2-pulse text-info',
                                onclick: `showModalAsesmenPraAnestesi('${noRawat}')`,
                            },
                            {
                                label: 'Laporan Tindakan Anestesi (RM 15)',
                                icon: 'bi bi-activity text-success',
                                onclick: `showModalLaporanAnestesi('${noRawat}')`,
                            },
                            {
                                label: 'Cetak Laporan Operasi (PDF)',
                                icon: 'bi bi-printer text-secondary',
                                href: printUrl,
                                target: '_blank',
                                show: hasLaporan,
                            },
                        ],
                    },
                    {
                        key: 'transfusi_intensif',
                        title: 'Transfusi &amp; Unit Intensif',
                        icon: 'bi-hospital',
                        iconClass: 'is-intensif',
                        items: [{
                                label: 'Monitoring Transfusi Darah (RM 60)',
                                icon: 'bi bi-droplet-half text-danger',
                                onclick: `showModalMonitoringTransfusi('${noRawat}')`,
                            },
                            {
                                label: 'Kriteria Masuk ICU (RM 4P1)',
                                icon: 'bi bi-hospital-fill text-warning',
                                onclick: `showModalKriteriaMasukIcu('${noRawat}')`,
                            },
                            {
                                label: 'Kriteria Masuk  PICU (RM 4P2)',
                                icon: 'bi bi-heart-pulse-fill text-info',
                                onclick: `showModalKriteriaMasukPicu('${noRawat}')`,

                            },
                            {
                                label: 'Kriteria Masuk  NICU (RM 4P3)',
                                icon: 'bi bi-bandaid-fill text-warning',
                                onclick: `showModalKriteriaMasukNicu('${noRawat}')`,

                            },
                        ],
                    },
                ];

                const directItems = [{
                        label: 'Edit Jadwal Operasi',
                        icon: 'bi bi-calendar2-week text-warning',
                        onclick: `bukaModalEditBooking(${rowIndex})`,
                        show: rowIndex !== undefined && rowIndex !== null,
                    },
                    {
                        label: 'Audit Log Jadwal Operasi',
                        icon: 'bi bi-clock-history text-secondary',
                        onclick: `showAuditLog({ table: 'booking_operasi', no_rawat: '${noRawat}' }, { no_rawat: '${noRawat}', title: 'Jadwal Operasi (booking_operasi)' })`,
                        show: typeof window.ERM_CAN_ACCESS_AUDIT === 'undefined' ? true : !!window
                            .ERM_CAN_ACCESS_AUDIT,
                    },
                    {
                        label: hasLaporan ? 'Laporan Operasi' : 'Isi Laporan Operasi',
                        icon: 'bi bi-file-medical text-primary',
                        onclick: `bukaModalLaporanOperasi('${noRawat}')`,
                        checked: hasLaporan,
                    },
                    {
                        label: 'Cetak Laporan Operasi',
                        icon: 'bi bi-printer text-secondary',
                        href: printUrl,
                        target: '_blank',
                        show: hasLaporan,
                    },
                    {
                        label: 'Riwayat Pasien',
                        icon: 'bi bi-clock-history text-info',
                        onclick: `listRiwayatPasien('${noRm}')`,
                        show: Boolean(noRm && noRm !== '-'),
                    },
                    {
                        label: 'Hapus Jadwal Operasi',
                        icon: 'bi bi-trash text-danger',
                        className: 'text-danger',
                        onclick: `hapusBookingOperasi('${noRawat}', '${tanggal}', '${kodePaket || ''}', '${jamMulai || ''}')`,
                    },
                ];

                let html = '';

                // A. Quick actions
                quickItems.forEach((q) => {
                    html += `
                        <li>
                            <a class="dropdown-item operasi-stage-quick" href="javascript:void(0)" onclick="${q.onclick}">
                                <span><i class="${q.icon}"></i>${q.label}</span>
                                ${q.badge ? `<span class="badge bg-primary rounded-pill" style="font-size:9px;">${q.badge}</span>` : ''}
                            </a>
                        </li>
                    `;
                });

                html += '<li><hr class="dropdown-divider my-1"></li>';

                // B. Stages (submenu bertingkat)
                stages.forEach((st) => {
                    const subHtml = st.items.map((it) => renderOpMenuItem(it, false)).join('');
                    if (!subHtml.trim()) return;
                    html += `
                        <li class="operasi-stage-item" data-stage="${st.key}">
                            <a class="dropdown-item operasi-stage-toggle" href="javascript:void(0)" role="button" aria-expanded="false">
                                <span class="stage-left">
                                    <span class="operasi-stage-icon ${st.iconClass || ''}"><i class="bi ${st.icon || 'bi-folder'}"></i></span>
                                    <span>${st.title}</span>
                                </span>
                                <i class="bi bi-chevron-right operasi-stage-arrow"></i>
                            </a>
                            <ul class="dropdown-menu operasi-submenu">
                                <li class="operasi-submenu-hdr"><i class="bi ${st.icon || 'bi-folder'} me-1"></i>${st.title}</li>
                                ${subHtml}
                            </ul>
                        </li>
                    `;
                });

                // C. Direct items
                const directHtml = directItems.map((it) => renderOpMenuItem(it, true)).join('');
                if (directHtml.trim()) {
                    html += `
                        <li><hr class="dropdown-divider my-1"></li>
                        <li class="operasi-stage-direct-hdr">Dokumen &amp; Aksi</li>
                        ${directHtml}
                    `;
                }

                return html;
            }

            function buildButtonOperasi(rowIndex, noRawat, listItems) {
                return `
                    <div class="dropdown operasi-stage-dropdown">
                        <button class="btn btn-primary btn-sm dropdown-toggle shadow-sm px-2 py-1" type="button"
                            data-bs-toggle="dropdown" data-bs-auto-close="outside"
                            data-bs-popper-config='{"strategy":"fixed"}' aria-expanded="false"
                            id="dropdownAksiOperasi${rowIndex}" data-id="${noRawat}">
                            <i class="bi bi-list-task"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end operasi-stage-menu">
                            ${listItems}
                        </ul>
                    </div>
                `;
            }

            function positionOperasiSubmenu($stageItem) {
                const $sub = $stageItem.children('.operasi-submenu');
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

            window.OperasiDropdownMenu = {
                buildMenu: buildMenuOperasi,
                buildButton: buildButtonOperasi,
            };

            $(document).on('mouseenter', '.operasi-stage-menu .operasi-stage-item', function() {
                if (window.innerWidth < 992) return;
                const $item = $(this);
                $item.siblings('.operasi-stage-item').removeClass('is-sub-open').children(
                    '.operasi-stage-toggle').attr('aria-expanded', 'false');
                $item.addClass('is-sub-open').children('.operasi-stage-toggle').attr('aria-expanded', 'true');
                positionOperasiSubmenu($item);
            });

            $(document).on('click', '.operasi-stage-menu .operasi-stage-toggle', function(e) {
                e.preventDefault();
                e.stopPropagation();
                const $item = $(this).closest('.operasi-stage-item');
                const isOpen = $item.hasClass('is-sub-open');
                $item.siblings('.operasi-stage-item').removeClass('is-sub-open').children(
                    '.operasi-stage-toggle').attr('aria-expanded', 'false');
                if (!isOpen) {
                    $item.addClass('is-sub-open').children('.operasi-stage-toggle').attr('aria-expanded',
                        'true');
                    positionOperasiSubmenu($item);
                } else {
                    $item.removeClass('is-sub-open').children('.operasi-stage-toggle').attr('aria-expanded',
                        'false');
                }
            });

            $(document).on('mouseenter',
                '.operasi-stage-menu .operasi-stage-direct, .operasi-stage-menu .operasi-stage-quick',
                function() {
                    if (window.innerWidth < 992) return;
                    $(this).closest('.operasi-stage-menu').find('.operasi-stage-item').removeClass('is-sub-open')
                        .children('.operasi-stage-toggle').attr('aria-expanded', 'false');
                });

            $(document).on('click',
                '.operasi-stage-menu .operasi-submenu .dropdown-item, .operasi-stage-menu .operasi-stage-quick, .operasi-stage-menu .operasi-stage-direct',
                function() {
                    const $dropdown = $(this).closest('.operasi-stage-dropdown');
                    const toggleBtn = $dropdown.find('> button[data-bs-toggle="dropdown"]')[0];
                    if (toggleBtn) {
                        bootstrap.Dropdown.getOrCreateInstance(toggleBtn).hide();
                    }
                });

            $(document).on('hide.bs.dropdown', '.operasi-stage-dropdown', function() {
                $(this).find('.operasi-stage-item').removeClass('is-sub-open');
                $(this).find('.operasi-stage-toggle').attr('aria-expanded', 'false');
                $(this).find('.operasi-submenu').removeAttr('style');
            });
        })(window, jQuery);
    </script>
@endpush
