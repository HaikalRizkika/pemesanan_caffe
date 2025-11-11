@extends('layouts.master')
@section('content')

<div class="pc-container">
    <div class="pc-content">
        <!-- [ Main Content ] start -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5>Tambah Pelanggan Baru</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('pelanggan.store') }}" method="POST" id="pelangganForm">
                            @csrf

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="kode" class="form-label">Kode Pelanggan <span class="text-danger">*</span></label>
                                        <input type="text" 
                                               class="form-control @error('kode') is-invalid @enderror" 
                                               id="kode" 
                                               name="kode" 
                                               value="{{ old('kode') }}" 
                                               required
                                               placeholder="Contoh: PLG001">
                                        @error('kode')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <small class="form-text text-muted">Kode unik untuk identifikasi pelanggan</small>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="nama" class="form-label">Nama Pelanggan <span class="text-danger">*</span></label>
                                        <input type="text" 
                                               class="form-control @error('nama') is-invalid @enderror" 
                                               id="nama" 
                                               name="nama" 
                                               value="{{ old('nama') }}" 
                                               required
                                               placeholder="Masukkan nama pelanggan">
                                        @error('nama')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="email" class="form-label">Email</label>
                                        <input type="email" 
                                               class="form-control @error('email') is-invalid @enderror" 
                                               id="email" 
                                               name="email" 
                                               value="{{ old('email') }}" 
                                               placeholder="email@example.com">
                                        @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="telepon" class="form-label">Telepon</label>
                                        <input type="text" 
                                               class="form-control @error('telepon') is-invalid @enderror" 
                                               id="telepon" 
                                               name="telepon" 
                                               value="{{ old('telepon') }}" 
                                               placeholder="081234567890">
                                        @error('telepon')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="alamat" class="form-label">Alamat</label>
                                <textarea class="form-control @error('alamat') is-invalid @enderror" 
                                          id="alamat" 
                                          name="alamat" 
                                          rows="3" 
                                          placeholder="Masukkan alamat lengkap">{{ old('alamat') }}</textarea>
                                @error('alamat')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="kota" class="form-label">Kota</label>
                                        <input type="text" 
                                               class="form-control @error('kota') is-invalid @enderror" 
                                               id="kota" 
                                               name="kota" 
                                               value="{{ old('kota') }}" 
                                               placeholder="Masukkan kota">
                                        @error('kota')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="kode_pos" class="form-label">Kode Pos</label>
                                        <input type="text" 
                                               class="form-control @error('kode_pos') is-invalid @enderror" 
                                               id="kode_pos" 
                                               name="kode_pos" 
                                               value="{{ old('kode_pos') }}" 
                                               placeholder="12345"
                                               maxlength="10">
                                        @error('kode_pos')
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
                                          rows="3" 
                                          placeholder="Catatan tambahan tentang pelanggan">{{ old('catatan') }}</textarea>
                                @error('catatan')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="d-flex justify-content-between">
                                <a href="{{ route('pelanggan.index') }}" class="btn btn-secondary">
                                    <i class="ti ti-arrow-left"></i> Kembali
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="ti ti-check"></i> Simpan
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
    // Format telepon input (only numbers)
    document.getElementById('telepon').addEventListener('input', function(e) {
        this.value = this.value.replace(/[^0-9]/g, '');
    });

    // Format kode pos input (only numbers)
    document.getElementById('kode_pos').addEventListener('input', function(e) {
        this.value = this.value.replace(/[^0-9]/g, '');
    });

    // Form validation
    document.getElementById('pelangganForm').addEventListener('submit', function(e) {
        const email = document.getElementById('email').value;
        
        if (email && !email.includes('@')) {
            e.preventDefault();
            alert('Format email tidak valid!');
            return false;
        }
    });

    // Auto-generate kode (optional enhancement)
    document.getElementById('nama').addEventListener('blur', function() {
        const kodeInput = document.getElementById('kode');
        if (!kodeInput.value && this.value) {
            // Optional: Generate kode from nama
            // const generatedKode = 'PLG' + this.value.substring(0, 3).toUpperCase();
            // kodeInput.value = generatedKode;
        }
    });
</script>
@endpush

