@extends('layouts.master')
@section('content')

<div class="pc-container">
    <div class="pc-content">
        <!-- [ Main Content ] start -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5>Tambah Jenis Baru</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('jenis.store') }}" method="POST" id="jenisForm">
                            @csrf

                            <div class="mb-3">
                                <label for="nama" class="form-label">Nama Jenis <span class="text-danger">*</span></label>
                                <input type="text" 
                                       class="form-control @error('nama') is-invalid @enderror" 
                                       id="nama" 
                                       name="nama" 
                                       value="{{ old('nama') }}" 
                                       required
                                       placeholder="Contoh: Makanan, Minuman, Snack, dll"
                                       autofocus>
                                @error('nama')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="form-text text-muted">Masukkan nama jenis/kategori barang</small>
                            </div>

                            <div class="d-flex justify-content-between">
                                <a href="{{ route('jenis.index') }}" class="btn btn-secondary">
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
    // Auto-focus on nama input
    document.addEventListener('DOMContentLoaded', function() {
        document.getElementById('nama').focus();
    });
</script>
@endpush

