<!DOCTYPE html>
<html>
<head>
    <title>Struk Transaksi</title>
    <style>
        @page {
            size: 80mm 100%;
            margin: 3mm;
        }
        
        @media print {
            body {
                font-family: 'Courier New', monospace;
                font-size: 10px;
                line-height: 1.3;
                margin: 0;
                padding: 3mm;
                width: 74mm;
            }
            
            .no-print {
                display: none !important;
            }
        }
        
        body {
            font-family: 'Courier New', monospace;
            font-size: 10px;
            line-height: 1.3;
            margin: 0;
            padding: 3mm;
            width: 74mm;
        }
        
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .bold { font-weight: bold; }
        .mb-1 { margin-bottom: 6px; }
        .mb-2 { margin-bottom: 10px; }
        .mt-1 { margin-top: 6px; }
        .mt-2 { margin-top: 10px; }
        
        .header {
            text-align: center;
            border-bottom: 1px dashed #000;
            padding-bottom: 6px;
            margin-bottom: 6px;
        }
        
        .store-name {
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 4px;
        }
        
        .store-address {
            font-size: 9px;
            line-height: 1.2;
        }
        
        .transaction-info {
            margin-bottom: 6px;
        }
        
        .divider {
            border-top: 1px dashed #000;
            margin: 6px 0;
        }
        
        .product-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 6px;
        }
        
        .product-table td {
            padding: 2px 0;
            vertical-align: top;
        }
        
        .product-name {
            width: 50%;
            font-size: 9px;
        }
        
        .product-qty {
            width: 15%;
            text-align: center;
            font-size: 9px;
        }
        
        .product-price {
            width: 17%;
            text-align: right;
            font-size: 9px;
        }
        
        .product-subtotal {
            width: 18%;
            text-align: right;
            font-size: 9px;
        }
        
        .total-section {
            margin-bottom: 6px;
        }
        
        .total-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 3px;
            font-size: 9px;
        }
        
        .total-row.bold {
            font-weight: bold;
            font-size: 11px;
        }
        
        .footer {
            text-align: center;
            border-top: 1px dashed #000;
            padding-top: 6px;
            margin-top: 6px;
        }
        
        .thank-you {
            font-size: 9px;
            margin-bottom: 3px;
        }
        
        .disclaimer {
            font-size: 8px;
            color: #666;
            margin-top: 3px;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="store-name">{{ $webSettings['store_name'] }}</div>
        <div class="store-address">
            @if(!empty($webSettings['store_address']))
                {{ $webSettings['store_address'] }}<br>
            @endif
            @if(!empty($webSettings['store_phone']))
                Telp: {{ $webSettings['store_phone'] }}
            @endif
        </div>
    </div>
    
    <div class="transaction-info">
        <div><strong>Kode:</strong> {{ $transaction->transaction_code }}</div>
        <div><strong>Tanggal:</strong> {{ $transaction->transaction_date->format('d/m/Y H:i') }}</div>
        <div><strong>Kasir:</strong> {{ $transaction->user->name }}</div>
    </div>
    
    <div class="divider"></div>
    
    <table class="product-table">
        <thead>
            <tr>
                <td class="product-name"><strong>Produk</strong></td>
                <td class="product-qty"><strong>Qty</strong></td>
                <td class="product-price"><strong>Harga</strong></td>
                <td class="product-subtotal"><strong>Subtotal</strong></td>
            </tr>
        </thead>
        <tbody>
            @foreach($transaction->transactionDetails as $detail)
                <tr>
                    <td class="product-name">{{ $detail->product->name }}</td>
                    <td class="product-qty">{{ $detail->quantity }}</td>
                    <td class="product-price">{{ number_format($detail->price, 0, ',', '.') }}</td>
                    <td class="product-subtotal">{{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    
    <div class="divider"></div>
    
    <div class="total-section">
        <div class="total-row">
            <span>Subtotal:</span>
            <span>{{ number_format($transaction->total_price, 0, ',', '.') }}</span>
        </div>
        <div class="total-row bold">
            <span>TOTAL:</span>
            <span>{{ number_format($transaction->total_price, 0, ',', '.') }}</span>
        </div>
        <div class="total-row">
            <span>Tunai:</span>
            <span>{{ number_format($transaction->payment_amount, 0, ',', '.') }}</span>
        </div>
        <div class="total-row bold">
            <span>Kembali:</span>
            <span>{{ number_format($transaction->change_amount, 0, ',', '.') }}</span>
        </div>
    </div>
    
    <div class="footer">
        <div class="thank-you">{{ $webSettings['receipt_footer'] }}</div>
    </div>
    
    <script>
        window.onload = function() {
            window.print();
        };
    </script>
</body>
</html>
