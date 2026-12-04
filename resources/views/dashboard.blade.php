@php
    $averageHours = $summary['average_completion_hours'];
    $averageValue = $averageHours === null ? '—' : number_format($averageHours, 1, ',', '.');
    $maxTypeCount = max([1, ...array_column($serviceTypes, 'count')]);
    $maxIssueCount = max([1, ...array_column($topIssues, 'count')]);
    $trendCount = count($trend);
    $trendMax = max([1, ...array_column($trend, 'count')]);
    $chartWidth = 640;
    $chartHeight = 200;
    $padX = 24;
    $padTop = 20;
    $padBottom = 42;
    $plotWidth = $chartWidth - ($padX * 2);
    $plotHeight = $chartHeight - $padTop - $padBottom;
    $trendPoints = [];

    foreach ($trend as $index => $month) {
        $x = $padX + ($trendCount > 1 ? ($plotWidth * $index / ($trendCount - 1)) : 0);
        $y = $padTop + $plotHeight - (($month['count'] / $trendMax) * $plotHeight);
        $trendPoints[] = [round($x, 1), round($y, 1)];
    }

    $polyline = implode(' ', array_map(fn (array $point): string => $point[0].','.$point[1], $trendPoints));
    $areaPoints = $padX.','.($padTop + $plotHeight).' '.$polyline.' '.($padX + $plotWidth).','.($padTop + $plotHeight);
    $exportQuery = array_filter($filters, fn ($value): bool => $value !== null && $value !== '');
    $isFiltered = $filters['jenis'] !== null
        || $filters['lokasi'] !== ''
        || $filters['status'] !== null
        || $filters['bulan'] !== now()->format('Y-m');
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0A0A0A">
    <title>Support Center — EGZY</title>
    <script>
        (function () {
            var t = localStorage.getItem('egzy-theme');
            var dark = t ? t === 'dark' : window.matchMedia('(prefers-color-scheme: dark)').matches;
            document.documentElement.classList.toggle('dark', dark);
            document.documentElement.style.colorScheme = dark ? 'dark' : 'light';
            var m = document.querySelector('meta[name="theme-color"]');
            if (m) m.setAttribute('content', dark ? '#0A0A0A' : '#f6f7f8');
        })();
    </script>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700|jetbrains-mono:400,500" rel="stylesheet" />

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body
    class="egzy-body"
    data-dashboard
    data-update-url-template="{{ route('dashboard.tickets.status', ['ticket' => '__ID__']) }}"
    @if ($openTicketId) data-open-ticket="{{ $openTicketId }}" @endif
>
    <a class="egzy-skip-link" href="#daftar-tiket">Lewati ke daftar tiket</a>

    <header class="egzy-header no-print">
        <div class="egzy-container egzy-header__inner">
            <div class="egzy-brand" aria-label="EGZY Support Center">
                <span class="egzy-logo" aria-hidden="true">E</span>
                <span class="egzy-brand__name">EGZY</span>
                <span class="egzy-brand__dot" aria-hidden="true">●</span>
                <span class="egzy-brand__sub">SUPPORT CENTER</span>
            </div>

            <div class="egzy-header__actions">
                <button
                    class="egzy-btn egzy-btn--ghost egzy-btn--icon"
                    type="button"
                    data-theme-toggle
                    aria-label="Aktifkan mode terang"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2"/><path d="M12 20v2"/><path d="m4.93 4.93 1.41 1.41"/><path d="m17.66 17.66 1.41 1.41"/><path d="M2 12h2"/><path d="M20 12h2"/><path d="m6.34 17.66-1.41 1.41"/><path d="m19.07 4.93-1.41 1.41"/></svg>
                </button>
                <a
                    class="egzy-btn egzy-btn--primary"
                    href="https://egzy-care-hub.base44.app/"
                    target="_blank"
                    rel="noopener noreferrer"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="M12 5v14"/></svg>
                    Buat Tiket
                </a>
            </div>
        </div>
    </header>

    <main class="egzy-main">
        <div class="egzy-container">
            <section class="egzy-hero">
                <div>
                    <p class="egzy-eyebrow">Dashboard / Tiket</p>
                    <h1>Selesaikan kendala, <span>pahami polanya</span></h1>
                    <p class="egzy-lede">
                        Lihat tiket yang masuk, selesaikan yang tertunda, dan temukan jenis kerusakan
                        yang paling sering muncul setiap bulan.
                    </p>
                </div>

                <div class="egzy-hero__meta" aria-label="Periode aktif">
                    <span class="egzy-label">Periode</span>
                    <strong>{{ $monthOptions[$filters['bulan']] ?? $filters['bulan'] }}</strong>
                    <span>{{ number_format($summary['total'], 0, ',', '.') }} tiket tercatat</span>
                </div>
            </section>

            <form method="GET" action="{{ route('dashboard') }}" class="egzy-filters no-print" aria-label="Filter tiket">
                <label class="egzy-field">
                    <span class="egzy-label">Bulan</span>
                    <select name="bulan">
                        @foreach ($monthOptions as $value => $label)
                            <option value="{{ $value }}" @selected($filters['bulan'] === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </label>

                <label class="egzy-field">
                    <span class="egzy-label">Jenis</span>
                    <select name="jenis">
                        <option value="">Semua jenis</option>
                        @foreach ($serviceTypeOptions as $value => $label)
                            <option value="{{ $value }}" @selected($filters['jenis'] === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </label>

                <label class="egzy-field">
                    <span class="egzy-label">Lokasi</span>
                    <select name="lokasi">
                        <option value="">Semua lokasi</option>
                        @foreach ($locationOptions as $location)
                            <option value="{{ $location }}" @selected($filters['lokasi'] === $location)>{{ $location }}</option>
                        @endforeach
                    </select>
                </label>

                <label class="egzy-field">
                    <span class="egzy-label">Status</span>
                    <select name="status">
                        <option value="">Semua status</option>
                        @foreach ($statusOptions as $value => $label)
                            <option value="{{ $value }}" @selected($filters['status'] === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </label>

                <div class="egzy-filter-actions">
                    @if ($isFiltered)
                        <a class="egzy-btn egzy-btn--ghost egzy-btn--small" href="{{ route('dashboard') }}">Reset</a>
                    @endif
                    <button class="egzy-btn egzy-btn--primary egzy-btn--small" type="submit">Terapkan</button>
                </div>
            </form>

            <section class="egzy-stats" aria-label="Ringkasan tiket">
                <article class="egzy-stat egzy-card" style="--stat-glow: rgba(255,255,255,.05)">
                    <p class="egzy-label">Total tiket</p>
                    <p class="egzy-stat__value">{{ number_format($summary['total'], 0, ',', '.') }}</p>
                    <p class="egzy-stat__note">Semua tiket pada periode ini</p>
                </article>

                <article class="egzy-stat egzy-card" style="--stat-glow: rgba(251,191,36,.11)">
                    <p class="egzy-label">Belum selesai</p>
                    <p class="egzy-stat__value">{{ number_format($summary['open'], 0, ',', '.') }}</p>
                    <p class="egzy-stat__note">Baru, dikerjakan, dan menunggu</p>
                </article>

                <article class="egzy-stat egzy-card" style="--stat-glow: rgba(46,240,138,.12)">
                    <p class="egzy-label">Selesai</p>
                    <p class="egzy-stat__value">{{ number_format($summary['completed'], 0, ',', '.') }}</p>
                    <p class="egzy-stat__note">Tiket yang sudah ditutup</p>
                </article>

                <article class="egzy-stat egzy-card" style="--stat-glow: rgba(56,189,248,.11)">
                    <p class="egzy-label">Rata-rata waktu selesai</p>
                    <p class="egzy-stat__value">
                        {{ $averageValue }}
                        @if ($averageHours !== null)
                            <small>jam</small>
                        @endif
                    </p>
                    <p class="egzy-stat__note">Dari laporan sampai selesai</p>
                </article>
            </section>

            <section class="egzy-charts" aria-label="Analisis tiket">
                <article class="egzy-card egzy-chart-card">
                    <div class="egzy-chart-head">
                        <div>
                            <p class="egzy-label">Kerusakan</p>
                            <h2>Per jenis layanan</h2>
                        </div>
                        <p>Jumlah tiket pada periode dan filter yang aktif.</p>
                    </div>

                    <div class="egzy-bars">
                        @foreach ($serviceTypes as $type)
                            <div class="egzy-bar">
                                <div class="egzy-bar__head">
                                    <span class="egzy-dot" style="--dot: {{ $type['color'] }}"></span>
                                    <span>{{ $type['label'] }}</span>
                                    <strong>{{ number_format($type['count'], 0, ',', '.') }}</strong>
                                </div>
                                <div class="egzy-bar__track">
                                    <span
                                        class="egzy-bar__fill"
                                        style="--fill: {{ $type['color'] }}; width: {{ round(($type['count'] / $maxTypeCount) * 100, 1) }}%"
                                    ></span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </article>

                <article class="egzy-card egzy-chart-card">
                    <div class="egzy-chart-head">
                        <div>
                            <p class="egzy-label">Kendala</p>
                            <h2>Terbanyak</h2>
                        </div>
                        <p>Lima kendala dengan tiket terbanyak.</p>
                    </div>

                    @if ($topIssues === [])
                        <div class="egzy-empty-chart">Belum ada kendala pada periode ini.</div>
                    @else
                        <ol class="egzy-issues">
                            @foreach ($topIssues as $index => $issue)
                                <li class="egzy-issue">
                                    <span class="egzy-issue__rank">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                                    <span class="egzy-issue__name" title="{{ $issue['issue'] }}">{{ $issue['issue'] }}</span>
                                    <span class="egzy-issue__count">{{ $issue['count'] }}</span>
                                </li>
                            @endforeach
                        </ol>
                    @endif
                </article>

                <article class="egzy-card egzy-chart-card egzy-chart-card--wide">
                    <div class="egzy-chart-head">
                        <div>
                            <p class="egzy-label">Tren</p>
                            <h2>Enam bulan terakhir</h2>
                        </div>
                        <p>Jumlah tiket yang dilaporkan setiap bulan.</p>
                    </div>

                    <div class="egzy-trend">
                        <svg class="egzy-trend__svg" viewBox="0 0 {{ $chartWidth }} {{ $chartHeight }}" role="img" aria-label="Grafik tren tiket enam bulan">
                            <defs>
                                <linearGradient id="trend-fill" x1="0" y1="0" x2="0" y2="1">
                                    <stop offset="0%" stop-color="#2EF08A" stop-opacity="0.24" />
                                    <stop offset="100%" stop-color="#2EF08A" stop-opacity="0" />
                                </linearGradient>
                            </defs>

                            @for ($line = 0; $line <= 3; $line++)
                                @php($lineY = $padTop + ($plotHeight / 3) * $line)
                                <line
                                    x1="{{ $padX }}"
                                    y1="{{ round($lineY, 1) }}"
                                    x2="{{ $padX + $plotWidth }}"
                                    y2="{{ round($lineY, 1) }}"
                                    stroke="#202020"
                                    stroke-width="1"
                                />
                            @endfor

                            <polygon points="{{ $areaPoints }}" fill="url(#trend-fill)" />
                            <polyline
                                points="{{ $polyline }}"
                                fill="none"
                                stroke="#2EF08A"
                                stroke-width="3"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            />

                            @foreach ($trendPoints as $index => $point)
                                <circle cx="{{ $point[0] }}" cy="{{ $point[1] }}" r="4" fill="#0A0A0A" stroke="#2EF08A" stroke-width="2.5">
                                    <title>{{ $trend[$index]['label'] }}: {{ $trend[$index]['count'] }} tiket</title>
                                </circle>
                            @endforeach
                        </svg>

                        <div class="egzy-trend__labels">
                            @foreach ($trend as $month)
                                <div class="egzy-trend__label">
                                    <strong>{{ $month['count'] }}</strong>
                                    <span>{{ $month['label'] }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </article>
            </section>

            <section class="egzy-card egzy-table-card" id="daftar-tiket" aria-labelledby="judul-daftar-tiket">
                <div class="egzy-table-head">
                    <div>
                        <p class="egzy-label">Daftar tiket</p>
                        <h2 id="judul-daftar-tiket">Tiket terbaru</h2>
                    </div>

                    <div class="egzy-table-actions no-print">
                        <a class="egzy-btn egzy-btn--ghost egzy-btn--small" href="{{ route('dashboard.export', $exportQuery) }}">
                            Ekspor CSV
                        </a>
                        <button class="egzy-btn egzy-btn--ghost egzy-btn--small" type="button" data-print>Cetak</button>
                    </div>
                </div>

                <div class="egzy-table-wrap">
                    <table class="egzy-table">
                        <thead>
                            <tr>
                                <th scope="col">No. Tiket</th>
                                <th scope="col">Tanggal</th>
                                <th scope="col">Jenis</th>
                                <th scope="col">Kendala</th>
                                <th scope="col">Lokasi</th>
                                <th scope="col">Tingkat</th>
                                <th scope="col">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($tickets as $ticket)
                                <tr
                                    data-ticket-id="{{ $ticket['id'] }}"
                                    tabindex="0"
                                    role="button"
                                    aria-label="Buka detail {{ $ticket['number'] }} — {{ $ticket['issue'] }}"
                                >
                                    <td class="egzy-table__date"><strong>{{ $ticket['number'] }}</strong></td>
                                    <td class="egzy-table__date">{{ $ticket['date_label'] }}</td>
                                    <td>
                                        <span class="egzy-chip" style="--chip-color: {{ $ticket['service_color'] }}">
                                            <span class="egzy-dot" style="--dot: {{ $ticket['service_color'] }}"></span>
                                            {{ $ticket['service_label'] }}
                                        </span>
                                    </td>
                                    <td class="egzy-issue-cell">
                                        <strong title="{{ $ticket['issue'] }}">{{ $ticket['issue'] }}</strong>
                                    </td>
                                    <td>{{ $ticket['location'] }}</td>
                                    <td>
                                        <span class="egzy-level" style="--level-color: {{ $ticket['priority_color'] }}">
                                            {{ $ticket['priority'] }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="egzy-status-pill" style="--status-color: {{ $ticket['status_color'] }}">
                                            {{ $ticket['status_label'] }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="egzy-empty">
                                        <strong>Belum ada tiket pada periode ini.</strong>
                                        Coba ubah bulan atau filter, atau buat tiket baru lewat tombol di atas.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </main>

    <div class="egzy-drawer-backdrop" data-drawer-backdrop></div>

    <aside class="egzy-drawer" data-drawer aria-hidden="true" aria-label="Detail tiket">
        <div class="egzy-drawer__top">
            <div>
                <p class="egzy-label">Tiket <span id="drawer-number">—</span></p>
                <h2 id="drawer-issue">Detail kendala</h2>
            </div>
            <button class="egzy-drawer__close" type="button" data-drawer-close aria-label="Tutup detail">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
            </button>
        </div>

        <div class="egzy-drawer__scroll">
            <div class="egzy-drawer__meta">
                <span class="egzy-status-pill" id="drawer-status">—</span>
                <span class="egzy-chip" id="drawer-type">—</span>
                <span class="egzy-level" id="drawer-level">—</span>
            </div>

            <div class="egzy-photo">
                <img
                    id="drawer-photo-image"
                    alt="Foto laporan tiket"
                    hidden
                    onerror="this.hidden = true; document.getElementById('drawer-photo-empty').hidden = false;"
                >
                <div class="egzy-photo__empty" id="drawer-photo-empty">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                        <path d="M4 8.5A2.5 2.5 0 0 1 6.5 6h1.2l.8-1.6A1 1 0 0 1 9.4 4h5.2a1 1 0 0 1 .9.4l.8 1.6h1.2A2.5 2.5 0 0 1 20 8.5v8A2.5 2.5 0 0 1 17.5 19h-11A2.5 2.5 0 0 1 4 16.5v-8Z" />
                        <circle cx="12" cy="12.5" r="3.25" />
                    </svg>
                    <span>Foto belum dilampirkan</span>
                </div>
            </div>

            <div class="egzy-detail-grid">
                <div>
                    <span class="egzy-label">Lokasi</span>
                    <strong id="drawer-location">—</strong>
                </div>
                <div>
                    <span class="egzy-label">Unit</span>
                    <strong id="drawer-unit">—</strong>
                </div>
                <div>
                    <span class="egzy-label">Dilaporkan</span>
                    <strong id="drawer-date">—</strong>
                </div>
            </div>

            <section class="egzy-section">
                <p class="egzy-label">Deskripsi</p>
                <p id="drawer-description">—</p>
            </section>

            <section class="egzy-section">
                <p class="egzy-label">Kontak pelapor</p>
                <div class="egzy-contact">
                    <strong id="drawer-reporter">—</strong>
                    <a id="drawer-contact" href="#">—</a>
                </div>
            </section>

            <section class="egzy-section">
                <p class="egzy-label">Bukti perbaikan</p>
                <div class="egzy-repair-info">
                    <div class="egzy-repair-info__row">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                        <div>
                            <span>PIC perbaikan</span>
                            <strong id="drawer-repair-pic-display">Belum diisi</strong>
                        </div>
                    </div>
                    <div class="egzy-repair-info__row">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="18" height="18" x="3" y="3" rx="2" ry="2"/><circle cx="9" cy="9" r="2"/><path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21"/></svg>
                        <div>
                            <span>Foto bukti</span>
                            <div id="drawer-repair-photo-empty" class="egzy-help" style="margin-top:2px">Belum ada foto bukti.</div>
                            <div class="egzy-repair-thumb">
                                <img id="drawer-repair-photo" alt="Foto bukti perbaikan" hidden>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <form method="POST" id="drawer-form" enctype="multipart/form-data">
                @csrf
                @foreach (['bulan', 'jenis', 'lokasi', 'status'] as $filterKey)
                    @if ($filters[$filterKey] !== null && $filters[$filterKey] !== '')
                        <input type="hidden" name="{{ $filterKey }}" value="{{ $filters[$filterKey] }}">
                    @endif
                @endforeach

                <fieldset class="egzy-section" style="border: 0; padding: 0; margin-inline: 0;">
                    <legend class="egzy-label" style="padding: 0;">Ubah status</legend>

                    <div class="egzy-status-grid">
                        @foreach ($statusOptions as $value => $label)
                            @php($statusCase = \App\Enums\DashboardStatus::from($value))
                            <label class="egzy-status-choice" style="--choice-color: {{ $statusCase->color() }}">
                                <input type="radio" name="dashboard_status" value="{{ $value }}" required>
                                <span class="egzy-dot" aria-hidden="true"></span>
                                <span>{{ $label }}</span>
                            </label>
                        @endforeach
                    </div>
                </fieldset>

                <div class="egzy-section">
                    <label class="egzy-label" for="drawer-pic-perbaikan">PIC perbaikan</label>
                    <input
                        id="drawer-pic-perbaikan"
                        class="egzy-input"
                        type="text"
                        name="pic_perbaikan"
                        maxlength="255"
                        placeholder="Nama petugas yang memperbaiki"
                    >
                </div>

                <div class="egzy-section">
                    <label class="egzy-label" for="drawer-repair-file">Foto bukti perbaikan</label>
                    <label class="egzy-file">
                        <input id="drawer-repair-file" type="file" name="foto_bukti_perbaikan" accept="image/*">
                    </label>
                    <p class="egzy-help">JPG/PNG, maks. 2 MB. Kosongkan jika tidak ingin mengubah foto.</p>
                </div>

                <label class="egzy-label" for="drawer-notes">Catatan</label>
                <textarea id="drawer-notes" name="catatan" maxlength="5000" placeholder="Tambahkan catatan penanganan..."></textarea>

                <button class="egzy-btn egzy-btn--primary egzy-drawer__save" type="submit">Simpan</button>
            </form>
        </div>
    </aside>

    @if (session('status_saved'))
        <div class="egzy-toast" role="status" data-toast>{{ session('status_saved') }}</div>
    @endif

    <script type="application/json" id="ticket-data">@json($tickets, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT)</script>
</body>
</html>
