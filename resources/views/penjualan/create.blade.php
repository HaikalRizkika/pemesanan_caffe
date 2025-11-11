@extends('layouts.master')
@section('content')

<div class="pc-container">
    <div class="pc-content">
        <!-- [ Main Content ] start -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5>Tambah Penjualan Baru</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('penjualan.store') }}" method="POST" id="penjualanForm">
                            @csrf

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="kode" class="form-label">Kode Penjualan <span class="text-danger">*</span></label>
                                        <input type="text" 
                                               class="form-control @error('kode') is-invalid @enderror" 
                                               id="kode" 
                                               name="kode" 
                                               value="{{ old('kode') }}" 
                                               required
                                               placeholder="Contoh: PJN001">
                                        @error('kode')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <small class="form-text text-muted">Kode unik untuk identifikasi penjualan</small>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="tanggal" class="form-label">Tanggal <span class="text-danger">*</span></label>
                                        <input type="date" 
                                               class="form-control @error('tanggal') is-invalid @enderror" 
                                               id="tanggal" 
                                               name="tanggal" 
                                               value="{{ old('tanggal', date('Y-m-d')) }}" 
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
                                            <option value="{{ $p->id }}" {{ old('pelanggan_id') == $p->id ? 'selected' : '' }}>
                                                {{ $p->nama }} ({{ $p->kode }})
                                            </option>
                                            @endforeach
                                        </select>
                                        @error('pelanggan_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <small class="form-text text-muted">
                                            <a href="{{ route('pelanggan.create') }}" target="_blank">
                                                <i class="ti ti-plus"></i> Tambah Pelanggan Baru
                                            </a>
                                        </small>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="catatan" class="form-label">Catatan</label>
                                <textarea class="form-control @error('catatan') is-invalid @enderror" 
                                          id="catatan" 
                                          name="catatan" 
                                          rows="3" 
                                          placeholder="Catatan tambahan tentang penjualan">{{ old('catatan') }}</textarea>
                                @error('catatan')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="alert alert-info">
                                <i class="ti ti-info-circle me-2"></i>
                                Setelah membuat penjualan, Anda akan diarahkan untuk menambahkan detail penjualan (barang yang dijual).
                            </div>

                            <div class="d-flex justify-content-between">
                                <a href="{{ route('penjualan.index') }}" class="btn btn-secondary">
                                    <i class="ti ti-arrow-left"></i> Kembali
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="ti ti-check"></i> Simpan & Lanjutkan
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

@push('scripts')
<script>
    // Auto-generate kode (optional)
    document.getElementById('tanggal').addEventListener('change', function() {
        const kodeInput = document.getElementById('kode');
        if (!kodeInput.value) {
            const date = new Date(this.value);
            const year = date.getFullYear();
            const month = String(date.getMonth() + 1).padStart(2, '0');
            const day = String(date.getDate()).padStart(2, '0');
            // Optional: Generate kode from date
            // kodeInput.value = 'PJN' + year + month + day;
        }
    });
</script>
@endpush

