@extends('layouts.app')

@section('content')
<h4 class="mb-4">Harga Pangan Hari Ini</h4>

<div class="row">
@foreach($komoditas as $k)

    @php
        $hargaHariIni = $k->hargas->first()->harga ?? 0;
        $hargaKemarin = $k->hargas->skip(1)->first()->harga ?? $hargaHariIni;

        $status = 'Stabil';
        $badge  = 'secondary';
        $icon   = '⏺';

        if ($hargaHariIni > $hargaKemarin) {
            $status = 'Naik';
            $badge  = 'danger';
            $icon   = '▲';
        } elseif ($hargaHariIni < $hargaKemarin) {
            $status = 'Turun';
            $badge  = 'success';
            $icon   = '▼';
        }
    @endphp

    <div class="col-md-3 col-6 mb-4">
        <div class="card shadow-sm komoditas-card h-100"
             data-id="{{ $k->id }}"
             style="cursor:pointer;border-radius:14px;">
            <div class="card-body text-center">
                <h6 class="mb-1">{{ $k->nama }}</h6>

                <div class="fs-6 fw-bold mb-2">
                    Rp {{ number_format($hargaHariIni) }}
                </div>

                <span class="badge bg-{{ $badge }}">
                    {{ $icon }} {{ $status }}
                </span>
            </div>
        </div>
    </div>

@endforeach
</div>

{{-- MODAL GRAFIK --}}
<div class="modal fade" id="grafikModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Grafik Harga Komoditas</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <canvas id="chartHarga" height="120"></canvas>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
@section('scripts')
<script>
let chartHarga = null;

function rupiah(value) {
    return 'Rp ' + value.toLocaleString('id-ID');
}

document.querySelectorAll('.komoditas-card').forEach(card => {
    card.addEventListener('click', function () {

        let id = this.dataset.id;

        fetch(`/komoditas/${id}`)
            .then(res => res.json())
            .then(data => {

                let labels = [];
                let datasets = [];
                let colors = [
                    ['rgba(25,135,84,0.3)', '#198754'],
                    ['rgba(13,110,253,0.3)', '#0d6efd'],
                    ['rgba(220,53,69,0.3)', '#dc3545'],
                    ['rgba(255,193,7,0.3)', '#ffc107']
                ];

                let index = 0;

                for (const pasar in data) {
                    let harga = [];
                    let tanggal = [];

                    data[pasar].forEach(item => {
                        tanggal.push(item.tanggal);
                        harga.push(item.harga);
                    });

                    labels = tanggal;

                    const ctx = document.getElementById('chartHarga').getContext('2d');
                    const gradient = ctx.createLinearGradient(0, 0, 0, 300);
                    gradient.addColorStop(0, colors[index][0]);
                    gradient.addColorStop(1, 'rgba(255,255,255,0)');

                    datasets.push({
                        label: pasar,
                        data: harga,
                        borderColor: colors[index][1],
                        backgroundColor: gradient,
                        fill: true,
                        tension: 0.45,
                        pointRadius: 4,
                        pointHoverRadius: 7,
                        pointBackgroundColor: colors[index][1],
                        borderWidth: 3
                    });

                    index++;
                }

                if (chartHarga) chartHarga.destroy();

                chartHarga = new Chart(
                    document.getElementById('chartHarga'),
                    {
                        type: 'line',
                        data: {
                            labels: labels,
                            datasets: datasets
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            animation: {
                                duration: 1200,
                                easing: 'easeOutQuart'
                            },
                            plugins: {
                                legend: {
                                    position: 'top',
                                    labels: {
                                        usePointStyle: true,
                                        padding: 20
                                    }
                                },
                                tooltip: {
                                    callbacks: {
                                        label: function(context) {
                                            return context.dataset.label + ': ' + rupiah(context.parsed.y);
                                        }
                                    }
                                }
                            },
                            scales: {
                                x: {
                                    grid: {
                                        display: false
                                    }
                                },
                                y: {
                                    ticks: {
                                        callback: function(value) {
                                            return rupiah(value);
                                        }
                                    },
                                    grid: {
                                        borderDash: [5, 5]
                                    }
                                }
                            }
                        }
                    }
                );

                new bootstrap.Modal(
                    document.getElementById('grafikModal')
                ).show();
            });
    });
});
</script>

<style>
#grafikModal .modal-body {
    height: 420px;
}
</style>
@endsection


<style>
.komoditas-card:hover {
    transform: scale(1.05);
    transition: 0.3s;
}
</style>
@endsection
