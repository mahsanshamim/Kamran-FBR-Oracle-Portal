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
            font-family: 'Segoe UI', Arial, sans-serif;
            font-size: 11pt;
            line-height: 1.4;
            color: #000;
            background: #fff;
            padding: 5px;
        }

        .invoice-container {
            max-width: 210mm;
            margin: 0 auto;
            background: white;
            padding: 5px;
        }

        .header {
            text-align: left;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }

        .header h1 {
            font-size: 16pt;
            font-weight: bold;
            margin-bottom: 3px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .header .address {
            font-size: 9pt;
            margin: 3px 0;
            line-height: 1.3;
        }

        .header .contact {
            font-size: 9pt;
            margin: 3px 0;
        }

        .header .ntn {
            font-size: 10pt;
            font-weight: bold;
            margin-top: 5px;
        }

        .invoice-title {
            text-align: center;
            font-size: 16pt;
            font-weight: bold;
            text-transform: uppercase;
            background: #000;
            color: #fff;
            padding: 8px;
            margin: 15px 0;
            letter-spacing: 2px;
        }

        .info-section {
            display: table;
            width: 100%;
            margin-bottom: 15px;
            border: 1px solid #000;
        }

        .info-row {
            display: table-row;
        }

        .info-cell {
            display: table-cell;
            padding: 5px 10px;
            border: 1px solid #000;
            width: 25%;
        }

        .info-label {
            font-weight: bold;
            background: #f0f0f0;
        }

        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
            border: 2px solid #000;
        }

        .items-table thead {
            background: #000;
            color: #fff;
        }

        .items-table th {
            padding: 8px 5px;
            text-align: left;
            font-size: 9pt;
            font-weight: bold;
            border: 1px solid #000;
        }

        .items-table td {
            padding: 6px 5px;
            border: 1px solid #000;
            font-size: 9pt;
        }

        .items-table tbody tr:nth-child(even) {
            background: #f9f9f9;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .totals-section {
            width: 100%;
            margin-top: 20px;
        }

        .totals-table {
            width: 50%;
            margin-left: auto;
            border: 2px solid #000;
            border-collapse: collapse;
        }

        .totals-table td {
            padding: 8px 10px;
            border: 1px solid #000;
        }

        .totals-table .label {
            font-weight: bold;
            background: #f0f0f0;
            width: 60%;
        }

        .totals-table .value {
            text-align: right;
            width: 40%;
        }

        .totals-table .grand-total {
            background: #000;
            color: #fff;
            font-weight: bold;
            font-size: 12pt;
        }

        .footer {
            margin-top: 30px;
            padding-top: 15px;
            border-top: 2px solid #000;
            font-size: 9pt;
        }

        .signature-section {
            display: flex;
            justify-content: space-between;
            margin-top: 50px;
        }

        .signature-box {
            width: 30%;
            text-align: center;
        }

        .signature-line {
            border-top: 1px solid #000;
            margin-top: 40px;
            padding-top: 5px;
            font-weight: bold;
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

        .bold {
            font-weight: bold;
        }
    </style>
</head>
<body>
    <button class="print-button no-print" onclick="window.print()">🖨️ Print</button>

    <div class="invoice-container">
        <!-- Header -->
        <div class="header">
            <h1>SALIM WINDING WORKS (PRIVATE) LIMITED</h1>
            <p class="address">29, OVERSEAS CO-OPERATIVE HOUSING SOCIETY, BLOCK 7/8, Karachi East, Karachi, SINDH</p>
            <p class="contact">Phone: 0300-8267292 &nbsp;&nbsp;&nbsp; Mobile: 0300-8267292 &nbsp;&nbsp;&nbsp; Email: info@salimww.com.pk</p>
            <p class="ntn">NTN/CNIC: 6454281-6</p>
        </div>

        <!-- Invoice Title -->
        <div class="invoice-title">
            TAX INVOICE
        </div>

        <!-- Invoice Information -->
        <div class="info-section">
            <div class="info-row">
                <div class="info-cell info-label">Invoice No:</div>
                <div class="info-cell">{{ $saleMaster['sal_cd'] ?? '-' }}</div>
                <div class="info-cell info-label">Date:</div>
                <div class="info-cell">{{ isset($saleMaster['sal_date']) ? date('d-M-Y', strtotime($saleMaster['sal_date'])) : '-' }}</div>
            </div>
            <div class="info-row">
                <div class="info-cell info-label">Customer Code:</div>
                <div class="info-cell">{{ $saleMaster['cus_cd'] ?? '-' }}</div>
                <div class="info-cell info-label">Customer Name:</div>
                <div class="info-cell">{{ $saleMaster['cmp_desc'] ?? '-' }}</div>
            </div>
            <div class="info-row">
                <div class="info-cell info-label">Invoice Name:</div>
                <div class="info-cell">{{ $saleMaster['name'] ?? '-' }}</div>
                <div class="info-cell info-label">Address:</div>
                <div class="info-cell">{{ $saleMaster['nicname'] ?? '-' }}</div>
            </div>
            <div class="info-row">
                <div class="info-cell info-label">NIC:</div>
                <div class="info-cell">{{ $saleMaster['nic'] ?? '-' }}</div>
                <div class="info-cell info-label">HSP Code:</div>
                <div class="info-cell">{{ $saleMaster['hsp_code'] ?? '-' }}</div>
            </div>
        </div>

        <!-- Items Table -->
        <table class="items-table">
            <thead>
                <tr>
                    <th style="width: 5%;">S.No</th>
                    <th style="width: 10%;">Product Code</th>
                    <th style="width: 25%;">Product Description</th>
                    <th style="width: 10%;">Shadow Code</th>
                    <th style="width: 8%;" class="text-right">Qty</th>
                    <th style="width: 10%;" class="text-right">Rate</th>
                    <th style="width: 12%;" class="text-right">Amount</th>
                    <th style="width: 10%;" class="text-right">Tax</th>
                    <th style="width: 10%;" class="text-right">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($saleDetails as $index => $item)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $item['prod_cd'] ?? '-' }}</td>
                    <td>{{ $item['prod_desc'] ?? '-' }}</td>
                    <td>{{ $item['shadow_cd'] ?? '-' }}</td>
                    <td class="text-right">{{ number_format($item['total_qty2'] ?? 0, 2) }}</td>
                    <td class="text-right">{{ number_format($item['max_rate'] ?? 0, 2) }}</td>
                    <td class="text-right">{{ number_format($item['total_amt2'] ?? 0, 2) }}</td>
                    <td class="text-right">{{ number_format($item['total_tax2'] ?? 0, 2) }}</td>
                    <td class="text-right">{{ number_format($item['total_aftertax2'] ?? 0, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Totals Section -->
        <div class="totals-section">
            <table class="totals-table">
                <tr>
                    <td class="label">Sub Total:</td>
                    <td class="value">{{ number_format(array_sum(array_column($saleDetails, 'total_amt2')), 2) }}</td>
                </tr>
                <tr>
                    <td class="label">Tax Amount:</td>
                    <td class="value">{{ number_format(array_sum(array_column($saleDetails, 'tax2')), 2) }}</td>
                </tr>
                <tr>
                    <td class="label">Additional Tax:</td>
                    <td class="value">{{ number_format(array_sum(array_column($saleDetails, 'total_atax2')), 2) }}</td>
                </tr>
                <tr>
                    <td class="label">Total Tax:</td>
                    <td class="value">{{ number_format(array_sum(array_column($saleDetails, 'total_tax2')), 2) }}</td>
                </tr>
                <tr class="grand-total">
                    <td class="label">GRAND TOTAL:</td>
                    <td class="value">{{ number_format(array_sum(array_column($saleDetails, 'total_aftertax')), 2) }}</td>
                </tr>
            </table>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p><strong>Terms & Conditions:</strong></p>
            <p>1. Goods once sold will not be taken back or exchanged.</p>
            <p>2. All disputes are subject to local jurisdiction only.</p>
            <p>3. Payment should be made within the credit period.</p>
        </div>

        <!-- Signature Section -->
        <div class="signature-section">
            <div class="signature-box">
                <div class="signature-line">Prepared By</div>
            </div>
            <div class="signature-box">
                <div class="signature-line">Checked By</div>
            </div>
            <div class="signature-box">
                <div class="signature-line">Authorized Signature</div>
            </div>
        </div>
    </div>

    <script>
        // Auto-print when page loads (optional)
        // window.onload = function() { window.print(); };
    </script>
</body>
</html>
