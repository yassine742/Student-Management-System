@extends('layouts.app')
@section('title','الإحصائيات')
@section('content')
<div class="page-header"><h2>📈 الإحصائيات والتقارير</h2></div>

<div class="stats-grid">
    @foreach($sections as $sec)
    <div class="stat-card" style="border-top:3px solid {{ $sec->color }}">
        <div style="font-size:36px;margin-bottom:10px">{{ $sec->icon }}</div>
        <div style="font-weight:700;margin-bottom:12px">{{ $sec->name }}</div>
        <div style="display:flex;flex-direction:column;gap:8px;font-size:13px">
            <div style="display:flex;justify-content:space-between"><span style="color:var(--muted)">إجمالي</span><strong>{{ $sec->students_count }}</strong></div>
            <div style="display:flex;justify-content:space-between"><span style="color:var(--muted)">نشطون</span><strong style="color:#34d399">{{ $sec->active_students_count }}</strong></div>
            <div style="display:flex;justify-content:space-between"><span style="color:var(--muted)">الطاقة</span><strong>{{ $sec->capacity }}</strong></div>
            <div class="progress" style="margin-top:4px">
                <div class="progress-bar" style="width:{{ $sec->capacity>0?min(100,$sec->students_count/$sec->capacity*100):0 }}%;background:{{ $sec->color }}"></div>
            </div>
        </div>
    </div>
    @endforeach
</div>

{{-- رسوم بيانية --}}
<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-top:20px">

    {{-- Chart 1 — توزيع الطلبة --}}
    <div class="card">
        <div class="card-header"><h3>🍩 توزيع الطلبة حسب الشعبة</h3></div>
        <div style="padding:20px;display:flex;justify-content:center">
            <canvas id="sectionChart" width="300" height="300"></canvas>
        </div>
    </div>

    {{-- Chart 2 — الطاقة الاستيعابية --}}
    <div class="card">
        <div class="card-header"><h3>📊 الطاقة الاستيعابية</h3></div>
        <div style="padding:20px">
            <canvas id="capacityChart" height="300"></canvas>
        </div>
    </div>

    {{-- Chart 3 — نشطون vs غير نشطون --}}
    <div class="card">
        <div class="card-header"><h3>📉 النشطون مقابل غير النشطين</h3></div>
        <div style="padding:20px">
            <canvas id="statusChart" height="300"></canvas>
        </div>
    </div>

    {{-- Chart 4 — نسبة الامتلاء --}}
    <div class="card">
        <div class="card-header"><h3>📈 نسبة الامتلاء</h3></div>
        <div style="padding:20px">
            <canvas id="fillChart" height="300"></canvas>
        </div>
    </div>

</div>

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.0/chart.umd.min.js"></script>
<script>
    const labels = @json($sections->pluck('name'));
    const counts = @json($sections->pluck('students_count'));
    const colors = @json($sections->pluck('color'));
    const capacity = @json($sections->pluck('capacity'));
    const active = @json($sections->pluck('active_students_count'));

    Chart.defaults.color = '#7070a0';
    Chart.defaults.borderColor = '#2a2a3a';

    // Chart 1 — Donut
    new Chart(document.getElementById('sectionChart'), {
        type: 'doughnut',
        data: {
            labels: labels,
            datasets: [{
                data: counts,
                backgroundColor: colors,
                borderWidth: 0,
                hoverOffset: 10
            }]
        },
        options: {
            plugins: {
                legend: { position: 'bottom', labels: { color: '#e8e8f0', padding: 20 } }
            }
        }
    });

    // Chart 2 — Bar الطاقة
    new Chart(document.getElementById('capacityChart'), {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [
                {
                    label: 'الطلبة',
                    data: counts,
                    backgroundColor: colors,
                    borderRadius: 8
                },
                {
                    label: 'الطاقة',
                    data: capacity,
                    backgroundColor: 'rgba(255,255,255,.1)',
                    borderRadius: 8
                }
            ]
        },
        options: {
            plugins: { legend: { labels: { color: '#e8e8f0' } } },
            scales: {
                x: { ticks: { color: '#7070a0' } },
                y: { ticks: { color: '#7070a0' }, beginAtZero: true }
            }
        }
    });

    // Chart 3 — نشطون
    new Chart(document.getElementById('statusChart'), {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [
                {
                    label: 'نشطون',
                    data: active,
                    backgroundColor: '#10b981',
                    borderRadius: 8
                },
                {
                    label: 'غير نشطين',
                    data: counts.map((c, i) => c - active[i]),
                    backgroundColor: '#ef4444',
                    borderRadius: 8
                }
            ]
        },
        options: {
            plugins: { legend: { labels: { color: '#e8e8f0' } } },
            scales: {
                x: { stacked: true, ticks: { color: '#7070a0' } },
                y: { stacked: true, ticks: { color: '#7070a0' }, beginAtZero: true }
            }
        }
    });

    // Chart 4 — نسبة الامتلاء
    new Chart(document.getElementById('fillChart'), {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'نسبة الامتلاء %',
                data: counts.map((c, i) => capacity[i] > 0 ? Math.round(c / capacity[i] * 100) : 0),
                borderColor: '#6c63ff',
                backgroundColor: 'rgba(108,99,255,.1)',
                borderWidth: 3,
                pointBackgroundColor: colors,
                pointRadius: 8,
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            plugins: { legend: { labels: { color: '#e8e8f0' } } },
            scales: {
                x: { ticks: { color: '#7070a0' } },
                y: { ticks: { color: '#7070a0' }, beginAtZero: true, max: 100 }
            }
        }
    });
</script>
@endpush

@endsection