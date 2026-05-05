<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>FBR Invoice Portal - Invoice Detail</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
      body {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        min-height: 100vh;
      }
      .main-card {
        background: #fff;
        border-radius: 16px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.12);
        overflow: hidden;
      }
      .header-section {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: #fff;
        padding: 1.5rem;
      }
      .soft-card {
        border: 1px solid #eef1ff;
        border-radius: 12px;
        box-shadow: 0 4px 18px rgba(102, 126, 234, 0.08);
      }
      .soft-card .card-header {
        background: #f8f9ff;
        border-bottom: 1px solid #e8ecff;
        font-weight: 600;
      }
      .line-items th {
        background: #f8f9ff;
        border-bottom: 2px solid #667eea;
        font-size: 0.85rem;
        text-transform: uppercase;
      }
      .line-items tbody tr:hover {
        background: #f8f9ff;
      }
      .amount-badge {
        background: #eaf3ff;
        color: #0d6efd;
        border-radius: 8px;
        padding: 0.2rem 0.5rem;
        font-weight: 600;
      }
      .btn-back {
        border-radius: 10px;
      }
      .btn-post {
        background: linear-gradient(135deg, #0d6efd 0%, #5a42d1 100%);
        border: none;
        border-radius: 10px;
        padding: 0.7rem 1.3rem;
      }
      .btn-post:hover {
        filter: brightness(1.05);
      }
      .summary-chip {
        background: rgba(255,255,255,0.2);
        border: 1px solid rgba(255,255,255,0.3);
        border-radius: 10px;
        padding: 0.65rem 0.9rem;
      }
      pre {
        white-space: pre-wrap;
        word-break: break-word;
      }
    </style>
  </head>
  <body>
    <div class="container py-5">
      <div class="main-card">
        <div class="header-section d-flex justify-content-between align-items-center flex-wrap gap-3">
          <div>
            <a href="{{ route('sales.index') }}" class="btn btn-light btn-sm btn-back mb-3"><i class="bi bi-arrow-left"></i> Back to list</a>
            <h1 class="h4 mb-1"><i class="bi bi-file-earmark-text"></i> Invoice Detail</h1>
            <p class="mb-0 opacity-75">Invoice #{{ $header['inv_no'] ?? $header['INV_NO'] ?? 'N/A' }}</p>
          </div>
          <div class="summary-chip text-center">
            <small class="d-block opacity-75">Total Items</small>
            <strong>{{ count($rows) }}</strong>
          </div>
        </div>

        <div class="p-4">
          <div id="fbrAlert" class="alert d-none" role="alert"></div>

          <div class="row g-4 mb-4">
            <div class="col-md-6">
              <div class="card soft-card h-100">
                <div class="card-header"><i class="bi bi-person-vcard"></i> Customer Information</div>
                <div class="card-body">
                  <table class="table table-sm table-borderless mb-0">
                    <tbody>
                      <tr>
                        <th style="width:40%">Customer</th>
                        <td><strong>{{ $header['cust_desc'] ?? $header['CUST_DESC'] ?? '-' }}</strong></td>
                      </tr>
                      <tr>
                        <th>Address</th>
                        <td>{{ $header['cust_address'] ?? $header['CUST_ADDRESS'] ?? '-' }}</td>
                      </tr>
                      <tr>
                        <th>Tax No (STAX)</th>
                        <td>{{ $header['cust_stax_no'] ?? $header['CUST_STAX_NO'] ?? '-' }}</td>
                      </tr>
                      <tr>
                        <th>NTN No</th>
                        <td>{{ $header['cust_ntn_no'] ?? $header['CUST_NTN_NO'] ?? '-' }}</td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>

            <div class="col-md-6">
              <div class="card soft-card h-100">
                <div class="card-header"><i class="bi bi-receipt-cutoff"></i> Invoice Information</div>
                <div class="card-body">
                  <table class="table table-sm table-borderless mb-0">
                    <tbody>
                      <tr>
                        <th style="width:40%">Invoice No</th>
                        <td><strong>{{ $header['inv_no'] ?? $header['INV_NO'] ?? '-' }}</strong></td>
                      </tr>
                      <tr>
                        <th>Invoice Date</th>
                        <td>{{ $header['invd_dt'] ?? $header['INVD_DT'] ?? '-' }}</td>
                      </tr>
                      <tr>
                        <th>Total Items</th>
                        <td>{{ count($rows) }}</td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>

          <div class="card soft-card">
            <div class="card-header"><i class="bi bi-list-ul"></i> Line Items</div>
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-sm align-middle line-items">
                  <thead>
                    <tr>
                      <th>#</th>
                      <th>Item Description</th>
                      <th>HS Code</th>
                      <th class="text-end">Quantity</th>
                      <th class="text-end">Unit Rate</th>
                      <th class="text-end">Amount (Excl)</th>
                      <th class="text-end">GST %</th>
                      <th class="text-end">Tax Amt</th>
                      <th class="text-end">Total (Incl)</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach($rows as $idx => $item)
                      <tr>
                        <td>{{ $idx + 1 }}</td>
                        <td>{{ $item['item_desc'] ?? $item['ITEM_DESC'] ?? '-' }}</td>
                        <td>{{ $item['hs_code'] ?? $item['HS_CODE'] ?? '-' }}</td>
                        <td class="text-end">{{ number_format($item['pm_quantity'] ?? $item['PM_QUANTITY'] ?? 0, 2) }}</td>
                        <td class="text-end">{{ number_format($item['rate'] ?? $item['RATE'] ?? 0, 2) }}</td>
                        <td class="text-end"><span class="amount-badge">{{ number_format($item['inc_amt'] ?? $item['INC_AMT'] ?? 0, 2) }}</span></td>
                        <td class="text-end">{{ $item['pm_gst_pct'] ?? $item['PM_GST_PCT'] ?? 0 }}%</td>
                        <td class="text-end">{{ number_format($item['inv_st_amt'] ?? $item['INV_ST_AMT'] ?? 0, 2) }}</td>
                        <td class="text-end fw-bold text-success">{{ number_format($item['pm_inc_amt'] ?? $item['PM_INC_AMT'] ?? 0, 2) }}</td>
                      </tr>
                    @endforeach
                  </tbody>
                  <tfoot class="table-light fw-bold">
                    <tr>
                      <td colspan="4">TOTAL</td>
                      <td class="text-end">-</td>
                      <td class="text-end">{{ number_format(array_sum(array_map(fn($r) => $r['inc_amt'] ?? $r['INC_AMT'] ?? 0, $rows)), 2) }}</td>
                      <td class="text-end">-</td>
                      <td class="text-end">{{ number_format(array_sum(array_map(fn($r) => $r['inv_st_amt'] ?? $r['INV_ST_AMT'] ?? 0, $rows)), 2) }}</td>
                      <td class="text-end">{{ number_format(array_sum(array_map(fn($r) => $r['pm_inc_amt'] ?? $r['PM_INC_AMT'] ?? 0, $rows)), 2) }}</td>
                    </tr>
                  </tfoot>
                </table>
              </div>
            </div>
          </div>

          <div class="text-center mt-4">
            <button type="button" id="postBtn" class="btn btn-primary btn-lg btn-post" onclick="postToFBR()">
              <i class="bi bi-send"></i>
              <span id="postBtnText">Post to FBR</span>
              <span id="postBtnSpinner" class="spinner-border spinner-border-sm d-none" role="status"></span>
            </button>
          </div>
        </div>
      </div>
    </div>

    <script>
      // Check if invoice already posted on page load
      document.addEventListener('DOMContentLoaded', function() {
        const invNo = '{{ $header["inv_no"] ?? $header["INV_NO"] ?? "" }}';
        fetch(`/sales/${invNo}/check-fbr-status`, {
          method: 'GET',
          headers: {
            'Accept': 'application/json'
          }
        })
        .then(response => response.json())
        .then(data => {
          if (data.fbrPosted) {
            document.getElementById('postBtn').disabled = true;
            document.getElementById('postBtnText').textContent = 'Already Posted to FBR';
            document.getElementById('postBtn').className = 'btn btn-secondary btn-lg btn-post';
          }
        })
        .catch(err => console.log('Could not check FBR status'));
      });

      function postToFBR() {
        const btn = document.getElementById('postBtnText');
        const spinner = document.getElementById('postBtnSpinner');
        const alert = document.getElementById('fbrAlert');
        
        // Show spinner
        btn.classList.add('d-none');
        spinner.classList.remove('d-none');
        alert.classList.add('d-none');

        // Get CSRF token
        const token = document.querySelector('meta[name="csrf-token"]')?.content || '';
        const invNo = '{{ $header["inv_no"] ?? $header["INV_NO"] ?? "" }}';

        fetch(`/sales/${invNo}/post-to-fbr`, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': token,
            'Accept': 'application/json'
          }
        })
        .then(response => response.json())
        .then(data => {
          // Hide spinner
          btn.classList.remove('d-none');
          spinner.classList.add('d-none');

          // Show result
          alert.classList.remove('d-none');
          if (data.success) {
            const fbrInvoiceNo = data?.response?.invoiceNumber
              || data?.response?.INVOICENUMBER
              || invNo;
            alert.className = 'alert alert-success';
            alert.innerHTML = '<strong>Success!</strong> Invoice posted to FBR. Invoice Number: <strong>' + fbrInvoiceNo + '</strong>';
            // Disable button after successful post
            const postBtn = document.getElementById('postBtn');
            postBtn.disabled = true;
            document.getElementById('postBtnText').textContent = 'Already Posted to FBR';
            postBtn.className = 'btn btn-secondary btn-lg btn-post';
          } else if (data.alreadyPosted) {
            alert.className = 'alert alert-warning';
            alert.innerHTML = '<strong>Warning!</strong> ' + data.error;
            // Disable button
            const postBtn = document.getElementById('postBtn');
            postBtn.disabled = true;
            document.getElementById('postBtnText').textContent = 'Already Posted to FBR';
            postBtn.className = 'btn btn-secondary btn-lg btn-post';
          } else {
            alert.className = 'alert alert-danger';
            alert.innerHTML = '<strong>Failed!</strong> ' + (data.error || 'Failed to post invoice to FBR.');
          }
        })
        .catch(error => {
          // Hide spinner
          btn.classList.remove('d-none');
          spinner.classList.add('d-none');

          // Show error
          alert.classList.remove('d-none');
          alert.className = 'alert alert-danger';
          alert.innerHTML = '<strong>Error!</strong> ' + error.message;
        });
      }
    </script>
  </body>
</html>
