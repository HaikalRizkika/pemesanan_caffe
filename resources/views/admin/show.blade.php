@extends('layouts.master')
@section('content')

<div class="pc-container">
    <div class="pc-content">
        <!-- [ Main Content ] start -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5>Detail Admin/User</h5>
                        <div>
                            <a href="{{ route('admin.edit', $admin->id) }}" class="btn btn-warning btn-sm">
                                <i class="ti ti-edit"></i> Edit
                            </a>
                            <a href="{{ route('admin.index') }}" class="btn btn-secondary btn-sm">
                                <i class="ti ti-arrow-left"></i> Kembali
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="card bg-light-primary">
                                    <div class="card-body text-center">
                                        <div class="avtar avtar-xl bg-primary rounded-circle mx-auto mb-3">
                                            <i class="ti ti-user f-32"></i>
                                        </div>
                                        <h4 class="mb-1">{{ $admin->name }}</h4>
                                        <p class="text-muted mb-0">{{ $admin->email }}</p>
                                        <div class="mt-3">
                                            @if($admin->role == 'admin')
                                            <span class="badge bg-danger fs-6">Admin</span>
                                            @elseif($admin->role == 'manager')
                                            <span class="badge bg-warning fs-6">Manager</span>
                                            @else
                                            <span class="badge bg-info fs-6">Kasir</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <!-- Quick Actions -->
                                <div class="card mt-3">
                                    <div class="card-header">
                                        <h6 class="mb-0">Quick Actions</h6>
                                    </div>
                                    <div class="card-body">
                                        @if($admin->email)
                                        <a href="mailto:{{ $admin->email }}" class="btn btn-outline-primary w-100 mb-2">
                                            <i class="ti ti-mail me-2"></i> Kirim Email
                                        </a>
                                        @endif
                                        @if($admin->telepon)
                                        <a href="tel:{{ $admin->telepon }}" class="btn btn-outline-success w-100 mb-2">
                                            <i class="ti ti-phone me-2"></i> Hubungi
                                        </a>
                                        @endif
                                        <button type="button" 
                                                class="btn btn-outline-warning w-100 mb-2"
                                                onclick="showResetPasswordModal({{ $admin->id }}, '{{ $admin->name }}')">
                                            <i class="ti ti-key me-2"></i> Reset Password
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-8">
                                <table class="table table-bordered">
                                    <tr>
                                        <th width="200">Nama</th>
                                        <td>{{ $admin->name }}</td>
                                    </tr>
                                    <tr>
                                        <th>Email</th>
                                        <td>
                                            <a href="mailto:{{ $admin->email }}" class="text-decoration-none">
                                                <i class="ti ti-mail me-1"></i>{{ $admin->email }}
                                            </a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Role</th>
                                        <td>
                                            @if($admin->role == 'admin')
                                            <span class="badge bg-danger">Admin</span>
                                            @elseif($admin->role == 'manager')
                                            <span class="badge bg-warning">Manager</span>
                                            @else
                                            <span class="badge bg-info">Kasir</span>
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Status</th>
                                        <td>
                                            @if($admin->status == 'active')
                                            <span class="badge bg-success">Aktif</span>
                                            @else
                                            <span class="badge bg-secondary">Tidak Aktif</span>
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Telepon</th>
                                        <td>
                                            @if($admin->telepon)
                                            <a href="tel:{{ $admin->telepon }}" class="text-decoration-none">
                                                <i class="ti ti-phone me-1"></i>{{ $admin->telepon }}
                                            </a>
                                            @else
                                            <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Alamat</th>
                                        <td>{{ $admin->alamat ?: '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Dibuat</th>
                                        <td>{{ $admin->created_at->format('d M Y H:i') }}</td>
                                    </tr>
                                    <tr>
                                        <th>Diperbarui</th>
                                        <td>{{ $admin->updated_at->format('d M Y H:i') }}</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- [ Main Content ] end -->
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
    // Reset password modal
    function showResetPasswordModal(id, name) {
        document.getElementById('resetPasswordName').textContent = name;
        document.getElementById('resetPasswordForm').action = '{{ url("admin") }}/' + id + '/reset-password';
        document.getElementById('password').value = '';
        document.getElementById('password_confirmation').value = '';
        const resetModal = new bootstrap.Modal(document.getElementById('resetPasswordModal'));
        resetModal.show();
    }
</script>
@endpush

