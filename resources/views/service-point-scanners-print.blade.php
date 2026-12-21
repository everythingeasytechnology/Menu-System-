<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Print QR Scanners — {{ $business->name }}</title>
    <style>
        @page { size: A4 portrait; margin: 10mm; }
        * { box-sizing: border-box; }
        body { margin: 0; background: #eef1f5; color: #1e293b; font-family: Arial, Helvetica, sans-serif; }
        .toolbar { position: sticky; top: 0; z-index: 2; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 16px; padding: 16px 24px; border-bottom: 1px solid #dce2e9; background: #fff; }
        .toolbar h1 { margin: 0; font-size: 18px; }
        .toolbar p { margin: 5px 0 0; color: #64748b; font-size: 12px; }
        .actions { display: flex; flex-wrap: wrap; align-items: center; gap: 10px; }
        .layout-selector { display: flex; align-items: center; gap: 3px; padding: 3px; border: 1px solid #dce2e9; border-radius: 9px; background: #f5f6f8; }
        .layout-selector a, .button { display: inline-flex; align-items: center; justify-content: center; gap: 7px; padding: 10px 13px; border: 1px solid #dce2e9; border-radius: 8px; color: #1e293b; background: #fff; font: 700 12px Arial, sans-serif; text-decoration: none; cursor: pointer; }
        .layout-selector a { border-color: transparent; background: transparent; padding: 8px 10px; color: #64748b; }
        .layout-selector a[aria-current="true"] { background: #fff; color: #172033; border-color: #dce2e9; box-shadow: 0 1px 3px #0f172a12; }
        .button.primary { background: #ff7a00; border-color: #ff7a00; color: #fff; }
        .button:disabled { opacity: .45; cursor: default; }
        .preview { padding: 24px 12px; overflow-x: auto; }
        .sheet { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); grid-auto-rows: 88mm; align-content: start; gap: 4mm; width: 210mm; min-height: 297mm; padding: 10mm; margin: 0 auto 24px; background: #fff; box-shadow: 0 4px 18px #1e293b1a; }
        .sheet.layout-four { grid-auto-rows: 132mm; }
        .scanner-card { position: relative; display: grid; grid-template-rows: auto auto minmax(0, 1fr) auto; align-items: center; gap: 1.5mm; padding: 4mm; border: 0.45mm solid #e6e9ee; border-top: 1.8mm solid #ff7a00; border-radius: 4mm; color: #172033; background: #fff; text-align: center; overflow: hidden; break-inside: avoid; }
        .brand { font-size: 9.5pt; font-weight: 800; line-height: 1.2; letter-spacing: .045em; overflow-wrap: anywhere; }
        .headline { margin: 0; font-size: 21pt; line-height: 1.08; letter-spacing: -.045em; font-weight: 900; }
        .headline span { color: #e76c00; }
        .scan-area { display: flex; flex-direction: column; align-items: center; align-self: stretch; justify-content: center; min-height: 0; min-width: 0; gap: 1mm; }
        .qr { display: block; width: 49mm; height: auto; max-width: 100%; max-height: calc(100% - 5mm); object-fit: contain; flex-shrink: 1; background: #fff; }
        .instruction { flex-shrink: 0; margin: 0; font-size: 8pt; line-height: 1.15; color: #475569; }
        .table-label { display: flex; align-items: center; justify-content: space-between; gap: 2mm; padding: 2.1mm 2.5mm; border: 0.3mm solid #ffd7b2; border-radius: 2mm; background: #fff5eb; text-align: left; }
        .table-name { min-width: 0; font-size: 11pt; font-weight: 800; line-height: 1.1; overflow-wrap: anywhere; }
        .table-code { flex-shrink: 0; font-size: 7.5pt; font-weight: 700; color: #75410d; }
        .layout-four .scanner-card { padding: 5mm; gap: 3mm; }
        .layout-four .brand { font-size: 12pt; }
        .layout-four .headline { font-size: 27pt; }
        .layout-four .qr { width: 72mm; max-height: calc(100% - 6mm); }
        .layout-four .instruction { font-size: 9pt; }
        .layout-four .table-label { padding: 3mm; }
        .layout-four .table-name { font-size: 14pt; }
        .layout-four .table-code { font-size: 9pt; }
        .empty { max-width: 420px; margin: 40px auto; padding: 30px; border-radius: 12px; background: #fff; text-align: center; }
        @media (max-width: 600px) { .toolbar { padding: 12px; } .actions { gap: 5px; } .preview { padding: 12px; } }
        @media print {
            html, body { margin: 0; padding: 0; background: #fff; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            .toolbar, .empty { display: none !important; }
            .preview { margin: 0; padding: 0; overflow: visible; }
            .sheet { width: 190mm; min-height: 0; margin: 0; padding: 0; box-shadow: none; break-after: page; page-break-after: always; }
            .sheet:last-child { break-after: auto; page-break-after: auto; }
        }
    </style>
</head>
<body>
    <header class="toolbar">
        <div>
            <h1>{{ $pointId ? 'Print QR Scanner' : 'Print All Scanners' }}</h1>
            <p>{{ $cards->count() }} {{ \Illuminate\Support\Str::plural('scanner', $cards->count()) }} · {{ $sheets->count() }} A4 {{ \Illuminate\Support\Str::plural('page', $sheets->count()) }} · Print at actual size (100%) for best results</p>
        </div>
        <div class="actions">
            <a class="button" href="{{ route('service-points.index') }}">Service Points</a>
            <nav class="layout-selector" aria-label="Scanners per page">
                @foreach([4, 6] as $size)
                    <a href="{{ route('service-points.scanners.print', array_filter(['point' => $pointId, 'per_page' => $size])) }}" aria-current="{{ $perPage === $size ? 'true' : 'false' }}">{{ $size }} per page</a>
                @endforeach
            </nav>
            <button class="button primary" type="button" onclick="window.print()" @disabled($cards->isEmpty())>
                <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 9V3h12v6M6 17H4a2 2 0 0 1-2-2v-4a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v4a2 2 0 0 1-2 2h-2M6 14h12v7H6z"/></svg>
                Print {{ $pointId ? 'Scanner' : 'Scanners' }}
            </button>
        </div>
    </header>

    <main class="preview">
        @forelse($sheets as $sheet)
            <section class="sheet {{ $perPage === 4 ? 'layout-four' : 'layout-six' }}" aria-label="Page {{ $loop->iteration }}">
                @foreach($sheet as $card)
                    <article class="scanner-card">
                        <div class="brand">{{ $business->name }}</div>
                        <h2 class="headline">Scan to <span>Order</span></h2>
                        <div class="scan-area">
                            <img class="qr" src="{{ $card['qr_image'] }}" alt="Order QR code for {{ $card['name'] }}">
                            <p class="instruction">Open your camera and scan to order</p>
                        </div>
                        <div class="table-label">
                            <span class="table-name">{{ $card['name'] }}</span>
                            <span class="table-code">{{ $card['code'] }}</span>
                        </div>
                    </article>
                @endforeach
            </section>
        @empty
            <div class="empty">No active service points to print. <a href="{{ route('service-points.index') }}">Go to Service Points</a></div>
        @endforelse
    </main>
</body>
</html>
