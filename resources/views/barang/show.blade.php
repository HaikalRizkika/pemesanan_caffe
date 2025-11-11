@extends('layouts.master')
@section('content')

<div class="pc-container">
    <div class="pc-content">
        <!-- [ Main Content ] start -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5>Detail Barang</h5>
                        <div>
                            <a href="{{ route('barang.edit', $barang->id) }}" class="btn btn-warning btn-sm">
                                <i class="ti ti-edit"></i> Edit
                            </a>
                            <a href="{{ route('barang.index') }}" class="btn btn-secondary btn-sm">
                                <i class="ti ti-arrow-left"></i> Kembali
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4">
                                @if($barang->gambar)
                                <img src="{{ asset('storage/barang/' . $barang->gambar) }}" 
                                     alt="{{ $barang->nama }}" 
                                     class="img-fluid rounded mb-3"
                                     style="max-height: 400px; width: 100%; object-fit: cover;">
                                @else
                                <div class="bg-light d-flex align-items-center justify-content-center rounded mb-3" 
                                     style="height: 400px;">
                                    <div class="text-center text-muted">
                                        <i class="ti ti-image" style="font-size: 64px;"></i>
                                        <p class="mt-2">Tidak ada gambar</p>
                                    </div>
                                </div>
                                @endif
                            </div>
                            <div class="col-md-8">
                                <table class="table table-bordered">
                                    <tr>
                                        <th width="200">Kode Barang</th>
                                        <td><strong>{{ $barang->kode }}</strong></td>
                                    </tr>
                                    <tr>
                                        <th>Nama Barang</th>
                                        <td>{{ $barang->nama }}</td>
                                    </tr>
                                    <tr>
                                        <th>Jenis</th>
                                        <td>
                                            @if($barang->jenis)
                                            <span class="badge bg-info">{{ $barang->jenis->nama }}</span>
                                            @else
                                            <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Supplier</th>
                                        <td>
                                            @if($barang->supplier)
                                                    <span class="badge bg-secondary">{{ $barang->supplier->nama }}</span>
                                            @else
                                            <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Harga</th>
                                        <td><strong class="text-primary">Rp {{ number_format($barang->harga, 0, ',', '.') }}</strong></td>
                                    </tr>
                                    <tr>
                                        <th>Stok</th>
                                        <td>
                                            @if($barang->stok > 0)
                                            <span class="badge bg-success fs-6">{{ $barang->stok }} unit</span>
                                            @else
                                            <span class="badge bg-danger fs-6">Habis</span>
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Deskripsi</th>
                                        <td>{{ $barang->deskripsi ?: '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Dibuat</th>
                                        <td>{{ $barang->created_at->format('d M Y H:i') }}</td>
                                    </tr>
                                    <tr>
                                        <th>Diperbarui</th>
                                        <td>{{ $barang->updated_at->format('d M Y H:i') }}</td>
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

