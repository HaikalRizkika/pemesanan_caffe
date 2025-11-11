@extends('layouts.master')
@section('content')

<div class="pc-container">
    <div class="pc-content">
        <!-- [ Main Content ] start -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5>Edit Detail Penjualan</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('detail-penjualan.update', $detailPenjualan->id) }}" method="POST" id="detailPenjualanForm">
                            @csrf
                            @method('PUT')

                            <div class="alert alert-info">
                                <strong>Penjualan:</strong> {{ $detailPenjualan->penjualan->kode }} |
                                <strong>Tanggal:</strong> {{ $detailPenjualan->penjualan->tanggal->format('d M Y') }}
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="barang_id" class="form-label">Barang <span class="text-danger">*</span></label>
                                        <select class="form-select @error('barang_id') is-invalid @enderror"
                                                id="barang_id"
                                                name="barang_id"
                                                required
                                                onchange="loadBarangInfo(this.value)">
                                            @foreach($barangs as $barang)
                                            <option value="{{ $barang->id }}"
                                                    {{ old('barang_id', $detailPenjualan->barang_id) == $barang->id ? 'selected' : '' }}
                                                    data-harga="{{ $barang->harga }}"
                                                    data-stok="{{ $barang->stok }}">
                                                {{ $barang->nama }} ({{ $barang->kode }}) -
                                                Stok: {{ $barang->stok }} |
                                                Harga: Rp {{ number_format($barang->harga, 0, ',', '.') }}
                                            </option>
                                            @endforeach
                                        </select>
                                        @error('barang_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <div id="barangInfo" class="mt-2"></div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="jumlah" class="form-label">Jumlah <span class="text-danger">*</span></label>
                                        <input type="number"
                                               class="form-control @error('jumlah') is-invalid @enderror"
                                               id="jumlah"
                                               name="jumlah"
                                               value="{{ old('jumlah', $detailPenjualan->jumlah) }}"
                                               min="1"
                                               required
                                               oninput="calculateTotals()">
                                        @error('jumlah')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <small class="form-text text-muted" id="stokInfo"></small>
                                    </div>
                                </div>
                            </div>



                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="diskon_persen" class="form-label">Diskon (%)</label>
                                        <div class="input-group">
                                            <input type="number"
                                                   class="form-control @error('diskon_persen') is-invalid @enderror"
                                                   id="diskon_persen"
                                                   name="diskon_persen"
                                                   value="{{ old('diskon_persen', $detailPenjualan->diskon_persen ?? 0) }}"
                                                   min="0"
                                                   max="100"
                                                   step="0.01"
                                                   oninput="calculateTotals()">
                                            <span class="input-group-text">%</span>
                                        </div>
                                        @error('diskon_persen')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <small class="form-text text-muted">Diskon persentase (0-100%)</small>
                                    </div>
                                </div>


                            </div>

                            <div class="d-flex justify-content-between">
                                <a href="{{ route('penjualan.detail', $detailPenjualan->penjualan_id) }}" class="btn btn-secondary">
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

@push('scripts')
<script>
    let selectedHarga = 0;
    let selectedStok = 0;

    function loadBarangInfo(barangId) {
        const select = document.getElementById('barang_id');
        const option = select.options[select.selectedIndex];

        if (barangId) {
            selectedHarga = parseFloat(option.getAttribute('data-harga')) || 0;
            selectedStok = parseInt(option.getAttribute('data-stok')) || 0;

            document.getElementById('barangInfo').innerHTML = `
                <div class="alert alert-info py-2 mb-0">
                    <small>
                        <strong>Harga:</strong> Rp ${selectedHarga.toLocaleString('id-ID')} |
                        <strong>Stok Tersedia:</strong> ${selectedStok}
                    </small>
                </div>
            `;
            document.getElementById('stokInfo').textContent = `Stok tersedia: ${selectedStok}`;
            document.getElementById('harga_satuan').value = selectedHarga.toLocaleString('id-ID');
        }
        calculateSubtotal();
    }

    function calculateTotals() {
        const jumlah = parseInt(document.getElementById('jumlah').value) || 0;
        const diskonPersen = parseFloat(document.getElementById('diskon_persen').value) || 0;

        // Validate stock
        if (jumlah > selectedStok && selectedStok > 0) {
            document.getElementById('jumlah').classList.add('is-invalid');
            document.getElementById('stokInfo').innerHTML = `<span class="text-danger">Jumlah melebihi stok tersedia!</span>`;
        } else {
            document.getElementById('jumlah').classList.remove('is-invalid');
        }
    }

    // Initialize on page load
    document.addEventListener('DOMContentLoaded', function() {
        const barangId = document.getElementById('barang_id').value;
        if (barangId) {
            loadBarangInfo(barangId);
        }
    });
</script>
@endpush

