@extends('layouts.app')

@section('title', 'Detail Transaksi')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('transactions.index') }}">Riwayat Transaksi</a></li>
    <li class="breadcrumb-item active">Detail #{{ $transaction->id }}</li>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header {{ $transaction->type == 'in' ? 'bg-success' : 'bg-danger' }} text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <span>
                            <i class="bi {{ $transaction->type == 'in' ? 'bi-box-arrow-in-down' : 'bi-box-arrow-up' }} me-2"></i>
                            Transaksi {{ $transaction->type == 'in' ? 'Masuk' : 'Keluar' }}
                        </span>
                        <span class="badge bg-white text-dark">#{{ $transaction->id }}</span>
                    </div>
                </div>
                <div class="card-body">
                    <table class="table table-borderless">
                        <tr>
                            <td width="35%" class="text-muted">Tanggal</td>
                            <td><strong>{{ $transaction->transaction_date->format('d F Y') }}</strong></td>
                        </tr>
                        <tr>
                            <td class="text-muted">Waktu Input</td>
                            <td>{{ $transaction->created_at->format('H:i:s') }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Jenis Transaksi</td>
                            <td>
                                @if($transaction->type == 'in')
                                    <span class="badge bg-success fs-6"><i class="bi bi-arrow-down me-1"></i>Barang Masuk</span>
                                @else
                                    <span class="badge bg-danger fs-6"><i class="bi bi-arrow-up me-1"></i>Barang Keluar</span>
                                @endif
                            </td>
                        </tr>
                    </table>

                    <hr>

                    <h6 class="text-muted mb-3">Informasi Barang</h6>
                    <table class="table table-borderless">
                        <tr>
                            <td width="35%" class="text-muted">Kode Barang</td>
                            <td><code>{{ $transaction->product->barcode ?? '-' }}</code></td>
                        </tr>
                        <tr>
                            <td class="text-muted">Nama Barang</td>
                            <td><strong>{{ $transaction->product->name ?? '-' }}</strong></td>
                        </tr>
                        <tr>
                            <td class="text-muted">Kategori</td>
                            <td>{{ $transaction->product->category ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Jumlah</td>
                            <td>
                                @if($transaction->type == 'in')
                                    <span class="text-success fs-5 fw-bold">+{{ $transaction->quantity }} {{ $transaction->product->unit ?? '' }}</span>
                                @else
                                    <span class="text-danger fs-5 fw-bold">-{{ $transaction->quantity }} {{ $transaction->product->unit ?? '' }}</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td class="text-muted">Perubahan Stok</td>
                            <td>
                                <span class="text-muted">{{ $transaction->stock_before }}</span>
                                <i class="bi bi-arrow-right mx-2"></i>
                                <span class="fw-bold">{{ $transaction->stock_after }}</span>
                            </td>
                        </tr>
                    </table>

                    <hr>

                    <h6 class="text-muted mb-3">Informasi Lainnya</h6>
                    <table class="table table-borderless">
                        <tr>
                            <td width="35%" class="text-muted">Diinput Oleh</td>
                            <td>{{ $transaction->user->name ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Keterangan</td>
                            <td>{{ $transaction->notes ?: '-' }}</td>
                        </tr>
                    </table>
                </div>
                <div class="card-footer d-flex justify-content-between">
                    <a href="{{ route('transactions.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left me-2"></i>Kembali
                    </a>
                    <a href="{{ route('products.show', $transaction->product_id) }}" class="btn btn-outline-primary">
                        <i class="bi bi-box-seam me-2"></i>Lihat Barang
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
