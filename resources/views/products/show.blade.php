@extends('layouts.app')

@section('title', 'Detail Barang')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('products.index') }}">Data Barang</a></li>
    <li class="breadcrumb-item active">Detail</li>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <i class="bi bi-eye me-2"></i>Detail Barang
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <tr>
                            <th width="30%" class="bg-light">Kode/Barcode</th>
                            <td><code class="fs-5">{{ $product->barcode }}</code></td>
                        </tr>
                        <tr>
                            <th class="bg-light">Nama Barang</th>
                            <td>{{ $product->name }}</td>
                        </tr>
                        <tr>
                            <th class="bg-light">Kategori</th>
                            <td>{{ $product->category ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th class="bg-light">Satuan</th>
                            <td>{{ $product->unit }}</td>
                        </tr>
                        <tr>
                            <th class="bg-light">Stok</th>
                            <td>
                                <span class="badge {{ $product->isLowStock() ? 'bg-danger' : 'bg-success' }} fs-6">
                                    {{ $product->stock }}
                                </span>
                                @if($product->isLowStock())
                                    <span class="text-danger ms-2">
                                        <i class="bi bi-exclamation-triangle"></i> Stok rendah!
                                    </span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th class="bg-light">Stok Minimum</th>
                            <td>{{ $product->min_stock }}</td>
                        </tr>
                        <tr>
                            <th class="bg-light">Harga</th>
                            <td class="fw-bold text-primary">{{ $product->formatted_price }}</td>
                        </tr>
                        <tr>
                            <th class="bg-light">Deskripsi</th>
                            <td>{{ $product->description ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th class="bg-light">Dibuat</th>
                            <td>{{ $product->created_at->format('d M Y H:i') }}</td>
                        </tr>
                        <tr>
                            <th class="bg-light">Diupdate</th>
                            <td>{{ $product->updated_at->format('d M Y H:i') }}</td>
                        </tr>
                    </table>
                </div>
                <div class="card-footer d-flex justify-content-between">
                    <a href="{{ route('products.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left me-2"></i>Kembali
                    </a>
                    <div>
                        <a href="{{ route('products.print-barcode', $product) }}" class="btn btn-info">
                            <i class="bi bi-upc me-2"></i>Cetak Barcode
                        </a>
                        <a href="{{ route('products.edit', $product) }}" class="btn btn-warning">
                            <i class="bi bi-pencil me-2"></i>Edit
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
