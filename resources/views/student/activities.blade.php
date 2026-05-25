@extends('layouts.app')
@section('title','الأنشطة')
@section('content')
<div class="page-header"><h2>🎯 الأنشطة والفعاليات</h2></div>
<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:16px">
    @forelse($activities as $a)
    <div class="card" style="padding:0;overflow:hidden">
        <div style="height:5px;background:{{ $a->section?$a->section->color:'#6c63ff' }}"></div>
        <div style="padding:20px">
            <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:10px">
                <h3 style="font-size:16px;font-weight:700">{{ $a->title }}</h3>
                @if($a->section)<span class="badge badge-purple">{{ $a->section->icon }}</span>@else<span class="badge badge-blue">🌍</span>@endif
            </div>
            @if($a->description)<p style="font-size:13px;color:var(--muted);margin-bottom:12px">{{ $a->description }}</p>@endif
            <div style="font-size:12px;color:var(--muted)">📅 {{ $a->date->format('d/m/Y') }}@if($a->location) — 📍 {{ $a->location }}@endif</div>
        </div>
    </div>
    @empty
    <div style="grid-column:1/-1"><div class="card"><div class="empty-state"><div class="empty-icon">🎯</div><p>لا أنشطة حالياً</p></div></div></div>
    @endforelse
</div>
@endsection