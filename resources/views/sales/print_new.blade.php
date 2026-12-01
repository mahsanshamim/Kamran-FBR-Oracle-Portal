<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sales Tax Invoice - {{ $saleMaster['sal_cd'] ?? '' }}</title>
    <style>
        @media print {
            @page {
                margin: 0.3cm;
                size: A4;
            }

            body {
                margin: 0;
                padding: 0;
            }

            .no-print {
                display: none !important;
            }
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            font-size: 9pt;
            line-height: 1.2;
            color: #333335;
            background: #fff;
            padding: 5px 0.5in;
        }

        .invoice-container {
            max-width: 210mm;
            margin: 0 auto;
            padding: 0;
        }

        .header-title {
            font-size: 23pt;
            font-weight: bold;
            margin-bottom: 2px;
            color: #333335;
        }

        .header-address {
            font-size: 8pt;
            margin: 2px 0;
            color: #333335;
        }

        .header-contact {
            font-size: 8pt;
            margin: 3px 0 7px 0;
            color: #333335;
        }

        .header-line {
            width: 100%;
            height: 1px;
            background: #dee2e6;
            margin: 7px 0;
        }

        .header-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 12px;
        }

        .header-left {
            flex: 1 1 auto;
        }

        .header-right {
            width: 120px;
            display: flex;
            align-items: flex-start;
            justify-content: flex-end;
        }

        .print-error {
            margin: 8px 0 10px 0;
            padding: 8px 10px;
            border: 1px solid #dc3545;
            background: #f8d7da;
            color: #842029;
            font-size: 9pt;
            font-weight: bold;
        }

        h1 {
            font-size: 16pt;
            font-weight: bold;
            text-align: center;
            margin: 10px 0;
            color: #000;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        .buyer-info {
            margin-bottom: 10px;
        }

        .buyer-info td {
            vertical-align: top;
            padding: 3px;
        }

        .buyer-info strong {
            font-weight: bold;
        }

        .buyer-label {
            font-size: 9.5pt;
            font-weight: bold;
            margin-bottom: 2px;
        }

        .buyer-field {
            font-size: 9pt;
            margin-bottom: 1px;
        }

        .invoice-details {
            font-size: 9.5pt;
            text-align: justify;
            line-height: 1.5;
        }

        .status-row td {
            border-bottom: 1pt solid black;
            padding: 3px;
            vertical-align: top;
        }

        .items-table th {
            border-bottom: 1pt solid black;
            padding: 2px 3px;
            font-size: 8.5pt;
            font-weight: bold;
            text-align: left;
            vertical-align: top;
        }

        .items-table td {
            border-bottom: 1.5pt solid black;
            padding: 2px 3px;
            font-size: 8.5pt;
            vertical-align: top;
        }

        .items-table th.text-center,
        .items-table td.text-center {
            text-align: center;
        }

        .items-table th.text-right,
        .items-table td.text-right {
            text-align: right;
        }

        .item-desc {
            font-size: 9.5pt;
            font-weight: bold;
        }

        .item-unit {
            font-size: 8.5pt;
        }

        .total-row {
            border-bottom: 1.5pt solid black;
        }

        .total-row td {
            font-weight: bold;
            padding: 2px 3px;
        }

        .footer-meta {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin: 20px 0 5px 0;
        }

        .ntn-line {
            font-size: 9pt;
            font-weight: bold;
            margin: 0;
        }

        .fbr-qr {
            display: flex;
            align-items: flex-start;
            gap: 8px;
            margin-top: 6px;
        }

        .fbr-qr-block {
            text-align: center;
        }

        .fbr-qr-value {
            font-size: 8pt;
            font-weight: bold;
            margin-top: 2px;
        }

        .fbr-qr-block img {
            width: 96px;
            height: 96px;
            display: block;
        }

        .fbr-digital-img {
            width: 96px;
            height: 96px;
            display: block;
            object-fit: contain;
        }

        .fbr-digital-block {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .footer-note {
            text-align: center;
            font-size: 7.5pt;
            color: #333335;
            margin-top: 5px;
        }

        .print-button {
            position: fixed;
            top: 10px;
            right: 10px;
            padding: 10px 20px;
            background: #2a5298;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14pt;
            font-weight: bold;
            z-index: 1000;
        }

        .print-button:hover {
            background: #1e3c72;
        }

        @media print {
            .print-button {
                display: none;
            }
        }
    </style>
</head>

<body>
    @php
        $fbrInvoiceNo = trim((string) ($saleMaster['fbr_inv'] ?? ''));
        $qrData = $fbrInvoiceNo !== '' ? $fbrInvoiceNo : (string) ($saleMaster['sal_cd'] ?? '');
        $qrUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=96x96&data=' . rawurlencode($qrData);
    @endphp

    <button class="print-button no-print" onclick="window.print()">🖨️ Print</button>

    <div class="invoice-container">
        <!-- Header -->
        <div class="header-row">
            <div class="header-left">
                <p class="header-title">SALIM WINDING WORKS</p>
                <p class="header-address">{{ $saleMaster['hsp_desc'] ?? 'N/A' }}, {{ $saleMaster['buy_add1'] ?? $saleMaster['h2_add1'] ?? $saleMaster['add1'] ?? 'N/A' }}</p>
                <p class="header-contact"><strong>NTN/CNIC: 0273063-4</strong></p>
            </div>
            <div class="header-right">
                <div class="fbr-qr">
                    <div class="fbr-digital-block">
                        <img src="{{ asset('fbr_digital.png') }}" alt="FBR Digital" class="fbr-digital-img">
                    </div>
                    <div class="fbr-qr-block">
                        <img src="{{ $qrUrl }}" alt="FBR Invoice QR Code">
                    </div>
                </div>
            </div>
        </div>
        @if (!empty($printError))
            <div class="print-error">{{ $printError }}</div>
        @endif

        <div class="header-line"></div>

        <h1>SALES TAX INVOICE</h1>

        <!-- Buyer Info and Invoice Details -->
        <table class="buyer-info">
            <tr>
                <td style="width: 50%;">
                    <p class="buyer-label">Buyer Information</p><br>
                    <p class="buyer-field"> {{ $saleMaster['name'] ?? 'N/A' }}</p>
                    <p class="buyer-field">{{ $saleMaster['add1'] ?? 'N/A' }}</p>
                    {{-- <p class="buyer-field"><strong>Phone:</strong> {{ $saleMaster['cellno'] ?? 'N/A' }}</p> --}}


                    <p class="buyer-field"><strong>CNIC/NTN:</strong>
                        {{ !empty($saleMaster['ntn']) ? $saleMaster['ntn'] : ($saleMaster['nic'] ?? 'N/A') }}</p>
                    <p class="buyer-field"><strong>Status:</strong> Registered</p>
                </td>
                <td style="width: 50%;">
                    <p class="invoice-details">
                    <p class="buyer-label">Invoice Information</p> <br>
                    <strong>Invoice No:</strong>
                    {{ $saleMaster['p_code'] ?? 'A' }}-{{ $saleMaster['sal_cd'] ?? 'N/A' }}<br>
                    <strong>FBR Invoice No:</strong>
                    {{ $saleMaster['fbr_inv'] != '' ? $fbrInvoiceNo : 'N/A' }}<br>
                    <strong>Date & Time:</strong>
                    {{ !empty($saleMaster['sal_insert_dt'] ?? null) ? date('d-M-Y H:i:s', strtotime($saleMaster['sal_insert_dt'])) : 'N/A' }}<br>
                    <strong>Sales type:</strong> Goods at standard rate</p>
                    {{-- QR moved to header top-right --}}
                </td>
            </tr>
        </table>
        <!-- Status Row -->
        <table>
            <tr class="status-row"><strong></strong>
                <td style="width: 25%;"></td>
                <td style="width: 11%;"></td>
                <td style="width: 8%;"></td>
                <td style="width: 10%;"></td>
                <td style="width: 11%;"></td>
                <td style="width: 10%;"></td>
                <td style="width: 7%;"></td>
                <td style="width: 6%;"></td>
                <td style="width: 6%;"></td>
                <td style="width: 7%;"></td>
            </tr>
        </table>

        <!-- Items Table -->
        <table class="items-table">
            <thead>
                <tr>
                    <th style="width: 24%;">Description</th>
                    <th style="width: 11%;">HS CODE</th>
                    <th style="width: 8%;" class="text-center">PCs</th>
                    <th style="width: 8%;" class="text-center">KG</th>
                    <th style="width: 10%;" class="text-center">RATE</th>
                    <th style="width: 11%;" class="text-right">AMT(Ex ST)</th>
                    <th style="width: 12%;" class="text-right">SALES TAX</th>
                    <th style="width: 6%;" class="text-center">F. TAX</th>
                    <th style="width: 7%;" class="text-center">TOTAL TAX</th>
                    <th style="width: 5%;" class="text-center">FED</th>
                    <th style="width: 7%;" class="text-right">TOTAL</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $totalQty = 0;
                    $totalAmt = 0;
                    $totalTax = 0;
                    $totalExtTax = 0;
                    $totalFTax = 0;
                    $totalFed = 0;
                    $grandTotal = 0;
                    $totalSaldQty = 0;
                @endphp

                @foreach ($saleDetails as $detail)
                    @php
                        $sald_qty = $detail['sald_qty'] ?? 0;
                        $qty = $detail['total_qty2'] ?? 0;
                        $rate = $detail['max_price2'] ?? 0;
                        $amt = $detail['total_amount2'] ?? 0;
                        $tax = $detail['tax2'] ?? 0;
                        $extTax = $detail['total_tax2'] ?? 0;
                        $fTax = $detail['total_atax2'] ?? 0;
                        $fed = 0;
                        $total = $detail['total_aftertax2'] ?? 0;

                        $totalQty += $qty;
                        $totalAmt += $amt;
                        $totalTax += $tax;
                        $totalExtTax += $extTax;
                        $totalFTax += $fTax;
                        $totalFed += $fed;
                        $grandTotal += $total;
                        $totalSaldQty += $sald_qty;
                    @endphp
                    <tr>
                        <td>
                            <p class="item-desc">{{ $detail['prod_desc'] ?? 'N/A' }}</p>
                            {{-- <p class="item-unit"><strong>Unit:</strong></p>
                            <p class="item-unit">{{ $detail['uom2'] ?? 'KG' }}</p>
                            <p class="item-unit"><strong>Sale type:</strong></p>
                            <p class="item-unit">Goods at standard rate (default)</p> --}}
                        </td>
                        <td>{{ $detail['hs_code'] ?? '' }}</td>
                        <td class="text-right">{{ number_format($sald_qty, 2) }}</td>
                        <td class="text-right">{{ number_format($qty, 2) }}</td>
                        <td class="text-right">{{ number_format($rate, 4) }}</td>
                        <td class="text-right">{{ number_format($amt, 2) }}</td>
                        <td class="text-right">{{ number_format($tax, 2) }} (18%)</td>
                        <td class="text-center">{{ number_format($fTax, 2) }}</td>
                        <td class="text-center">{{ number_format($extTax, 2) }}</td>
                        <td class="text-center">{{ number_format($fed, 2) }}</td>
                        <td class="text-right"><strong>{{ number_format($total, 2) }}</strong></td>
                    </tr>
                @endforeach

                <!-- Total Row -->
                <tr class="total-row">
                    <td colspan="1"></td>
                    <td class="text-center"><strong>Total</strong></td>
                    <td class="text-right"><strong>{{ number_format($totalSaldQty, 2) }}</strong></td>
                    <td class="text-right"><strong>{{ number_format($totalQty, 2) }}</strong></td>
                    <td class="text-center"><strong></strong></td>
                    <td class="text-right"><strong>{{ number_format($totalAmt, 2) }}</strong></td>
                    <td class="text-right"><strong>{{ number_format($totalTax, 2) }}</strong></td>
                    <td class="text-center"><strong>{{ number_format($totalFTax, 2) }}</strong></td>
                    <td class="text-center"><strong>{{ number_format($totalExtTax, 2) }}</strong></td>
                    <td class="text-center"><strong>{{ number_format($totalFed, 2) }}</strong></td>
                    <td class="text-right"><strong>{{ number_format($grandTotal, 2) }}</strong></td>
                </tr>
            </tbody>
        </table>

        <!-- Footer Note -->
        <p class="footer-note">This is a computer-generated invoice and does not require signature or stamp.</p>
    </div>
    <script>
        (function() {
            const params = new URLSearchParams(window.location.search);
            if (params.get('auto_print') === '1') {
                window.addEventListener('load', function() {
                    setTimeout(function() {
                        window.print();
                    }, 300);
                });
            }
        })();
    </script>
</body>

</html>
