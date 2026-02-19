@extends('layouts.app')

@section('title', 'Laporan')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Laporan</li>
@endsection

@section('content')
<div class="container-fluid">
    <h4 class="mb-4">Pusat Laporan</h4>

    <!-- Quick Stats -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="rounded-circle bg-primary bg-opacity-10 p-3 me-3">
                            <i class="bi bi-box-seam text-primary fs-4"></i>
                        </div>
                        <div>
                            <small class="text-muted">Total Barang</small>
                            <h4 class="mb-0">{{ number_format($totalProducts) }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="rounded-circle bg-success bg-opacity-10 p-3 me-3">
                            <i class="bi bi-archive text-success fs-4"></i>
                        </div>
                        <div>
                            <small class="text-muted">Total Stok</small>
                            <h4 class="mb-0">{{ number_format($totalStock) }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="rounded-circle bg-warning bg-opacity-10 p-3 me-3">
                            <i class="bi bi-exclamation-triangle text-warning fs-4"></i>
                        </div>
                        <div>
                            <small class="text-muted">Stok Menipis</small>
                            <h4 class="mb-0">{{ number_format($lowStockCount) }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="rounded-circle bg-danger bg-opacity-10 p-3 me-3">
                            <i class="bi bi-x-circle text-danger fs-4"></i>
                        </div>
                        <div>
                            <small class="text-muted">Stok Habis</small>
                            <h4 class="mb-0">{{ number_format($outOfStockCount) }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Today's Activity -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white">
                    <h6 class="mb-0"><i class="bi bi-calendar-day me-2"></i>Aktivitas Hari Ini</h6>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-6">
                            <div class="p-3 bg-success bg-opacity-10 rounded">
                                <i class="bi bi-box-arrow-in-down text-success fs-1"></i>
                                <h3 class="text-success mb-0 mt-2">{{ number_format($todayIn) }}</h3>
                                <small class="text-muted">Barang Masuk</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-3 bg-danger bg-opacity-10 rounded">
                                <i class="bi bi-box-arrow-up text-danger fs-1"></i>
                                <h3 class="text-danger mb-0 mt-2">{{ number_format($todayOut) }}</h3>
                                <small class="text-muted">Barang Keluar</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white">
                    <h6 class="mb-0"><i class="bi bi-calendar-month me-2"></i>Aktivitas Bulan Ini</h6>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-6">
                            <div class="p-3 bg-success bg-opacity-10 rounded">
                                <i class="bi bi-box-arrow-in-down text-success fs-1"></i>
                                <h3 class="text-success mb-0 mt-2">{{ number_format($monthIn) }}</h3>
                                <small class="text-muted">Barang Masuk</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-3 bg-danger bg-opacity-10 rounded">
                                <i class="bi bi-box-arrow-up text-danger fs-1"></i>
                                <h3 class="text-danger mb-0 mt-2">{{ number_format($monthOut) }}</h3>
                                <small class="text-muted">Barang Keluar</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Report Links -->
    <h5 class="mb-3">Pilih Jenis Laporan</h5>
    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body text-center py-5">
                    <div class="rounded-circle bg-success bg-opacity-10 d-inline-flex p-4 mb-3">
                        <i class="bi bi-archive text-success" style="font-size: 3rem;"></i>
                    </div>
                    <h5 class="mt-2">Laporan Stok Barang</h5>
                    <p class="text-muted">Lihat laporan stok barang saat ini, termasuk barang dengan stok menipis dan habis</p>
                    <a href="{{ route('reports.stock') }}" class="btn btn-success">
                        <i class="bi bi-eye me-2"></i>Lihat Laporan
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body text-center py-5">
                    <div class="rounded-circle bg-primary bg-opacity-10 d-inline-flex p-4 mb-3">
                        <i class="bi bi-clock-history text-primary" style="font-size: 3rem;"></i>
                    </div>
                    <h5 class="mt-2">Laporan Transaksi</h5>
                    <p class="text-muted">Lihat laporan transaksi barang masuk/keluar dengan grafik dan statistik</p>
                    <a href="{{ route('reports.transactions') }}" class="btn btn-primary">
                        <i class="bi bi-eye me-2"></i>Lihat Laporan
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
