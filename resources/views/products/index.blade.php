@extends('layouts.app')

@section('title', 'Data Barang')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Data Barang</li>
@endsection

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0">Data Barang</h4>
        @if(Auth::user()->role !== 'pemilik')
            <a href="{{ route('products.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle me-2"></i>Tambah Barang
            </a>
        @endif
    </div>

    <div class="card">
        <div class="card-header">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <i class="bi bi-box me-2"></i>Daftar Barang
                </div>
                <div class="col-md-6">
                    <form action="" method="GET">
                        <div class="input-group">
                            <input type="text" name="search" class="form-control" placeholder="Cari barang..." value="{{ request('search') }}">
                            <button class="btn btn-outline-secondary" type="submit">
                                <i class="bi bi-search"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th width="5%">No</th>
                            <th width="15%">Kode/Barcode</th>
                            <th>Nama Barang</th>
                            <th width="10%">Satuan</th>
                            <th width="10%">Stok</th>
                            <th width="12%">Harga</th>
                            @if(Auth::user()->role !== 'pemilik')
                                <th width="15%">Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($products as $index => $product)
                            <tr>
                                <td>{{ $products->firstItem() + $index }}</td>
                                <td><code>{{ $product->barcode }}</code></td>
                                <td>
                                    <strong>{{ $product->name }}</strong>
                                    @if($product->category)
                                        <br><small class="text-muted">{{ $product->category }}</small>
                                    @endif
                                </td>
                                <td>{{ $product->unit }}</td>
                                <td>
                                    <span class="badge {{ $product->isLowStock() ? 'bg-danger' : 'bg-success' }}">
                                        {{ $product->stock }}
                                    </span>
                                    @if($product->isLowStock())
                                        <i class="bi bi-exclamation-triangle text-warning" title="Stok rendah!"></i>
                                    @endif
                                </td>
                                <td>{{ $product->formatted_price }}</td>
                                @if(Auth::user()->role !== 'pemilik')
                                    <td>
                                        <a href="{{ route('products.show', $product) }}" class="btn btn-sm btn-info" title="Detail">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('products.edit', $product) }}" class="btn btn-sm btn-warning" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <a href="{{ route('products.print-barcode', $product) }}" class="btn btn-sm btn-secondary" title="Cetak Barcode">
                                            <i class="bi bi-upc"></i>
                                        </a>
                                        <form action="{{ route('products.destroy', $product) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" title="Hapus" onclick="return confirm('Yakin hapus barang ini?')">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ Auth::user()->role !== 'pemilik' ? 7 : 6 }}" class="text-center text-muted py-4">
                                    <i class="bi bi-inbox" style="font-size: 2rem;"></i>
                                    <p class="mb-0 mt-2">Belum ada data barang</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($products->hasPages())
                <div class="d-flex justify-content-center mt-3">
                    {{ $products->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
