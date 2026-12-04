@php
    $appVersion = config('changelog.version', '1.0.0');
    $releases = config('changelog.releases', []);
@endphp

<style>
    #modalChangelogErm .erm-cl-release {
        position: relative;
        padding: 14px 16px;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        background: #ffffff;
        margin-bottom: 12px;
    }

    #modalChangelogErm .erm-cl-release.is-latest {
        border-color: #93c5fd;
        background: linear-gradient(180deg, #f8fbff 0%, #ffffff 100%);
    }

    #modalChangelogErm .erm-cl-badge-ver {
        font-size: 12px;
        font-weight: 700;
        padding: 3px 10px;
        border-radius: 999px;
        background: #1e3a8a;
        color: #ffffff;
    }

    #modalChangelogErm .erm-cl-badge-type {
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        padding: 2px 8px;
        border-radius: 999px;
    }

    #modalChangelogErm .erm-cl-type-major { background: #fee2e2; color: #b91c1c; }
    #modalChangelogErm .erm-cl-type-minor { background: #dbeafe; color: #1d4ed8; }
    #modalChangelogErm .erm-cl-type-patch { background: #dcfce7; color: #15803d; }

    #modalChangelogErm .erm-cl-group-title {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 5px;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    #modalChangelogErm .erm-cl-list {
        margin: 0 0 8px 0;
        padding-left: 18px;
        font-size: 12.5px;
        color: #334155;
    }

    #modalChangelogErm .erm-cl-list li {
        margin-bottom: 3px;
        line-height: 1.45;
    }

    #modalChangelogErm .erm-cl-module {
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        background: #f8fafc;
        padding: 10px 12px 6px 12px;
        margin-bottom: 10px;
    }

    #modalChangelogErm .erm-cl-module:last-child {
        margin-bottom: 0;
    }

    #modalChangelogErm .erm-cl-module-hdr {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 12px;
        font-weight: 800;
        color: #1e3a8a;
        padding-bottom: 5px;
        margin-bottom: 7px;
        border-bottom: 1px dashed #cbd5e1;
    }

    #modalChangelogErm .erm-cl-filter-btn {
        font-size: 11.5px;
        border-radius: 999px;
        padding: 3px 11px;
    }

    #modalChangelogErm .erm-cl-filter-btn.active {
        background: #1e3a8a;
        border-color: #1e3a8a;
        color: #ffffff;
    }

    #modalChangelogErm .modal-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }

    #modalChangelogErm .modal-header .btn-close {
        margin: 0 !important;
        padding: 0 !important;
        width: 30px;
        height: 30px;
        min-width: 30px;
        flex-shrink: 0;
        border-radius: 8px;
        background-color: #f1f5f9;
        background-size: 11px 11px;
        opacity: 0.85;
        transition: background-color 0.15s ease, opacity 0.15s ease;
    }

    #modalChangelogErm .modal-header .btn-close:hover {
        background-color: #e2e8f0;
        opacity: 1;
    }
</style>

<div class="modal fade" id="modalChangelogErm" tabindex="-1" aria-labelledby="modalChangelogErmLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-white border-bottom py-2 px-3 justify-content-between align-items-center">
                <div class="d-flex align-items-center gap-2 min-w-0">
                    <span class="d-inline-flex align-items-center justify-content-center rounded-3 bg-primary-subtle text-primary flex-shrink-0" style="width:34px;height:34px;font-size:17px;">
                        <i class="bi bi-stars"></i>
                    </span>
                    <div class="min-w-0">
                        <h6 class="modal-title fw-bold mb-0 text-dark" id="modalChangelogErmLabel">
                            Riwayat Pembaruan Sistem (Changelog)
                        </h6>
                        <small class="text-muted">Versi aktif saat ini: <strong class="text-primary">v{{ $appVersion }}</strong></small>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" title="Tutup"></button>
            </div>

            <div class="modal-body bg-light p-3">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                    <div class="d-flex flex-wrap gap-1" id="ermChangelogFilterWrap">
                        <button type="button" class="btn btn-outline-secondary btn-sm erm-cl-filter-btn active" data-filter="all">Semua</button>
                        <button type="button" class="btn btn-outline-primary btn-sm erm-cl-filter-btn" data-filter="added">
                            <i class="bi bi-plus-circle me-1"></i>Fitur Baru
                        </button>
                        <button type="button" class="btn btn-outline-info btn-sm erm-cl-filter-btn" data-filter="improved">
                            <i class="bi bi-arrow-up-circle me-1"></i>Peningkatan
                        </button>
                        <button type="button" class="btn btn-outline-success btn-sm erm-cl-filter-btn" data-filter="fixed">
                            <i class="bi bi-wrench-adjustable me-1"></i>Perbaikan
                        </button>
                    </div>
                    <small class="text-muted">Total {{ count($releases) }} rilis tercatat</small>
                </div>

                <div id="ermChangelogList">
                    @forelse ($releases as $idx => $rel)
                        @php
                            $relType = strtolower($rel['type'] ?? 'patch');
                            $modules = $rel['modules'] ?? [];
                            $changes = $rel['changes'] ?? [];
                            $tglFormatted = !empty($rel['date']) ? date('d M Y', strtotime($rel['date'])) : '-';
                        @endphp
                        <div class="erm-cl-release {{ $idx === 0 ? 'is-latest' : '' }}">
                            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                                <div class="d-flex align-items-center flex-wrap gap-2">
                                    <span class="erm-cl-badge-ver">v{{ $rel['version'] ?? '-' }}</span>
                                    <span class="erm-cl-badge-type erm-cl-type-{{ $relType }}">{{ $relType }}</span>
                                    @if ($idx === 0)
                                        <span class="badge rounded-pill text-bg-warning text-dark" style="font-size: 10px;">Terbaru</span>
                                    @endif
                                </div>
                                <small class="text-muted">
                                    <i class="bi bi-calendar3 me-1"></i>{{ $tglFormatted }}
                                </small>
                            </div>

                            @if (!empty($rel['title']))
                                <div class="fw-bold text-dark mb-2" style="font-size: 13.5px;">
                                    {{ $rel['title'] }}
                                </div>
                            @endif

                            @if (!empty($modules))
                                @foreach ($modules as $mod)
                                    @php $modChanges = $mod['changes'] ?? []; @endphp
                                    <div class="erm-cl-module">
                                        <div class="erm-cl-module-hdr">
                                            <i class="bi {{ $mod['icon'] ?? 'bi-layers-fill' }}"></i>
                                            <span>{{ $mod['name'] ?? 'Umum' }}</span>
                                        </div>

                                        @if (!empty($modChanges['added']))
                                            <div class="erm-cl-group" data-category="added">
                                                <div class="erm-cl-group-title text-primary">
                                                    <i class="bi bi-plus-circle-fill"></i> Fitur Baru
                                                </div>
                                                <ul class="erm-cl-list">
                                                    @foreach ($modChanges['added'] as $item)
                                                        <li>{{ $item }}</li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                        @endif

                                        @if (!empty($modChanges['improved']))
                                            <div class="erm-cl-group" data-category="improved">
                                                <div class="erm-cl-group-title text-info">
                                                    <i class="bi bi-arrow-up-circle-fill"></i> Peningkatan
                                                </div>
                                                <ul class="erm-cl-list">
                                                    @foreach ($modChanges['improved'] as $item)
                                                        <li>{{ $item }}</li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                        @endif

                                        @if (!empty($modChanges['fixed']))
                                            <div class="erm-cl-group" data-category="fixed">
                                                <div class="erm-cl-group-title text-success">
                                                    <i class="bi bi-check-circle-fill"></i> Perbaikan Bug
                                                </div>
                                                <ul class="erm-cl-list mb-0">
                                                    @foreach ($modChanges['fixed'] as $item)
                                                        <li>{{ $item }}</li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                        @endif
                                    </div>
                                @endforeach
                            @else
                                @if (!empty($changes['added']))
                                    <div class="erm-cl-group" data-category="added">
                                        <div class="erm-cl-group-title text-primary">
                                            <i class="bi bi-plus-circle-fill"></i> Fitur Baru
                                        </div>
                                        <ul class="erm-cl-list">
                                            @foreach ($changes['added'] as $item)
                                                <li>{{ $item }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif

                                @if (!empty($changes['improved']))
                                    <div class="erm-cl-group" data-category="improved">
                                        <div class="erm-cl-group-title text-info">
                                            <i class="bi bi-arrow-up-circle-fill"></i> Peningkatan
                                        </div>
                                        <ul class="erm-cl-list">
                                            @foreach ($changes['improved'] as $item)
                                                <li>{{ $item }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif

                                @if (!empty($changes['fixed']))
                                    <div class="erm-cl-group" data-category="fixed">
                                        <div class="erm-cl-group-title text-success">
                                            <i class="bi bi-check-circle-fill"></i> Perbaikan Bug
                                        </div>
                                        <ul class="erm-cl-list mb-0">
                                            @foreach ($changes['fixed'] as $item)
                                                <li>{{ $item }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif
                            @endif
                        </div>
                    @empty
                        <div class="alert alert-light border text-center text-muted mb-0">
                            Belum ada riwayat pembaruan yang tercatat.
                        </div>
                    @endforelse
                </div>
            </div>

            <div class="modal-footer bg-white py-2 px-3 d-flex justify-content-between align-items-center">
                <small class="text-muted">Format versi mengikuti Semantic Versioning (MAJOR.MINOR.PATCH)</small>
                <button type="button" class="btn btn-primary btn-sm px-3" data-bs-dismiss="modal">Mengerti</button>
            </div>
        </div>
    </div>
</div>

<script>
    (function () {
        const CURRENT_VERSION = @json($appVersion);
        const STORAGE_KEY = 'erm_last_seen_version';

        window.openChangelogModal = function () {
            const modalEl = document.getElementById('modalChangelogErm');
            if (!modalEl || typeof bootstrap === 'undefined') return;
            bootstrap.Modal.getOrCreateInstance(modalEl).show();
        };

        function markVersionSeen() {
            try {
                localStorage.setItem(STORAGE_KEY, CURRENT_VERSION);
            } catch (e) {}
            const dot = document.getElementById('ermVersionNewBadge');
            if (dot) dot.classList.add('d-none');
        }

        document.addEventListener('DOMContentLoaded', function () {
            const modalEl = document.getElementById('modalChangelogErm');
            if (!modalEl) return;

            // Tampilkan badge "Baru" di tombol versi sidebar jika versi berubah
            let lastSeen = null;
            try {
                lastSeen = localStorage.getItem(STORAGE_KEY);
            } catch (e) {}

            if (lastSeen !== CURRENT_VERSION) {
                const dot = document.getElementById('ermVersionNewBadge');
                if (dot) dot.classList.remove('d-none');
            }

            modalEl.addEventListener('shown.bs.modal', markVersionSeen);

            // Filter kategori perubahan
            const filterWrap = document.getElementById('ermChangelogFilterWrap');
            if (filterWrap) {
                filterWrap.addEventListener('click', function (e) {
                    const btn = e.target.closest('.erm-cl-filter-btn');
                    if (!btn) return;
                    const filter = btn.getAttribute('data-filter');

                    filterWrap.querySelectorAll('.erm-cl-filter-btn').forEach(b => b.classList.remove('active'));
                    btn.classList.add('active');

                    modalEl.querySelectorAll('.erm-cl-release').forEach(card => {
                        let visibleGroups = 0;
                        card.querySelectorAll('.erm-cl-group').forEach(grp => {
                            const match = filter === 'all' || grp.getAttribute('data-category') === filter;
                            grp.classList.toggle('d-none', !match);
                            if (match) visibleGroups++;
                        });
                        card.querySelectorAll('.erm-cl-module').forEach(modBox => {
                            const hasVisible = modBox.querySelectorAll('.erm-cl-group:not(.d-none)').length > 0;
                            modBox.classList.toggle('d-none', !hasVisible);
                        });
                        card.classList.toggle('d-none', visibleGroups === 0);
                    });
                });
            }
        });
    })();
</script>
