@extends('backend.v_layouts.app')

@section('content')

{{-- GREETING --}}
<div class="card shadow-sm mb-4">
    <div class="card-body">
        <h4 class="fw-bold mb-1">Selamat datang, {{ auth()->user()->nama }} 👋</h4>
        <p class="text-muted mb-0">
            Sistem Informasi Pelaporan Kekerasan Anak (SIPKA) membantu proses dokumentasi,
            pemantauan, dan tindak lanjut laporan kekerasan anak secara cepat dan akurat.
        </p>
    </div>
</div>

{{-- STATISTIK --}}
<h4 class="text-dark fw-bold mb-3">Ringkasan Laporan</h4>

<div class="row">

    <div class="col-md-3 mb-3">
        <div class="card shadow-sm">
            <div class="card-body">
                <p class="text-secondary text-sm">Total Laporan</p>
                <h3>{{ $total_laporan }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="card shadow-sm">
            <div class="card-body">
                <p class="text-secondary text-sm">Baru</p>
                <h3 class="text-primary">{{ $laporan_baru }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="card shadow-sm">
            <div class="card-body">
                <p class="text-secondary text-sm">Diproses</p>
                <h3 class="text-warning">{{ $laporan_proses }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="card shadow-sm">
            <div class="card-body">
                <p class="text-secondary text-sm">Selesai</p>
                <h3 class="text-success">{{ $laporan_selesai }}</h3>
            </div>
        </div>
    </div>

</div>

{{-- GRAFIK --}}
<div class="row mt-4">
    <div class="col-lg-7 mb-3">
        <div class="card shadow-sm h-100">
            <div class="card-header pb-0">
                <h6>Grafik Laporan Masuk per Bulan</h6>
            </div>
            <div class="card-body">
                <canvas id="chartLaporan"></canvas>
            </div>
        </div>
    </div>

    <div class="col-lg-5 mb-3">
        <div class="card shadow-sm h-100">
            <div class="card-header pb-0">
                <h6>Grafik Status Laporan</h6>
            </div>
            <div class="card-body">
                <canvas id="chartStatus"></canvas>
            </div>
        </div>
    </div>
</div>

{{-- LAPORAN TERBARU --}}
<div class="card shadow-sm mt-4">
    <div class="card-header pb-0">
        <h6>Laporan Terbaru</h6>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-items-center">
            <thead>
                <tr>
                    <th>Nama Pelapor</th>
                    <th>Lokasi</th>
                    <th>Jenis Kekerasan</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($laporan_terbaru as $lp)
                <tr>
                    <td>{{ $lp->nama }}</td>
                    <td>{{ $lp->lokasi }}</td>
                    <td>{{ $lp->jenis_kekerasan }}</td>
                    <td>
                        @if($lp->status_laporan=='baru')
                            <span class="badge bg-info text-white">BARU</span>
                        @elseif($lp->status_laporan=='diproses')
                            <span class="badge bg-warning text-dark">DIPROSES</span>
                        @else
                            <span class="badge bg-success">SELESAI</span>
                        @endif
                    </td>
                    <td>{{ $lp->created_at ? $lp->created_at->format('d M Y') : '-' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

@section('script')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // Ambil elemen canvas
    const elLaporan = document.getElementById('chartLaporan');
    const elStatus = document.getElementById('chartStatus');

    // Data dari controller (aman dengan null coalescing)
    const bulan = @json($bulan ?? []);
    const jumlahLaporan = @json($jumlahLaporan ?? []);

    const laporanBaru = Number(@json($laporan_baru ?? 0));
    const laporanProses = Number(@json($laporan_proses ?? 0));
    const laporanSelesai = Number(@json($laporan_selesai ?? 0));

    // Palet warna (sesuaikan bila perlu)
    const palette = [
        'rgba(99,102,241,0.85)', // indigo
        'rgba(16,185,129,0.85)', // green
        'rgba(234,179,8,0.85)',  // amber
        'rgba(59,130,246,0.85)', // blue
        'rgba(244,63,94,0.85)'   // red
    ];

    // -------------------------
    // Chart: Laporan per Bulan
    // -------------------------
    if (elLaporan) {
        const ctx1 = elLaporan.getContext('2d');

        // Jika jumlahLaporan belum sesuai panjang bulan, isi nol
        const monthlyCounts = (Array.isArray(jumlahLaporan) && jumlahLaporan.length === bulan.length)
            ? jumlahLaporan.map(n => Number(n) || 0)
            : bulan.map((_) => 0);

        // Destroy existing chart instance jika ada (hindari duplikat saat live reload)
        if (elLaporan._chartInstance) {
            elLaporan._chartInstance.destroy();
        }

        elLaporan._chartInstance = new Chart(ctx1, {
            type: 'line',
            data: {
                labels: bulan,
                datasets: [{
                    label: 'Jumlah Laporan',
                    data: monthlyCounts,
                    fill: true,
                    backgroundColor: 'rgba(59,130,246,0.12)',
                    borderColor: 'rgba(59,130,246,0.9)',
                    pointBackgroundColor: 'rgba(59,130,246,0.9)',
                    pointRadius: 4,
                    borderWidth: 2,
                    tension: 0.35
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                const val = context.parsed.y ?? context.parsed;
                                return 'Jumlah: ' + val;
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        ticks: { maxRotation: 45, minRotation: 0 },
                        grid: { display: false }
                    },
                    y: {
                        beginAtZero: true,
                        suggestedMax: Math.max(...monthlyCounts, 5),
                        title: { display: true, text: 'Jumlah' }
                    }
                }
            }
        });
    }

    // -------------------------
    // Chart: Status Laporan
    // -------------------------
    if (elStatus) {
        const ctx2 = elStatus.getContext('2d');

        // Destroy if exists
        if (elStatus._chartInstance) {
            elStatus._chartInstance.destroy();
        }

        const statusData = [laporanBaru, laporanProses, laporanSelesai];
        const statusLabels = ['Baru', 'Diproses', 'Selesai'];
        const statusColors = [
            'rgba(59,130,246,0.85)',   // biru untuk Baru
            'rgba(234,179,8,0.85)',    // kuning untuk Diproses
            'rgba(16,185,129,0.85)'    // hijau untuk Selesai
        ];

        elStatus._chartInstance = new Chart(ctx2, {
            type: 'doughnut',
            data: {
                labels: statusLabels,
                datasets: [{
                    data: statusData,
                    backgroundColor: statusColors,
                    borderColor: '#ffffff',
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'right',
                        labels: { boxWidth: 12 }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(ctx) {
                                const total = ctx.dataset.data.reduce((a,b)=>a+b,0);
                                const value = ctx.parsed;
                                const pct = total ? (value / total * 100).toFixed(1) : 0;
                                return `${ctx.label}: ${value} (${pct}%)`;
                            }
                        }
                    }
                }
            }
        });
    }
});
</script>
@endsection
