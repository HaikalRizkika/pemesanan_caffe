@extends('layouts.master')
@section('content')

<div class="pc-container">
    <div class="pc-content">
        <!-- [ Main Content ] start -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5>Detail Jenis - {{ $jenis->nama }}</h5>
                        <div>
                            <a href="{{ route('jenis.edit', $jenis->id) }}" class="btn btn-warning btn-sm">
                                <i class="ti ti-edit"></i> Edit
                            </a>
                            <a href="{{ route('jenis.index') }}" class="btn btn-secondary btn-sm">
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
                                            <i class="ti ti-category f-32"></i>
                                        </div>
                                        <h4 class="mb-1">{{ $jenis->nama }}</h4>
                                        <p class="text-muted mb-0">Jenis Barang</p>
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
                                            <strong class="text-primary">{{ $jenis->barangs->count() }}</strong>
                                        </div>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <span>Dibuat:</span>
                                            <small class="text-muted">{{ $jenis->created_at->format('d M Y') }}</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-8">
                                <h6 class="mb-3">Daftar Barang</h6>
                                @if($jenis->barangs->count() > 0)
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
                                            @foreach($jenis->barangs as $index => $barang)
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
                                    Belum ada barang dengan jenis ini.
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

