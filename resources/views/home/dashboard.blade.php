@extends('layouts.master')

@section('title', 'Dashboard')

@section('content')
<div class="container-fluid">
    {{-- ===== TITLE SECTION ===== --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 fw-semibold text-primary">Dashboard</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="#">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
            </ol>
        </nav>
    </div>

    {{-- ===== STATISTIC CARDS ===== --}}
    <div class="row g-4 mb-4">
        {{-- DAILY SALES --}}
        <div class="col-lg-8 col-md-12">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h5 class="card-title fw-semibold mb-3 text-secondary">Daily Sales</h5>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div class="text-success fw-bold fs-4">$120</div>
                        <small class="text-muted">Today’s Income</small>
                    </div>
                    <div class="progress" style="height: 8px;">
                        <div class="progress-bar bg-success" style="width: 80%;" role="progressbar"></div>
                    </div>
                </div>
            </div>
        </div>

        {{-- WEEKLY SALES --}}
        <div class="col-lg-4 col-md-12">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h5 class="card-title fw-semibold mb-3 text-secondary">Weekly Sales</h5>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div class="text-primary fw-bold fs-4">$5,000</div>
                        <small class="text-muted">This Week</small>
                    </div>
                    <div class="progress" style="height: 8px;">
                        <div class="progress-bar bg-primary" style="width: 30%;" role="progressbar"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ===== REVENUE CHART SECTION ===== --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <h5 class="card-title fw-semibold mb-4 text-secondary">Revenue Statistics</h5>
            <canvas id="revenueChart" height="120"></canvas>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('revenueChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['1', '2', '3', '4', '5', '6', '7', '8', '9', '10', '11', '12'],
            datasets: [
                {
                    label: 'sin(x)',
                    data: Array.from({ length: 12 }, (_, i) => Math.sin(i / 1.5)),
                    borderColor: '#1e88e5',
                    tension: 0.4,
                    borderWidth: 3,
                    fill: false
                },
                {
                    label: 'cos(x)',
                    data: Array.from({ length: 12 }, (_, i) => Math.cos(i / 1.5)),
                    borderColor: '#26c6da',
                    tension: 0.4,
                    borderWidth: 3,
                    fill: false
                }
            ]
        },
        options: {
            plugins: { legend: { position: 'top' } },
            scales: {
                x: { grid: { display: false } },
                y: { grid: { color: '#f1f3f4' } }
            }
        }
    });
</script>
@endpush
