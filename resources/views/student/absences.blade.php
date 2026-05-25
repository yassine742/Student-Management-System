@extends('layouts.app')
@section('title','غيابي')
@section('content')
<div class="page-header"><h2>📅 سجل غيابي</h2></div>
<div class="stats-grid" style="grid-template-columns:repeat(3,1fr);max-width:440px;margin-bottom:24px">
    <div class="stat-card">
        <div class="stat-value" style="color:#f87171">{{ $absences->count() }}</div>
        <div class="stat-label">الإجمالي</div>
    </div>
    <div class="stat-card">
        <div class="stat-value" style="color:#34d399">{{ $absences->where('type','justified')->count() }}</div>
        <div class="stat-label">مبرر</div>
    </div>
    <div class="stat-card">
        <div class="stat-value" style="color:#fbbf24">{{ $absences->where('type','unjustified')->count() }}</div>
        <div class="stat-label">غير مبرر</div>
    </div>
</div>
<div class="card">
    <table>
        <thead><tr><th>التاريخ</th><th>المادة</th><th>النوع</th><th>السبب</th></tr></thead>
        <tbody>
        @forelse($absences as $a)
        <tr>
            <td>{{ $a->date->format('d/m/Y') }}</td>
            <td>{{ $a->subject??'—' }}</td>
            <td>@if($a->type==='justified')<span class="badge badge-green">✅ مبرر</span>@else<span class="badge badge-red">❌ غير مبرر</span>@endif</td>
            <td style="color:var(--muted)">{{ $a->reason??'—' }}</td>
        </tr>
        @empty
        <tr><td colspan="4"><div class="empty-state"><div class="empty-icon">🎉</div><p>لا غياب — أحسنت!</p></div></td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection