@extends('layouts.master')
@section('content')

<div class="pc-container">
    <div class="pc-content">
        <!-- [ Main Content ] start -->
        <div class="row">
            <!-- Statistics Cards -->
            <div class="col-md-6">
                <div class="card bg-light-primary">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="avtar avtar-s bg-primary rounded-circle me-3">
                                <i class="ti ti-truck f-18"></i>
                            </div>
                            <div>
                                <h6 class="mb-0 text-muted">Total Supplier</h6>
                                <h4 class="mb-0">{{ $totalSupplier }}</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card bg-light-info">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="avtar avtar-s bg-info rounded-circle me-3">
                                <i class="ti ti-package f-18"></i>
                            </div>
                            <div>
                                <h6 class="mb-0 text-muted">Total Barang</h6>
                                <h4 class="mb-0">{{ $totalBarang }}</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5>Data Supplier</h5>
                        <a href="{{ route('supplier.create') }}" class="btn btn-primary">
                            <i class="ti ti-plus"></i> Tambah Supplier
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
                        <form method="GET" action="{{ route('supplier.index') }}" class="mb-4">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Cari Supplier</label>
                                    <input type="text" name="search" class="form-control"
                                           placeholder="Cari nama, email, telepon, kota..."
                                           value="{{ request('search') }}">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Filter Kota</label>
                                    <select name="kota" class="form-select">
                                        <option value="">Semua Kota</option>
                                        @foreach($kotaList as $kota)
                                        <option value="{{ $kota }}" {{ request('kota') == $kota ? 'selected' : '' }}>
                                            {{ $kota }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-2 d-flex align-items-end">
                                    <button type="submit" class="btn btn-primary w-100">
                                        <i class="ti ti-search"></i> Filter
                                    </button>
                                </div>
                            </div>
                            @if(request()->hasAny(['search', 'kota']))
                            <div class="mt-2">
                                <a href="{{ route('supplier.index') }}" class="btn btn-sm btn-outline-secondary">
                                    <i class="ti ti-x"></i> Reset Filter
                                </a>
                            </div>
                            @endif
                        </form>

                        <!-- Table -->
                        <div class="table-responsive">
                            <table class="table table-hover table-bordered" id="supplierTable">
                                <thead class="table-light">
                                    <tr>
                                        <th width="50">No</th>
                                        <th>Nama Supplier</th>
                                        <th>Email</th>
                                        <th>Telepon</th>
                                        <th>Kota</th>
                                        <th class="text-center">Jumlah Barang</th>
                                        <th width="150" class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($suppliers as $index => $supplier)
                                    <tr>
                                        <td>{{ $suppliers->firstItem() + $index }}</td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="avtar avtar-s bg-light-primary rounded-circle me-2">
                                                    <i class="ti ti-truck f-14"></i>
                                                </div>
                                                <div>
                                                    <strong>{{ $supplier->nama }}</strong>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            @if($supplier->email)
                                            <a href="mailto:{{ $supplier->email }}" class="text-decoration-none">
                                                <i class="ti ti-mail me-1"></i>{{ $supplier->email }}
                                            </a>
                                            @else
                                            <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($supplier->telepon)
                                            <a href="tel:{{ $supplier->telepon }}" class="text-decoration-none">
                                                <i class="ti ti-phone me-1"></i>{{ $supplier->telepon }}
                                            </a>
                                            @else
                                            <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($supplier->kota)
                                            <span class="badge bg-info">{{ $supplier->kota }}</span>
                                            @else
                                            <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-secondary">{{ $supplier->barangs_count }} barang</span>
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('supplier.show', $supplier->id) }}"
                                                   class="btn btn-sm btn-info"
                                                   title="Detail"
                                                   data-bs-toggle="tooltip">
                                                    <i class="ti ti-eye"></i>
                                                </a>
                                                <a href="{{ route('supplier.edit', $supplier->id) }}"
                                                   class="btn btn-sm btn-warning"
                                                   title="Edit"
                                                   data-bs-toggle="tooltip">
                                                    <i class="ti ti-edit"></i> Edit
                                                </a>
                                                <form method="POST" action="{{ route('supplier.destroy', $supplier->id) }}" style="display: inline;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus supplier \'' + '{{ $supplier->nama }}' + '\'?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger" title="Hapus">
                                                        <i class="ti ti-trash"></i> Hapus
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-4">
                                            <div class="text-muted">
                                                <i class="ti ti-truck-off" style="font-size: 48px;"></i>
                                                <p class="mt-2">Tidak ada data supplier</p>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        @if($suppliers->hasPages())
                        <div class="d-flex justify-content-center mt-3">
                            {{ $suppliers->links() }}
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
                <h6 class="mb-2">Apakah Anda yakin ingin menghapus supplier ini?</h6>
                <p class="mb-0">
                    <strong id="deleteSupplierName" class="text-danger"></strong>
                </p>
                <p id="deleteWarning" class="text-danger small mt-2 mb-0"></p>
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
    function confirmDelete(id, nama, jumlahBarang) {
        // Set nama supplier di modal
        const deleteSupplierName = document.getElementById('deleteSupplierName');
        if (deleteSupplierName) {
            deleteSupplierName.textContent = nama;
        }

        // Set form action
        const deleteForm = document.getElementById('deleteForm');
        if (deleteForm) {
            deleteForm.action = '{{ url("supplier") }}/' + id;
        }

        const warningEl = document.getElementById('deleteWarning');
        const confirmBtn = document.getElementById('confirmDeleteBtn');

        if (jumlahBarang > 0) {
            if (warningEl) {
                warningEl.innerHTML = '<i class="ti ti-alert-circle me-1"></i>Supplier ini memiliki ' + jumlahBarang + ' barang. Supplier tidak dapat dihapus jika masih memiliki barang!';
            }
            if (confirmBtn) {
                confirmBtn.disabled = true;
                confirmBtn.classList.add('disabled');
            }
        } else {
            if (warningEl) {
                warningEl.innerHTML = '<i class="ti ti-alert-circle me-1"></i>Tindakan ini tidak dapat dibatalkan!';
            }
            if (confirmBtn) {
                confirmBtn.disabled = false;
                confirmBtn.classList.remove('disabled');

                // Reset button state
                const btnText = confirmBtn.querySelector('.btn-text');
                const btnLoading = confirmBtn.querySelector('.btn-loading');
                if (btnText) btnText.classList.remove('d-none');
                if (btnLoading) btnLoading.classList.add('d-none');
            }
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
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();

                const id = this.getAttribute('data-id');
                const nama = this.getAttribute('data-nama');
                const jumlah = parseInt(this.getAttribute('data-jumlah') || 0);

                if (id && nama !== null) {
                    confirmDelete(id, nama, jumlah);
                } else {
                    console.error('Missing data attributes for delete button');
                }
            });
        });

        // Handle delete form submission
        const deleteForm = document.getElementById('deleteForm');
        if (deleteForm) {
            deleteForm.addEventListener('submit', function(e) {
                const confirmBtn = document.getElementById('confirmDeleteBtn');
                if (confirmBtn && !confirmBtn.disabled) {
                    const btnText = confirmBtn.querySelector('.btn-text');
                    const btnLoading = confirmBtn.querySelector('.btn-loading');

                    // Show loading state
                    if (btnText) btnText.classList.add('d-none');
                    if (btnLoading) btnLoading.classList.remove('d-none');
                    confirmBtn.disabled = true;
                }
            });
        }

        // Initialize tooltips
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    });
</script>
@endpush

