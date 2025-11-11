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
                                <i class="ti ti-category f-18"></i>
                            </div>
                            <div>
                                <h6 class="mb-0 text-muted">Total Jenis</h6>
                                <h4 class="mb-0">{{ $totalJenis }}</h4>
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
                        <h5>Data Jenis Barang</h5>
                        <a href="{{ route('jenis.create') }}" class="btn btn-primary">
                            <i class="ti ti-plus"></i> Tambah Jenis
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

                        <!-- Search Section -->
                        <form method="GET" action="{{ route('jenis.index') }}" class="mb-4">
                            <div class="row g-3">
                                <div class="col-md-10">
                                    <label class="form-label">Cari Jenis</label>
                                    <input type="text" name="search" class="form-control"
                                           placeholder="Cari nama jenis..."
                                           value="{{ request('search') }}">
                                </div>
                                <div class="col-md-2 d-flex align-items-end">
                                    <button type="submit" class="btn btn-primary w-100">
                                        <i class="ti ti-search"></i> Cari
                                    </button>
                                </div>
                            </div>
                            @if(request()->has('search'))
                            <div class="mt-2">
                                <a href="{{ route('jenis.index') }}" class="btn btn-sm btn-outline-secondary">
                                    <i class="ti ti-x"></i> Reset Filter
                                </a>
                            </div>
                            @endif
                        </form>

                        <!-- Table -->
                        <div class="table-responsive">
                            <table class="table table-hover table-bordered" id="jenisTable">
                                <thead class="table-light">
                                    <tr>
                                        <th width="50">No</th>
                                        <th>Nama Jenis</th>
                                        <th class="text-center">Jumlah Barang</th>
                                        <th>Dibuat</th>
                                        <th>Diperbarui</th>
                                        <th width="150" class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($jenis as $index => $j)
                                    <tr>
                                        <td>{{ $jenis->firstItem() + $index }}</td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="avtar avtar-s bg-light-primary rounded-circle me-2">
                                                    <i class="ti ti-category f-14"></i>
                                                </div>
                                                <div>
                                                    <strong>{{ $j->nama }}</strong>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-info">{{ $j->barangs_count }} barang</span>
                                        </td>
                                        <td>{{ $j->created_at->format('d M Y') }}</td>
                                        <td>{{ $j->updated_at->format('d M Y') }}</td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('jenis.show', $j->id) }}"
                                                   class="btn btn-sm btn-info"
                                                   title="Detail"
                                                   data-bs-toggle="tooltip">
                                                    <i class="ti ti-eye"></i>
                                                </a>
                                                <a href="{{ route('jenis.edit', $j->id) }}"
                                                   class="btn btn-sm btn-warning"
                                                   title="Edit"
                                                   data-bs-toggle="tooltip">
                                                    <i class="ti ti-edit"></i> Edit
                                                </a>
                                                <button type="button"
                                                        class="btn btn-sm btn-danger btn-delete"
                                                        title="Hapus"
                                                        data-bs-toggle="tooltip"
                                                        data-id="{{ $j->id }}"
                                                        data-nama="{{ $j->nama }}"
                                                        data-jumlah="{{ $j->barangs_count }}">
                                                    <i class="ti ti-trash"></i> Hapus
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-4">
                                            <div class="text-muted">
                                                <i class="ti ti-category-off" style="font-size: 48px;"></i>
                                                <p class="mt-2">Tidak ada data jenis</p>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        @if($jenis->hasPages())
                        <div class="d-flex justify-content-center mt-3">
                            {{ $jenis->links() }}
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
                <h6 class="mb-2">Apakah Anda yakin ingin menghapus jenis ini?</h6>
                <p class="mb-0">
                    <strong id="deleteJenisName" class="text-danger"></strong>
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
        // Set nama jenis di modal
        const deleteJenisName = document.getElementById('deleteJenisName');
        if (deleteJenisName) {
            deleteJenisName.textContent = nama;
        }

        // Set form action
        const deleteForm = document.getElementById('deleteForm');
        if (deleteForm) {
            deleteForm.action = '{{ url("jenis") }}/' + id;
        }

        const warningEl = document.getElementById('deleteWarning');
        const confirmBtn = document.getElementById('confirmDeleteBtn');

        if (jumlahBarang > 0) {
            if (warningEl) {
                warningEl.innerHTML = '<i class="ti ti-alert-circle me-1"></i>Jenis ini memiliki ' + jumlahBarang + ' barang. Jenis tidak dapat dihapus jika masih memiliki barang!';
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
            btn.addEventListener('click', function() {
                const id = this.getAttribute('data-id');
                const nama = this.getAttribute('data-nama');
                const jumlah = parseInt(this.getAttribute('data-jumlah') || 0);
                confirmDelete(id, nama, jumlah);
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

