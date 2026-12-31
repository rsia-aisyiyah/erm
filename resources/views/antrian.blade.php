<!DOCTYPE html>
<html lang="id">

    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>LOKET ANTRIAN FARMASI</title>

        <script src="https://cdn.tailwindcss.com"></script>
        <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>

        <style>
            * {
                box-sizing: border-box;
            }

            html,
            body {
                width: 100%;
                height: 100%;
                margin: 0;
                overflow: hidden;
                font-family: Arial, Helvetica, sans-serif;
                background: #f1f5f9;
                color: #0f172a;
            }

            .no-scrollbar::-webkit-scrollbar {
                display: none;
            }

            .no-scrollbar {
                -ms-overflow-style: none;
                scrollbar-width: none;
            }

            .queue-scroll {
                min-height: 0;
                overflow-y: auto;
                overscroll-behavior: contain;
            }

            .queue-row {
                transition: background-color .15s ease;
            }

            .queue-row.is-called {
                background: #fef08a !important;
            }

            .queue-row.is-called td:first-child {
                box-shadow: inset 5px 0 0 #ca8a04;
            }

            .ticker-track {
                display: inline-block;
                white-space: nowrap;
                padding-left: 100%;
                animation: ticker 32s linear infinite;
            }

            @keyframes ticker {
                from {
                    transform: translateX(0);
                }

                to {
                    transform: translateX(-100%);
                }
            }

            @media (max-width: 1180px) {

                html,
                body {
                    overflow: auto;
                }

                #app {
                    min-height: 100vh;
                    height: auto;
                }

                .main-layout {
                    grid-template-columns: 1fr !important;
                }

                .queue-split {
                    grid-template-columns: 1fr !important;
                }

                .queue-panel {
                    min-height: 360px;
                }
            }
        </style>
    </head>

    <body>
        <!-- Aktivasi audio: diperlukan oleh browser sebelum suara dapat diputar otomatis -->
        <div id="start-modal" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/75 p-4">
            <div class="w-full max-w-sm rounded-lg border border-slate-200 bg-white p-6 text-center shadow-lg">
                <p class="text-xl font-bold text-slate-900">Loket Antrian Farmasi</p>
                <p class="mt-2 text-sm text-slate-600">Klik tombol di bawah untuk mengaktifkan suara panggilan antrean.</p>
                <button id="start-button" type="button" class="mt-5 w-full rounded-md bg-teal-700 px-5 py-3 text-base font-bold text-white transition hover:bg-teal-800">
                    Mulai Tampilan
                </button>
            </div>
        </div>

        <div id="app" class="h-screen w-screen overflow-hidden">
            <div class="flex h-full w-full flex-col gap-2.5 p-2.5 xl:gap-3 xl:p-3">

                <!-- Header -->
                <header class="flex shrink-0 items-center justify-between border-b-4 border-teal-900 bg-teal-700 px-5 py-2.5 text-white rounded-md">
                    <div>
                        <h1 class="text-xl font-bold tracking-wide xl:text-2xl">LOKET ANTRIAN FARMASI</h1>
                        <p class="text-xs text-teal-100 xl:text-sm">RSIA Aisyiyah Pekajangan &bull; Informasi Antrean &amp; Penyerahan Obat</p>
                    </div>
                    <div class="text-right leading-tight">
                        <p id="tglnow" class="text-xs font-medium capitalize text-teal-100 xl:text-sm"></p>
                        <p id="jamnow" class="font-mono text-2xl font-bold tracking-wider xl:text-3xl"></p>
                    </div>
                </header>

                <!-- Konten utama -->
                <main class="main-layout grid min-h-0 flex-1 grid-cols-[minmax(280px,0.72fr)_minmax(0,2.28fr)] gap-2.5 xl:gap-3">

                    <!-- Panel kiri: video, panggilan aktif, ringkasan -->
                    <aside class="flex min-h-0 flex-col gap-2.5 xl:gap-3">
                        <div class="w-full shrink-0 overflow-hidden rounded-md border border-slate-300 bg-black">
                            <iframe
                                src="https://www.youtube-nocookie.com/embed/b1LeOAgtan0?si=TjwMPD6JYDpDQ4GQ&controls=0&autoplay=1&mute=1&rel=0"
                                class="aspect-video w-full"
                                title="Daftar Periksa Hanya dengan E-KTP/NIK"
                                frameborder="0"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                referrerpolicy="strict-origin-when-cross-origin"
                                allowfullscreen>
                            </iframe>
                        </div>

                        <section class="flex shrink-0 flex-col justify-center rounded-md border-2 border-teal-700 bg-white overflow-hidden">
                            <div class="bg-teal-700 px-3.5 py-1.5 text-xs font-bold tracking-wider text-white xl:text-sm">
                                PANGGILAN SEKARANG
                            </div>
                            <div class="px-4 py-3 text-center">
                                <p id="nm_pasien" class="truncate text-2xl font-bold leading-tight text-slate-900 xl:text-3xl">Belum ada panggilan</p>
                                <p class="mt-2 border-t border-slate-200 pt-2 text-sm font-semibold text-slate-600 xl:text-base">
                                    No. Resep: <span id="no_resep" class="font-mono text-lg font-bold text-teal-800 xl:text-xl">-</span>
                                </p>
                            </div>
                        </section>

                        <section class="grid shrink-0 grid-cols-2 gap-2.5">
                            <div class="rounded-md border border-emerald-700/30 bg-white p-3">
                                <p class="text-[11px] font-bold uppercase tracking-wide text-emerald-800 xl:text-xs">Non-Racikan</p>
                                <p id="cnon_racik" class="mt-1 font-mono text-3xl font-bold leading-none text-emerald-700 xl:text-4xl">0</p>
                                <p class="mt-1.5 text-[11px] font-semibold text-slate-500 xl:text-xs">Selesai: <span id="nrselesai" class="font-bold text-slate-800">0</span></p>
                            </div>
                            <div class="rounded-md border border-amber-700/30 bg-white p-3">
                                <p class="text-[11px] font-bold uppercase tracking-wide text-amber-800 xl:text-xs">Racikan</p>
                                <p id="cracik" class="mt-1 font-mono text-3xl font-bold leading-none text-amber-700 xl:text-4xl">0</p>
                                <p class="mt-1.5 text-[11px] font-semibold text-slate-500 xl:text-xs">Selesai: <span id="rselesai" class="font-bold text-slate-800">0</span></p>
                            </div>
                        </section>

                        <section class="mt-auto shrink-0 rounded-md border border-slate-300 bg-white px-3.5 py-2.5">
                            <div class="flex items-center justify-between text-xs font-semibold text-slate-600 xl:text-sm">
                                <span>Total Antrean</span>
                                <span id="total_antrean" class="font-mono text-base font-bold text-slate-900">0</span>
                            </div>
                            <div class="mt-1.5 flex items-center justify-between border-t border-slate-200 pt-1.5 text-xs font-semibold text-slate-600 xl:text-sm">
                                <span>Sedang Menunggu</span>
                                <span id="total_menunggu" class="font-mono font-bold text-teal-800">0 resep</span>
                            </div>
                        </section>
                    </aside>

                    <!-- Panel kanan: dua tabel terpisah (Non-Racikan & Racikan) -->
                    <div class="queue-split grid min-h-0 grid-cols-2 gap-2.5 xl:gap-3">

                        <!-- Kolom Non-Racikan -->
                        <section class="queue-panel flex min-h-0 flex-col overflow-hidden rounded-md border border-slate-300 bg-white">
                            <div class="flex shrink-0 items-center justify-between bg-emerald-700 px-3.5 py-2 text-white">
                                <div>
                                    <h2 class="text-sm font-bold tracking-wide xl:text-base">NON-RACIKAN</h2>
                                    <p class="text-[11px] text-emerald-100">Estimasi maks. 30 menit</p>
                                </div>
                                <div class="flex items-center gap-2">
                                    <span id="page_non_racik" class="hidden rounded bg-emerald-800/70 px-2 py-0.5 text-[10px] font-semibold text-emerald-50 xl:text-xs">Hal 1/1</span>
                                    <span id="badge_non_racik" class="rounded bg-white px-2.5 py-0.5 font-mono text-xs font-bold text-emerald-800 xl:text-sm">0</span>
                                </div>
                            </div>
                            <div class="queue-scroll no-scrollbar min-h-0 flex-1">
                                <table class="queue-table w-full table-fixed border-collapse">
                                    <thead class="sticky top-0 z-10 bg-slate-100 text-slate-700 border-b border-slate-300">
                                        <tr>
                                            <th class="w-[25%] px-2 py-2 text-center text-[11px] font-bold whitespace-nowrap xl:text-xs">NO. RESEP</th>
                                            <th class="w-[25%] px-2 py-2 text-left text-[11px] font-bold xl:text-xs">PASIEN</th>
                                            <th class="w-[22%] px-2 py-2 text-left text-[11px] font-bold xl:text-xs">POLI / DOKTER</th>
                                            <th class="w-[13%] px-1 py-2 text-center text-[11px] font-bold xl:text-xs">JAM</th>
                                            <th class="w-[15%] px-1 py-2 text-center text-[11px] font-bold xl:text-xs">STATUS</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tbody_non_racik">
                                        <tr>
                                            <td colspan="5" class="px-3 py-8 text-center text-sm text-slate-400">Memuat data...</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </section>

                        <!-- Kolom Racikan -->
                        <section class="queue-panel flex min-h-0 flex-col overflow-hidden rounded-md border border-slate-300 bg-white">
                            <div class="flex shrink-0 items-center justify-between bg-amber-600 px-3.5 py-2 text-white">
                                <div>
                                    <h2 class="text-sm font-bold tracking-wide xl:text-base">RACIKAN</h2>
                                    <p class="text-[11px] text-amber-50">Estimasi maks. 1 jam</p>
                                </div>
                                <div class="flex items-center gap-2">
                                    <span id="page_racik" class="hidden rounded bg-amber-700/70 px-2 py-0.5 text-[10px] font-semibold text-amber-50 xl:text-xs">Hal 1/1</span>
                                    <span id="badge_racik" class="rounded bg-white px-2.5 py-0.5 font-mono text-xs font-bold text-amber-800 xl:text-sm">0</span>
                                </div>
                            </div>
                            <div class="queue-scroll no-scrollbar min-h-0 flex-1">
                                <table class="queue-table w-full table-fixed border-collapse">
                                    <thead class="sticky top-0 z-10 bg-slate-100 text-slate-700 border-b border-slate-300">
                                        <tr>
                                            <th class="w-[25%] px-2 py-2 text-center text-[11px] font-bold whitespace-nowrap xl:text-xs">NO. RESEP</th>
                                            <th class="w-[25%] px-2 py-2 text-left text-[11px] font-bold xl:text-xs">PASIEN</th>
                                            <th class="w-[22%] px-2 py-2 text-left text-[11px] font-bold xl:text-xs">POLI / DOKTER</th>
                                            <th class="w-[13%] px-1 py-2 text-center text-[11px] font-bold xl:text-xs">JAM</th>
                                            <th class="w-[15%] px-1 py-2 text-center text-[11px] font-bold xl:text-xs">STATUS</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tbody_racik">
                                        <tr>
                                            <td colspan="5" class="px-3 py-8 text-center text-sm text-slate-400">Memuat data...</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </section>
                    </div>
                </main>

                <!-- Informasi waktu tunggu -->
                <footer class="flex h-10 shrink-0 items-center overflow-hidden rounded-md border border-slate-300 bg-white xl:h-11">
                    <div class="flex h-full shrink-0 items-center bg-teal-700 px-4 text-xs font-bold tracking-wider text-white xl:text-sm">INFORMASI</div>
                    <div class="min-w-0 flex-1 overflow-hidden text-sm font-bold xl:text-base">
                        <div class="ticker-track text-slate-800">
                            WAKTU TUNGGU RESEP <span class="text-amber-700">RACIKAN MAKSIMAL 1 JAM</span>
                            <span class="mx-6 text-slate-400">&bull;</span>
                            WAKTU TUNGGU RESEP <span class="text-emerald-700">NON-RACIKAN MAKSIMAL 30 MENIT</span>
                            <span class="mx-6 text-slate-400">&bull;</span>
                            TERIMA KASIH ATAS KESABARAN ANDA
                        </div>
                    </div>
                </footer>
            </div>
        </div>

        <script>
            let activeAudio = null;
            let lastProcessedTrigger = '';
            let isLoadingAntrian = false;

            const audioBaseUrl = "{{ url('/antrian/suara') }}";

            function putarSpeechSynthesis(text) {
                try {
                    window.speechSynthesis.cancel();
                    window.speechSynthesis.resume();
                    const utter = new SpeechSynthesisUtterance(text);
                    utter.lang = 'id-ID';
                    window.speechSynthesis.speak(utter);
                } catch (e) {
                    console.error('[TTS] SpeechSynthesis tidak tersedia:', e);
                }
            }

            function ngomong(text) {
                if (!text || !text.trim()) return;

                try {
                    if (activeAudio) {
                        activeAudio.pause();
                        activeAudio = null;
                    }

                    activeAudio = new Audio(audioBaseUrl + '?text=' + encodeURIComponent(text));
                    activeAudio.onended = function() {
                        activeAudio = null;
                    };
                    activeAudio.onerror = function(err) {
                        console.error('[TTS] Audio MP3 gagal, menggunakan SpeechSynthesis:', err);
                        activeAudio = null;
                        putarSpeechSynthesis(text);
                    };

                    const playPromise = activeAudio.play();
                    if (playPromise !== undefined) {
                        playPromise.catch(function(err) {
                            console.warn('[TTS] Audio perlu aktivasi browser:', err);
                            $('#start-modal').removeClass('hidden').show();
                        });
                    }
                } catch (err) {
                    console.error('[TTS] Gagal memutar audio:', err);
                    putarSpeechSynthesis(text);
                }
            }

            function highlightResep(no_resep) {
                if (!no_resep || no_resep === '-') return;

                $('.queue-row').removeClass('is-called');
                const $row = $('.queue-row').filter(function() {
                    return String($(this).attr('data-no-resep')) === String(no_resep);
                }).addClass('is-called');

                if ($row.length) {
                    $row[0].scrollIntoView({
                        behavior: 'smooth',
                        block: 'center',
                        inline: 'nearest'
                    });
                }
            }

            function prosesPanggilanSekarang() {
                const currentTrigger = localStorage.getItem('panggil_trigger') || '';
                const no_resep = localStorage.getItem('no_panggil') || '-';
                const raw_nm_pasien = localStorage.getItem('nm_pasien') || '';

                if (currentTrigger && currentTrigger === lastProcessedTrigger) return;
                if (currentTrigger) lastProcessedTrigger = currentTrigger;

                $('#no_resep').text(no_resep);
                $('#nm_pasien').text(raw_nm_pasien ? sensorNamaPasien(raw_nm_pasien) : 'Belum ada panggilan');
                highlightResep(no_resep);

                if (raw_nm_pasien.trim() !== '') {
                    const namaPanggil = raw_nm_pasien.toLowerCase().split(',')[0].trim();
                    ngomong(namaPanggil + '. Silahkan menuju loket penyerahan obat.');
                }
            }

            window.addEventListener('storage', function(e) {
                if (e.key === 'panggil_trigger' || e.key === 'panggil' || e.key === 'no_panggil') {
                    prosesPanggilanSekarang();
                } else if (e.key === 'resep_selesai_trigger') {
                    getData();
                }
            });

            // Samarkan nama untuk tampilan publik di layar TV.
            // Dua kata pertama menampilkan maksimal 3 huruf; kata berikutnya disamarkan seluruhnya.
            // Panjang hasil dibatasi maksimal 20 karakter, termasuk elipsis.
            function sensorNamaPasien(nama, maxKarakter = 20) {
                const value = String(nama ?? '').trim();
                if (!value || value === '-') return value || '-';

                const hasil = value.split(/\s+/).map(function(word, index) {
                    const huruf = Array.from(word);

                    if (index >= 3) {
                        return '*'.repeat(huruf.length);
                    }

                    return huruf.slice(0, 3).join('') +
                        '*'.repeat(Math.max(0, huruf.length - 3));
                }).join(' ');

                const karakter = Array.from(hasil);
                if (karakter.length > maxKarakter) {
                    return karakter.slice(0, maxKarakter - 1).join('').trimEnd() + '';
                }

                return hasil;
            }

            function kategoriRacikan(value) {
                const kategori = String(value || '').trim().toUpperCase().replace(/[-_]/g, ' ').replace(/\s+/g, ' ');
                return kategori === 'RACIKAN';
            }

            function ambilNamaPoliklinik(item) {
                // nm_poli adalah nama field utama yang diharapkan dari endpoint.
                // Alias disediakan agar tetap kompatibel jika penamaan field API berbeda.
                return item.nm_poli ??
                    item.nm_poliklinik ??
                    item.nama_poli ??
                    item.poliklinik ??
                    item.poli_asal ??
                    item.nm_poli_asal ??
                    '-';
            }

            function buatBaris(item, noPanggil) {
                const noResep = String(item.no_resep ?? '-');
                const rawStatus = String(item.status_obat ?? '').trim();
                const status = (!rawStatus || rawStatus === '-') ? 'MENUNGGU' : rawStatus;
                const selesai = status.toUpperCase() === 'SELESAI';
                const sedangDipanggil = noResep === String(noPanggil || '');

                const $row = $('<tr>', {
                    class: 'queue-row border-b border-slate-200 text-slate-800 odd:bg-white even:bg-slate-50/70' + (sedangDipanggil ? ' is-called' : '')
                }).attr('data-no-resep', noResep);

                $('<td>', {
                        class: 'whitespace-nowrap px-1.5 py-2.5 text-center font-mono text-[11px] font-bold xl:text-xs'
                    })
                    .text(noResep).appendTo($row);

                $('<td>', {
                        class: 'break-words px-2 py-2.5 text-left text-xs font-bold leading-snug text-slate-900 xl:text-sm'
                    })
                    .text(sensorNamaPasien(item.nm_pasien ?? '-')).appendTo($row);

                const $tdPoli = $('<td>', {
                    class: 'break-words px-2 py-2 text-left text-[11px] leading-snug text-slate-700 xl:text-xs'
                });
                $('<div>', {
                        class: 'font-semibold text-slate-800 truncate'
                    })
                    .text(ambilNamaPoliklinik(item))
                    .appendTo($tdPoli);
                $('<div>', {
                        class: 'text-[10px] text-slate-500 truncate xl:text-[11px]'
                    })
                    .text(item.dokter || '-')
                    .appendTo($tdPoli);
                $tdPoli.appendTo($row);

                const $tdJam = $('<td>', {
                    class: 'px-1 py-2 text-center font-mono text-[11px] leading-snug text-slate-700 xl:text-xs'
                });
                $('<div>').text(item.jam_peresepan ?? '-').appendTo($tdJam);
                if (item.jam_penyerahan && item.jam_penyerahan !== '00:00:00') {
                    $('<div>', {
                        class: 'text-[10px] font-semibold text-emerald-700'
                    }).text(item.jam_penyerahan).appendTo($tdJam);
                }
                $tdJam.appendTo($row);

                const $statusCell = $('<td>', {
                    class: 'px-1 py-2 text-center'
                });
                $('<span>', {
                    class: selesai ?
                        'inline-block min-w-[58px] rounded bg-emerald-100 px-1.5 py-0.5 text-[10px] font-bold text-emerald-800 border border-emerald-300 xl:text-[11px]' :
                        'inline-block min-w-[58px] rounded bg-orange-100 px-1.5 py-0.5 text-[10px] font-bold text-orange-800 border border-orange-300 xl:text-[11px]'
                }).text(status).appendTo($statusCell);
                $row.append($statusCell);

                return $row;
            }

            let cacheNonRacikan = [];
            let cacheRacikan = [];
            let pageNonRacik = 0;
            let pageRacik = 0;
            let pausePagingUntil = 0;

            function urutkanAntrean(items) {
                return items.slice().sort(function(a, b) {
                    const aSelesai = String(a.status_obat || '').trim().toUpperCase() === 'SELESAI';
                    const bSelesai = String(b.status_obat || '').trim().toUpperCase() === 'SELESAI';
                    if (aSelesai !== bSelesai) return aSelesai ? 1 : -1;
                    if (!aSelesai) {
                        return String(a.jam_peresepan || '').localeCompare(String(b.jam_peresepan || ''));
                    }
                    return String(b.jam_penyerahan || b.jam_peresepan || '').localeCompare(String(a.jam_penyerahan || a.jam_peresepan || ''));
                });
            }

            function hitungUkuranHalaman(selector) {
                const $scroll = $(selector).closest('.queue-scroll');
                const tinggi = $scroll.length ? $scroll.height() : 500;
                const estimasiBaris = 56;
                const header = 34;
                return Math.max(5, Math.min(14, Math.floor((tinggi - header) / estimasiBaris)));
            }

            function renderTabelKategori(selector, pageBadgeSelector, items, currentPage, noPanggil, labelKosong) {
                const $tbody = $(selector).empty();
                const $pageBadge = $(pageBadgeSelector);
                if (!items.length) {
                    $pageBadge.addClass('hidden');
                    $('<tr>').append(
                        $('<td>', {
                            colspan: 5,
                            class: 'px-3 py-10 text-center text-sm text-slate-400'
                        })
                        .text(labelKosong)
                    ).appendTo($tbody);
                    return 0;
                }

                const pageSize = hitungUkuranHalaman(selector);
                const totalPages = Math.max(1, Math.ceil(items.length / pageSize));
                let targetPage = currentPage % totalPages;

                if (totalPages > 1) {
                    $pageBadge.text(`Hal ${targetPage + 1}/${totalPages}`).removeClass('hidden');
                } else {
                    $pageBadge.addClass('hidden');
                }

                const start = targetPage * pageSize;
                const slice = items.slice(start, start + pageSize);
                slice.forEach(function(item) {
                    $tbody.append(buatBaris(item, noPanggil));
                });

                return targetPage;
            }

            function lompatKeResepDipanggil(noResep) {
                if (!noResep || noResep === '-') return;
                const idxNr = cacheNonRacikan.findIndex(item => String(item.no_resep) === String(noResep));
                if (idxNr >= 0) {
                    pageNonRacik = Math.floor(idxNr / hitungUkuranHalaman('#tbody_non_racik'));
                    renderTabelKategori('#tbody_non_racik', '#page_non_racik', cacheNonRacikan, pageNonRacik, noResep, 'Belum ada antrean non-racikan');
                }
                const idxR = cacheRacikan.findIndex(item => String(item.no_resep) === String(noResep));
                if (idxR >= 0) {
                    pageRacik = Math.floor(idxR / hitungUkuranHalaman('#tbody_racik'));
                    renderTabelKategori('#tbody_racik', '#page_racik', cacheRacikan, pageRacik, noResep, 'Belum ada antrean racikan');
                }
                pausePagingUntil = Date.now() + 15000;
            }

            const origHighlightResep = highlightResep;
            highlightResep = function(no_resep) {
                lompatKeResepDipanggil(no_resep);
                origHighlightResep(no_resep);
            };

            function getData() {
                if (isLoadingAntrian) return;
                isLoadingAntrian = true;

                $.ajax({
                    url: '/erm/get/antrian',
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        const daftar = Array.isArray(data) ? data : [];
                        const noPanggil = localStorage.getItem('no_panggil') || '';
                        cacheRacikan = urutkanAntrean(daftar.filter(item => kategoriRacikan(item.category_obat)));
                        cacheNonRacikan = urutkanAntrean(daftar.filter(item => !kategoriRacikan(item.category_obat)));

                        pageNonRacik = renderTabelKategori('#tbody_non_racik', '#page_non_racik', cacheNonRacikan, pageNonRacik, noPanggil, 'Belum ada antrean non-racikan');
                        pageRacik = renderTabelKategori('#tbody_racik', '#page_racik', cacheRacikan, pageRacik, noPanggil, 'Belum ada antrean racikan');

                        const nonRacikSelesai = cacheNonRacikan.filter(item => String(item.status_obat || '').trim().toUpperCase() === 'SELESAI').length;
                        const racikSelesai = cacheRacikan.filter(item => String(item.status_obat || '').trim().toUpperCase() === 'SELESAI').length;
                        const nonRacikMenunggu = cacheNonRacikan.length - nonRacikSelesai;
                        const racikMenunggu = cacheRacikan.length - racikSelesai;
                        const totalMenunggu = nonRacikMenunggu + racikMenunggu;

                        $('#cnon_racik').text(cacheNonRacikan.length);
                        $('#nrselesai').text(nonRacikSelesai);
                        $('#cracik').text(cacheRacikan.length);
                        $('#rselesai').text(racikSelesai);
                        $('#badge_non_racik').text(cacheNonRacikan.length);
                        $('#badge_racik').text(cacheRacikan.length);
                        $('#total_antrean').text(daftar.length);
                        $('#total_menunggu').text(totalMenunggu + ' resep');

                        if (noPanggil) origHighlightResep(noPanggil);
                    },
                    error: function(xhr, status, error) {
                        console.error('[ANTRIAN] Gagal mengambil data:', status, error);
                    },
                    complete: function() {
                        isLoadingAntrian = false;
                    }
                });
            }

            function appendTglWaktu() {
                const now = new Date();
                $('#tglnow').text(new Intl.DateTimeFormat('id-ID', {
                    weekday: 'long',
                    day: 'numeric',
                    month: 'long',
                    year: 'numeric',
                    timeZone: 'Asia/Jakarta'
                }).format(now));
                $('#jamnow').text(new Intl.DateTimeFormat('id-ID', {
                    hour: '2-digit',
                    minute: '2-digit',
                    second: '2-digit',
                    hour12: false,
                    timeZone: 'Asia/Jakarta'
                }).format(now));
            }

            $(document).ready(function() {
                if (window.speechSynthesis && window.speechSynthesis.onvoiceschanged !== undefined) {
                    window.speechSynthesis.onvoiceschanged = function() {
                        window.speechSynthesis.getVoices();
                    };
                }

                if (!navigator.userActivation || !navigator.userActivation.hasBeenActive) {
                    $('#start-modal').show();
                } else {
                    $('#start-modal').hide();
                }

                $('#start-button').on('click', function() {
                    sessionStorage.setItem('app_started', 'true');
                    $('#start-modal').hide();
                    try {
                        window.speechSynthesis.resume();
                    } catch (e) {}
                    ngomong('Selamat datang di loket antrian farmasi. Silahkan tunggu panggilan nomor resep anda.');
                });

                $(document).on('click', function() {
                    try {
                        if (window.speechSynthesis && window.speechSynthesis.paused) {
                            window.speechSynthesis.resume();
                        }
                    } catch (e) {}
                });

                $('#no_resep').text(localStorage.getItem('no_panggil') || '-');
                const namaAktif = localStorage.getItem('nm_pasien') || '';
                $('#nm_pasien').text(namaAktif ? sensorNamaPasien(namaAktif) : 'Belum ada panggilan');

                getData();
                setInterval(getData, 4000);

                // Auto-paging pelan per tabel tiap 9 detik bila daftar melebihi 1 layar
                setInterval(function() {
                    if (Date.now() < pausePagingUntil) return;
                    const noPanggil = localStorage.getItem('no_panggil') || '';
                    if (cacheNonRacikan.length > hitungUkuranHalaman('#tbody_non_racik')) {
                        pageNonRacik++;
                        pageNonRacik = renderTabelKategori('#tbody_non_racik', '#page_non_racik', cacheNonRacikan, pageNonRacik, noPanggil, 'Belum ada antrean non-racikan');
                    }
                    if (cacheRacikan.length > hitungUkuranHalaman('#tbody_racik')) {
                        pageRacik++;
                        pageRacik = renderTabelKategori('#tbody_racik', '#page_racik', cacheRacikan, pageRacik, noPanggil, 'Belum ada antrean racikan');
                    }
                }, 9000);

                appendTglWaktu();
                setInterval(appendTglWaktu, 1000);

                // Fallback untuk perubahan localStorage ketika event storage tidak diterima.
                setInterval(function() {
                    const trigger = localStorage.getItem('panggil_trigger') || '';
                    const panggilStatus = localStorage.getItem('panggil');
                    if (panggilStatus === 'yes' && trigger && trigger !== lastProcessedTrigger) {
                        prosesPanggilanSekarang();
                    }
                }, 1000);
            });
        </script>
    </body>

</html>
