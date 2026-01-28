<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Cetak Barcode')</title>
    <style>
        body { font-family: Arial, Helvetica, sans-serif; margin: 0; padding: 0; }
        .toolbar {
            position: sticky;
            top: 0;
            background: #fff;
            border-bottom: 1px solid #e5e7eb;
            padding: 12px 16px;
            display: flex;
            gap: 8px;
            align-items: center;
            z-index: 10;
        }
        .btn {
            appearance: none;
            border: 1px solid #d1d5db;
            background: #fff;
            padding: 8px 12px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
        }
        .btn-primary { background: #2563eb; border-color: #2563eb; color: #fff; }
        .btn:active { transform: translateY(1px); }
        @media print {
            .toolbar { display: none; }
            @page { margin: 8mm; }
        }
    </style>
    @stack('styles')
</head>
<body>
    <div class="toolbar">
        <button class="btn btn-primary" onclick="window.print()">Print</button>
        <button class="btn" onclick="window.close()">Tutup</button>
        <div style="margin-left:auto; color:#6b7280; font-size:13px;">
            Gunakan kertas label / A4, lalu print via browser.
        </div>
    </div>

    @yield('content')

    @stack('scripts')
</body>
</html>

