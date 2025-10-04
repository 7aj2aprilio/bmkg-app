<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>BMKG – Gempa Terkini</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  {{-- Bootstrap 5 (CDN) --}}
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  {{-- Chart.js (CDN) --}}
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>

  <style>
    body { background:#f6f8fb; }
    .card-soft { border:0; border-radius:18px; box-shadow:0 10px 28px rgba(0,0,0,.08); }
    .big { font-size:2rem; font-weight:700; }
    .muted { color:#6c757d; }
    .tableFixHead { max-height: 420px; overflow-y: auto; }
    .tableFixHead thead th { position: sticky; top: 0; background: #fff; z-index: 1; }
  </style>
</head>
<body>
<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-lg-10">

      {{-- Header --}}
      <div class="card card-soft mb-4">
        <div class="card-body text-center p-5">
          <h2 class="mb-1">Gempa Terkini (BMKG)</h2>
          <p class="mb-0 muted">Sumber: data.bmkg.go.id • Update lokal: {{ $updatedAt }}</p>
        </div>
      </div>

      {{-- Gempa terbaru --}}
      <div class="card card-soft mb-4">
        <div class="card-body p-4 p-md-5">
          <div class="row g-4 align-items-center">
            <div class="col-md-7">
              <h5 class="text-uppercase text-muted mb-2">Gempa Terbaru</h5>
              @if($latest)
                <div class="big mb-2">{{ $latest['Magnitude'] ?? '—' }} M • {{ $latest['Wilayah'] ?? '—' }}</div>
                <div class="mb-1"><strong>Tanggal/Jam:</strong> {{ ($latest['Tanggal'] ?? '—').' '.($latest['Jam'] ?? '') }}</div>
                <div class="mb-1"><strong>Kedalaman:</strong> {{ $latest['Kedalaman'] ?? '—' }}</div>
                <div class="mb-1"><strong>Koordinat:</strong> {{ $latest['Coordinates'] ?? '—' }}</div>
                <div class="mb-1"><strong>Potensi:</strong> {{ $latest['Potensi'] ?? '—' }}</div>
                <div class="mb-1"><strong>Dirasakan:</strong> {{ $latest['Dirasakan'] ?? '—' }}</div>
              @else
                <div class="alert alert-warning mb-0">
                  Gagal memuat data gempa terbaru. Coba refresh beberapa saat lagi.
                </div>
              @endif
            </div>
            <div class="col-md-5">
              @if($shakeUrl)
                <img class="img-fluid rounded" alt="Shakemap" src="{{ $shakeUrl }}">
                <div class="small text-muted mt-2">Shakemap BMKG</div>
              @else
                <div class="alert alert-light">Tidak ada peta guncangan tersedia.</div>
              @endif
            </div>
          </div>
        </div>
      </div>

      {{-- Tabel daftar gempa --}}
      <div class="card card-soft">
        <div class="card-body p-0">
          <div class="tableFixHead">
            <table class="table table-striped mb-0">
              <thead>
              <tr>
                <th style="width:140px">Tanggal</th>
                <th style="width:90px">Jam</th>
                <th style="width:90px">Magnitudo</th>
                <th style="width:130px">Kedalaman</th>
                <th>Wilayah</th>
              </tr>
              </thead>
              <tbody>
              @forelse($list as $g)
                <tr>
                  <td>{{ $g['Tanggal'] ?? '—' }}</td>
                  <td>{{ $g['Jam'] ?? '—' }}</td>
                  <td>{{ $g['Magnitude'] ?? '—' }}</td>
                  <td>{{ $g['Kedalaman'] ?? '—' }}</td>
                  <td>{{ $g['Wilayah'] ?? '—' }}</td>
                </tr>
              @empty
                <tr><td colspan="5" class="text-center">Tidak ada data.</td></tr>
              @endforelse
              </tbody>
            </table>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>

<script>
  const labels = @json($labels);
  const data = @json($magnitudes);

  new Chart(document.getElementById('magChart'), {
    type: 'line',
    data: {
      labels: labels,
      datasets: [{
        label: 'Magnitudo',
        data: data,
        fill: false,
      }]
    },
    options: {
      responsive: true,
      tension: 0.25,
      scales: {
        y: { beginAtZero: false }
      },
      plugins: {
        legend: { position: 'bottom' },
        tooltip: {
          callbacks: {
            label: (ctx) => `M ${ctx.parsed.y}`
          }
        }
      }
    }
  });
</script>

{{-- Bootstrap JS --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
