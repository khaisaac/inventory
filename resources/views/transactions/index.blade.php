@extends('layouts.app')

@section('title', 'Riwayat Transaksi')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Riwayat Transaksi</li>
@endsection

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0">Riwayat Transaksi</h4>
        <div>
            <a href="{{ route('transactions.incoming') }}" class="btn btn-success me-2">
                <i class="bi bi-box-arrow-in-down me-2"></i>Barang Masuk
            </a>
            <a href="{{ route('transactions.outgoing') }}" class="btn btn-danger">
                <i class="bi bi-box-arrow-up me-2"></i>Barang Keluar
            </a>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="text-white-50">Total Transaksi</h6>
                            <h3 class="mb-0">{{ $transactions->total() }}</h3>
                        </div>
                        <i class="bi bi-arrow-left-right fs-1 opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="text-white-50">Barang Masuk Hari Ini</h6>
                            <h3 class="mb-0">{{ \App\Models\Transaction::incoming()->today()->count() }}</h3>
                        </div>
                        <i class="bi bi-box-arrow-in-down fs-1 opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-danger text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="text-white-50">Barang Keluar Hari Ini</h6>
                            <h3 class="mb-0">{{ \App\Models\Transaction::outgoing()->today()->count() }}</h3>
                        </div>
                        <i class="bi bi-box-arrow-up fs-1 opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <div class="row align-items-center">
                <div class="col-md-4">
                    <i class="bi bi-clock-history me-2"></i>Daftar Transaksi
                </div>
                <div class="col-md-8">
                    <form action="{{ route('transactions.index') }}" method="GET" class="row g-2 justify-content-end">
                        <div class="col-md-3">
                            <select name="type" class="form-select form-select-sm">
                                <option value="">Semua Jenis</option>
                                <option value="in" {{ request('type') == 'in' ? 'selected' : '' }}>Barang Masuk</option>
                                <option value="out" {{ request('type') == 'out' ? 'selected' : '' }}>Barang Keluar</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <input type="date" name="date" class="form-control form-control-sm" value="{{ request('date') }}">
                        </div>
                        <div class="col-md-3">
                            <input type="text" name="search" class="form-control form-control-sm" placeholder="Cari barang..." value="{{ request('search') }}">
                        </div>
                        <div class="col-md-2">
                            <button class="btn btn-sm btn-primary w-100" type="submit">
                                <i class="bi bi-search"></i> Cari
                            </button>
                        </div>
                        @if(request()->hasAny(['type', 'date', 'search']))
                        <div class="col-md-1">
                            <a href="{{ route('transactions.index') }}" class="btn btn-sm btn-outline-secondary w-100">
                                <i class="bi bi-x"></i>
                            </a>
                        </div>
                        @endif
                    </form>
                </div>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th width="5%" class="ps-3">No</th>
                            <th width="12%">Tanggal</th>
                            <th width="8%">Waktu</th>
                            <th width="10%">Jenis</th>
                            <th>Barang</th>
                            <th width="8%" class="text-center">Jumlah</th>
                            <th width="12%">Stok</th>
                            <th width="12%">Oleh</th>
                            <th width="8%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transactions as $index => $trx)
                        <tr>
                            <td class="ps-3">{{ $transactions->firstItem() + $index }}</td>
                            <td>{{ $trx->transaction_date->format('d/m/Y') }}</td>
                            <td>{{ $trx->created_at->format('H:i') }}</td>
                            <td>
                                @if($trx->type == 'in')
                                    <span class="badge bg-success"><i class="bi bi-arrow-down me-1"></i>Masuk</span>
                                @else
                                    <span class="badge bg-danger"><i class="bi bi-arrow-up me-1"></i>Keluar</span>
                                @endif
                            </td>
                            <td>
                                <strong>{{ $trx->product->name ?? '-' }}</strong>
                                <br><small class="text-muted">{{ $trx->product->barcode ?? '' }}</small>
                            </td>
                            <td class="text-center">
                                @if($trx->type == 'in')
                                    <span class="text-success fw-bold">+{{ $trx->quantity }}</span>
                                @else
                                    <span class="text-danger fw-bold">-{{ $trx->quantity }}</span>
                                @endif
                            </td>
                            <td>
                                <small class="text-muted">{{ $trx->stock_before }} → {{ $trx->stock_after }}</small>
                            </td>
                            <td>
                                <small>{{ $trx->user->name ?? '-' }}</small>
                            </td>
                            <td>
                                <a href="{{ route('transactions.show', $trx->id) }}" class="btn btn-sm btn-outline-primary" title="Detail">
                                    <i class="bi bi-eye"></i>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted py-4">
                                <i class="bi bi-inbox" style="font-size: 2rem;"></i>
                                <p class="mb-0 mt-2">Belum ada data transaksi</p>
                                <a href="{{ route('transactions.incoming') }}" class="btn btn-success btn-sm mt-2">
                                    <i class="bi bi-plus me-1"></i>Tambah Transaksi
                                </a>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($transactions->hasPages())
        <div class="card-footer">
            {{ $transactions->withQueryString()->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
