@extends('layouts.master')
@section('content')

<div class="pc-container">
    <div class="pc-content">
        <!-- [ Main Content ] start -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5>Tambah Detail Penjualan</h5>
                        @if($penjualan)
                        <a href="{{ route('penjualan.detail', $penjualan->id) }}" class="btn btn-secondary btn-sm">
                            <i class="ti ti-arrow-left"></i> Kembali ke Penjualan
                        </a>
                        @endif
                    </div>
                    <div class="card-body">
                        @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="ti ti-check-circle me-2"></i>
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        @endif

                        @if($penjualan)
                        <div class="alert alert-info">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <strong>Penjualan:</strong> {{ $penjualan->kode }}<br>
                                    <small>Tanggal: {{ $penjualan->tanggal->format('d M Y') }} |
                                    Pelanggan: {{ $penjualan->pelanggan->nama ?? 'Tanpa Pelanggan' }}</small>
                                </div>
                                <div>
                                    <strong>Total: Rp {{ number_format($penjualan->total, 0, ',', '.') }}</strong>
                                </div>
                            </div>
                        </div>
                        @endif

                        <form action="{{ route('detail-penjualan.store') }}" method="POST" id="detailPenjualanForm">
                            @csrf

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="penjualan_id" class="form-label">Penjualan <span class="text-danger">*</span></label>
                                        <select class="form-select @error('penjualan_id') is-invalid @enderror"
                                                id="penjualan_id"
                                                name="penjualan_id"
                                                required
                                                onchange="loadPenjualanInfo(this.value)">
                                            <option value="">Pilih Penjualan</option>
                                            @foreach($penjualans as $p)
                                            <option value="{{ $p->id }}"
                                                    {{ ($penjualan && $penjualan->id == $p->id) ? 'selected' : '' }}>
                                                {{ $p->kode }} - {{ $p->pelanggan->nama ?? 'Tanpa Pelanggan' }}
                                                ({{ $p->tanggal->format('d M Y') }})
                                            </option>
                                            @endforeach
                                        </select>
                                        @error('penjualan_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <small class="form-text text-muted">
                                            <a href="#" data-bs-toggle="modal" data-bs-target="#createPenjualanModal">
                                                <i class="ti ti-plus"></i> Buat Penjualan Baru
                                            </a>
                                        </small>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="barang_id" class="form-label">Barang <span class="text-danger">*</span></label>
                                        <select class="form-select @error('barang_id') is-invalid @enderror"
                                                id="barang_id"
                                                name="barang_id"
                                                required
                                                onchange="loadBarangInfo(this.value)">
                                            <option value="">Pilih Barang</option>
                                            @foreach($barangs as $barang)
                                            <option value="{{ $barang->id }}"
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
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="jumlah" class="form-label">Jumlah <span class="text-danger">*</span></label>
                                        <input type="number"
                                               class="form-control @error('jumlah') is-invalid @enderror"
                                               id="jumlah"
                                               name="jumlah"
                                               value="{{ old('jumlah', 1) }}"
                                               min="1"
                                               required
                                               oninput="calculateTotals()">
                                        @error('jumlah')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <small class="form-text text-muted" id="stokInfo"></small>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Harga Satuan</label>
                                        <div class="input-group">
                                            <span class="input-group-text">Rp</span>
                                            <input type="text"
                                                   class="form-control"
                                                   id="harga_satuan"
                                                   readonly
                                                   value="0">
                                        </div>
                                        <small class="form-text text-muted">Harga per unit barang</small>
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
                                                   value="{{ old('diskon_persen', 0) }}"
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
                                <a href="{{ route('detail-penjualan.index') }}" class="btn btn-secondary">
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

<!-- Create Penjualan Modal -->
<div class="modal fade" id="createPenjualanModal" tabindex="-1" aria-labelledby="createPenjualanModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="createPenjualanModalLabel">Buat Penjualan Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('penjualan.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="kode" class="form-label">Kode Penjualan <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="kode" required placeholder="PJN001">
                    </div>
                    <div class="mb-3">
                        <label for="tanggal" class="form-label">Tanggal <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" name="tanggal" required value="{{ date('Y-m-d') }}">
                    </div>
                    <div class="mb-3">
                        <label for="pelanggan_id" class="form-label">Pelanggan</label>
                        <select class="form-select" name="pelanggan_id">
                            <option value="">Pilih Pelanggan</option>
                            @foreach(\App\Models\Pelanggan::all() as $p)
                            <option value="{{ $p->id }}">{{ $p->nama }} ({{ $p->kode }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="catatan" class="form-label">Catatan</label>
                        <textarea class="form-control" name="catatan" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Buat Penjualan</button>
                </div>
            </form>
        </div>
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

            document.getElementById('harga_satuan').value = selectedHarga.toLocaleString('id-ID');
            document.getElementById('barangInfo').innerHTML = `
                <div class="alert alert-info py-2 mb-0">
                    <small>
                        <strong>Harga:</strong> Rp ${selectedHarga.toLocaleString('id-ID')} |
                        <strong>Stok Tersedia:</strong> ${selectedStok}
                    </small>
                </div>
            `;
            document.getElementById('stokInfo').textContent = `Stok tersedia: ${selectedStok}`;
            document.getElementById('jumlah').max = selectedStok;
        } else {
            document.getElementById('harga_satuan').value = '0';
            document.getElementById('barangInfo').innerHTML = '';
            document.getElementById('stokInfo').textContent = '';
            selectedHarga = 0;
            selectedStok = 0;
        }
        calculateTotals();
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

    function loadPenjualanInfo(penjualanId) {
        // Optional: Load penjualan info via AJAX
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

