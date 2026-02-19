@extends('layouts.app')

@section('title', 'Barang Keluar')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Barang Keluar</li>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header bg-danger text-white">
                    <i class="bi bi-box-arrow-up me-2"></i>Input Barang Keluar
                </div>
                <div class="card-body">
                    <form action="{{ route('transactions.outgoing.store') }}" method="POST" id="outgoingForm">
                        @csrf
                        <input type="hidden" name="product_id" id="product_id">

                        <div class="mb-3">
                            <label for="barcode" class="form-label">Scan / Kode Barang <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="text" class="form-control" id="barcode" placeholder="Scan atau masukkan kode barang..." value="{{ request('barcode') }}" autofocus>
                                <button class="btn btn-outline-secondary" type="button" id="searchBtn">
                                    <i class="bi bi-search"></i>
                                </button>
                            </div>
                            <small class="text-muted">Tekan Enter atau klik tombol cari</small>
                        </div>

                        <div id="productInfo" class="alert alert-warning d-none mb-3">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-box-seam fs-1 me-3"></i>
                                <div>
                                    <h6 class="mb-1" id="display_name">-</h6>
                                    <small>Stok tersedia: <strong id="display_stock">-</strong></small>
                                </div>
                            </div>
                        </div>

                        <input type="hidden" id="product_name">
                        <input type="hidden" id="current_stock">
                        <input type="hidden" id="max_stock" value="0">

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="quantity" class="form-label">Jumlah Keluar <span class="text-danger">*</span></label>
                                <input type="number" class="form-control form-control-lg" id="quantity" name="quantity" min="1" value="1" required>
                                <small class="text-danger" id="stock-warning"></small>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="date" class="form-label">Tanggal</label>
                                <input type="date" class="form-control" id="date" name="date" value="{{ date('Y-m-d') }}">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="notes" class="form-label">Keterangan</label>
                            <textarea class="form-control" id="notes" name="notes" rows="2" placeholder="Contoh: Penjualan, Retur, dll"></textarea>
                        </div>

                        <button type="submit" class="btn btn-danger w-100" id="submitBtn" disabled>
                            <i class="bi bi-dash-circle me-2"></i>Simpan Barang Keluar
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-clock-history me-2"></i>Transaksi Keluar Hari Ini</span>
                    <span class="badge bg-danger">{{ $todayTransactions->count() }} transaksi</span>
                </div>
                <div class="card-body" style="max-height: 500px; overflow-y: auto;">
                    <div class="table-responsive">
                        <table class="table table-sm table-hover">
                            <thead class="table-light sticky-top">
                                <tr>
                                    <th>Waktu</th>
                                    <th>Barang</th>
                                    <th class="text-end">Jumlah</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($todayTransactions as $trx)
                                <tr>
                                    <td>{{ $trx->created_at->format('H:i') }}</td>
                                    <td>
                                        <strong>{{ $trx->product->name ?? '-' }}</strong>
                                        <br><small class="text-muted">{{ $trx->product->barcode ?? '' }}</small>
                                    </td>
                                    <td class="text-end">
                                        <span class="badge bg-danger">-{{ $trx->quantity }}</span>
                                        <br><small class="text-muted">{{ $trx->stock_before }} → {{ $trx->stock_after }}</small>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted py-3">
                                        <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                        Belum ada transaksi hari ini
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const barcodeInput = document.getElementById('barcode');
    const searchBtn = document.getElementById('searchBtn');
    const productIdInput = document.getElementById('product_id');
    const productInfoDiv = document.getElementById('productInfo');
    const displayName = document.getElementById('display_name');
    const displayStock = document.getElementById('display_stock');
    const maxStockInput = document.getElementById('max_stock');
    const quantityInput = document.getElementById('quantity');
    const stockWarning = document.getElementById('stock-warning');
    const submitBtn = document.getElementById('submitBtn');

    let productUnit = '';

    // Search product function
    function searchProduct(barcode) {
        if (!barcode) {
            alert('Masukkan kode barang terlebih dahulu!');
            return;
        }

        // Show loading
        searchBtn.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';
        searchBtn.disabled = true;

        fetch('{{ route("products.scan.process") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify({ barcode: barcode })
        })
        .then(response => response.json())
        .then(data => {
            searchBtn.innerHTML = '<i class="bi bi-search"></i>';
            searchBtn.disabled = false;

            if (data.success && data.product) {
                productIdInput.value = data.product.id;
                displayName.textContent = data.product.name;
                displayStock.textContent = data.product.stock + ' ' + data.product.unit;
                productUnit = data.product.unit;
                maxStockInput.value = data.product.stock;
                quantityInput.max = data.product.stock;

                productInfoDiv.classList.remove('d-none');

                if (data.product.stock > 0) {
                    submitBtn.disabled = false;
                    stockWarning.textContent = '';
                    quantityInput.focus();
                    quantityInput.select();
                } else {
                    submitBtn.disabled = true;
                    stockWarning.textContent = 'Stok kosong! Tidak bisa melakukan transaksi keluar.';
                }
            } else {
                resetForm();
                alert('Barang dengan kode "' + barcode + '" tidak ditemukan!');
                barcodeInput.focus();
            }
        })
        .catch(error => {
            searchBtn.innerHTML = '<i class="bi bi-search"></i>';
            searchBtn.disabled = false;
            console.error('Error:', error);
            alert('Terjadi kesalahan saat mencari barang');
        });
    }

    function resetForm() {
        productIdInput.value = '';
        productInfoDiv.classList.add('d-none');
        maxStockInput.value = '0';
        submitBtn.disabled = true;
        stockWarning.textContent = '';
    }

    // Validate quantity
    quantityInput.addEventListener('input', function() {
        const max = parseInt(maxStockInput.value) || 0;
        const qty = parseInt(this.value) || 0;

        if (max === 0) {
            return; // No product selected yet
        }

        if (qty > max) {
            stockWarning.textContent = 'Jumlah melebihi stok tersedia (' + max + ' ' + productUnit + ')!';
            submitBtn.disabled = true;
        } else if (qty <= 0) {
            stockWarning.textContent = 'Jumlah harus lebih dari 0';
            submitBtn.disabled = true;
        } else {
            stockWarning.textContent = '';
            submitBtn.disabled = false;
        }
    });

    // Search button click
    searchBtn.addEventListener('click', function() {
        searchProduct(barcodeInput.value.trim());
    });

    // Enter key on barcode input
    barcodeInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            searchProduct(barcodeInput.value.trim());
        }
    });

    // Auto-search if barcode is provided in URL
    document.addEventListener('DOMContentLoaded', function() {
        const urlBarcode = barcodeInput.value.trim();
        if (urlBarcode) {
            searchProduct(urlBarcode);
        } else {
            barcodeInput.focus();
        }
    });
</script>
@endpush
