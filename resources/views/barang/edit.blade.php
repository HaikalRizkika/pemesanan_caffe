@extends('layouts.master')
@section('content')

<div class="pc-container">
    <div class="pc-content">
        <!-- [ Main Content ] start -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5>Edit Barang</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('barang.update', $barang->id) }}" method="POST" enctype="multipart/form-data" id="barangForm">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="kode" class="form-label">Kode Barang <span class="text-danger">*</span></label>
                                        <input type="text"
                                               class="form-control @error('kode') is-invalid @enderror"
                                               id="kode"
                                               name="kode"
                                               value="{{ old('kode', $barang->kode) }}"
                                               required>
                                        @error('kode')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="nama" class="form-label">Nama Barang <span class="text-danger">*</span></label>
                                        <input type="text"
                                               class="form-control @error('nama') is-invalid @enderror"
                                               id="nama"
                                               name="nama"
                                               value="{{ old('nama', $barang->nama) }}"
                                               required>
                                        @error('nama')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="jenis_id" class="form-label">Jenis</label>
                                        <select class="form-select @error('jenis_id') is-invalid @enderror"
                                                id="jenis_id"
                                                name="jenis_id">
                                            <option value="">Pilih Jenis</option>
                                            @foreach($jenis as $j)
                                            <option value="{{ $j->id }}"
                                                    {{ old('jenis_id', $barang->jenis_id) == $j->id ? 'selected' : '' }}>
                                                {{ $j->nama }}
                                            </option>
                                            @endforeach
                                        </select>
                                        @error('jenis_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="supplier_id" class="form-label">Supplier</label>
                                        <select class="form-select @error('supplier_id') is-invalid @enderror"
                                                id="supplier_id"
                                                name="supplier_id">
                                            <option value="">Pilih Supplier</option>
                                            @foreach($suppliers as $s)
                                            <option value="{{ $s->id }}"
                                                    {{ old('supplier_id', $barang->supplier_id) == $s->id ? 'selected' : '' }}>
                                                {{ $s->nama }}
                                            </option>
                                            @endforeach
                                        </select>
                                        @error('supplier_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="harga" class="form-label">Harga <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-text">Rp</span>
                                            <input type="number"
                                                   class="form-control @error('harga') is-invalid @enderror"
                                                   id="harga"
                                                   name="harga"
                                                   value="{{ old('harga', $barang->harga) }}"
                                                   min="0"
                                                   step="0.01"
                                                   required>
                                        </div>
                                        @error('harga')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="stok" class="form-label">Stok <span class="text-danger">*</span></label>
                                        <input type="number"
                                               class="form-control @error('stok') is-invalid @enderror"
                                               id="stok"
                                               name="stok"
                                               value="{{ old('stok', $barang->stok) }}"
                                               min="0"
                                               required>
                                        @error('stok')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="deskripsi" class="form-label">Deskripsi</label>
                                <textarea class="form-control @error('deskripsi') is-invalid @enderror"
                                          id="deskripsi"
                                          name="deskripsi"
                                          rows="4">{{ old('deskripsi', $barang->deskripsi) }}</textarea>
                                @error('deskripsi')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="gambar" class="form-label">Gambar Barang</label>
                                @if($barang->gambar)
                                <div class="mb-2">
                                    <img src="{{ asset('storage/barang/' . $barang->gambar) }}"
                                         alt="{{ $barang->nama }}"
                                         class="img-thumbnail"
                                         style="max-width: 200px; max-height: 200px;">
                                    <p class="text-muted small mt-1">Gambar saat ini</p>
                                </div>
                                @endif
                                <input type="file"
                                       class="form-control @error('gambar') is-invalid @enderror"
                                       id="gambar"
                                       name="gambar"
                                       accept="image/*"
                                       onchange="previewImage(this)">
                                @error('gambar')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="form-text text-muted">Biarkan kosong jika tidak ingin mengubah gambar</small>
                                <div id="imagePreview" class="mt-2" style="display: none;">
                                    <img id="previewImg" src="" alt="Preview" class="img-thumbnail" style="max-width: 200px; max-height: 200px;">
                                    <p class="text-muted small mt-1">Preview gambar baru</p>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between">
                                <a href="{{ route('barang.index') }}" class="btn btn-secondary">
                                    <i class="ti ti-arrow-left"></i> Kembali
                                </a>
                                <button type="submit" class="btn btn-primary" id="submitBtn">
                                    <i class="ti ti-check"></i>
                                    <span class="btn-text">Update</span>
                                    <span class="btn-loading d-none">
                                        <span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span>
                                        Memperbarui...
                                    </span>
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
    // Image preview
    function previewImage(input) {
        const preview = document.getElementById('imagePreview');
        const previewImg = document.getElementById('previewImg');

        if (input.files && input.files[0]) {
            const reader = new FileReader();

            reader.onload = function(e) {
                previewImg.src = e.target.result;
                preview.style.display = 'block';
            }

            reader.readAsDataURL(input.files[0]);
        } else {
            preview.style.display = 'none';
        }
    }

    // Real-time validation
    const form = document.getElementById('barangForm');
    const kodeInput = document.getElementById('kode');
    const namaInput = document.getElementById('nama');
    const hargaInput = document.getElementById('harga');
    const stokInput = document.getElementById('stok');
    const submitBtn = document.getElementById('submitBtn');

    // Format harga with thousand separator
    const originalHarga = parseFloat(hargaInput.value);
    hargaInput.addEventListener('input', function(e) {
        let value = e.target.value.replace(/[^\d]/g, '');
        if (value) {
            value = parseInt(value).toLocaleString('id-ID');
            e.target.value = value;
        }
    });

    // Real-time validation feedback
    function validateField(input, validator) {
        const isValid = validator(input.value);
        if (isValid) {
            input.classList.remove('is-invalid');
            input.classList.add('is-valid');
        } else {
            input.classList.remove('is-valid');
            if (input.value) {
                input.classList.add('is-invalid');
            }
        }
        return isValid;
    }

    // Validate kode
    kodeInput.addEventListener('blur', function() {
        validateField(this, (value) => value.length >= 3);
    });

    // Validate nama
    namaInput.addEventListener('blur', function() {
        validateField(this, (value) => value.length >= 3);
    });

    // Validate harga
    hargaInput.addEventListener('blur', function() {
        const value = parseFloat(this.value.replace(/[^\d]/g, ''));
        validateField(this, (val) => !isNaN(value) && value > 0);
    });

    // Validate stok
    stokInput.addEventListener('blur', function() {
        const value = parseInt(this.value);
        validateField(this, (val) => !isNaN(value) && value >= 0);
    });

    // Form submission with loading state
    form.addEventListener('submit', function(e) {
        const harga = parseFloat(hargaInput.value.replace(/[^\d]/g, ''));
        const stok = parseInt(stokInput.value);

        // Validate before submit
        if (isNaN(harga) || harga < 0) {
            e.preventDefault();
            hargaInput.classList.add('is-invalid');
            hargaInput.focus();
            return false;
        }

        if (isNaN(stok) || stok < 0) {
            e.preventDefault();
            stokInput.classList.add('is-invalid');
            stokInput.focus();
            return false;
        }

        // Show loading state
        const btnText = submitBtn.querySelector('.btn-text');
        const btnLoading = submitBtn.querySelector('.btn-loading');
        btnText.classList.add('d-none');
        btnLoading.classList.remove('d-none');
        submitBtn.disabled = true;

        // Restore harga value without formatting for submission
        hargaInput.value = harga;
    });
</script>
@endpush

