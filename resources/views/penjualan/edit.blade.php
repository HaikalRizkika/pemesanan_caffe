@extends('layouts.master')
@section('content')

<div class="pc-container">
    <div class="pc-content">
        <!-- [ Main Content ] start -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5>Edit Penjualan</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('penjualan.update', $penjualan->id) }}" method="POST" id="penjualanForm">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="kode" class="form-label">Kode Penjualan <span class="text-danger">*</span></label>
                                        <input type="text" 
                                               class="form-control @error('kode') is-invalid @enderror" 
                                               id="kode" 
                                               name="kode" 
                                               value="{{ old('kode', $penjualan->kode) }}" 
                                               required>
                                        @error('kode')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="tanggal" class="form-label">Tanggal <span class="text-danger">*</span></label>
                                        <input type="date" 
                                               class="form-control @error('tanggal') is-invalid @enderror" 
                                               id="tanggal" 
                                               name="tanggal" 
                                               value="{{ old('tanggal', $penjualan->tanggal->format('Y-m-d')) }}" 
                                               required>
                                        @error('tanggal')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="pelanggan_id" class="form-label">Pelanggan</label>
                                        <select class="form-select @error('pelanggan_id') is-invalid @enderror" 
                                                id="pelanggan_id" 
                                                name="pelanggan_id">
                                            <option value="">Pilih Pelanggan</option>
                                            @foreach($pelanggans as $p)
                                            <option value="{{ $p->id }}" 
                                                    {{ old('pelanggan_id', $penjualan->pelanggan_id) == $p->id ? 'selected' : '' }}>
                                                {{ $p->nama }} ({{ $p->kode }})
                                            </option>
                                            @endforeach
                                        </select>
                                        @error('pelanggan_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                                        <select class="form-select @error('status') is-invalid @enderror" 
                                                id="status" 
                                                name="status" 
                                                required>
                                            <option value="pending" {{ old('status', $penjualan->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                                            <option value="selesai" {{ old('status', $penjualan->status) == 'selesai' ? 'selected' : '' }}>Selesai</option>
                                            <option value="batal" {{ old('status', $penjualan->status) == 'batal' ? 'selected' : '' }}>Batal</option>
                                        </select>
                                        @error('status')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="catatan" class="form-label">Catatan</label>
                                <textarea class="form-control @error('catatan') is-invalid @enderror" 
                                          id="catatan" 
                                          name="catatan" 
                                          rows="3">{{ old('catatan', $penjualan->catatan) }}</textarea>
                                @error('catatan')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="alert alert-info">
                                <strong>Total Penjualan:</strong> Rp {{ number_format($penjualan->total, 0, ',', '.') }}<br>
                                <strong>Jumlah Item:</strong> {{ $penjualan->detailPenjualans->count() }} item
                            </div>

                            <div class="d-flex justify-content-between">
                                <a href="{{ route('penjualan.index') }}" class="btn btn-secondary">
                                    <i class="ti ti-arrow-left"></i> Kembali
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="ti ti-check"></i> Update
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- [ Main Content ] end -->
    </div>
</div>

@endsection

