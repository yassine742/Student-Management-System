@extends('layouts.app')
@section('title','بوابة الطالب')
@section('content')
<div class="page-header">
    <h2>مرحباً {{ $student->first_name }} 👋</h2>
    <p>{{ $student->section->icon }} {{ $student->section->name }} — {{ $student->student_code }}</p>
</div>
<div class="stats-grid">
    <div class="stat-card" style="cursor:pointer" onclick="location='{{ route('student.grades') }}'">
        <div class="stat-icon" style="background:rgba(16,185,129,.15)">📝</div>
        <div class="stat-value" style="color:{{ $student->average_grade>=10?'#34d399':'#f87171' }}">{{ number_format($student->average_grade,2) }}</div>
        <div class="stat-label">المعدل /20</div>
    </div>
    <div class="stat-card" style="cursor:pointer" onclick="location='{{ route('student.absences') }}'">
        <div class="stat-icon" style="background:rgba(239,68,68,.15)">📅</div>
        <div class="stat-value" style="color:#f87171">{{ $student->total_absences }}</div>
        <div class="stat-label">الغيابات</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:rgba(108,99,255,.15)">📚</div>
        <div class="stat-value" style="color:#a78bfa">{{ $student->grades->count() }}</div>
        <div class="stat-label">المواد</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:rgba(245,158,11,.15)">🎯</div>
        <div class="stat-value" style="color:#fbbf24">{{ $activities->count() }}</div>
        <div class="stat-label">أنشطة</div>
    </div>
</div>
<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px">
    <div class="card">
        <div class="card-header">
            <h3>📝 آخر النقط</h3>
            <a href="{{ route('student.grades') }}" class="btn btn-outline btn-sm">الكل</a>
        </div>
        @forelse($student->grades->take(5) as $g)
        <div style="display:flex;align-items:center;justify-content:space-between;padding:12px 20px;border-bottom:1px solid rgba(255,255,255,.04)">
            <div>
                <div style="font-weight:600">{{ $g->subject }}</div>
                <div style="font-size:12px;color:var(--muted)">{{ $g->semester }}</div>
            </div>
            <div style="font-size:22px;font-weight:800;color:{{ $g->grade>=10?'#34d399':($g->grade>=7?'#fbbf24':'#f87171') }}">{{ number_format($g->grade,2) }}</div>
        </div>
        @empty
        <div class="empty-state"><p>لا نقط بعد</p></div>
        @endforelse
    </div>
    <div class="card">
        <div class="card-header">
            <h3>🎯 الأنشطة القادمة</h3>
            <a href="{{ route('student.activities') }}" class="btn btn-outline btn-sm">الكل</a>
        </div>
        @forelse($activities as $a)
        <div style="padding:14px 20px;border-bottom:1px solid rgba(255,255,255,.04)">
            <div style="font-weight:600">{{ $a->title }}</div>
            <div style="font-size:12px;color:var(--muted);margin-top:4px">📅 {{ $a->date->format('d/m/Y') }}@if($a->location) — 📍 {{ $a->location }}@endif</div>
        </div>
        @empty
        <div class="empty-state"><p>لا أنشطة</p></div>
        @endforelse
    </div>
</div>
@endsection