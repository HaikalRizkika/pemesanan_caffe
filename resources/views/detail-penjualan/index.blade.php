@extends('layouts.master')
@section('content')

<div class="pc-container">
    <div class="pc-content">
        <!-- [ Main Content ] start -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5>Data Detail Penjualan</h5>
                        <a href="{{ route('detail-penjualan.create') }}" class="btn btn-primary">
                            <i class="ti ti-plus"></i> Tambah Detail Penjualan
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
                        <form method="GET" action="{{ route('detail-penjualan.index') }}" class="mb-4">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Cari</label>
                                    <input type="text" name="search" class="form-control"
                                           placeholder="Cari kode penjualan, nama barang..."
                                           value="{{ request('search') }}">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Filter Penjualan</label>
                                    <select name="penjualan_id" class="form-select">
                                        <option value="">Semua Penjualan</option>
                                        @foreach($penjualans as $p)
                                        <option value="{{ $p->id }}" {{ request('penjualan_id') == $p->id ? 'selected' : '' }}>
                                            {{ $p->kode }} - {{ $p->pelanggan->nama ?? 'Tanpa Pelanggan' }}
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
                            @if(request()->hasAny(['search', 'penjualan_id']))
                            <div class="mt-2">
                                <a href="{{ route('detail-penjualan.index') }}" class="btn btn-sm btn-outline-secondary">
                                    <i class="ti ti-x"></i> Reset Filter
                                </a>
                            </div>
                            @endif
                        </form>

                        <!-- Table -->
                        <div class="table-responsive">
                            <table class="table table-hover table-bordered" id="detailPenjualanTable">
                                <thead class="table-light">
                                    <tr>
                                        <th width="50">No</th>
                                        <th>Kode Penjualan</th>
                                        <th>Pelanggan</th>
                                        <th>Barang</th>
                                        <th>Jumlah</th>
                                        <th>Harga Satuan</th>
                                        <th>Total Setelah Diskon</th>
                                        <th width="200" class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($detailPenjualans as $index => $detail)
                                    <tr>
                                        <td>{{ $detailPenjualans->firstItem() + $index }}</td>
                                        <td>
                                            <a href="{{ route('penjualan.detail', $detail->penjualan_id) }}" class="text-primary text-decoration-none">
                                                <strong>{{ $detail->penjualan->kode }}</strong>
                                            </a>
                                        </td>
                                        <td>
                                            @if($detail->penjualan->pelanggan)
                                            <span class="badge bg-info">{{ $detail->penjualan->pelanggan->nama }}</span>
                                            @else
                                            <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                @if($detail->barang->gambar)
                                                <img src="{{ asset('storage/barang/' . $detail->barang->gambar) }}"
                                                     alt="{{ $detail->barang->nama }}"
                                                     class="img-thumbnail me-2"
                                                     style="width: 40px; height: 40px; object-fit: cover;">
                                                @endif
                                                <div>
                                                    <strong>{{ $detail->barang->nama }}</strong><br>
                                                    <small class="text-muted">{{ $detail->barang->kode }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td><span class="badge bg-secondary">{{ $detail->jumlah }}</span></td>
                                        <td>Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }}</td>
                                        <td><strong class="text-success">Rp {{ number_format($detail->harga_satuan * $detail->jumlah * (1 - $detail->diskon_persen / 100), 0, ',', '.') }}</strong></td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('penjualan.detail', $detail->penjualan_id) }}"
                                                   class="btn btn-sm btn-info"
                                                   title="Lihat Detail Penjualan"
                                                   data-bs-toggle="tooltip">
                                                    <i class="ti ti-eye"></i>
                                                </a>
                                                <a href="{{ route('detail-penjualan.edit', $detail->id) }}"
                                                   class="btn btn-sm btn-warning"
                                                   title="Edit"
                                                   data-bs-toggle="tooltip">
                                                    <i class="ti ti-edit"></i>
                                                </a>
                                                <a href="{{ route('detail-penjualan.print', $detail->penjualan) }}"
                                                   class="btn btn-sm btn-success"
                                                   title="Cetak Struk"
                                                   data-bs-toggle="tooltip"
                                                   target="_blank">
                                                    <i class="ti ti-printer"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="9" class="text-center py-4">
                                            <div class="text-muted">
                                                <i class="ti ti-shopping-cart-off" style="font-size: 48px;"></i>
                                                <p class="mt-2">Tidak ada data detail penjualan</p>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        @if($detailPenjualans->hasPages())
                        <div class="d-flex justify-content-center mt-3">
                            {{ $detailPenjualans->links() }}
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
                <h6 class="mb-2">Apakah Anda yakin ingin menghapus detail penjualan ini?</h6>
                <p class="mb-0">
                    <strong id="deleteDetailName" class="text-danger"></strong>
                </p>
                <p class="text-danger small mt-2 mb-0">
                    <i class="ti ti-alert-circle me-1"></i>
                    Stok barang akan dikembalikan dan total penjualan akan diupdate!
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
    function confirmDelete(id, nama) {
        // Set nama detail di modal
        const deleteDetailName = document.getElementById('deleteDetailName');
        if (deleteDetailName) {
            deleteDetailName.textContent = nama;
        }

        // Set form action
        const deleteForm = document.getElementById('deleteForm');
        if (deleteForm) {
            deleteForm.action = '{{ url("detail-penjualan") }}/' + id;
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
                const nama = this.getAttribute('data-nama');
                confirmDelete(id, nama);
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

    // Initialize tooltips
    document.addEventListener('DOMContentLoaded', function() {
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    });
</script>
@endpush

