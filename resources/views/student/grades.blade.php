@extends('layouts.app')
@section('title','نقاطي')
@section('content')
<div class="page-header" style="display:flex;justify-content:space-between;align-items:flex-start">
    <div><h2>📝 نقاطي</h2></div>
    @if($grades->count()>0)
    <div style="background:var(--card);border:1px solid var(--border);padding:16px 24px;border-radius:12px;text-align:center">
        <div style="font-size:36px;font-weight:900;color:{{ $student->average_grade>=10?'#34d399':'#f87171' }}">{{ number_format($student->average_grade,2) }}</div>
        <div style="font-size:12px;color:var(--muted)">المعدل /20</div>
    </div>
    @endif
</div>
@forelse($grouped as $semester => $semGrades)
<div class="card" style="margin-bottom:16px">
    <div class="card-header">
        <h3>📚 {{ $semester }}</h3>
        <span style="font-size:13px;color:var(--muted)">معدل: <strong style="color:var(--text)">{{ number_format($semGrades->avg('grade'),2) }}/20</strong></span>
    </div>
    <table>
        <thead><tr><th>المادة</th><th>النقطة</th><th>التقدير</th></tr></thead>
        <tbody>
        @foreach($semGrades as $g)
        <tr>
            <td style="font-weight:600">{{ $g->subject }}</td>
            <td><span style="font-size:20px;font-weight:800;color:{{ $g->grade>=10?'#34d399':($g->grade>=7?'#fbbf24':'#f87171') }}">{{ number_format($g->grade,2) }}</span></td>
            <td>
                @if($g->grade>=16)<span class="badge badge-green">ممتاز</span>
                @elseif($g->grade>=14)<span class="badge badge-blue">جيد جداً</span>
                @elseif($g->grade>=12)<span class="badge badge-blue">جيد</span>
                @elseif($g->grade>=10)<span class="badge badge-amber">مقبول</span>
                @else<span class="badge badge-red">راسب</span>@endif
            </td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>
@empty
<div class="card"><div class="empty-state"><div class="empty-icon">📝</div><p>لم تُسجَّل نقط بعد</p></div></div>
@endforelse
@endsection