<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cek Harga Emas</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Bootstrap 5 (CDN) --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Chart.js (CDN) --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>

    <style>
        body { background: #f5f7fb; }
        .card-soft { border: 0; border-radius: 18px; box-shadow: 0 8px 28px rgba(0,0,0,.08); }
        .price { font-size: 2.2rem; font-weight: 700; letter-spacing: .2px; }
        .muted { color: #6c757d; }
    </style>
</head>
<body>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">

            {{-- Header --}}
            <div class="card card-soft mb-4">
                <div class="card-body text-center p-5">
                    <h2 class="mb-2">Cek harga Emas</h2>
                    <p class="mb-0 muted">Sumber: {{ $primarySite }} • Update: {{ $updatedAt }}</p>
                </div>
            </div>

            {{-- Harga utama --}}
            <div class="card card-soft mb-4">
                <div class="card-body p-4 p-md-5">
                    <div class="row align-items-center">
                        <div class="col-md-7">
                            <h5 class="text-uppercase text-muted mb-2">Harga Hari Ini</h5>
                            @if($primary)
                                <div class="d-flex align-items-baseline gap-3">
                                    <div>
                                        <div class="price">
                                            Rp {{ number_format($primary['buy'] ?? 0, 0, ',', '.') }}
                                        </div>
                                        <div class="muted">Harga Beli (per gram)</div>
                                    </div>
                                    <div class="vr"></div>
                                    <div>
                                        <div class="h4 mb-0">
                                            Rp {{ number_format(($primary['sel'] ?? ($primary['sell'] ?? 0)), 0, ',', '.') }}
                                        </div>
                                        <div class="muted">Harga Jual/Buyback</div>
                                    </div>
                                </div>
                                <div class="mt-3 small text-muted">
                                    Jenis: {{ $primary['type'] ?? '—' }}
                                </div>
                            @else
                                <div class="alert alert-warning mb-0">
                                    Gagal memuat harga dari sumber utama. Coba refresh, atau ganti sumber di .env (GOLD_PRIMARY_SOURCE).
                                </div>
                            @endif
                        </div>
                        <div class="col-md-5">
                            <img class="img-fluid rounded" alt="Emas" src="..\foto\logo-antam.png">
                        </div>
                    </div>
                </div>
            </div>

            {{-- Grafik Perbandingan (hari ini, antar-sumber) --}}
            <div class="card card-soft">
                <div class="card-body p-4 p-md-5">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Perbandingan Sumber (Buy vs Sell)</h5>
                        <span class="badge bg-light text-dark">Hari ini</span>
                    </div>
                    <canvas id="goldChart" class="mt-4" height="120"></canvas>
                </div>
            </div>


        </div>
    </div>
</div>

<script>
    const ctx = document.getElementById('goldChart');
    const labels = @json(collect($compareSeries)->pluck('site'));
    const buyData = @json(collect($compareSeries)->pluck('buy'));
    const sellData = @json(collect($compareSeries)->pluck('sell'));

    // Satu chart bar dengan 2 dataset (buy & sell)
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [
                { label: 'Buy (Rp/gram)', data: buyData },
                { label: 'Sell/Buyback (Rp/gram)', data: sellData },
            ]
        },
        options: {
            responsive: true,
            scales: {
                y: { beginAtZero: false, ticks: { callback: v => 'Rp ' + v.toLocaleString('id-ID') } }
            },
            plugins: {
                tooltip: {
                    callbacks: {
                        label: (ctx) => {
                            const v = ctx.parsed.y ?? ctx.raw;
                            return `${ctx.dataset.label}: Rp ${Number(v||0).toLocaleString('id-ID')}`;
                        }
                    }
                },
                legend: { position: 'bottom' }
            }
        }
    });
</script>

{{-- Bootstrap JS --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
