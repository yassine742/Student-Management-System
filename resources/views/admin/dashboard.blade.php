@extends('layouts.app')
@section('title','لوحة التحكم')
@section('content')
<div class="page-header">
    <h2>📊 لوحة التحكم</h2>
    <p>مرحباً {{ auth()->user()->name }} — {{ now()->format('d/m/Y') }}</p>
</div>
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon" style="background:rgba(108,99,255,.15)">👥</div>
        <div class="stat-value" style="color:#a78bfa">{{ $stats['total_students'] }}</div>
        <div class="stat-label">إجمالي الطلبة</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:rgba(16,185,129,.15)">✅</div>
        <div class="stat-value" style="color:#34d399">{{ $stats['active_students'] }}</div>
        <div class="stat-label">طلبة نشطون</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:rgba(245,158,11,.15)">🏫</div>
        <div class="stat-value" style="color:#fbbf24">{{ $stats['total_sections'] }}</div>
        <div class="stat-label">الشعب</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:rgba(59,130,246,.15)">🎯</div>
        <div class="stat-value" style="color:#60a5fa">{{ $stats['total_activities'] }}</div>
        <div class="stat-label">الأنشطة</div>
    </div>
</div>
<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px">
    <div class="card">
        <div class="card-header">
            <h3>🏫 الشعب</h3>
            <a href="{{ route('admin.statistics') }}" class="btn btn-outline btn-sm">التفاصيل</a>
        </div>
        <div style="padding:20px;display:flex;flex-direction:column;gap:16px">
            @foreach($sections as $section)
            <div style="border-radius:12px;overflow:hidden;border:1px solid var(--border)">
                @if($section->image)
                <img src="{{ asset($section->image) }}" style="width:100%;height:120px;object-fit:cover">
                @endif
                <div style="padding:12px">
                    <div style="display:flex;justify-content:space-between;margin-bottom:8px">
                        <span style="font-weight:600">{{ $section->icon }} {{ $section->name }}</span>
                        <span style="font-size:13px;color:var(--muted)"><strong style="color:var(--text)">{{ $section->students_count }}</strong>/{{ $section->capacity }}</span>
                    </div>
                    <div class="progress">
                        <div class="progress-bar" style="width:{{ $section->capacity>0?($section->students_count/$section->capacity*100):0 }}%;background:{{ $section->color }}"></div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    <div class="card">
        <div class="card-header">
            <h3>👤 آخر الطلبة</h3>
            <a href="{{ route('admin.students') }}" class="btn btn-outline btn-sm">الكل</a>
        </div>
        <table>
            <thead><tr><th>الطالب</th><th>الشعبة</th><th>الحالة</th></tr></thead>
            <tbody>
            @foreach($recent_students as $s)
            <tr>
                <td>
                    <div class="student-row">
                        <div class="student-avatar">{{ mb_substr($s->first_name,0,1) }}</div>
                        <div>
                            <div style="font-weight:600">{{ $s->full_name }}</div>
                            <div style="font-size:12px;color:var(--muted)">{{ $s->student_code }}</div>
                        </div>
                    </div>
                </td>
                <td><span class="badge badge-purple">{{ $s->section->icon }} {{ $s->section->name }}</span></td>
                <td>
                    @if($s->status==='active')<span class="badge badge-green">● نشط</span>
                    @elseif($s->status==='inactive')<span class="badge badge-amber">● معطل</span>
                    @else<span class="badge badge-blue">● متخرج</span>@endif
                </td>
            </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection