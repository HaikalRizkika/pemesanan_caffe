@extends('layouts.master')
@section('content')

<div class="pc-container">
    <div class="pc-content">
        <!-- [ Main Content ] start -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                        <h5>Detail Penjualan - {{ $penjualan->kode }}</h5>
                        <div>
                            @if($penjualan->status == 'selesai')
                            <a href="{{ route('detail-penjualan.print', $penjualan->id) }}" class="btn btn-info btn-sm" target="_blank">
                                <i class="ti ti-printer"></i> Print Struk
                            </a>
                            <button type="button" class="btn btn-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#receiptModal">
                                <i class="ti ti-eye"></i> Lihat Struk
                            </button>
                            @endif
                            <a href="{{ route('detail-penjualan.create', ['penjualan_id' => $penjualan->id]) }}" class="btn btn-primary btn-sm">
                                <i class="ti ti-plus"></i> Tambah Item
                            </a>
                            <a href="{{ route('detail-penjualan.index') }}" class="btn btn-secondary btn-sm">
                                <i class="ti ti-arrow-left"></i> Kembali
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="ti ti-check-circle me-2"></i>
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        @endif

                        <!-- Penjualan Info -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="card bg-light-primary">
                                    <div class="card-body">
                                        <h6 class="text-muted mb-2">Informasi Penjualan</h6>
                                        <table class="table table-sm table-borderless mb-0">
                                            <tr>
                                                <th width="120">Kode:</th>
                                                <td><strong>{{ $penjualan->kode }}</strong></td>
                                            </tr>
                                            <tr>
                                                <th>Tanggal:</th>
                                                <td>{{ $penjualan->tanggal->format('d M Y') }}</td>
                                            </tr>
                                            <tr>
                                                <th>Pelanggan:</th>
                                                <td>
                                                    @if($penjualan->pelanggan)
                                                    <span class="badge bg-info">{{ $penjualan->pelanggan->nama }}</span>
                                                    @else
                                                    <span class="text-muted">Tanpa Pelanggan</span>
                                                    @endif
                                                </td>
                                            </tr>
                                            <tr>
                                                <th>Status:</th>
                                                <td>
                                                    @if($penjualan->status == 'selesai')
                                                    <span class="badge bg-success">Selesai</span>
                                                    @elseif($penjualan->status == 'batal')
                                                    <span class="badge bg-danger">Batal</span>
                                                    @else
                                                    <span class="badge bg-warning">Pending</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card bg-light-success">
                                    <div class="card-body text-center">
                                        <h6 class="text-muted mb-2">Total Penjualan</h6>
                                        <h2 class="mb-0 text-success">Rp {{ number_format($penjualan->total, 0, ',', '.') }}</h2>
                                        <small class="text-muted">{{ $penjualan->detailPenjualans->count() }} item</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        @if($penjualan->catatan)
                        <div class="alert alert-info">
                            <strong>Catatan:</strong> {{ $penjualan->catatan }}
                        </div>
                        @endif

                        <!-- Detail Items -->
                        <h6 class="mb-3">Item Penjualan</h6>
                        <div class="table-responsive">
                            <table class="table table-hover table-bordered">
                                <thead class="table-light">
                                    <tr>
                                        <th width="50">No</th>
                                        <th>Barang</th>
                                        <th class="text-center">Jumlah</th>
                                        <th class="text-end">Harga Satuan</th>
                                        <th class="text-center">Diskon (%)</th>
                                        <th class="text-end">Total Setelah Diskon</th>
                                        <th width="120" class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($penjualan->detailPenjualans as $index => $detail)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                @if($detail->barang->gambar)
                                                <img src="{{ asset('storage/barang/' . $detail->barang->gambar) }}"
                                                     alt="{{ $detail->barang->nama }}"
                                                     class="img-thumbnail me-2"
                                                     style="width: 50px; height: 50px; object-fit: cover;">
                                                @else
                                                <div class="bg-light d-flex align-items-center justify-content-center me-2"
                                                     style="width: 50px; height: 50px;">
                                                    <i class="ti ti-package text-muted"></i>
                                                </div>
                                                @endif
                                                <div>
                                                    <strong>{{ $detail->barang->nama }}</strong><br>
                                                    <small class="text-muted">{{ $detail->barang->kode }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-secondary">{{ $detail->jumlah }}</span>
                                        </td>
                                        <td class="text-end">Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }}</td>
                                        <td class="text-center">
                                            @if($detail->diskon_persen > 0)
                                            <span class="badge bg-warning">{{ $detail->diskon_persen }}%</span>
                                            @else
                                            <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td class="text-end">
                                            <strong class="text-success">Rp {{ number_format($detail->harga_satuan * $detail->jumlah * (1 - $detail->diskon_persen / 100), 0, ',', '.') }}</strong>
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('detail-penjualan.edit', $detail->id) }}"
                                                   class="btn btn-sm btn-warning"
                                                   title="Edit"
                                                   data-bs-toggle="tooltip">
                                                    <i class="ti ti-edit"></i> Edit
                                                </a>
                                                <button type="button"
                                                        class="btn btn-sm btn-danger"
                                                        title="Hapus"
                                                        data-bs-toggle="tooltip"
                                                        onclick="confirmDelete({{ $detail->id }}, '{{ $detail->barang->nama }}')">
                                                    <i class="ti ti-trash"></i> Hapus
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-4">
                                            <div class="text-muted">
                                                <i class="ti ti-shopping-cart-off" style="font-size: 48px;"></i>
                                                <p class="mt-2">Belum ada item penjualan</p>
                                                <a href="{{ route('detail-penjualan.create', ['penjualan_id' => $penjualan->id]) }}" class="btn btn-primary btn-sm mt-2">
                                                    <i class="ti ti-plus"></i> Tambah Item
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                                @if($penjualan->detailPenjualans->count() > 0)
                                <tfoot class="table-light">
                                    <tr>
                                        <th colspan="5" class="text-end">Total:</th>
                                        <th class="text-end">Rp {{ number_format($penjualan->total, 0, ',', '.') }}</th>
                                        <th></th>
                                    </tr>
                                </tfoot>
                                @endif
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- [ Main Content ] end -->
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteModalLabel">Konfirmasi Hapus</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin menghapus item <strong id="deleteItemName"></strong>?</p>
                <p class="text-danger small mb-0">Stok barang akan dikembalikan dan total penjualan akan diupdate!</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <form id="deleteForm" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Hapus</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Receipt Modal -->
<div class="modal fade" id="receiptModal" tabindex="-1" aria-labelledby="receiptModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="receiptModalLabel">Struk Penjualan - {{ $penjualan->kode }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
                <div style="font-family: 'Courier New', monospace; font-size: 12px; line-height: 1.4; margin: 0; padding: 20px; max-width: 100%; margin: 0 auto; background: #f8f9fa;">
                    <div style="text-align: center; border-bottom: 1px dashed #000; padding-bottom: 10px; margin-bottom: 10px;">
                        <h2 style="margin: 0; font-size: 18px; font-weight: bold;">CAFFE SHOP</h2>
                        <p style="margin: 5px 0;">Jl. Contoh No. 123<br>
                        Kota, Provinsi 12345<br>
                        Telp: (021) 12345678</p>
                    </div>

                    <div style="margin-bottom: 10px;">
                        <table style="width: 100%; border-collapse: collapse;">
                            <tr>
                                <th style="text-align: left; padding: 2px 0; font-weight: normal;">No. Transaksi:</th>
                                <td>{{ $penjualan->kode }}</td>
                            </tr>
                            <tr>
                                <th style="text-align: left; padding: 2px 0; font-weight: normal;">Tanggal:</th>
                                <td>{{ $penjualan->tanggal->format('d/m/Y H:i') }}</td>
                            </tr>
                            @if($penjualan->pelanggan)
                            <tr>
                                <th style="text-align: left; padding: 2px 0; font-weight: normal;">Pelanggan:</th>
                                <td>{{ $penjualan->pelanggan->nama }}</td>
                            </tr>
                            @endif
                        </table>
                    </div>

                    <div style="border-top: 1px dashed #000; margin: 5px 0;"></div>

                    <div style="margin-bottom: 10px;">
                        <table style="width: 100%; border-collapse: collapse;">
                            <thead>
                                <tr>
                                    <th colspan="3" style="text-align: left;">Item</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($penjualan->detailPenjualans as $detail)
                                <tr>
                                    <td colspan="3">
                                        <strong>{{ $detail->barang->nama }}</strong>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="text-align: center; width: 30px;">{{ $detail->jumlah }}x</td>
                                    <td style="text-align: right; width: 60px;">@Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }}</td>
                                    @if($detail->diskon_persen > 0)
                                    <td style="text-align: right; width: 60px;">@Rp {{ number_format($detail->harga_satuan * $detail->jumlah * (1 - $detail->diskon_persen / 100), 0, ',', '.') }}</td>
                                    @else
                                    <td style="text-align: right; width: 60px;">@Rp {{ number_format($detail->harga_satuan * $detail->jumlah, 0, ',', '.') }}</td>
                                    @endif
                                </tr>
                                @if($detail->diskon_persen > 0)
                                <tr>
                                    <td colspan="2" style="font-size: 10px; padding-left: 10px;">Diskon {{ $detail->diskon_persen }}%</td>
                                    <td style="text-align: right; font-size: 10px;">-@Rp {{ number_format($detail->harga_satuan * $detail->jumlah * ($detail->diskon_persen / 100), 0, ',', '.') }}</td>
                                </tr>
                                @endif
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div style="border-top: 1px solid #000; padding-top: 5px; text-align: right; font-weight: bold;">
                        <strong>TOTAL: @Rp {{ number_format($penjualan->total, 0, ',', '.') }}</strong>
                    </div>

                    <div style="text-align: center; border-top: 1px dashed #000; padding-top: 10px; margin-top: 10px; font-size: 10px;">
                        <p>Terima Kasih Atas Kunjungan Anda</p>
                        <p>Barang yang sudah dibeli tidak dapat dikembalikan</p>
                        <p>Printed: {{ now()->format('d/m/Y H:i:s') }}</p>
                        <div style="text-align: center; margin-top: 10px;">
                            {!! QrCode::format('svg')->size(100)->generate($penjualan->kode) !!}
                            <p style="font-size: 8px; margin: 5px 0 0 0;">{{ $penjualan->kode }}</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="ti ti-x"></i> Tutup
                </button>
                <button type="button" class="btn btn-success" onclick="printReceipt()">
                    <i class="ti ti-device-floppy"></i> Cetak Langsung
                </button>
                <a href="{{ route('detail-penjualan.print', $penjualan->id) }}" class="btn btn-info" target="_blank">
                    <i class="ti ti-printer"></i> Print Struk
                </a>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    // Auto-hide alerts
    setTimeout(function() {
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(function(alert) {
            if (alert.id !== 'deleteModal') {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            }
        });
    }, 5000);

    // Delete confirmation
    function confirmDelete(id, nama) {
        document.getElementById('deleteItemName').textContent = nama;
        document.getElementById('deleteForm').action = '{{ url("detail-penjualan") }}/' + id;
        const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
        deleteModal.show();
    }

    // Initialize tooltips
    document.addEventListener('DOMContentLoaded', function() {
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    });

    // Print receipt function
    function printReceipt() {
        const printContent = document.querySelector('#receiptModal .modal-body').innerHTML;
        const originalContent = document.body.innerHTML;

        document.body.innerHTML = `
            <html>
                <head>
                    <title>Struk Penjualan - {{ $penjualan->kode }}</title>
                    <style>
                        body {
                            font-family: 'Courier New', monospace;
                            font-size: 12px;
                            line-height: 1.4;
                            margin: 0;
                            padding: 10px;
                            max-width: 300px;
                            margin: 0 auto;
                        }
                        .header {
                            text-align: center;
                            border-bottom: 1px dashed #000;
                            padding-bottom: 10px;
                            margin-bottom: 10px;
                        }
                        .header h2 {
                            margin: 0;
                            font-size: 16px;
                            font-weight: bold;
                        }
                        .header p {
                            margin: 5px 0;
                        }
                        .info {
                            margin-bottom: 10px;
                        }
                        .info table {
                            width: 100%;
                            border-collapse: collapse;
                        }
                        .info th, .info td {
                            text-align: left;
                            padding: 2px 0;
                        }
                        .items {
                            margin-bottom: 10px;
                        }
                        .items table {
                            width: 100%;
                            border-collapse: collapse;
                        }
                        .items th, .items td {
                            padding: 3px 0;
                            text-align: left;
                        }
                        .items .qty {
                            text-align: center;
                            width: 30px;
                        }
                        .items .price {
                            text-align: right;
                            width: 60px;
                        }
                        .total {
                            border-top: 1px solid #000;
                            padding-top: 5px;
                            text-align: right;
                            font-weight: bold;
                        }
                        .footer {
                            text-align: center;
                            border-top: 1px dashed #000;
                            padding-top: 10px;
                            margin-top: 10px;
                            font-size: 10px;
                        }
                        .divider {
                            border-top: 1px dashed #000;
                            margin: 5px 0;
                        }
                    </style>
                </head>
                <body>
                    ${printContent}
                </body>
            </html>
        `;

        window.print();
        document.body.innerHTML = originalContent;

        // Reinitialize tooltips and modal after print
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    }
</script>
@endpush

