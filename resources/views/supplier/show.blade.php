@extends('layouts.master')
@section('content')

<div class="pc-container">
    <div class="pc-content">
        <!-- [ Main Content ] start -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5>Detail Supplier</h5>
                        <div>
                            <a href="{{ route('supplier.edit', $supplier->id) }}" class="btn btn-warning btn-sm">
                                <i class="ti ti-edit"></i> Edit
                            </a>
                            <a href="{{ route('supplier.index') }}" class="btn btn-secondary btn-sm">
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
                                            <i class="ti ti-truck f-32"></i>
                                        </div>
                                        <h4 class="mb-1">{{ $supplier->nama }}</h4>
                                        <p class="text-muted mb-0">Supplier</p>
                                    </div>
                                </div>

                                <!-- Quick Actions -->
                                <div class="card mt-3">
                                    <div class="card-header">
                                        <h6 class="mb-0">Quick Actions</h6>
                                    </div>
                                    <div class="card-body">
                                        @if($supplier->email)
                                        <a href="mailto:{{ $supplier->email }}" class="btn btn-outline-primary w-100 mb-2">
                                            <i class="ti ti-mail me-2"></i> Kirim Email
                                        </a>
                                        @endif
                                        @if($supplier->telepon)
                                        <a href="tel:{{ $supplier->telepon }}" class="btn btn-outline-success w-100 mb-2">
                                            <i class="ti ti-phone me-2"></i> Hubungi
                                        </a>
                                        <a href="https://wa.me/{{ str_replace('+', '', str_replace(' ', '', $supplier->telepon)) }}" 
                                           class="btn btn-outline-success w-100 mb-2"
                                           target="_blank">
                                            <i class="ti ti-brand-whatsapp me-2"></i> WhatsApp
                                        </a>
                                        @endif
                                    </div>
                                </div>

                                <!-- Statistics -->
                                <div class="card mt-3">
                                    <div class="card-header">
                                        <h6 class="mb-0">Statistik</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <span>Total Barang:</span>
                                            <strong class="text-primary">{{ $supplier->barangs->count() }}</strong>
                                        </div>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <span>Dibuat:</span>
                                            <small class="text-muted">{{ $supplier->created_at->format('d M Y') }}</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-8">
                                <table class="table table-bordered">
                                    <tr>
                                        <th width="200">Nama Supplier</th>
                                        <td><strong>{{ $supplier->nama }}</strong></td>
                                    </tr>
                                    <tr>
                                        <th>Email</th>
                                        <td>
                                            @if($supplier->email)
                                            <a href="mailto:{{ $supplier->email }}" class="text-decoration-none">
                                                <i class="ti ti-mail me-1"></i>{{ $supplier->email }}
                                            </a>
                                            @else
                                            <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Telepon</th>
                                        <td>
                                            @if($supplier->telepon)
                                            <a href="tel:{{ $supplier->telepon }}" class="text-decoration-none">
                                                <i class="ti ti-phone me-1"></i>{{ $supplier->telepon }}
                                            </a>
                                            @else
                                            <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Alamat</th>
                                        <td>{{ $supplier->alamat ?: '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Kota</th>
                                        <td>
                                            @if($supplier->kota)
                                            <span class="badge bg-info">{{ $supplier->kota }}</span>
                                            @else
                                            <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Kode Pos</th>
                                        <td>{{ $supplier->kode_pos ?: '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Catatan</th>
                                        <td>{{ $supplier->catatan ?: '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Dibuat</th>
                                        <td>{{ $supplier->created_at->format('d M Y H:i') }}</td>
                                    </tr>
                                    <tr>
                                        <th>Diperbarui</th>
                                        <td>{{ $supplier->updated_at->format('d M Y H:i') }}</td>
                                    </tr>
                                </table>

                                <!-- Daftar Barang -->
                                <h6 class="mb-3 mt-4">Daftar Barang</h6>
                                @if($supplier->barangs->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-hover table-bordered">
                                        <thead class="table-light">
                                            <tr>
                                                <th width="50">No</th>
                                                <th>Kode</th>
                                                <th>Nama Barang</th>
                                                <th>Harga</th>
                                                <th>Stok</th>
                                                <th class="text-center">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($supplier->barangs as $index => $barang)
                                            <tr>
                                                <td>{{ $index + 1 }}</td>
                                                <td><strong>{{ $barang->kode }}</strong></td>
                                                <td>{{ $barang->nama }}</td>
                                                <td>Rp {{ number_format($barang->harga, 0, ',', '.') }}</td>
                                                <td>
                                                    @if($barang->stok > 0)
                                                    <span class="badge bg-success">{{ $barang->stok }}</span>
                                                    @else
                                                    <span class="badge bg-danger">Habis</span>
                                                    @endif
                                                </td>
                                                <td class="text-center">
                                                    <a href="{{ route('barang.show', $barang->id) }}" 
                                                       class="btn btn-sm btn-info" 
                                                       title="Detail">
                                                        <i class="ti ti-eye"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                @else
                                <div class="alert alert-info">
                                    <i class="ti ti-info-circle me-2"></i>
                                    Belum ada barang dari supplier ini.
                                </div>
                                @endif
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

