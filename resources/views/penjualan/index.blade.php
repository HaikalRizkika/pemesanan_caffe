@extends('layouts.master')
@section('content')

<div class="pc-container">
    <div class="pc-content">
        <!-- [ Main Content ] start -->
        <div class="row">
            <!-- Statistics Cards -->
            <div class="col-md-4">
                <div class="card bg-light-success">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="avtar avtar-s bg-success rounded-circle me-3">
                                <i class="ti ti-currency-dollar f-18"></i>
                            </div>
                            <div>
                                <h6 class="mb-0 text-muted">Total Penjualan</h6>
                                <h4 class="mb-0">Rp {{ number_format($totalPenjualan, 0, ',', '.') }}</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-light-warning">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="avtar avtar-s bg-warning rounded-circle me-3">
                                <i class="ti ti-clock f-18"></i>
                            </div>
                            <div>
                                <h6 class="mb-0 text-muted">Pending</h6>
                                <h4 class="mb-0">{{ $totalPending }}</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-light-primary">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="avtar avtar-s bg-primary rounded-circle me-3">
                                <i class="ti ti-check f-18"></i>
                            </div>
                            <div>
                                <h6 class="mb-0 text-muted">Selesai</h6>
                                <h4 class="mb-0">{{ $totalSelesai }}</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5>Data Penjualan</h5>
                        <a href="{{ route('penjualan.create') }}" class="btn btn-primary">
                            <i class="ti ti-plus"></i> Tambah Penjualan
                        </a>
                    </div>
                    <div class="card-body">
                        <!-- Alert Messages -->
                        @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert" id="successAlert">
                            <i class="ti ti-check-circle me-2"></i>
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        @endif

                        @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert" id="errorAlert">
                            <i class="ti ti-alert-circle me-2"></i>
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        @endif

                        <!-- Search and Filter Section -->
                        <form method="GET" action="{{ route('penjualan.index') }}" class="mb-4">
                            <div class="row g-3">
                                <div class="col-md-3">
                                    <label class="form-label">Cari</label>
                                    <input type="text" name="search" class="form-control"
                                           placeholder="Cari kode, pelanggan..."
                                           value="{{ request('search') }}">
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label">Status</label>
                                    <select name="status" class="form-select">
                                        <option value="">Semua Status</option>
                                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                                        <option value="batal" {{ request('status') == 'batal' ? 'selected' : '' }}>Batal</option>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label">Pelanggan</label>
                                    <select name="pelanggan_id" class="form-select">
                                        <option value="">Semua Pelanggan</option>
                                        @foreach($pelanggans as $p)
                                        <option value="{{ $p->id }}" {{ request('pelanggan_id') == $p->id ? 'selected' : '' }}>
                                            {{ $p->nama }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label">Tanggal Dari</label>
                                    <input type="date" name="tanggal_dari" class="form-control" value="{{ request('tanggal_dari') }}">
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label">Tanggal Sampai</label>
                                    <input type="date" name="tanggal_sampai" class="form-control" value="{{ request('tanggal_sampai') }}">
                                </div>
                                <div class="col-md-1 d-flex align-items-end">
                                    <button type="submit" class="btn btn-primary w-100">
                                        <i class="ti ti-search"></i>
                                    </button>
                                </div>
                            </div>
                            @if(request()->hasAny(['search', 'status', 'pelanggan_id', 'tanggal_dari', 'tanggal_sampai']))
                            <div class="mt-2">
                                <a href="{{ route('penjualan.index') }}" class="btn btn-sm btn-outline-secondary">
                                    <i class="ti ti-x"></i> Reset Filter
                                </a>
                            </div>
                            @endif
                        </form>

                        <!-- Table -->
                        <div class="table-responsive">
                            <table class="table table-hover table-bordered" id="penjualanTable">
                                <thead class="table-light">
                                    <tr>
                                        <th width="50">No</th>
                                        <th>Kode</th>
                                        <th>Tanggal</th>
                                        <th>Pelanggan</th>
                                        <th>Total</th>
                                        <th>Status</th>
                                        <th>Item</th>
                                        <th width="200" class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($penjualans as $index => $penjualan)
                                    <tr>
                                        <td>{{ $penjualans->firstItem() + $index }}</td>
                                        <td>
                                            <a href="{{ route('penjualan.detail', $penjualan->id) }}" class="text-primary text-decoration-none">
                                                <strong>{{ $penjualan->kode }}</strong>
                                            </a>
                                        </td>
                                        <td>{{ $penjualan->tanggal->format('d M Y') }}</td>
                                        <td>
                                            @if($penjualan->pelanggan)
                                            <span class="badge bg-info">{{ $penjualan->pelanggan->nama }}</span>
                                            @else
                                            <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td><strong class="text-success">Rp {{ number_format($penjualan->total, 0, ',', '.') }}</strong></td>
                                        <td>
                                            @if($penjualan->status == 'selesai')
                                            <span class="badge bg-success">Selesai</span>
                                            @elseif($penjualan->status == 'batal')
                                            <span class="badge bg-danger">Batal</span>
                                            @else
                                            <span class="badge bg-warning">Pending</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-secondary">{{ $penjualan->detailPenjualans->count() }} item</span>
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('penjualan.detail', $penjualan->id) }}"
                                                   class="btn btn-sm btn-info"
                                                   title="Detail"
                                                   data-bs-toggle="tooltip">
                                                    <i class="ti ti-eye"></i> Detail
                                                </a>
                                                <a href="{{ route('penjualan.edit', $penjualan->id) }}"
                                                   class="btn btn-sm btn-warning"
                                                   title="Edit"
                                                   data-bs-toggle="tooltip">
                                                    <i class="ti ti-edit"></i> Edit
                                                </a>
                                                <button type="button"
                                                        class="btn btn-sm btn-success"
                                                        title="Status"
                                                        data-bs-toggle="tooltip"
                                                        onclick="showStatusModal({{ $penjualan->id }}, '{{ $penjualan->status }}')">
                                                    <i class="ti ti-refresh"></i> Status
                                                </button>
                                                <button type="button"
                                                        class="btn btn-sm btn-danger btn-delete"
                                                        title="Hapus"
                                                        data-bs-toggle="tooltip"
                                                        data-id="{{ $penjualan->id }}"
                                                        data-kode="{{ $penjualan->kode }}">
                                                    <i class="ti ti-trash"></i> Hapus
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="8" class="text-center py-4">
                                            <div class="text-muted">
                                                <i class="ti ti-shopping-cart-off" style="font-size: 48px;"></i>
                                                <p class="mt-2">Tidak ada data penjualan</p>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        @if($penjualans->hasPages())
                        <div class="d-flex justify-content-center mt-3">
                            {{ $penjualans->links() }}
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        <!-- [ Main Content ] end -->
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="deleteModalLabel">
                    <i class="ti ti-alert-triangle me-2"></i>Konfirmasi Hapus
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center py-4">
                <div class="mb-3">
                    <i class="ti ti-trash text-danger" style="font-size: 64px;"></i>
                </div>
                <h6 class="mb-2">Apakah Anda yakin ingin menghapus penjualan ini?</h6>
                <p class="mb-0">
                    <strong id="deletePenjualanKode" class="text-danger"></strong>
                </p>
                <p class="text-danger small mt-2 mb-0">
                    <i class="ti ti-alert-circle me-1"></i>
                    Tindakan ini tidak dapat dibatalkan!
                </p>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="ti ti-x me-1"></i>Batal
                </button>
                <form id="deleteForm" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" id="confirmDeleteBtn">
                        <i class="ti ti-trash me-1"></i>
                        <span class="btn-text">Ya, Hapus</span>
                        <span class="btn-loading d-none">
                            <span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span>
                            Menghapus...
                        </span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Status Update Modal -->
<div class="modal fade" id="statusModal" tabindex="-1" aria-labelledby="statusModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="statusModalLabel">Ubah Status Penjualan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="statusForm" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select" id="status" name="status" required>
                            <option value="pending">Pending</option>
                            <option value="selesai">Selesai</option>
                            <option value="batal">Batal</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Update Status</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    // Auto-hide alerts
    setTimeout(function() {
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(function(alert) {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        });
    }, 5000);

    // Delete confirmation with enhanced UX
    function confirmDelete(id, kode) {
        // Set kode penjualan di modal
        const deletePenjualanKode = document.getElementById('deletePenjualanKode');
        if (deletePenjualanKode) {
            deletePenjualanKode.textContent = kode;
        }

        // Set form action
        const deleteForm = document.getElementById('deleteForm');
        if (deleteForm) {
            deleteForm.action = '{{ url("penjualan") }}/' + id;
        }

        // Reset button state
        const confirmBtn = document.getElementById('confirmDeleteBtn');
        if (confirmBtn) {
            const btnText = confirmBtn.querySelector('.btn-text');
            const btnLoading = confirmBtn.querySelector('.btn-loading');
            if (btnText) btnText.classList.remove('d-none');
            if (btnLoading) btnLoading.classList.add('d-none');
            confirmBtn.disabled = false;
        }

        // Show modal
        const deleteModalEl = document.getElementById('deleteModal');
        if (deleteModalEl) {
            const deleteModal = new bootstrap.Modal(deleteModalEl);
            deleteModal.show();
        }
    }

    // Handle delete form submission
    document.addEventListener('DOMContentLoaded', function() {
        // Attach click event to all delete buttons
        const deleteButtons = document.querySelectorAll('.btn-delete');
        deleteButtons.forEach(function(btn) {
            btn.addEventListener('click', function() {
                const id = this.getAttribute('data-id');
                const kode = this.getAttribute('data-kode');
                confirmDelete(id, kode);
            });
        });

        // Handle delete form submission
        const deleteForm = document.getElementById('deleteForm');
        if (deleteForm) {
            deleteForm.addEventListener('submit', function(e) {
                const confirmBtn = document.getElementById('confirmDeleteBtn');
                if (confirmBtn) {
                    const btnText = confirmBtn.querySelector('.btn-text');
                    const btnLoading = confirmBtn.querySelector('.btn-loading');

                    // Show loading state
                    if (btnText) btnText.classList.add('d-none');
                    if (btnLoading) btnLoading.classList.remove('d-none');
                    confirmBtn.disabled = true;
                }
            });
        }
    });

    // Status update modal
    function showStatusModal(id, currentStatus) {
        document.getElementById('statusForm').action = '{{ url("penjualan") }}/' + id + '/update-status';
        document.getElementById('status').value = currentStatus;
        const statusModal = new bootstrap.Modal(document.getElementById('statusModal'));
        statusModal.show();
    }

    // Initialize tooltips
    document.addEventListener('DOMContentLoaded', function() {
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    });
</script>
@endpush

