@push('style')
    <style>
        .op-paket-preview-card {
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            background: #f8fafc;
            overflow: hidden;
            transition: all 0.2s ease;
        }

        .op-paket-preview-hdr {
            background: linear-gradient(135deg, #f8fafc 0%, #eff6ff 100%);
            border-bottom: 1px solid #dbeafe;
            padding: 10px 12px;
        }

        .op-paket-total-box {
            background: #ffffff;
            border: 1px solid #bfdbfe;
            border-radius: 8px;
            padding: 6px 12px;
            text-align: right;
            box-shadow: 0 1px 2px rgba(37, 99, 235, 0.06);
        }

        .op-paket-komponen-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(210px, 1fr));
            gap: 6px;
        }

        .op-paket-komponen-item {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            padding: 5px 9px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            font-size: 11px;
        }

        .op-paket-komponen-item.is-zero {
            opacity: 0.55;
            background: #f1f5f9;
        }

        .op-paket-komponen-lbl {
            color: #475569;
            font-weight: 500;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .op-paket-komponen-val {
            color: #0f172a;
            font-weight: 700;
            font-variant-numeric: tabular-nums;
            white-space: nowrap;
        }
    </style>
@endpush

@push('script')
    <script>
        (function(window, $) {
            'use strict';

            if (window.OperasiPaketHelper) {
                return;
            }

            const urlPaketRsia = "{{ route('operasi.paket.rsia') }}";
            const urlPaketDetail = "{{ route('operasi.paket.detail') }}";

            const state = {
                listCache: null,
                listPromise: null,
                detailCache: {},
            };

            function escHtml(str) {
                if (str === null || str === undefined) return '';
                return String(str)
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;')
                    .replace(/'/g, '&#039;');
            }

            function formatRp(num) {
                const n = Number(num) || 0;
                if (typeof window.formatCurrency === 'function') {
                    return window.formatCurrency(n);
                }
                return 'Rp ' + n.toLocaleString('id-ID', {
                    maximumFractionDigits: 0
                });
            }

            function fetchPaketRsiaList(forceRefresh = false) {
                if (state.listCache && !forceRefresh) {
                    return $.Deferred().resolve(state.listCache).promise();
                }
                if (state.listPromise && !forceRefresh) {
                    return state.listPromise;
                }
                state.listPromise = $.get(urlPaketRsia).then(function(res) {
                    const list = res?.data || [];
                    state.listCache = list;
                    list.forEach(function(item) {
                        if (item && item.kode_paket) {
                            state.detailCache[item.kode_paket] = Object.assign({}, state.detailCache[
                                item.kode_paket] || {}, item);
                        }
                    });
                    return list;
                }).always(function() {
                    state.listPromise = null;
                });
                return state.listPromise;
            }

            function fetchPaketDetail(kodePaket, includeZero = false) {
                const kode = String(kodePaket || '').trim();
                if (!kode) {
                    return $.Deferred().reject().promise();
                }
                const cached = state.detailCache[kode];
                if (cached && (!includeZero || cached._hasAllComponents)) {
                    return $.Deferred().resolve(cached).promise();
                }
                return $.get(urlPaketDetail, {
                    kode_paket: kode
                }).then(function(res) {
                    if (res?.data) {
                        res.data._hasAllComponents = true;
                        res.data._inRsiaPaket = !!res.in_rsia_paket;
                        state.detailCache[kode] = res.data;
                        return res.data;
                    }
                    return null;
                });
            }

            function formatOptionText(pkt) {
                const metaParts = [];
                if (pkt.kategori && pkt.kategori !== '-') metaParts.push(pkt.kategori);
                if (pkt.kelas && pkt.kelas !== '-') metaParts.push(pkt.kelas);
                if (pkt.png_jawab && pkt.png_jawab !== '-') metaParts.push(pkt.png_jawab);
                const metaStr = metaParts.length ? ` • ${metaParts.join(' / ')}` : '';
                return `${pkt.nm_perawatan} [${pkt.kode_paket}]${metaStr}`;
            }

            function populatePaketSelect($select, options = {}) {
                const {
                    kategoriFilter = 'Semua',
                        selectedKode = '',
                        dropdownParent = null,
                        placeholder = '-- Cari / Pilih Paket Operasi (rsia_paket_operasi) --',
                } = options;

                return fetchPaketRsiaList().then(function(list) {
                    const filtered = list.filter(function(item) {
                        if (!kategoriFilter || kategoriFilter === 'Semua') return true;
                        return String(item.kategori || '').toLowerCase() === String(kategoriFilter)
                            .toLowerCase();
                    });

                    if ($select.hasClass('select2-hidden-accessible')) {
                        $select.select2('destroy');
                    }

                    $select.empty();
                    $select.append(`<option value="">${escHtml(placeholder)}</option>`);

                    let foundSelected = false;
                    filtered.forEach(function(pkt) {
                        const isSel = selectedKode && pkt.kode_paket === selectedKode;
                        if (isSel) foundSelected = true;
                        const opt = $('<option></option>')
                            .val(pkt.kode_paket)
                            .text(formatOptionText(pkt))
                            .attr('data-kategori', pkt.kategori || '-');
                        if (isSel) opt.prop('selected', true);
                        $select.append(opt);
                    });

                    const finishInit = function() {
                        if ($.fn.select2) {
                            const s2Opts = {
                                width: '100%',
                                placeholder: placeholder,
                                allowClear: true,
                            };
                            if (dropdownParent && dropdownParent.length) {
                                s2Opts.dropdownParent = dropdownParent;
                            }
                            $select.select2(s2Opts);
                        }
                        if (selectedKode) {
                            $select.val(selectedKode).trigger('change.select2');
                        }
                    };

                    if (selectedKode && !foundSelected) {
                        return fetchPaketDetail(selectedKode, true).then(function(detail) {
                            if (detail) {
                                const opt = $('<option></option>')
                                    .val(detail.kode_paket)
                                    .text(`[Paket Eksisting] ${formatOptionText(detail)}`)
                                    .prop('selected', true);
                                $select.append(opt);
                            }
                            finishInit();
                        }, function() {
                            finishInit();
                        });
                    }

                    finishInit();
                    return filtered;
                });
            }



            function loadAndRenderPreview($container, kodePaket, showAllZero = false) {
                const kode = String(kodePaket || '').trim();
                if (!kode) {
                    return $.Deferred().resolve(null).promise();
                }

                const cached = state.detailCache[kode];
                if (cached && (!showAllZero || cached._hasAllComponents)) {
                    return $.Deferred().resolve(cached).promise();
                }

                $container.html(`
                    <div class="op-paket-preview-card p-3 text-center text-muted small">
                        <div class="spinner-border spinner-border-sm text-primary me-1" role="status"></div>
                        Memuat rincian tarif paket operasi...
                    </div>
                `);

                return fetchPaketDetail(kode, true).then(function(detail) {

                    return detail;
                }, function() {
                    $container.html(`
                        <div class="alert alert-warning py-2 px-3 mb-0 small">
                            <i class="bi bi-exclamation-triangle me-1"></i>Gagal memuat rincian tarif untuk kode paket <code>${escHtml(kode)}</code>.
                        </div>
                    `);
                });
            }

            $(document).on('click', '.op-btn-toggle-zero', function() {
                const $btn = $(this);
                const kode = $btn.attr('data-kode');
                const nextZero = $btn.attr('data-show-zero') !== '1';
                const $container = $btn.closest('.op-paket-preview-wrap');
                if ($container.length && kode) {
                    loadAndRenderPreview($container, kode, nextZero);
                }
            });

            window.OperasiPaketHelper = {
                fetchList: fetchPaketRsiaList,
                fetchDetail: fetchPaketDetail,
                populateSelect: populatePaketSelect,
                loadAndRenderPreview: loadAndRenderPreview,
                formatRp: formatRp,
            };
        })(window, jQuery);
    </script>
@endpush
