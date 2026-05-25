@extends('layouts.app')
@section('title','نقاطي')
@section('content')
<div class="page-header" style="display:flex;justify-content:space-between;align-items:flex-start">
    <div><h2>📝 نقاطي</h2></div>
    <div style="display:flex;gap:10px;align-items:center">
        @if($grades->count()>0)
        <div style="background:var(--card);border:1px solid var(--border);padding:16px 24px;border-radius:12px;text-align:center">
            <div style="font-size:36px;font-weight:900;color:{{ $student->average_grade>=10?'#34d399':'#f87171' }}">{{ number_format($student->average_grade,2) }}</div>
            <div style="font-size:12px;color:var(--muted)">المعدل /20</div>
        </div>
        <button onclick="printBulletin()" class="btn btn-primary">🖨️ طباعة البولتان</button>
        @endif
    </div>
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

{{-- بولتان الطباعة --}}
<div id="bulletin" style="display:none">
    <style>
        @media print {
            body * { visibility: hidden; }
            #bulletin, #bulletin * { visibility: visible; }
            #bulletin { position: fixed; inset: 0; }
        }
    </style>
    <div style="font-family:'Tajawal',sans-serif;direction:rtl;padding:40px;max-width:800px;margin:0 auto;background:#fff;color:#000">

        {{-- رأس البولتان --}}
        <div style="display:flex;justify-content:space-between;align-items:center;border-bottom:3px solid #6c63ff;padding-bottom:20px;margin-bottom:24px">
            <div>
                <img src="{{ asset('images/logo.jpg') }}" style="width:80px;border-radius:8px">
            </div>
            <div style="text-align:center">
                <h1 style="font-size:22px;font-weight:900;color:#6c63ff">بطاقة النقط</h1>
                <p style="font-size:14px;color:#666">CEF AL KARAM — مؤسسة التكوين المهني</p>
            </div>
            <div style="text-align:left;font-size:13px;color:#666">
                <p>السنة: 2024/2025</p>
                <p>التاريخ: {{ now()->format('d/m/Y') }}</p>
            </div>
        </div>

        {{-- معلومات الطالب --}}
        <div style="background:#f8f9ff;border:1px solid #e2e8f0;border-radius:10px;padding:16px;margin-bottom:24px;display:grid;grid-template-columns:1fr 1fr">
            <div>
                <p style="font-size:13px;color:#666;margin-bottom:4px">الاسم الكامل</p>
                <p style="font-size:16px;font-weight:700">{{ $student->full_name }}</p>
            </div>
            <div>
                <p style="font-size:13px;color:#666;margin-bottom:4px">رقم التسجيل</p>
                <p style="font-size:16px;font-weight:700">{{ $student->student_code }}</p>
            </div>
            <div style="margin-top:12px">
                <p style="font-size:13px;color:#666;margin-bottom:4px">الشعبة</p>
                <p style="font-size:16px;font-weight:700">{{ $student->section->name }}</p>
            </div>
            <div style="margin-top:12px">
                <p style="font-size:13px;color:#666;margin-bottom:4px">المعدل العام</p>
                <p style="font-size:22px;font-weight:900;color:{{ $student->average_grade>=10?'#10b981':'#ef4444' }}">
                    {{ number_format($student->average_grade,2) }}/20
                </p>
            </div>
        </div>

        {{-- جداول النقط --}}
        @foreach($grouped as $semester => $semGrades)
        <div style="margin-bottom:20px">
            <h3 style="font-size:16px;font-weight:700;color:#6c63ff;margin-bottom:10px;padding-bottom:6px;border-bottom:1px solid #e2e8f0">
                {{ $semester }}
                — معدل الفصل: {{ number_format($semGrades->avg('grade'),2) }}/20
            </h3>
            <table style="width:100%;border-collapse:collapse">
                <thead>
                    <tr style="background:#6c63ff;color:#fff">
                        <th style="padding:10px 14px;text-align:right;border-radius:6px 0 0 0">المادة</th>
                        <th style="padding:10px 14px;text-align:center">النقطة</th>
                        <th style="padding:10px 14px;text-align:center;border-radius:0 6px 0 0">التقدير</th>
                    </tr>
                </thead>
                <tbody>
                @foreach($semGrades as $g)
                <tr style="border-bottom:1px solid #e2e8f0;{{ $loop->even?'background:#f8f9ff':'' }}">
                    <td style="padding:10px 14px;font-weight:600">{{ $g->subject }}</td>
                    <td style="padding:10px 14px;text-align:center;font-size:18px;font-weight:800;color:{{ $g->grade>=10?'#10b981':($g->grade>=7?'#f59e0b':'#ef4444') }}">
                        {{ number_format($g->grade,2) }}
                    </td>
                    <td style="padding:10px 14px;text-align:center">
                        @if($g->grade>=16) ممتاز ⭐
                        @elseif($g->grade>=14) جيد جداً 👍
                        @elseif($g->grade>=12) جيد ✅
                        @elseif($g->grade>=10) مقبول
                        @else راسب ❌
                        @endif
                    </td>
                </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        @endforeach

        {{-- توقيعات --}}
        <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:20px;margin-top:40px;text-align:center">
            <div>
                <div style="border-top:1px solid #000;padding-top:8px;font-size:13px">توقيع الطالب</div>
            </div>
            <div>
                <div style="border-top:1px solid #000;padding-top:8px;font-size:13px">توقيع الأستاذ</div>
            </div>
            <div>
                <div style="border-top:1px solid #000;padding-top:8px;font-size:13px">ختم المؤسسة</div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function printBulletin() {
    document.getElementById('bulletin').style.display = 'block';
    window.print();
    document.getElementById('bulletin').style.display = 'none';
}
</script>
@endpush

@endsection