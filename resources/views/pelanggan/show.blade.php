@extends('layouts.master')
@section('content')

<div class="pc-container">
    <div class="pc-content">
        <!-- [ Main Content ] start -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5>Detail Pelanggan</h5>
                        <div>
                            <a href="{{ route('pelanggan.edit', $pelanggan->id) }}" class="btn btn-warning btn-sm">
                                <i class="ti ti-edit"></i> Edit
                            </a>
                            <a href="{{ route('pelanggan.index') }}" class="btn btn-secondary btn-sm">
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
                                        <h4 class="mb-1">{{ $pelanggan->nama }}</h4>
                                        <p class="text-muted mb-0">{{ $pelanggan->kode }}</p>
                                    </div>
                                </div>

                                <!-- Quick Actions -->
                                <div class="card mt-3">
                                    <div class="card-header">
                                        <h6 class="mb-0">Quick Actions</h6>
                                    </div>
                                    <div class="card-body">
                                        @if($pelanggan->email)
                                        <a href="mailto:{{ $pelanggan->email }}" class="btn btn-outline-primary w-100 mb-2">
                                            <i class="ti ti-mail me-2"></i> Kirim Email
                                        </a>
                                        @endif
                                        @if($pelanggan->telepon)
                                        <a href="tel:{{ $pelanggan->telepon }}" class="btn btn-outline-success w-100 mb-2">
                                            <i class="ti ti-phone me-2"></i> Hubungi
                                        </a>
                                        @endif
                                        <a href="https://wa.me/{{ str_replace('+', '', str_replace(' ', '', $pelanggan->telepon)) }}" 
                                           class="btn btn-outline-success w-100 mb-2"
                                           target="_blank"
                                           @if(!$pelanggan->telepon) style="display:none;" @endif>
                                            <i class="ti ti-brand-whatsapp me-2"></i> WhatsApp
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-8">
                                <table class="table table-bordered">
                                    <tr>
                                        <th width="200">Kode Pelanggan</th>
                                        <td><strong class="text-primary">{{ $pelanggan->kode }}</strong></td>
                                    </tr>
                                    <tr>
                                        <th>Nama</th>
                                        <td>{{ $pelanggan->nama }}</td>
                                    </tr>
                                    <tr>
                                        <th>Email</th>
                                        <td>
                                            @if($pelanggan->email)
                                            <a href="mailto:{{ $pelanggan->email }}" class="text-decoration-none">
                                                <i class="ti ti-mail me-1"></i>{{ $pelanggan->email }}
                                            </a>
                                            @else
                                            <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Telepon</th>
                                        <td>
                                            @if($pelanggan->telepon)
                                            <a href="tel:{{ $pelanggan->telepon }}" class="text-decoration-none">
                                                <i class="ti ti-phone me-1"></i>{{ $pelanggan->telepon }}
                                            </a>
                                            @else
                                            <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Alamat</th>
                                        <td>{{ $pelanggan->alamat ?: '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Kota</th>
                                        <td>
                                            @if($pelanggan->kota)
                                            <span class="badge bg-info">{{ $pelanggan->kota }}</span>
                                            @else
                                            <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Kode Pos</th>
                                        <td>{{ $pelanggan->kode_pos ?: '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Catatan</th>
                                        <td>{{ $pelanggan->catatan ?: '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Dibuat</th>
                                        <td>{{ $pelanggan->created_at->format('d M Y H:i') }}</td>
                                    </tr>
                                    <tr>
                                        <th>Diperbarui</th>
                                        <td>{{ $pelanggan->updated_at->format('d M Y H:i') }}</td>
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

@endsection

