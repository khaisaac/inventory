@extends('layouts.app')

@section('title', 'Laporan Stok')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('reports.index') }}">Laporan</a></li>
    <li class="breadcrumb-item active">Stok Barang</li>
@endsection

@push('styles')
<style>
    @media print {
        .no-print { display: none !important; }
        .card { border: none !important; box-shadow: none !important; }
        .sidebar, .topbar, .breadcrumb, footer { display: none !important; }
        .main-content { margin: 0 !important; padding: 0 !important; }
        body { background: white !important; }
    }
</style>
@endpush

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4 no-print">
        <h4 class="mb-0">Laporan Stok Barang</h4>
        <div>
            <button class="btn btn-outline-secondary me-2" onclick="window.print()">
                <i class="bi bi-printer me-2"></i>Cetak
            </button>
            <a href="{{ route('reports.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left me-2"></i>Kembali
            </a>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body text-center">
                    <h3 class="mb-0">{{ number_format($summary['total_products']) }}</h3>
                    <small>Total Jenis Barang</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body text-center">
                    <h3 class="mb-0">{{ number_format($summary['total_stock']) }}</h3>
                    <small>Total Unit Stok</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-dark">
                <div class="card-body text-center">
                    <h3 class="mb-0">{{ number_format($summary['low_stock']) }}</h3>
                    <small>Stok Menipis (≤10)</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-danger text-white">
                <div class="card-body text-center">
                    <h3 class="mb-0">{{ number_format($summary['out_of_stock']) }}</h3>
                    <small>Stok Habis</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter -->
    <div class="card mb-4 no-print">
        <div class="card-body">
            <form action="{{ route('reports.stock') }}" method="GET" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Kategori</label>
                    <select name="category" class="form-select">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat }}" {{ request('category') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Status Stok</label>
                    <select name="stock_status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="out" {{ request('stock_status') == 'out' ? 'selected' : '' }}>Stok Habis</option>
                        <option value="low" {{ request('stock_status') == 'low' ? 'selected' : '' }}>Stok Menipis (1-10)</option>
                        <option value="normal" {{ request('stock_status') == 'normal' ? 'selected' : '' }}>Stok Normal (>10)</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Cari</label>
                    <input type="text" name="search" class="form-control" placeholder="Nama / Kode..." value="{{ request('search') }}">
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary me-2">
                        <i class="bi bi-search me-1"></i>Filter
                    </button>
                    <a href="{{ route('reports.stock') }}" class="btn btn-outline-secondary">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Stock Table -->
    <div class="card">
        <div class="card-header d-flex justify-content-between">
            <span><i class="bi bi-archive me-2"></i>Data Stok per {{ date('d F Y') }}</span>
            <span class="badge bg-primary">{{ $products->total() }} barang</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th width="4%" class="text-center">No</th>
                            <th width="12%">
                                <a href="{{ request()->fullUrlWithQuery(['sort' => 'barcode', 'dir' => request('dir') == 'asc' ? 'desc' : 'asc']) }}" class="text-decoration-none text-dark">
                                    Kode <i class="bi bi-arrow-down-up text-muted"></i>
                                </a>
                            </th>
                            <th>
                                <a href="{{ request()->fullUrlWithQuery(['sort' => 'name', 'dir' => request('dir') == 'asc' ? 'desc' : 'asc']) }}" class="text-decoration-none text-dark">
                                    Nama Barang <i class="bi bi-arrow-down-up text-muted"></i>
                                </a>
                            </th>
                            <th width="12%">Kategori</th>
                            <th width="8%">Satuan</th>
                            <th width="8%" class="text-center">
                                <a href="{{ request()->fullUrlWithQuery(['sort' => 'stock', 'dir' => request('dir') == 'asc' ? 'desc' : 'asc']) }}" class="text-decoration-none text-dark">
                                    Stok <i class="bi bi-arrow-down-up text-muted"></i>
                                </a>
                            </th>
                            <th width="12%" class="text-end">Harga</th>
                            <th width="14%" class="text-end">Total Nilai</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($products as $index => $product)
                        <tr>
                            <td class="text-center">{{ $products->firstItem() + $index }}</td>
                            <td><code>{{ $product->barcode }}</code></td>
                            <td>{{ $product->name }}</td>
                            <td>{{ $product->category ?? '-' }}</td>
                            <td>{{ $product->unit }}</td>
                            <td class="text-center">
                                @if($product->stock == 0)
                                    <span class="badge bg-danger">Habis</span>
                                @elseif($product->stock <= 10)
                                    <span class="badge bg-warning text-dark">{{ $product->stock }}</span>
                                @else
                                    <span class="badge bg-success">{{ $product->stock }}</span>
                                @endif
                            </td>
                            <td class="text-end">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                            <td class="text-end fw-bold">Rp {{ number_format($product->stock * $product->price, 0, ',', '.') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                Tidak ada data yang sesuai filter
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                    <tfoot class="table-light">
                        <tr>
                            <th colspan="7" class="text-end">Total Nilai Inventaris:</th>
                            <th class="text-end text-primary fs-5">Rp {{ number_format($summary['total_value'], 0, ',', '.') }}</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
        @if($products->hasPages())
        <div class="card-footer no-print">
            {{ $products->withQueryString()->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
