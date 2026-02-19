@extends('layouts.app')

@section('title', 'Scan Barcode')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Scan Barcode</li>
@endsection

@push('styles')
<style>
    #scanner-container {
        position: relative;
        width: 100%;
        max-width: 500px;
        margin: 0 auto;
    }

    #reader {
        width: 100%;
        border-radius: 10px;
        overflow: hidden;
    }

    #reader video {
        width: 100% !important;
        border-radius: 10px;
    }

    .scan-region-highlight {
        border: 2px solid #00ff00 !important;
    }

    .scanner-overlay {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 250px;
        height: 100px;
        border: 3px solid #00ff00;
        border-radius: 10px;
        pointer-events: none;
        z-index: 10;
    }

    .scanner-line {
        position: absolute;
        width: 100%;
        height: 2px;
        background: linear-gradient(90deg, transparent, #00ff00, transparent);
        animation: scan 2s linear infinite;
    }

    @keyframes scan {
        0% { top: 0; }
        50% { top: 100%; }
        100% { top: 0; }
    }

    #result-container {
        transition: all 0.3s ease;
    }

    .product-found {
        animation: pulse 0.5s ease;
    }

    @keyframes pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.02); }
        100% { transform: scale(1); }
    }
</style>
@endpush

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-upc-scan me-2"></i>Scan Barcode</span>
                    <div>
                        <button class="btn btn-success btn-sm" id="startButton">
                            <i class="bi bi-camera me-1"></i> Buka Kamera
                        </button>
                        <button class="btn btn-danger btn-sm d-none" id="stopButton">
                            <i class="bi bi-stop-circle me-1"></i> Stop Kamera
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div id="scanner-container" class="mb-4">
                        <div id="reader"></div>
                    </div>

                    <div class="text-center mb-3">
                        <span class="text-muted">— atau masukkan kode secara manual —</span>
                    </div>

                    <form id="manualForm">
                        @csrf
                        <div class="input-group">
                            <input type="text" class="form-control form-control-lg" id="barcodeInput" name="barcode" placeholder="Masukkan kode barcode..." autofocus>
                            <button class="btn btn-primary" type="submit">
                                <i class="bi bi-search me-2"></i>Cari
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card" id="result-container">
                <div class="card-header">
                    <i class="bi bi-box me-2"></i>Hasil Pencarian
                </div>
                <div class="card-body">
                    <div id="result-placeholder" class="text-center text-muted py-4">
                        <i class="bi bi-upc-scan" style="font-size: 3rem;"></i>
                        <p class="mb-0 mt-2">Scan atau masukkan barcode untuk melihat detail barang</p>
                    </div>

                    <div id="result-content" class="d-none">
                        <div class="row">
                            <div class="col-md-8">
                                <table class="table table-borderless">
                                    <tr>
                                        <th width="35%">Kode/Barcode</th>
                                        <td><code class="fs-5" id="res-barcode"></code></td>
                                    </tr>
                                    <tr>
                                        <th>Nama Barang</th>
                                        <td id="res-name"></td>
                                    </tr>
                                    <tr>
                                        <th>Kategori</th>
                                        <td id="res-category"></td>
                                    </tr>
                                    <tr>
                                        <th>Stok</th>
                                        <td><span class="badge fs-6" id="res-stock"></span></td>
                                    </tr>
                                    <tr>
                                        <th>Harga</th>
                                        <td class="fw-bold text-primary fs-5" id="res-price"></td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-md-4 text-center">
                                <div class="d-grid gap-2">
                                    <a href="#" id="btn-detail" class="btn btn-info">
                                        <i class="bi bi-eye me-2"></i>Detail
                                    </a>
                                    <a href="#" id="btn-edit" class="btn btn-warning">
                                        <i class="bi bi-pencil me-2"></i>Edit
                                    </a>
                                    <a href="#" id="btn-incoming" class="btn btn-success">
                                        <i class="bi bi-box-arrow-in-down me-2"></i>Barang Masuk
                                    </a>
                                    <a href="#" id="btn-outgoing" class="btn btn-danger">
                                        <i class="bi bi-box-arrow-up me-2"></i>Barang Keluar
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div id="result-notfound" class="d-none text-center py-4">
                        <i class="bi bi-exclamation-circle text-warning" style="font-size: 3rem;"></i>
                        <p class="mb-0 mt-2 text-danger fw-bold">Barang tidak ditemukan!</p>
                        <p class="text-muted">Barcode: <code id="notfound-barcode"></code></p>
                        <a href="{{ route('products.create') }}" class="btn btn-primary mt-2">
                            <i class="bi bi-plus-circle me-2"></i>Tambah Barang Baru
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script>
    let html5QrCode = null;
    let isScanning = false;

    const startButton = document.getElementById('startButton');
    const stopButton = document.getElementById('stopButton');
    const barcodeInput = document.getElementById('barcodeInput');

    // Start camera scanner
    startButton.addEventListener('click', async function() {
        try {
            html5QrCode = new Html5Qrcode("reader");

            await html5QrCode.start(
                { facingMode: "environment" },
                {
                    fps: 10,
                    qrbox: { width: 250, height: 100 },
                    aspectRatio: 1.777778
                },
                onScanSuccess,
                onScanFailure
            );

            isScanning = true;
            startButton.classList.add('d-none');
            stopButton.classList.remove('d-none');

        } catch (err) {
            console.error('Error starting scanner:', err);
            alert('Gagal membuka kamera. Pastikan Anda memberikan izin akses kamera.\n\nError: ' + err.message);
        }
    });

    // Stop camera scanner
    stopButton.addEventListener('click', async function() {
        if (html5QrCode && isScanning) {
            await html5QrCode.stop();
            html5QrCode = null;
            isScanning = false;

            stopButton.classList.add('d-none');
            startButton.classList.remove('d-none');

            document.getElementById('reader').innerHTML = '';
        }
    });

    // On successful scan
    function onScanSuccess(decodedText, decodedResult) {
        // Play beep sound
        playBeep();

        // Set input value
        barcodeInput.value = decodedText;

        // Search product
        searchProduct(decodedText);

        // Pause scanning briefly to prevent multiple scans
        if (html5QrCode && isScanning) {
            html5QrCode.pause(true);
            setTimeout(() => {
                if (html5QrCode && isScanning) {
                    html5QrCode.resume();
                }
            }, 2000);
        }
    }

    function onScanFailure(error) {
        // Ignore scan failures (they happen constantly when no barcode is in view)
    }

    // Play beep sound
    function playBeep() {
        const audioContext = new (window.AudioContext || window.webkitAudioContext)();
        const oscillator = audioContext.createOscillator();
        const gainNode = audioContext.createGain();

        oscillator.connect(gainNode);
        gainNode.connect(audioContext.destination);

        oscillator.frequency.value = 1000;
        oscillator.type = 'sine';
        gainNode.gain.value = 0.3;

        oscillator.start(audioContext.currentTime);
        oscillator.stop(audioContext.currentTime + 0.1);
    }

    // Manual form submit
    document.getElementById('manualForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const barcode = barcodeInput.value.trim();
        if (barcode) {
            searchProduct(barcode);
        }
    });

    // Search product by barcode
    function searchProduct(barcode) {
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
            const resultContainer = document.getElementById('result-container');
            const placeholder = document.getElementById('result-placeholder');
            const content = document.getElementById('result-content');
            const notfound = document.getElementById('result-notfound');

            if (data.success && data.product) {
                const product = data.product;

                // Show product info
                document.getElementById('res-barcode').textContent = product.barcode;
                document.getElementById('res-name').textContent = product.name;
                document.getElementById('res-category').textContent = product.category || '-';

                const stockBadge = document.getElementById('res-stock');
                stockBadge.textContent = product.stock + ' ' + product.unit;
                stockBadge.className = 'badge fs-6 ' + (product.stock <= product.min_stock ? 'bg-danger' : 'bg-success');

                document.getElementById('res-price').textContent = product.formatted_price;

                // Set button links
                document.getElementById('btn-detail').href = '/products/' + product.id;
                document.getElementById('btn-edit').href = '/products/' + product.id + '/edit';
                document.getElementById('btn-incoming').href = '/transactions/incoming?barcode=' + product.barcode;
                document.getElementById('btn-outgoing').href = '/transactions/outgoing?barcode=' + product.barcode;

                placeholder.classList.add('d-none');
                notfound.classList.add('d-none');
                content.classList.remove('d-none');

                resultContainer.classList.add('product-found');
                setTimeout(() => resultContainer.classList.remove('product-found'), 500);

            } else {
                // Product not found
                document.getElementById('notfound-barcode').textContent = barcode;

                placeholder.classList.add('d-none');
                content.classList.add('d-none');
                notfound.classList.remove('d-none');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Terjadi kesalahan saat mencari barang');
        });
    }
</script>
@endpush
