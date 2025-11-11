@extends('layouts.master')
@section('content')

<div class="pc-container">
    <div class="pc-content">
        <!-- [ Main Content ] start -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5>Data Barang</h5>
                        <a href="{{ route('barang.create') }}" class="btn btn-primary">
                            <i class="ti ti-plus"></i> Tambah Barang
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
                        <form method="GET" action="{{ route('barang.index') }}" class="mb-4">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label">Cari Barang</label>
                                    <input type="text" name="search" class="form-control"
                                           placeholder="Cari nama, kode, atau deskripsi..."
                                           value="{{ request('search') }}">
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label">Jenis</label>
                                    <select name="jenis_id" class="form-select">
                                        <option value="">Semua Jenis</option>
                                        @foreach($jenis as $j)
                                        <option value="{{ $j->id }}" {{ request('jenis_id') == $j->id ? 'selected' : '' }}>
                                            {{ $j->nama }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label">Supplier</label>
                                    <select name="supplier_id" class="form-select">
                                        <option value="">Semua Supplier</option>
                                        @foreach($suppliers as $s)
                                        <option value="{{ $s->id }}" {{ request('supplier_id') == $s->id ? 'selected' : '' }}>
                                            {{ $s->nama }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label">Status Stok</label>
                                    <select name="stok_status" class="form-select">
                                        <option value="">Semua</option>
                                        <option value="tersedia" {{ request('stok_status') == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                                        <option value="habis" {{ request('stok_status') == 'habis' ? 'selected' : '' }}>Habis</option>
                                    </select>
                                </div>
                                <div class="col-md-2 d-flex align-items-end">
                                    <button type="submit" class="btn btn-primary w-100">
                                        <i class="ti ti-search"></i> Filter
                                    </button>
                                </div>
                            </div>
                            @if(request()->hasAny(['search', 'jenis_id', 'supplier_id', 'stok_status']))
                            <div class="mt-2">
                                <a href="{{ route('barang.index') }}" class="btn btn-sm btn-outline-secondary">
                                    <i class="ti ti-x"></i> Reset Filter
                                </a>
                            </div>
                            @endif
                        </form>

                        <!-- Table -->
                        <div class="table-responsive">
                            <table class="table table-hover table-bordered" id="barangTable">
                                <thead class="table-light">
                                    <tr>
                                        <th width="50">No</th>
                                        <th>Gambar</th>
                                        <th>Kode</th>
                                        <th>Nama</th>
                                        <th>Jenis</th>
                                        <th>Supplier</th>
                                        <th>Harga</th>
                                        <th>Stok</th>
                                        <th width="150" class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($barangs as $index => $barang)
                                    <tr>
                                        <td>{{ $barangs->firstItem() + $index }}</td>
                                        <td>
                                            @if($barang->gambar)
                                            <img src="{{ asset('storage/barang/' . $barang->gambar) }}"
                                                 alt="{{ $barang->nama }}"
                                                 class="img-thumbnail"
                                                 style="width: 60px; height: 60px; object-fit: cover;">
                                            @else
                                            <div class="bg-light d-flex align-items-center justify-content-center"
                                                 style="width: 60px; height: 60px;">
                                                <i class="ti ti-image text-muted"></i>
                                            </div>
                                            @endif
                                        </td>
                                        <td><strong>{{ $barang->kode }}</strong></td>
                                        <td>{{ $barang->nama }}</td>
                                        <td>
                                            @if($barang->jenis)
                                            <span class="badge bg-info">{{ $barang->jenis->nama }}</span>
                                            @else
                                            <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($barang->supplier)
                                            <span class="badge bg-secondary">{{ $barang->supplier->nama }}</span>
                                            @else
                                            <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>Rp {{ number_format($barang->harga, 0, ',', '.') }}</td>
                                        <td>
                                            @if($barang->stok > 0)
                                            <span class="badge bg-success">{{ $barang->stok }}</span>
                                            @else
                                            <span class="badge bg-danger">Habis</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('barang.show', $barang->id) }}"
                                                   class="btn btn-sm btn-info"
                                                   title="Detail">
                                                    <i class="ti ti-eye"></i>
                                                </a>
                                                <a href="{{ route('barang.edit', $barang->id) }}"
                                                   class="btn btn-sm btn-warning"
                                                   title="Edit">
                                                    <i class="ti ti-edit"></i> Edit
                                                </a>
                                                <form method="POST" action="{{ route('barang.destroy', $barang->id) }}" style="display: inline;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus barang \'' + '{{ $barang->nama }}' + '\'?')">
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
                                        <td colspan="9" class="text-center py-4">
                                            <div class="text-muted">
                                                <i class="ti ti-inbox" style="font-size: 48px;"></i>
                                                <p class="mt-2">Tidak ada data barang</p>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        @if($barangs->hasPages())
                        <div class="d-flex justify-content-center mt-3">
                            {{ $barangs->links() }}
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
                <h6 class="mb-2">Apakah Anda yakin ingin menghapus barang ini?</h6>
                <p class="mb-0">
                    <strong id="deleteBarangName" class="text-danger"></strong>
                </p>
                <p class="text-danger small mt-2 mb-0">
                    <i class="ti ti-alert-circle me-1"></i>
                    Tindakan ini tidak dapat dibatalkan dan akan menghapus semua data terkait!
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

<!-- Toast Container -->
<div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 9999;">
    <div id="toastNotification" class="toast" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="toast-header">
            <i class="ti ti-bell me-2"></i>
            <strong class="me-auto">Notifikasi</strong>
            <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
        <div class="toast-body" id="toastMessage"></div>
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

    // Show toast notification
    function showToast(message, type = 'success') {
        const toastEl = document.getElementById('toastNotification');
        const toastMessage = document.getElementById('toastMessage');
        const toastHeader = toastEl.querySelector('.toast-header');

        // Remove existing type classes
        toastHeader.classList.remove('bg-success', 'bg-danger', 'bg-warning', 'bg-info');
        toastEl.classList.remove('text-white');

        // Add type class
        if (type === 'success') {
            toastHeader.classList.add('bg-success', 'text-white');
            toastMessage.innerHTML = '<i class="ti ti-check-circle me-2"></i>' + message;
        } else if (type === 'error') {
            toastHeader.classList.add('bg-danger', 'text-white');
            toastMessage.innerHTML = '<i class="ti ti-alert-circle me-2"></i>' + message;
        } else if (type === 'warning') {
            toastHeader.classList.add('bg-warning', 'text-white');
            toastMessage.innerHTML = '<i class="ti ti-alert-triangle me-2"></i>' + message;
        } else {
            toastHeader.classList.add('bg-info', 'text-white');
            toastMessage.innerHTML = '<i class="ti ti-info-circle me-2"></i>' + message;
        }

        const toast = new bootstrap.Toast(toastEl);
        toast.show();
    }

    // Delete confirmation with enhanced UX
    function confirmDelete(id, nama) {
        // Set nama barang di modal
        const deleteBarangName = document.getElementById('deleteBarangName');
        if (deleteBarangName) {
            deleteBarangName.textContent = nama;
        }

        // Set form action
        const deleteForm = document.getElementById('deleteForm');
        if (deleteForm) {
            deleteForm.action = '{{ url("barang") }}/' + id;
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

                // Submit form
                // The form will submit normally, and on success/error, the page will reload
            });
        }

        // Real-time search with debounce
        const searchInput = document.querySelector('input[name="search"]');
        if (searchInput) {
            let searchTimeout;
            const searchForm = searchInput.closest('form');

            searchInput.addEventListener('input', function() {
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(function() {
                    // Optional: Add AJAX search here for real-time filtering
                    // For now, we'll just highlight the search term
                    const searchTerm = searchInput.value.toLowerCase();
                    if (searchTerm.length > 2) {
                        highlightSearchTerm(searchTerm);
                    } else {
                        removeHighlight();
                    }
                }, 500);
            });
        }

        // Enhanced form validation feedback
        const filterForm = document.querySelector('form[method="GET"]');
        if (filterForm) {
            filterForm.addEventListener('submit', function(e) {
                const submitBtn = filterForm.querySelector('button[type="submit"]');
                if (submitBtn) {
                    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span>Memproses...';
                    submitBtn.disabled = true;
                }
            });
        }

        // Show success/error messages from session
        @if(session('success'))
            showToast('{{ session('success') }}', 'success');
        @endif

        @if(session('error'))
            showToast('{{ session('error') }}', 'error');
        @endif
    });

    // Highlight search term in table
    function highlightSearchTerm(term) {
        const tableRows = document.querySelectorAll('#barangTable tbody tr');
        tableRows.forEach(function(row) {
            const cells = row.querySelectorAll('td');
            cells.forEach(function(cell) {
                const text = cell.textContent.toLowerCase();
                if (text.includes(term)) {
                    cell.style.backgroundColor = '#fff3cd';
                    cell.style.transition = 'background-color 0.3s';
                }
            });
        });
    }

    // Remove highlight
    function removeHighlight() {
        const tableRows = document.querySelectorAll('#barangTable tbody tr');
        tableRows.forEach(function(row) {
            const cells = row.querySelectorAll('td');
            cells.forEach(function(cell) {
                cell.style.backgroundColor = '';
            });
        });
    }

    // Add smooth scroll to top when pagination is clicked
    document.addEventListener('click', function(e) {
        if (e.target.closest('.pagination a')) {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        }
    });

    // Add row hover effect
    document.addEventListener('DOMContentLoaded', function() {
        const tableRows = document.querySelectorAll('#barangTable tbody tr');
        tableRows.forEach(function(row) {
            row.addEventListener('mouseenter', function() {
                this.style.transform = 'scale(1.01)';
                this.style.transition = 'transform 0.2s';
                this.style.boxShadow = '0 2px 8px rgba(0,0,0,0.1)';
            });
            row.addEventListener('mouseleave', function() {
                this.style.transform = 'scale(1)';
                this.style.boxShadow = 'none';
            });
        });
    });
</script>
@endpush

