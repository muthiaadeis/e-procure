@props([
    'title',
    'subtitle',
    'docType',
    'docNumber',
    'footerModule' => null,
    'compactTable' => false,
])
@php
    $companyName = config('company.name', 'PT. Putra Riau Kemari');
    $logoRelativePath = config('company.logo_path', 'images/LOGO PRK.jpeg');
    $hasLogo = $logoRelativePath && file_exists(public_path($logoRelativePath));
    $footerLabel = $footerModule ?: $subtitle;
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 12mm 14mm;
        }

        * {
            box-sizing: border-box;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        html, body {
            margin: 0;
            padding: 0;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Arial, sans-serif;
            color: #0f172a;
            background: #f1f5f9;
            padding: 24px 16px 48px;
            font-size: 12.5px;
            line-height: 1.45;
            font-variant-numeric: tabular-nums;
        }

        .toolbar {
            max-width: 820px;
            margin: 0 auto 14px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
        }

        .toolbar-info {
            font-size: 12px;
            color: #64748b;
            font-weight: 500;
        }

        .toolbar-actions {
            display: flex;
            gap: 8px;
        }

        .toolbar button {
            font-family: inherit;
            font-size: 12.5px;
            font-weight: 600;
            padding: 8px 16px;
            border-radius: 8px;
            border: 1px solid #cbd5e1;
            background: #fff;
            color: #334155;
            cursor: pointer;
            transition: background-color 0.15s ease, border-color 0.15s ease;
        }

        .toolbar button:hover {
            background: #f8fafc;
            border-color: #94a3b8;
        }

        .toolbar button.primary {
            background: #4f46e5;
            border-color: #4f46e5;
            color: #fff;
        }

        .toolbar button.primary:hover {
            background: #4338ca;
            border-color: #4338ca;
        }

        .sheet {
            max-width: 820px;
            margin: 0 auto;
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.08), 0 4px 10px -4px rgba(15, 23, 42, 0.04);
            padding: 34px 38px;
        }

        /* Kop Dokumen */
        .head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            border-bottom: 2px solid #0f172a;
            padding-bottom: 14px;
            margin-bottom: 18px;
        }

        .head .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 0;
        }

        .head .company-logo {
            height: 46px;
            width: auto;
            max-width: 72px;
            object-fit: contain;
            flex-shrink: 0;
        }

        .head .brand-text h1 {
            font-size: 17px;
            font-weight: 700;
            letter-spacing: -0.01em;
            color: #0f172a;
            margin: 0 0 2px;
            line-height: 1.2;
        }

        .head .brand-text p {
            margin: 0;
            color: #64748b;
            font-size: 11.5px;
            font-weight: 500;
        }

        .head .doc-title {
            text-align: right;
            flex-shrink: 0;
        }

        .head .doc-title span {
            display: block;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: #64748b;
            margin-bottom: 2px;
        }

        .head .doc-title strong {
            display: block;
            font-size: 14.5px;
            font-weight: 700;
            color: #0f172a;
        }

        /* Metadata */
        .meta-card {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            padding: 12px 16px;
            margin-bottom: 18px;
            break-inside: avoid;
            page-break-inside: avoid;
        }

        .meta {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px 24px;
        }

        .meta--3 {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }

        .meta-row-top {
            display: grid;
            grid-template-columns: 1.4fr 0.8fr 1fr;
            gap: 10px 20px;
            padding-bottom: 10px;
            margin-bottom: 10px;
            border-bottom: 1px solid #e2e8f0;
        }

        .meta-row-bottom {
            display: grid;
            grid-template-columns: 1.4fr 1.8fr;
            gap: 10px 20px;
        }

        .meta-field label,
        .meta div label {
            display: block;
            font-size: 9.5px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #64748b;
            margin-bottom: 2px;
        }

        .meta-field strong,
        .meta div strong {
            display: block;
            font-size: 12.5px;
            font-weight: 600;
            color: #0f172a;
            word-break: break-word;
        }

        .status-badge {
            display: inline-block;
            font-size: 11px;
            font-weight: 600;
            padding: 2px 8px;
            border-radius: 4px;
            background: #e2e8f0;
            color: #1e293b;
        }

        /* PO Address & Info Boxes */
        .supplier-order {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 10px 16px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            padding: 11px 14px;
            margin-bottom: 14px;
            break-inside: avoid;
            page-break-inside: avoid;
        }

        .supplier-order div label {
            display: block;
            font-size: 9.5px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #64748b;
            margin-bottom: 2px;
        }

        .supplier-order div strong {
            font-size: 12px;
            font-weight: 600;
            color: #0f172a;
        }

        .addr-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
            margin-bottom: 14px;
            break-inside: avoid;
            page-break-inside: avoid;
        }

        .addr-box {
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            padding: 11px 14px;
            background: #fff;
        }

        .addr-box label {
            display: block;
            font-size: 9.5px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #64748b;
            margin-bottom: 2px;
        }

        .addr-box p {
            margin: 0 0 8px;
            font-size: 11.5px;
            color: #0f172a;
            white-space: pre-line;
            word-break: break-word;
        }

        .addr-box p:last-child {
            margin-bottom: 0;
        }

        /* Section Titles */
        .section-title {
            font-size: 11.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #334155;
            margin: 18px 0 8px;
            break-after: avoid;
            page-break-after: avoid;
        }

        /* Tables */
        table.items {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 18px;
        }

        table.items thead {
            display: table-header-group;
        }

        table.items tr {
            break-inside: avoid;
            page-break-inside: avoid;
        }

        table.items th,
        table.items td {
            border: 1px solid #cbd5e1;
            padding: {{ $compactTable ? '6px 7px' : '7px 9px' }};
            font-size: {{ $compactTable ? '10.5px' : '11.5px' }};
            line-height: 1.4;
            text-align: left;
            vertical-align: top;
            color: #0f172a;
        }

        table.items th {
            background: #f1f5f9;
            text-transform: uppercase;
            font-size: {{ $compactTable ? '9px' : '9.5px' }};
            font-weight: 700;
            letter-spacing: 0.04em;
            color: #334155;
            vertical-align: middle;
        }

        table.items tbody tr:nth-child(even) td {
            background: #fafbfc;
        }

        table.items tfoot td {
            font-weight: 700;
            background: #f1f5f9;
            color: #0f172a;
        }

        table.items td.num,
        table.items th.num {
            text-align: center;
            width: 34px;
            white-space: nowrap;
        }

        table.items td.qty,
        table.items th.qty {
            text-align: center;
            width: 56px;
            white-space: nowrap;
        }

        table.items td.unit,
        table.items th.unit,
        table.items td.uom,
        table.items th.uom {
            text-align: center;
            width: 64px;
            white-space: nowrap;
        }

        table.items td.brand,
        table.items th.brand {
            width: 86px;
        }

        table.items td.price,
        table.items th.price,
        table.items td.total,
        table.items th.total,
        table.items td.money,
        table.items th.money {
            text-align: right;
            white-space: nowrap;
        }

        table.items td.wrap {
            word-break: break-word;
            overflow-wrap: anywhere;
        }

        table.items td.preline {
            white-space: pre-line;
            word-break: break-word;
        }

        /* Summary & Notes */
        .summary {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 18px;
            break-inside: avoid;
            page-break-inside: avoid;
        }

        .summary table {
            border-collapse: collapse;
            min-width: 260px;
            font-size: 11.5px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
        }

        .summary table td {
            padding: 6px 12px;
            color: #334155;
        }

        .summary table td:last-child {
            text-align: right;
            font-weight: 600;
            color: #0f172a;
            white-space: nowrap;
        }

        .summary table tr.total td {
            border-top: 1.5px solid #0f172a;
            font-weight: 700;
            font-size: 12.5px;
            color: #0f172a;
            background: #f1f5f9;
            padding-top: 7px;
            padding-bottom: 7px;
        }

        .note-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            padding: 10px 14px;
            margin-bottom: 20px;
            font-size: 11.5px;
            color: #0f172a;
            white-space: pre-line;
            break-inside: avoid;
            page-break-inside: avoid;
        }

        .note-box label {
            display: block;
            font-size: 9.5px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #64748b;
            margin-bottom: 3px;
        }

        /* Signatures */
        .signatures {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 20px 16px;
            margin-top: 28px;
            text-align: center;
            break-inside: avoid;
            page-break-inside: avoid;
        }

        .signatures .box {
            display: flex;
            flex-direction: column;
            text-align: center;
            break-inside: avoid;
            page-break-inside: avoid;
        }

        .signatures .box p.role {
            font-size: 10px;
            font-weight: 600;
            color: #475569;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            margin: 0 0 6px;
            min-height: 24px;
            display: flex;
            align-items: flex-end;
            justify-content: center;
        }

        .signatures .box .sig-space {
            height: 68px;
            display: flex;
            align-items: flex-end;
            justify-content: center;
            margin-bottom: 4px;
            padding: 0 6px;
        }

        .signatures .box .sig-space img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            object-position: center bottom;
        }

        .signatures .box p.name {
            margin: 0;
            font-size: 11.5px;
            font-weight: 700;
            color: #0f172a;
            border-top: 1px solid #64748b;
            padding-top: 5px;
        }

        .signatures .box p.jabatan {
            margin: 2px 0 0;
            font-size: 10px;
            color: #475569;
        }

        .signatures .box p.date {
            margin: 2px 0 0;
            font-size: 10px;
            color: #64748b;
        }

        /* Vendor Acceptance (PO) */
        .vendor-acceptance {
            margin-top: 26px;
            border-top: 1px dashed #94a3b8;
            padding-top: 14px;
            break-inside: avoid;
            page-break-inside: avoid;
        }

        .vendor-acceptance h3 {
            font-size: 10.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #475569;
            margin: 0 0 12px;
        }

        .vendor-acceptance .grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 20px;
        }

        .vendor-acceptance .box .sig-space {
            height: 54px;
            border-bottom: 1px solid #64748b;
            margin-bottom: 5px;
        }

        .vendor-acceptance .box label {
            display: block;
            font-size: 10px;
            color: #475569;
        }

        /* Footer */
        .footer-note {
            margin-top: 28px;
            padding-top: 10px;
            border-top: 1px solid #e2e8f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            font-size: 9.5px;
            color: #64748b;
        }

        @media print {
            body {
                background: #fff;
                padding: 0;
                margin: 0;
            }

            .toolbar {
                display: none !important;
            }

            .sheet {
                max-width: 100% !important;
                width: 100% !important;
                border: none !important;
                border-radius: 0 !important;
                box-shadow: none !important;
                padding: 0 !important;
                margin: 0 !important;
            }
        }
    </style>
</head>
<body>
    <div class="toolbar">
        <span class="toolbar-info">Preview Cetak &mdash; {{ $docType }} ({{ $docNumber }})</span>
        <div class="toolbar-actions">
            <button type="button" onclick="window.close()">Tutup</button>
            <button type="button" class="primary" onclick="window.print()">Cetak / Simpan PDF</button>
        </div>
    </div>

    <div class="sheet">
        <div class="head">
            <div class="brand">
                @if($hasLogo)
                    <img src="{{ asset($logoRelativePath) }}" alt="{{ $companyName }}" class="company-logo">
                @endif
                <div class="brand-text">
                    <h1>{{ $companyName }}</h1>
                    <p>{{ $subtitle }}</p>
                </div>
            </div>
            <div class="doc-title">
                <span>{{ $docType }}</span>
                <strong>{{ $docNumber }}</strong>
            </div>
        </div>

        {{ $slot }}

        <div class="footer-note">
            <span>{{ $companyName }} &mdash; {{ $footerLabel }}</span>
            <span>Dicetak pada {{ now()->format('d-m-Y H:i') }}</span>
        </div>
    </div>

    <script>
    // Auto-fit tanda tangan: potong margin kosong di sekitar goresan, lalu
    // CSS (object-fit: contain) yang bikin gambarnya pas mengisi kotak —
    // kegedean otomatis mengecil, kekecilan otomatis membesar.
    (function () {
        function trimSignature(img) {
            if (img.dataset.trimmed) return;
            img.dataset.trimmed = '1';
            try {
                var w = img.naturalWidth, h = img.naturalHeight;
                if (!w || !h) return;
                var c = document.createElement('canvas');
                c.width = w; c.height = h;
                var ctx = c.getContext('2d', { willReadFrequently: true });
                ctx.drawImage(img, 0, 0);
                var d = ctx.getImageData(0, 0, w, h).data;
                var minX = w, minY = h, maxX = -1, maxY = -1;
                for (var y = 0; y < h; y++) {
                    for (var x = 0; x < w; x++) {
                        var i = (y * w + x) * 4;
                        if (d[i + 3] > 30 && (d[i] * 299 + d[i + 1] * 587 + d[i + 2] * 114) / 1000 < 235) {
                            if (x < minX) minX = x;
                            if (x > maxX) maxX = x;
                            if (y < minY) minY = y;
                            if (y > maxY) maxY = y;
                        }
                    }
                }
                if (maxX < 0) return;
                var pad = Math.round(Math.max(maxX - minX, maxY - minY) * 0.03) + 2;
                var cx = Math.max(0, minX - pad), cy = Math.max(0, minY - pad);
                var cw = Math.min(w - cx, (maxX - minX) + pad * 2);
                var ch = Math.min(h - cy, (maxY - minY) + pad * 2);
                var o = document.createElement('canvas');
                o.width = cw; o.height = ch;
                o.getContext('2d').drawImage(img, cx, cy, cw, ch, 0, 0, cw, ch);
                img.src = o.toDataURL('image/png');
            } catch (e) { /* kalau gagal (mis. cross-origin), tampilkan gambar apa adanya */ }
        }
        function run() {
            document.querySelectorAll('.signatures .sig-space img').forEach(function (img) {
                if (img.complete && img.naturalWidth) trimSignature(img);
                else img.addEventListener('load', function () { trimSignature(img); }, { once: true });
            });
        }
        if (document.readyState === 'complete') run();
        else window.addEventListener('load', run);
    })();
    </script>
</body>
</html>
