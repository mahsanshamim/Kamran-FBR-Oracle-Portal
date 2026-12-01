<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>FBR Invoice Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #f5f7fa;
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .main-container {
            width: 100%;
            margin: 0;
            padding: 1rem 1.5rem;
        }

        .header-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: #1e3c72;
            margin-bottom: 1rem;
            padding: 0.75rem 0;
            border-bottom: 2px solid #e8ecef;
        }

        .header-section h1 {
            font-size: 1.4rem;
            font-weight: 700;
            margin: 0;
            text-shadow: none;
        }

        .header-section p {
            font-size: 0.85rem;
            opacity: 0.7;
            color: #5a6c7d;
            margin: 0;
        }

        .search-card {
            background: white;
            border-radius: 8px;
            padding: 1rem 1.25rem;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
            border: 1px solid #e8ecef;
            margin-bottom: 1rem;
        }

        .search-form {
            display: grid;
            grid-template-columns: 1fr auto auto;
            gap: 1rem;
            align-items: end;
        }

        .form-group {
            width: 100%;
            max-width: 500px;
        }

        .form-label {
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 0.4rem;
            display: block;
            font-size: 0.9rem;
        }

        .form-input {
            width: 100%;
            padding: 0.7rem 1rem;
            border: 2px solid #d1d9e0;
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.2s ease;
            background: #f8f9fa;
        }

        .form-input:hover {
            border-color: #a8b4c0;
            background: #fff;
        }

        .form-input:focus {
            outline: none;
            border-color: #2a5298;
            box-shadow: 0 0 0 4px rgba(42, 82, 152, 0.1);
        }

        .btn-search {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            color: white;
            border: none;
            padding: 0.7rem 2rem;
            border-radius: 8px;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.2s ease;
            white-space: nowrap;
            min-width: 150px;
        }

        .btn-search:hover:not(:disabled) {
            background: linear-gradient(135deg, #2a5298 0%, #1e3c72 100%);
            box-shadow: 0 4px 12px rgba(42, 82, 152, 0.3);
        }

        .btn-delivered {
            background: linear-gradient(135deg, #27ae60 0%, #229954 100%);
            color: white;
            border: none;
            padding: 0.7rem 2rem;
            border-radius: 8px;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.2s ease;
            white-space: nowrap;
            min-width: 150px;
        }

        .btn-delivered:hover:not(:disabled) {
            background: linear-gradient(135deg, #229954 0%, #27ae60 100%);
            box-shadow: 0 4px 12px rgba(39, 174, 96, 0.3);
        }

        .btn-delivered:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        .btn-search:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        .alert {
            border-radius: 8px;
            border: none;
            padding: 0.75rem 1rem;
            margin-top: 0.75rem;
        }

        .alert-danger {
            background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);
            color: white;
        }

        .alert-success {
            background: linear-gradient(135deg, #27ae60 0%, #229954 100%);
            color: white;
        }

        .results-container {
            animation: fadeInUp 0.6s ease-out 0.4s backwards;
        }

        .data-card {
            background: white;
            border-radius: 8px;
            padding: 0;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
            border: 1px solid #e8ecef;
            margin-bottom: 1rem;
            overflow: hidden;
        }

        .card-header-custom {
            background: #2c3e50;
            color: white;
            padding: 0.75rem 1.25rem;
            font-size: 1rem;
            font-weight: 600;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 3px solid #1e3c72;
        }

        .badge-custom {
            background: rgba(255, 255, 255, 0.2);
            padding: 0.4rem 0.9rem;
            border-radius: 6px;
            font-size: 0.9rem;
            font-weight: 500;
        }

        .totals-summary {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 0.75rem;
            margin-bottom: 1rem;
        }
        .total-card {
            background: white;
            border-radius: 8px;
            padding: 1rem;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
            border: 1px solid #e8ecef;
            border-left: 4px solid;
            transition: box-shadow 0.2s ease;
        }

        .total-card:hover {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .total-card.primary {
            border-color: #2a5298;
            background: linear-gradient(to bottom, #ffffff 0%, #f8f9fd 100%);
        }

        .total-card.success {
            border-color: #27ae60;
            background: linear-gradient(to bottom, #ffffff 0%, #f1f9f4 100%);
        }

        .total-card.warning {
            border-color: #e67e22;
            background: linear-gradient(to bottom, #ffffff 0%, #fef5f1 100%);
        }

        .total-card.info {
            border-color: #3498db;
            background: linear-gradient(to bottom, #ffffff 0%, #f0f7fc 100%);
        }

        .total-card.secondary {
            border-color: #7f8c8d;
            background: linear-gradient(to bottom, #ffffff 0%, #f6f8f9 100%);
        }

        .total-card.danger {
            border-color: #c0392b;
            background: linear-gradient(to bottom, #ffffff 0%, #fdf3f2 100%);
        }

        .total-label {
            font-size: 0.75rem;
            color: #5a6c7d;
            font-weight: 600;
            margin-bottom: 0.4rem;
            display: flex;
            align-items: center;
            gap: 0.3rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .total-value {
            font-size: 1.35rem;
            font-weight: 700;
            color: #1a252f;
            line-height: 1.2;
        }

        .total-sub {
            font-size: 0.75rem;
            color: #a0aec0;
            margin-top: 0.2rem;
        }

        .table-wrapper {
            padding: 0.75rem;
        }

        .info-table {
            width: 100%;
            margin: 0;
        }

        .info-table tr {
            border-bottom: 1px solid #f0f3f7;
        }

        .info-table tr:last-child {
            border-bottom: none;
        }

        .info-table th {
            padding: 0.75rem 1rem;
            font-weight: 600;
            color: #2c3e50;
            background: #f8f9fb;
            width: 20%;
            font-size: 0.9rem;
        }

        .info-table td {
            padding: 0.75rem 1rem;
            color: #495057;
            font-size: 0.95rem;
        }

        .detail-table {
            width: 100%;
            margin: 0;
        }

        .detail-table thead th {
            background: #2c3e50;
            color: white;
            padding: 0.75rem 0.85rem;
            font-weight: 600;
            text-align: left;
            position: sticky;
            top: 0;
            z-index: 10;
            font-size: 0.9rem;
            white-space: nowrap;
        }

        .detail-table tbody tr {
            border-bottom: 1px solid #f0f3f7;
            transition: all 0.2s ease;
        }

        .detail-table tbody tr:hover {
            background: #f8f9fb;
        }

        .detail-table tbody td {
            padding: 0.7rem 0.85rem;
            color: #495057;
            font-size: 0.9rem;
        }

        .detail-table tfoot {
            background: #f8f9fb;
            font-weight: 600;
        }

        .detail-table tfoot td {
            padding: 0.75rem 0.85rem;
            color: #2c3e50;
            font-size: 0.95rem;
        }

        .text-end {
            text-align: right;
        }

        .empty-state {
            text-align: center;
            padding: 3rem 1rem;
            color: #adb5bd;
        }

        .empty-state i {
            font-size: 4rem;
            margin-bottom: 1rem;
            opacity: 0.5;
        }

        .spinner {
            border: 3px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            border-top: 3px solid white;
            width: 20px;
            height: 20px;
            animation: spin 0.8s linear infinite;
            display: inline-block;
            margin-left: 0.5rem;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 1200px) {
            .totals-summary {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .main-container {
                padding: 0.75rem;
            }

            .search-form {
                grid-template-columns: 1fr;
            }

            .form-group {
                max-width: 100%;
            }

            .btn-search,
            .btn-delivered {
                width: 100%;
            }

            .header-section {
                flex-direction: column;
                align-items: flex-start;
                padding: 0.5rem 0;
            }

            .header-section h1 {
                font-size: 1.25rem;
            }

            .totals-summary {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>
    <div id="app" class="main-container">
        <div class="header-section">
            <div>
                <h1><i class="bi bi-receipt-cutoff"></i> FBR Invoice Portal</h1>
            </div>
            <div class="d-flex align-items-center gap-2">
                <div style="display:flex;flex-direction:column;align-items:flex-end;line-height:1.1;">
                    <span class="text-muted">Welcome, {{ session('user_name', 'User') }}</span>
                    <span class="text-muted">Site: {{ session('hsp_code', 'User') }}</span>
                </div>
                <form action="{{ route('logout') }}" method="POST" style="margin:0;">
                    @csrf
                    <button type="submit" class="btn btn-outline-secondary btn-sm">Logout</button>
                </form>
            </div>
            <p>Search and view sale invoices</p>
        </div>

        <div class="search-card">
            <form @submit.prevent="searchInvoice" class="search-form">
                <div class="form-group">
                    <label for="invoice_no" class="form-label">
                        <i class="bi bi-search"></i> Invoice Number
                    </label>
                    <input type="text" id="invoice_no" v-model="invoiceNo" class="form-input"
                        placeholder="Enter invoice number (SAL_CD)" :disabled="loading" ref="invoiceInput">
                </div>
                <button type="submit" class="btn-search" :disabled="loading || !invoiceNo.trim()">
                    <span v-if="!loading">
                        <i class="bi bi-search"></i> Search Invoice
                    </span>
                    <span v-else>
                        Searching<span class="spinner"></span>
                    </span>
                </button>
                <button type="button" class="btn-delivered" @click="showDelivered" :disabled="loading">
                    <i class="bi bi-truck"></i> Delivered
                </button>
            </form>

            <div v-if="error" class="alert alert-danger">
                <i class="bi bi-exclamation-triangle-fill"></i> @{{ error }}
            </div>
        </div>

        <div v-if="saleMaster" class="results-container">
            <!-- Sale Master Card -->
            <div class="data-card">
                <div class="card-header-custom">
                    <span><i class="bi bi-file-earmark-text"></i> Sale Master</span>
                    <span class="badge-custom">Invoice: @{{ saleMaster.sal_cd }}</span>
                </div>
                <div class="table-wrapper">
                    <table class="info-table">
                        <tbody>
                            <tr>
                                <th><i class="bi bi-building"></i> HSP DESC</th>
                                <td>@{{ saleMaster.hsp_desc }}</td>
                                <th><i class="bi bi-receipt"></i> Sale Code</th>
                                <td>@{{ saleMaster.sal_cd }}</td>
                            </tr>
                            <tr>
                                <th><i class="bi bi-calendar-event"></i> Sale Date</th>
                                <td>@{{ formatDate(saleMaster.sal_date) }}</td>
                                <th><i class="bi bi-person-badge"></i> Customer Code</th>
                                <td>@{{ saleMaster.cus_cd }}</td>
                            </tr>
                            <tr>
                                <th><i class="bi bi-building-fill"></i> Sale Invoice Customer Name</th>
                                <td>@{{ saleMaster.name || '-' }}</td>
                                <th><i class="bi bi-person-circle"></i> Customer Name</th>
                                <td>@{{ saleMaster.cmp_desc || '-' }}</td>
                            </tr>
                            <tr>
                                <th><i class="bi bi-file-text"></i> NTN</th>
                                <td>@{{ saleMaster.ntn || '-' }}</td>
                                <th><i class="bi bi-file-text"></i> STRN</th>
                                <td>@{{ saleMaster.strn || '-' }}</td>
                            </tr>
                            <tr>
                                <th><i class="bi bi-card-text"></i> NIC</th>
                                <td>@{{ saleMaster.nic || '-' }}</td>
                                <th><i class="bi bi-geo-alt"></i> Customer Address</th>
                                <td>@{{ saleMaster.add1 || '-' }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Totals Summary -->
            <div class="totals-summary">
                <div class="total-card primary">
                    <div class="total-label">
                        <i class="bi bi-cash-stack"></i> Total Amount
                    </div>
                    <div class="total-value">@{{ formatNumber(totalAmount, 2) }}</div>
                    <div class="total-sub">Amount</div>
                </div>

                <div class="total-card success">
                    <div class="total-label">
                        <i class="bi bi-percent"></i> Tax
                    </div>
                    <div class="total-value">@{{ formatNumber(totalTaxBase, 2) }}</div>
                    <div class="total-sub">Tax</div>
                </div>

                <div class="total-card warning">
                    <div class="total-label">
                        <i class="bi bi-calculator"></i> ATax
                    </div>
                    <div class="total-value">@{{ formatNumber(totalATax, 2) }}</div>
                    <div class="total-sub">Additional Tax</div>
                </div>

                <div class="total-card info">
                    <div class="total-label">
                        <i class="bi bi-receipt"></i> TTax
                    </div>
                    <div class="total-value">@{{ formatNumber(totalTax, 2) }}</div>
                    <div class="total-sub">Total Tax</div>
                </div>

                <div class="total-card secondary">
                    <div class="total-label">
                        <i class="bi bi-box-seam"></i> Qty
                    </div>
                    <div class="total-value">@{{ formatNumber(totalQty, 2) }}</div>
                    <div class="total-sub">Quantity</div>
                </div>

                <div class="total-card danger">
                    <div class="total-label">
                        <i class="bi bi-currency-dollar"></i> AfterTax
                    </div>
                    <div class="total-value">@{{ formatNumber(totalAfterTax, 2) }}</div>
                    <div class="total-sub">After Tax</div>
                </div>
            </div>

            <div class="totals-summary">
                <div class="total-card primary">
                    <div class="total-label">
                        <i class="bi bi-cash-stack"></i> Total Amount2
                    </div>
                    <div class="total-value">@{{ formatNumber(totalAmount2, 2) }}</div>
                    <div class="total-sub">Amount2</div>
                </div>

                <div class="total-card success">
                    <div class="total-label">
                        <i class="bi bi-percent"></i> Tax2
                    </div>
                    <div class="total-value">@{{ formatNumber(totalTax2, 2) }}</div>
                    <div class="total-sub">Tax2</div>
                </div>

                <div class="total-card warning">
                    <div class="total-label">
                        <i class="bi bi-calculator"></i> ATax2
                    </div>
                    <div class="total-value">@{{ formatNumber(totalATax2, 2) }}</div>
                    <div class="total-sub">Additional Tax2</div>
                </div>

                <div class="total-card info">
                    <div class="total-label">
                        <i class="bi bi-receipt"></i> TTax2
                    </div>
                    <div class="total-value">@{{ formatNumber(totalTax2Final, 2) }}</div>
                    <div class="total-sub">Total Tax2</div>
                </div>

                <div class="total-card secondary">
                    <div class="total-label">
                        <i class="bi bi-box-seam"></i> Qty2
                    </div>
                    <div class="total-value">@{{ formatNumber(totalQty2, 2) }}</div>
                    <div class="total-sub">Quantity2</div>
                </div>

                <div class="total-card danger">
                    <div class="total-label">
                        <i class="bi bi-currency-dollar"></i> AfterTax2
                    </div>
                    <div class="total-value">@{{ formatNumber(totalAfterTax2, 2) }}</div>
                    <div class="total-sub">After Tax2</div>
                </div>
            </div>

            <!-- Sale Details Card -->
            <div class="data-card">
                <div class="card-header-custom">
                    <div>
                        <i class="bi bi-list-ul"></i> Sale Detail Items
                        <span class="badge-custom" style="margin-left: 1rem;">@{{ saleDetails.length }} items</span>
                    </div>
                    <div style="display: flex; gap: 1.5rem; font-size: 0.9rem;">
                        <span><i class="bi bi-cash"></i> Amt: @{{ formatNumber(totalAmount, 2) }}</span>
                        <span><i class="bi bi-receipt"></i> After Tax: @{{ formatNumber(totalAfterTax, 2) }}</span>
                    </div>
                </div>
                <div class="table-wrapper">
                    <div v-if="saleDetails.length > 0" style="overflow-x: auto;">
                        <table class="detail-table">
                            <thead>
                                <tr>
                                    <th>P Code</th>
                                    <th>Product Desc</th>
                                    <th>Shadow Code</th>
                                    <th>Shadow Desc</th>
                                    <th class="text-end">Qty</th>
                                    <th class="text-end">Max Rate</th>
                                    <th class="text-end">Total Amt</th>
                                    <th class="text-end">Tax</th>
                                    <th class="text-end">Additional Tax</th>
                                    <th class="text-end">Total Tax</th>
                                    <th class="text-end">After Tax</th>
                                    <th>UOM2</th>
                                    <th>Desc2</th>
                                    <th class="text-end">Qty2</th>
                                    <th class="text-end">Price2</th>
                                    <th class="text-end">Amount2</th>
                                    <th class="text-end">Tax2</th>
                                    <th class="text-end">Additional Tax 2</th>
                                    <th class="text-end">Total Tax 2</th>
                                    <th class="text-end">After Tax 2</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="(item, idx) in saleDetails" :key="idx">
                                    <td>@{{ item.prod_cd || '-' }}</td>
                                    <td>@{{ item.prod_desc || '-' }}</td>
                                    <td>@{{ item.shadow_cd || '-' }}</td>
                                    <td>@{{ item.prodd_desc || '-' }}</td>
                                    <td class="text-end">@{{ formatNumber(item.total_qty, 4) }}</td>
                                    <td class="text-end">@{{ formatNumber(item.max_rate, 4) }}</td>
                                    <td class="text-end">@{{ formatNumber(item.total_amt, 2) }}</td>
                                    <td class="text-end">@{{ formatNumber(item.tax, 2) }}</td>
                                    <td class="text-end">@{{ formatNumber(item.total_atax, 2) }}</td>
                                    <td class="text-end">@{{ formatNumber(item.total_tax, 2) }}</td>

                                    <td class="text-end">@{{ formatNumber(item.total_aftertax, 2) }}</td>
                                    <td>@{{ item.uom2 || '-' }}</td>
                                    <td>@{{ item.desc2 || '-' }}</td>
                                    <td class="text-end">@{{ formatNumber(item.total_qty2, 4) }}</td>
                                    <td class="text-end">@{{ formatNumber(item.max_price2, 4) }}</td>
                                    <td class="text-end">@{{ formatNumber(item.total_amount2, 2) }}</td>
                                    <td class="text-end">@{{ formatNumber(item.tax2, 2) }}</td>
                                    <td class="text-end">@{{ formatNumber(item.total_atax2, 2) }}</td>
                                    <td class="text-end">@{{ formatNumber(item.total_tax2, 2) }}</td>
                                    <td class="text-end">@{{ formatNumber(item.total_aftertax2, 2) }}</td>
                                </tr>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="4" class="text-end"><strong>TOTALS</strong></td>
                                    <td class="text-end"><strong>@{{ formatNumber(totalQty, 4) }}</strong></td>
                                    <td></td>
                                    <td class="text-end"><strong>@{{ formatNumber(totalAmount, 2) }}</strong></td>
                                    <td class="text-end"><strong>@{{ formatNumber(totalTaxBase, 2) }}</strong></td>
                                    <td class="text-end"><strong>@{{ formatNumber(totalATax, 2) }}</strong></td>
                                    <td class="text-end"><strong>@{{ formatNumber(totalTax, 2) }}</strong></td>
                                    <td class="text-end"><strong>@{{ formatNumber(totalAfterTax, 2) }}</strong></td>
                                    <td colspan="2"></td>
                                    <td class="text-end"><strong>@{{ formatNumber(totalQty2, 4) }}</strong></td>
                                    <td></td>
                                    <td class="text-end"><strong>@{{ formatNumber(totalAmount2, 2) }}</strong></td>
                                    <td class="text-end"><strong>@{{ formatNumber(totalTax2, 2) }}</strong></td>
                                    <td class="text-end"><strong>@{{ formatNumber(totalATax2, 2) }}</strong></td>
                                    <td class="text-end"><strong>@{{ formatNumber(totalTax2Final, 2) }}</strong></td>
                                    <td class="text-end"><strong>@{{ formatNumber(totalAfterTax2, 2) }}</strong></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                    <div v-else class="empty-state">
                        <i class="bi bi-inbox"></i>
                        <p>No detail items found for this invoice.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/vue@3.3.4/dist/vue.global.prod.js"></script>
    <script>
        const {
            createApp
        } = Vue;

        createApp({
            data() {
                return {
                    invoiceNo: '',
                    saleMaster: null,
                    saleDetails: [],
                    loading: false,
                    error: null
                };
            },
            computed: {
                totalQty() {
                    return this.saleDetails.reduce((sum, item) => sum + parseFloat(item.total_qty || 0), 0);
                },
                totalAmount() {
                    return this.saleDetails.reduce((sum, item) => sum + parseFloat(item.total_amt || 0), 0);
                },
                totalTaxBase() {
                    return this.saleDetails.reduce((sum, item) => sum + parseFloat(item.tax || 0), 0);
                },
                totalATax() {
                    return this.saleDetails.reduce((sum, item) => sum + parseFloat(item.total_atax || 0), 0);
                },
                totalTax() {
                    return this.saleDetails.reduce((sum, item) => sum + parseFloat(item.total_tax || 0), 0);
                },
                totalAfterTax() {
                    return this.saleDetails.reduce((sum, item) => sum + parseFloat(item.total_aftertax || 0), 0);
                },
                totalQty2() {
                    return this.saleDetails.reduce((sum, item) => sum + parseFloat(item.total_qty2 || 0), 0);
                },
                totalAmount2() {
                    return this.saleDetails.reduce((sum, item) => sum + parseFloat(item.total_amount2 || 0), 0);
                },
                totalTax2() {
                    return this.saleDetails.reduce((sum, item) => sum + parseFloat(item.tax2 || 0), 0);
                },
                totalATax2() {
                    return this.saleDetails.reduce((sum, item) => sum + parseFloat(item.total_atax2 || 0), 0);
                },
                totalTax2Final() {
                    return this.saleDetails.reduce((sum, item) => sum + parseFloat(item.total_tax2 || 0), 0);
                },
                totalAfterTax2() {
                    return this.saleDetails.reduce((sum, item) => sum + parseFloat(item.total_aftertax2 || 0), 0);
                }
            },
            mounted() {
                // Auto-focus on invoice input when page loads
                this.$refs.invoiceInput.focus();
            },
            methods: {
                showDelivered() {
                    if (!this.invoiceNo.trim()) {
                        this.error = 'Please enter an invoice number first.';
                        return;
                    }

                    const printWindow = window.open('', '_blank', 'width=1000,height=800');
                    if (!printWindow) {
                        this.error = 'Popup blocked. Please allow popups for this site and try again.';
                        return;
                    }
                    printWindow.document.write('<p style="font-family: Arial, sans-serif; padding: 20px;">Posting invoice to FBR, please wait...</p>');
                    
                    this.loading = true;
                    this.error = '';

                    // Call postToFBR API first
                    fetch('/api/post-to-fbr', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        },
                        body: JSON.stringify({ invoice_no: this.invoiceNo })
                    })
                    .then(async response => {
                        let data = {};
                        try {
                            data = await response.json();
                        } catch (e) {
                            data = {};
                        }

                        if (!response.ok || data.success !== true) {
                            const errorMessage = data.error || data.response?.validationResponse?.message || `Failed to post invoice to FBR (HTTP ${response.status}).`;
                            this.error = 'Error posting to FBR: ' + errorMessage;
                        }
                    })
                    .catch(error => {
                        this.error = 'Error posting to FBR: ' + error.message;
                    })
                    .finally(() => {
                        this.loading = false;
                        const url = `/print-invoice?invoice_no=${encodeURIComponent(this.invoiceNo)}&auto_print=1`;
                        printWindow.location.href = url;
                    });
                },
                async searchInvoice() {
                    if (!this.invoiceNo.trim()) {
                        this.error = 'Please enter an invoice number.';
                        return;
                    }

                    this.loading = true;
                    this.error = null;
                    this.saleMaster = null;
                    this.saleDetails = [];

                    try {
                        const response = await fetch('/api/search-invoice', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')
                                    .content
                            },
                            body: JSON.stringify({
                                invoice_no: this.invoiceNo
                            })
                        });

                        const data = await response.json();

                        if (data.success) {
                            this.saleMaster = data.data.saleMaster;
                            this.saleDetails = data.data.saleDetails;
                        } else {
                            this.error = data.error || 'An error occurred.';
                        }
                    } catch (err) {
                        this.error = 'Failed to fetch invoice data. Please try again.';
                        console.error(err);
                    } finally {
                        this.loading = false;
                    }
                },
                formatDate(dateString) {
                    if (!dateString) return '-';
                    const date = new Date(dateString);
                    return date.toLocaleString('en-US', {
                        year: 'numeric',
                        month: 'short',
                        day: 'numeric',
                        hour: '2-digit',
                        minute: '2-digit'
                    });
                },
                formatNumber(value, decimals = 2) {
                    if (value === null || value === undefined) return '-';
                    return parseFloat(value).toLocaleString('en-US', {
                        minimumFractionDigits: decimals,
                        maximumFractionDigits: decimals
                    });
                }
            }
        }).mount('#app');
    </script>
</body>

</html>
