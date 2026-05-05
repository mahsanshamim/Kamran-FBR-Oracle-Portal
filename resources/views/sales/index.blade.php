<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>FBR Invoice Portal - Sales</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
      body {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        min-height: 100vh;
      }
      .main-card {
        background: white;
        border-radius: 15px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.1);
      }
      .header-section {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 2rem;
        border-radius: 15px 15px 0 0;
      }
      .search-box {
        background: white;
        border-radius: 10px;
        padding: 1rem;
        margin-bottom: 1.5rem;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
      }
      .table-container {
        padding: 1.5rem;
      }
      .table thead th {
        background: #f8f9fa;
        border-bottom: 2px solid #667eea;
        color: #495057;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.85rem;
        padding: 1rem 0.75rem;
      }
      .table tbody tr {
        transition: all 0.3s ease;
      }
      .table tbody tr:hover {
        background-color: #f8f9ff;
        transform: scale(1.01);
        box-shadow: 0 2px 8px rgba(102, 126, 234, 0.1);
      }
      .btn-view {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        border-radius: 8px;
        padding: 0.4rem 1rem;
        color: white;
        transition: all 0.3s ease;
      }
      .btn-view:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
        color: white;
      }
      .stats-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 10px;
        padding: 1rem;
        margin-bottom: 1rem;
      }
      .badge-amount {
        background: #e3f2fd;
        color: #1976d2;
        padding: 0.35rem 0.6rem;
        border-radius: 6px;
        font-weight: 600;
      }
      .pagination {
        margin: 0;
      }
      .pagination .page-link {
        color: #667eea;
        border: 1px solid #dee2e6;
        border-radius: 6px;
        margin: 0 2px;
        transition: all 0.3s ease;
      }
      .pagination .page-link:hover {
        background: #667eea;
        color: white;
        border-color: #667eea;
      }
      .pagination .page-item.active .page-link {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-color: #667eea;
      }
    </style>
  </head>
  <body>
    <div class="container py-5">
      <div class="main-card">
        <!-- Header Section -->
        <div class="header-section">
          <div class="d-flex justify-content-between align-items-center">
            <div>
              <h1 class="h3 mb-1"><i class="bi bi-receipt"></i> FBR Invoice Portal</h1>
              <p class="mb-0 opacity-75">Sales Invoice Management System</p>
            </div>
            <div class="text-end">
              <div class="stats-card d-inline-block">
                <small class="d-block opacity-75">Total Invoices</small>
                <h4 class="mb-0">{{ $rows->total() }}</h4>
              </div>
            </div>
          </div>
        </div>

        <!-- Search & Filter Section -->
        <div class="table-container">
          <div class="search-box">
            <div class="row align-items-center">
              <div class="col-md-6">
                <div class="input-group">
                  <span class="input-group-text bg-white border-end-0">
                    <i class="bi bi-search text-muted"></i>
                  </span>
                  <input type="text" id="searchInput" class="form-control border-start-0" placeholder="Search by invoice, customer, or amount...">
                </div>
              </div>
              <div class="col-md-3 text-center">
                <select id="perPageSelect" class="form-select form-select-sm" onchange="changePerPage()">
                  <option value="10" {{ request('per_page') == 10 ? 'selected' : '' }}>10 per page</option>
                  <option value="15" {{ request('per_page', 15) == 15 ? 'selected' : '' }}>15 per page</option>
                  <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>25 per page</option>
                  <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50 per page</option>
                </select>
              </div>
              <div class="col-md-3 text-end">
                <small class="text-muted">
                  <i class="bi bi-info-circle"></i> Click on any row to view details
                </small>
              </div>
            </div>
          </div>

          <!-- Table -->
          <div class="table-responsive">
            <table class="table table-hover align-middle" id="salesTable">
              <thead>
                <tr>
                  <th><i class="bi bi-hash"></i> Invoice No</th>
                  <th><i class="bi bi-calendar"></i> Date</th>
                  <th class="text-end"><i class="bi bi-box"></i> Qty</th>
                  <th class="text-end"><i class="bi bi-calculator"></i> Amount</th>
                  <th class="text-end"><i class="bi bi-percent"></i> GST %</th>
                  <th class="text-end"><i class="bi bi-cash-stack"></i> Tax Amt</th>
                  <th class="text-end"><i class="bi bi-currency-dollar"></i> Total</th>
                  <th><i class="bi bi-person"></i> Customer</th>
                  <th class="text-center"><i class="bi bi-gear"></i> Action</th>
                </tr>
              </thead>
              <tbody>
                @forelse($rows as $r)
                  <tr>
                    <td><strong class="text-primary">{{ $r['inv_no'] }}</strong></td>
                    <td>
                      <small class="text-muted">
                        <i class="bi bi-calendar3"></i> {{ date('d M Y', strtotime($r['invd_dt'])) }}
                      </small>
                    </td>
                    <td class="text-end">{{ number_format($r['pm_quantity'], 2) }}</td>
                    <td class="text-end">
                      <span class="badge-amount">{{ number_format($r['inc_amt'], 2) }}</span>
                    </td>
                    <td class="text-end">{{ $r['pm_gst_pct'] }}%</td>
                    <td class="text-end">{{ number_format($r['inv_st_amt'], 2) }}</td>
                    <td class="text-end">
                      <strong class="text-success">{{ number_format($r['pm_inc_amt'], 2) }}</strong>
                    </td>
                    <td>
                      <div>{{ $r['cust_desc'] ?? '-' }}</div>
                      @if(isset($r['cust_ntn_no']) && $r['cust_ntn_no'])
                        <small class="text-muted">NTN: {{ $r['cust_ntn_no'] }}</small>
                      @endif
                    </td>
                    <td class="text-center">
                      <a href="/sales/{{ urlencode($r['inv_no']) }}" class="btn btn-sm btn-view">
                        <i class="bi bi-eye"></i> View
                      </a>
                    </td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="9" class="text-center py-5">
                      <i class="bi bi-inbox display-4 text-muted d-block mb-3"></i>
                      <p class="text-muted">No invoices found</p>
                    </td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>

          <!-- Pagination -->
          @if($rows->hasPages())
            <div class="d-flex justify-content-between align-items-center mt-4">
              <div class="text-muted">
                Showing {{ $rows->firstItem() }} to {{ $rows->lastItem() }} of {{ $rows->total() }} invoices
              </div>
              <div>
                {{ $rows->links('pagination::bootstrap-5') }}
              </div>
            </div>
          @endif
        </div>
      </div>
    </div>

    <script>
      // Search functionality
      document.getElementById('searchInput').addEventListener('keyup', function() {
        const searchTerm = this.value.toLowerCase();
        const tableRows = document.querySelectorAll('#salesTable tbody tr');
        
        tableRows.forEach(row => {
          const text = row.textContent.toLowerCase();
          row.style.display = text.includes(searchTerm) ? '' : 'none';
        });
      });

      // Change items per page
      function changePerPage() {
        const perPage = document.getElementById('perPageSelect').value;
        const url = new URL(window.location.href);
        url.searchParams.set('per_page', perPage);
        url.searchParams.delete('page');
        window.location.href = url.toString();
      }
    </script>
  </body>
</html>
