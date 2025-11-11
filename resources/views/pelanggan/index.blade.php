@extends('layouts.master')
@section('content')

<div class="pc-container">
    <div class="pc-content">
        <!-- [ Main Content ] start -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5>Data Pelanggan</h5>
                        <a href="{{ route('pelanggan.create') }}" class="btn btn-primary">
                            <i class="ti ti-plus"></i> Tambah Pelanggan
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
                        <form method="GET" action="{{ route('pelanggan.index') }}" class="mb-4">
                            <div class="row g-3">
                                <div class="col-md-8">
                                    <label class="form-label">Cari Pelanggan</label>
                                    <input type="text" name="search" class="form-control"
                                           placeholder="Cari nama, kode, email, telepon, atau kota..."
                                           value="{{ request('search') }}"
                                           id="searchInput">
                                </div>
                                <div class="col-md-3">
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
                                <div class="col-md-1 d-flex align-items-end">
                                    <button type="submit" class="btn btn-primary w-100">
                                        <i class="ti ti-search"></i>
                                    </button>
                                </div>
                            </div>
                            @if(request()->hasAny(['search', 'kota']))
                            <div class="mt-2">
                                <a href="{{ route('pelanggan.index') }}" class="btn btn-sm btn-outline-secondary">
                                    <i class="ti ti-x"></i> Reset Filter
                                </a>
                            </div>
                            @endif
                        </form>

                        <!-- Table -->
                        <div class="table-responsive">
                            <table class="table table-hover table-bordered" id="pelangganTable">
                                <thead class="table-light">
                                    <tr>
                                        <th width="50">No</th>
                                        <th>Kode</th>
                                        <th>Nama</th>
                                        <th>Email</th>
                                        <th>Telepon</th>
                                        <th>Kota</th>
                                        <th width="180" class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($pelanggans as $index => $pelanggan)
                                    <tr>
                                        <td>{{ $pelanggans->firstItem() + $index }}</td>
                                        <td><strong class="text-primary">{{ $pelanggan->kode }}</strong></td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="avtar avtar-s bg-light-primary rounded-circle me-2">
                                                    <i class="ti ti-user f-18"></i>
                                                </div>
                                                <div>
                                                    <strong>{{ $pelanggan->nama }}</strong>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            @if($pelanggan->email)
                                            <a href="mailto:{{ $pelanggan->email }}" class="text-decoration-none">
                                                <i class="ti ti-mail me-1"></i>{{ $pelanggan->email }}
                                            </a>
                                            @else
                                            <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($pelanggan->telepon)
                                            <a href="tel:{{ $pelanggan->telepon }}" class="text-decoration-none">
                                                <i class="ti ti-phone me-1"></i>{{ $pelanggan->telepon }}
                                            </a>
                                            @else
                                            <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($pelanggan->kota)
                                            <span class="badge bg-info">{{ $pelanggan->kota }}</span>
                                            @else
                                            <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('pelanggan.show', $pelanggan->id) }}"
                                                   class="btn btn-sm btn-info"
                                                   title="Detail"
                                                   data-bs-toggle="tooltip">
                                                    <i class="ti ti-eye"></i>
                                                </a>
                                                <a href="{{ route('pelanggan.edit', $pelanggan->id) }}"
                                                   class="btn btn-sm btn-warning"
                                                   title="Edit"
                                                   data-bs-toggle="tooltip">
                                                    <i class="ti ti-edit"></i> Edit
                                                </a>
                                                <button type="button"
                                                        class="btn btn-sm btn-danger btn-delete"
                                                        title="Hapus"
                                                        data-bs-toggle="tooltip"
                                                        data-id="{{ $pelanggan->id }}"
                                                        data-nama="{{ $pelanggan->nama }}">
                                                    <i class="ti ti-trash"></i> Hapus
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-4">
                                            <div class="text-muted">
                                                <i class="ti ti-users-off" style="font-size: 48px;"></i>
                                                <p class="mt-2">Tidak ada data pelanggan</p>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        @if($pelanggans->hasPages())
                        <div class="d-flex justify-content-center mt-3">
                            {{ $pelanggans->links() }}
                        </div>
                        @endif

                        <!-- Statistics Card -->
                        <div class="row mt-4">
                            <div class="col-md-4">
                                <div class="card bg-light-primary">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <div class="avtar avtar-s bg-primary rounded-circle me-3">
                                                <i class="ti ti-users f-18"></i>
                                            </div>
                                            <div>
                                                <h6 class="mb-0 text-muted">Total Pelanggan</h6>
                                                <h4 class="mb-0">{{ $pelanggans->total() }}</h4>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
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
                <h6 class="mb-2">Apakah Anda yakin ingin menghapus pelanggan ini?</h6>
                <p class="mb-0">
                    <strong id="deletePelangganName" class="text-danger"></strong>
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

@endsection

@push('scripts')
<script>
    // Auto-hide alerts after 5 seconds
    setTimeout(function() {
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(function(alert) {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        });
    }, 5000);

    // Delete confirmation with enhanced UX
    function confirmDelete(id, nama) {
        // Set nama pelanggan di modal
        const deletePelangganName = document.getElementById('deletePelangganName');
        if (deletePelangganName) {
            deletePelangganName.textContent = nama;
        }

        // Set form action
        const deleteForm = document.getElementById('deleteForm');
        if (deleteForm) {
            deleteForm.action = '{{ url("pelanggan") }}/' + id;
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

        // Focus search input on load
        const searchInput = document.getElementById('searchInput');
        if (searchInput && !searchInput.value) {
            // Optional: Auto-focus search
        }
    });
</script>
@endpush

