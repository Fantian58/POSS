<!DOCTYPE html>
<html>
<head>
    <title>Struk Transaksi</title>
    <style>
        @page {
            size: 58mm 100%;
            margin: 2mm;
        }
        
        @media print {
            body {
                font-family: 'Courier New', monospace;
                font-size: 9px;
                line-height: 1.2;
                margin: 0;
                padding: 2mm;
                width: 54mm;
            }
            
            .no-print {
                display: none !important;
            }
        }
        
        body {
            font-family: 'Courier New', monospace;
            font-size: 9px;
            line-height: 1.2;
            margin: 0;
            padding: 2mm;
            width: 54mm;
        }
        
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .bold { font-weight: bold; }
        .mb-1 { margin-bottom: 4px; }
        .mb-2 { margin-bottom: 8px; }
        .mt-1 { margin-top: 4px; }
        .mt-2 { margin-top: 8px; }
        
        .header {
            text-align: center;
            border-bottom: 1px dashed #000;
            padding-bottom: 4px;
            margin-bottom: 4px;
        }
        
        .store-name {
            font-size: 11px;
            font-weight: bold;
            margin-bottom: 2px;
        }
        
        .store-address {
            font-size: 8px;
            line-height: 1.1;
        }
        
        .transaction-info {
            margin-bottom: 4px;
        }
        
        .product-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 4px;
        }
        
        .product-table td {
            padding: 1px 0;
            vertical-align: top;
        }
        
        .product-name {
            width: 60%;
            font-size: 8px;
        }
        
        .product-qty {
            width: 15%;
            text-align: center;
            font-size: 8px;
        }
        
        .product-price {
            width: 25%;
            text-align: right;
            font-size: 8px;
        }
        
        .divider {
            border-top: 1px dashed #000;
            margin: 4px 0;
        }
        
        .total-section {
            margin-bottom: 4px;
        }
        
        .total-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 2px;
            font-size: 8px;
        }
        
        .total-row.bold {
            font-weight: bold;
            font-size: 9px;
        }
        
        .footer {
            text-align: center;
            border-top: 1px dashed #000;
            padding-top: 4px;
            margin-top: 4px;
        }
        
        .thank-you {
            font-size: 8px;
            margin-bottom: 2px;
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
    
    <div class="products">
        @foreach($transaction->transactionDetails as $detail)
            <div class="product-row">
                <div style="display: flex; justify-content: space-between; margin-bottom: 2px;">
                    <div style="width: 60%; font-size: 8px;">{{ $detail->product->name }}</div>
                    <div style="width: 15%; text-align: center; font-size: 8px;">{{ $detail->quantity }}</div>
                    <div style="width: 25%; text-align: right; font-size: 8px;">{{ number_format($detail->subtotal, 0, ',', '.') }}</div>
                </div>
                @if($detail->quantity > 1)
                <div style="text-align: right; font-size: 7px; color: #666;">
                    {{ number_format($detail->price, 0, ',', '.') }} x {{ $detail->quantity }}
                </div>
                @endif
            </div>
        @endforeach
    </div>
    
    <div class="divider"></div>
    
    <div class="total-section">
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
