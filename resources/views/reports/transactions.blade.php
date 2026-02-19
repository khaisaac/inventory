@extends('layouts.app')

@section('title', 'Laporan Transaksi')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('reports.index') }}">Laporan</a></li>
    <li class="breadcrumb-item active">Transaksi</li>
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
        <h4 class="mb-0">Laporan Transaksi</h4>
        <div>
            <button class="btn btn-outline-secondary me-2" onclick="window.print()">
                <i class="bi bi-printer me-2"></i>Cetak
            </button>
            <a href="{{ route('reports.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left me-2"></i>Kembali
            </a>
        </div>
    </div>

    <!-- Filter -->
    <div class="card mb-4 no-print">
        <div class="card-header">
            <i class="bi bi-funnel me-2"></i>Filter Periode
        </div>
        <div class="card-body">
            <form action="{{ route('reports.transactions') }}" method="GET" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Tanggal Mulai</label>
                    <input type="date" name="start_date" class="form-control" value="{{ $startDate }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Tanggal Akhir</label>
                    <input type="date" name="end_date" class="form-control" value="{{ $endDate }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Jenis Transaksi</label>
                    <select name="type" class="form-select">
                        <option value="">Semua</option>
                        <option value="in" {{ request('type') == 'in' ? 'selected' : '' }}>Barang Masuk</option>
                        <option value="out" {{ request('type') == 'out' ? 'selected' : '' }}>Barang Keluar</option>
                    </select>
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary me-2">
                        <i class="bi bi-search me-1"></i>Filter
                    </button>
                    <a href="{{ route('reports.transactions') }}" class="btn btn-outline-secondary">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card bg-primary text-white">
                <div class="card-body text-center">
                    <h3 class="mb-0">{{ number_format($summary['total_transactions']) }}</h3>
                    <small>Total Transaksi</small>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-white-50">Barang Masuk</small>
                            <h4 class="mb-0">+{{ number_format($summary['total_in']) }}</h4>
                        </div>
                        <div class="text-end">
                            <h5 class="mb-0">{{ $summary['count_in'] }}</h5>
                            <small class="text-white-50">transaksi</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-danger text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-white-50">Barang Keluar</small>
                            <h4 class="mb-0">-{{ number_format($summary['total_out']) }}</h4>
                        </div>
                        <div class="text-end">
                            <h5 class="mb-0">{{ $summary['count_out'] }}</h5>
                            <small class="text-white-50">transaksi</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Chart -->
    @if(count($chartLabels) > 0 && count($chartLabels) <= 31)
    <div class="card mb-4 no-print">
        <div class="card-header">
            <i class="bi bi-graph-up me-2"></i>Grafik Transaksi ({{ \Carbon\Carbon::parse($startDate)->format('d M Y') }} - {{ \Carbon\Carbon::parse($endDate)->format('d M Y') }})
        </div>
        <div class="card-body">
            <canvas id="transactionChart" height="100"></canvas>
        </div>
    </div>
    @endif

    <!-- Top Products -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-header bg-success text-white">
                    <i class="bi bi-trophy me-2"></i>Top 5 Barang Masuk
                </div>
                <div class="card-body p-0">
                    <table class="table table-sm mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Barang</th>
                                <th class="text-end">Jumlah</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($topIncoming as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $item->product->name ?? '-' }}</td>
                                <td class="text-end"><span class="badge bg-success">+{{ number_format($item->total) }}</span></td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted py-3">Tidak ada data</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-header bg-danger text-white">
                    <i class="bi bi-trophy me-2"></i>Top 5 Barang Keluar
                </div>
                <div class="card-body p-0">
                    <table class="table table-sm mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Barang</th>
                                <th class="text-end">Jumlah</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($topOutgoing as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $item->product->name ?? '-' }}</td>
                                <td class="text-end"><span class="badge bg-danger">-{{ number_format($item->total) }}</span></td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted py-3">Tidak ada data</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Transaction Table -->
    <div class="card">
        <div class="card-header d-flex justify-content-between">
            <span><i class="bi bi-clock-history me-2"></i>Detail Transaksi</span>
            <span class="badge bg-primary">{{ $transactions->count() }} transaksi</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th width="4%" class="text-center">No</th>
                            <th width="10%">Tanggal</th>
                            <th width="8%">Waktu</th>
                            <th width="8%">Jenis</th>
                            <th>Barang</th>
                            <th width="8%" class="text-center">Jumlah</th>
                            <th width="10%">Stok</th>
                            <th width="12%">Oleh</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transactions as $index => $trx)
                        <tr>
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td>{{ $trx->transaction_date->format('d/m/Y') }}</td>
                            <td>{{ $trx->created_at->format('H:i') }}</td>
                            <td>
                                @if($trx->type == 'in')
                                    <span class="badge bg-success">Masuk</span>
                                @else
                                    <span class="badge bg-danger">Keluar</span>
                                @endif
                            </td>
                            <td>{{ $trx->product->name ?? '-' }}</td>
                            <td class="text-center">
                                @if($trx->type == 'in')
                                    <span class="text-success fw-bold">+{{ $trx->quantity }}</span>
                                @else
                                    <span class="text-danger fw-bold">-{{ $trx->quantity }}</span>
                                @endif
                            </td>
                            <td>
                                <small>{{ $trx->stock_before }} → {{ $trx->stock_after }}</small>
                            </td>
                            <td><small>{{ $trx->user->name ?? '-' }}</small></td>
                            <td><small class="text-muted">{{ $trx->notes ?? '-' }}</small></td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted py-4">
                                <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                Tidak ada transaksi pada periode ini
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    @if(count($chartLabels) > 0 && count($chartLabels) <= 31)
    const ctx = document.getElementById('transactionChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: {!! json_encode($chartLabels) !!},
            datasets: [
                {
                    label: 'Barang Masuk',
                    data: {!! json_encode($chartIn) !!},
                    backgroundColor: 'rgba(40, 167, 69, 0.7)',
                    borderColor: 'rgba(40, 167, 69, 1)',
                    borderWidth: 1
                },
                {
                    label: 'Barang Keluar',
                    data: {!! json_encode($chartOut) !!},
                    backgroundColor: 'rgba(220, 53, 69, 0.7)',
                    borderColor: 'rgba(220, 53, 69, 1)',
                    borderWidth: 1
                }
            ]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            },
            plugins: {
                legend: {
                    position: 'top',
                }
            }
        }
    });
    @endif
</script>
@endpush
