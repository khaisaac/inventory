@extends('layouts.app')

@section('title', 'Detail Supplier')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('suppliers.index') }}">Supplier</a></li>
    <li class="breadcrumb-item active">Detail</li>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <i class="bi bi-truck me-2"></i>Detail Supplier
                </div>
                <div class="card-body">
                    <p class="text-muted text-center py-5">Detail supplier akan ditampilkan di sini.</p>
                </div>
                <div class="card-footer">
                    <a href="{{ route('suppliers.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left me-2"></i>Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
