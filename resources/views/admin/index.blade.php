@extends('layouts.master')
@section('content')

<div class="pc-container">
    <div class="pc-content">
        <!-- [ Main Content ] start -->
        <div class="row">
            <!-- Statistics Cards -->
            <div class="col-md-4">
                <div class="card bg-light-primary">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="avtar avtar-s bg-primary rounded-circle me-3">
                                <i class="ti ti-user-shield f-18"></i>
                            </div>
                            <div>
                                <h6 class="mb-0 text-muted">Total Admin</h6>
                                <h4 class="mb-0">{{ $totalAdmin }}</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-light-info">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="avtar avtar-s bg-info rounded-circle me-3">
                                <i class="ti ti-user f-18"></i>
                            </div>
                            <div>
                                <h6 class="mb-0 text-muted">Total Kasir</h6>
                                <h4 class="mb-0">{{ $totalKasir }}</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-light-success">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="avtar avtar-s bg-success rounded-circle me-3">
                                <i class="ti ti-check f-18"></i>
                            </div>
                            <div>
                                <h6 class="mb-0 text-muted">Aktif</h6>
                                <h4 class="mb-0">{{ $totalActive }}</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5>Data Admin/User</h5>
                        <a href="{{ route('admin.create') }}" class="btn btn-primary">
                            <i class="ti ti-plus"></i> Tambah Admin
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
                        <form method="GET" action="{{ route('admin.index') }}" class="mb-4">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label">Cari</label>
                                    <input type="text" name="search" class="form-control" 
                                           placeholder="Cari nama, email, telepon..." 
                                           value="{{ request('search') }}">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Role</label>
                                    <select name="role" class="form-select">
                                        <option value="">Semua Role</option>
                                        <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                                        <option value="kasir" {{ request('role') == 'kasir' ? 'selected' : '' }}>Kasir</option>
                                        <option value="manager" {{ request('role') == 'manager' ? 'selected' : '' }}>Manager</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Status</label>
                                    <select name="status" class="form-select">
                                        <option value="">Semua Status</option>
                                        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Aktif</option>
                                        <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Tidak Aktif</option>
                                    </select>
                                </div>
                                <div class="col-md-2 d-flex align-items-end">
                                    <button type="submit" class="btn btn-primary w-100">
                                        <i class="ti ti-search"></i> Filter
                                    </button>
                                </div>
                            </div>
                            @if(request()->hasAny(['search', 'role', 'status']))
                            <div class="mt-2">
                                <a href="{{ route('admin.index') }}" class="btn btn-sm btn-outline-secondary">
                                    <i class="ti ti-x"></i> Reset Filter
                                </a>
                            </div>
                            @endif
                        </form>

                        <!-- Table -->
                        <div class="table-responsive">
                            <table class="table table-hover table-bordered" id="adminTable">
                                <thead class="table-light">
                                    <tr>
                                        <th width="50">No</th>
                                        <th>Nama</th>
                                        <th>Email</th>
                                        <th>Role</th>
                                        <th>Telepon</th>
                                        <th>Status</th>
                                        <th width="200" class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($users as $index => $user)
                                    <tr>
                                        <td>{{ $users->firstItem() + $index }}</td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="avtar avtar-s bg-light-primary rounded-circle me-2">
                                                    <i class="ti ti-user f-14"></i>
                                                </div>
                                                <div>
                                                    <strong>{{ $user->name }}</strong>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <a href="mailto:{{ $user->email }}" class="text-decoration-none">
                                                <i class="ti ti-mail me-1"></i>{{ $user->email }}
                                            </a>
                                        </td>
                                        <td>
                                            @if($user->role == 'admin')
                                            <span class="badge bg-danger">Admin</span>
                                            @elseif($user->role == 'manager')
                                            <span class="badge bg-warning">Manager</span>
                                            @else
                                            <span class="badge bg-info">Kasir</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($user->telepon)
                                            <a href="tel:{{ $user->telepon }}" class="text-decoration-none">
                                                <i class="ti ti-phone me-1"></i>{{ $user->telepon }}
                                            </a>
                                            @else
                                            <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($user->status == 'active')
                                            <span class="badge bg-success">Aktif</span>
                                            @else
                                            <span class="badge bg-secondary">Tidak Aktif</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('admin.show', $user->id) }}" 
                                                   class="btn btn-sm btn-info" 
                                                   title="Detail"
                                                   data-bs-toggle="tooltip">
                                                    <i class="ti ti-eye"></i>
                                                </a>
                                                <a href="{{ route('admin.edit', $user->id) }}" 
                                                   class="btn btn-sm btn-warning" 
                                                   title="Edit"
                                                   data-bs-toggle="tooltip">
                                                    <i class="ti ti-edit"></i>
                                                </a>
                                                <button type="button" 
                                                        class="btn btn-sm btn-primary" 
                                                        title="Reset Password"
                                                        data-bs-toggle="tooltip"
                                                        onclick="showResetPasswordModal({{ $user->id }}, '{{ $user->name }}')">
                                                    <i class="ti ti-key"></i>
                                                </button>
                                                <button type="button" 
                                                        class="btn btn-sm btn-danger btn-delete" 
                                                        title="Hapus"
                                                        data-bs-toggle="tooltip"
                                                        data-id="{{ $user->id }}"
                                                        data-nama="{{ $user->name }}">
                                                    <i class="ti ti-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-4">
                                            <div class="text-muted">
                                                <i class="ti ti-users-off" style="font-size: 48px;"></i>
                                                <p class="mt-2">Tidak ada data admin/user</p>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        @if($users->hasPages())
                        <div class="d-flex justify-content-center mt-3">
                            {{ $users->links() }}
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
                <h6 class="mb-2">Apakah Anda yakin ingin menghapus admin/user ini?</h6>
                <p class="mb-0">
                    <strong id="deleteAdminName" class="text-danger"></strong>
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

<!-- Reset Password Modal -->
<div class="modal fade" id="resetPasswordModal" tabindex="-1" aria-labelledby="resetPasswordModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="resetPasswordModalLabel">Reset Password</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="resetPasswordForm" method="POST">
                @csrf
                <div class="modal-body">
                    <p>Reset password untuk <strong id="resetPasswordName"></strong></p>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password Baru <span class="text-danger">*</span></label>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>
                    <div class="mb-3">
                        <label for="password_confirmation" class="form-label">Konfirmasi Password <span class="text-danger">*</span></label>
                        <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Reset Password</button>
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
    function confirmDelete(id, name) {
        // Set nama admin di modal
        const deleteAdminName = document.getElementById('deleteAdminName');
        if (deleteAdminName) {
            deleteAdminName.textContent = name;
        }
        
        // Set form action
        const deleteForm = document.getElementById('deleteForm');
        if (deleteForm) {
            deleteForm.action = '{{ url("admin") }}/' + id;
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

    // Reset password modal
    function showResetPasswordModal(id, name) {
        document.getElementById('resetPasswordName').textContent = name;
        document.getElementById('resetPasswordForm').action = '{{ url("admin") }}/' + id + '/reset-password';
        document.getElementById('password').value = '';
        document.getElementById('password_confirmation').value = '';
        const resetModal = new bootstrap.Modal(document.getElementById('resetPasswordModal'));
        resetModal.show();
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

