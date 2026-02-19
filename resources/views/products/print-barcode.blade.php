@extends('layouts.app')

@section('title', 'Cetak Barcode')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('products.index') }}">Data Barang</a></li>
    <li class="breadcrumb-item active">Cetak Barcode</li>
@endsection

@push('styles')
<style>
    @media print {
        body * {
            visibility: hidden;
        }
        .print-area, .print-area * {
            visibility: visible;
        }
        .print-area {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
        }
        .no-print {
            display: none !important;
        }
        .barcode-item {
            page-break-inside: avoid;
            margin-bottom: 10px;
        }
    }

    .barcode-item {
        border: 1px dashed #ccc;
        padding: 15px;
        margin: 10px;
        display: inline-block;
        text-align: center;
        background: #fff;
    }

    .barcode-item .product-name {
        font-size: 12px;
        font-weight: bold;
        margin-bottom: 5px;
        max-width: 200px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .barcode-item .product-price {
        font-size: 14px;
        font-weight: bold;
        color: #333;
        margin-top: 5px;
    }
</style>
@endpush

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header no-print">
                    <i class="bi bi-upc me-2"></i>Cetak Barcode - {{ $product->name }}
                </div>
                <div class="card-body">
                    <div class="row no-print mb-3">
                        <div class="col-md-6">
                            <label for="copies" class="form-label">Jumlah Cetak</label>
                            <input type="number" class="form-control" id="copies" value="1" min="1" max="100">
                        </div>
                        <div class="col-md-6 d-flex align-items-end">
                            <button class="btn btn-outline-primary" onclick="generateBarcodes()">
                                <i class="bi bi-arrow-repeat me-2"></i>Generate
                            </button>
                        </div>
                    </div>

                    <hr class="no-print">

                    <div class="print-area text-center" id="barcodeContainer">
                        <div class="barcode-item">
                            <div class="product-name">{{ $product->name }}</div>
                            <svg id="barcode"></svg>
                            <div class="product-price">{{ $product->formatted_price }}</div>
                        </div>
                    </div>
                </div>
                <div class="card-footer no-print">
                    <a href="{{ route('products.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left me-2"></i>Kembali
                    </a>
                    <button class="btn btn-primary" onclick="window.print()">
                        <i class="bi bi-printer me-2"></i>Cetak
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.6/dist/JsBarcode.all.min.js"></script>
<script>
    // Generate barcode on page load
    document.addEventListener('DOMContentLoaded', function() {
        JsBarcode("#barcode", "{{ $product->barcode }}", {
            format: "CODE128",
            width: 2,
            height: 50,
            displayValue: true,
            fontSize: 14,
            margin: 10
        });
    });

    function generateBarcodes() {
        const copies = parseInt(document.getElementById('copies').value) || 1;
        const container = document.getElementById('barcodeContainer');

        container.innerHTML = '';

        for (let i = 0; i < copies; i++) {
            const item = document.createElement('div');
            item.className = 'barcode-item';
            item.innerHTML = `
                <div class="product-name">{{ $product->name }}</div>
                <svg id="barcode-${i}"></svg>
                <div class="product-price">{{ $product->formatted_price }}</div>
            `;
            container.appendChild(item);

            JsBarcode(`#barcode-${i}`, "{{ $product->barcode }}", {
                format: "CODE128",
                width: 2,
                height: 50,
                displayValue: true,
                fontSize: 14,
                margin: 10
            });
        }
    }
</script>
@endpush
