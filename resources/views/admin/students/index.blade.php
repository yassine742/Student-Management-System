@extends('layouts.app')
@section('title','إدارة الطلبة')
@section('content')
<div class="page-header" style="display:flex;justify-content:space-between;align-items:flex-start">
    <div>
        <h2>👥 إدارة الطلبة</h2>
        <p>{{ $students->total() }} طالب مسجل</p>
    </div>
    <a href="{{ route('admin.students.create') }}" class="btn btn-primary">➕ إضافة طالب</a>
</div>
<form method="GET" class="search-bar">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="🔍 البحث...">
    <select name="section" style="width:180px">
        <option value="">كل الشعب</option>
        @foreach($sections as $sec)
            <option value="{{ $sec->id }}" {{ request('section')==$sec->id?'selected':'' }}>{{ $sec->icon }} {{ $sec->name }}</option>
        @endforeach
    </select>
    <button type="submit" class="btn btn-primary">بحث</button>
    @if(request('search')||request('section'))
        <a href="{{ route('admin.students') }}" class="btn btn-outline">مسح</a>
    @endif
</form>
<div class="card">
    <table>
        <thead><tr><th>الطالب</th><th>الشعبة</th><th>الجنس</th><th>الهاتف</th><th>الحالة</th><th>الإجراءات</th></tr></thead>
        <tbody>
        @forelse($students as $s)
        <tr>
            <td>
                <div class="student-row">
                    <div class="student-avatar" style="background:linear-gradient(135deg,{{ $s->gender==='female'?'#ec4899,#f43f5e':'#6c63ff,#a78bfa' }})">{{ mb_substr($s->first_name,0,1) }}</div>
                    <div>
                        <div style="font-weight:700">{{ $s->full_name }}</div>
                        <div style="font-size:12px;color:var(--muted)">{{ $s->student_code }}</div>
                    </div>
                </div>
            </td>
            <td><span class="badge" style="background:{{ $s->section->color }}25;color:{{ $s->section->color }}">{{ $s->section->icon }} {{ $s->section->name }}</span></td>
            <td>{{ $s->gender==='male'?'👦 ذكر':'👧 أنثى' }}</td>
            <td style="color:var(--muted)">{{ $s->phone??'-' }}</td>
            <td>
                @if($s->status==='active')<span class="badge badge-green">● نشط</span>
                @elseif($s->status==='inactive')<span class="badge badge-amber">● معطل</span>
                @else<span class="badge badge-blue">● متخرج</span>@endif
            </td>
            <td>
                <div style="display:flex;gap:6px">
                    <a href="{{ route('admin.grades',$s) }}" class="btn btn-outline btn-sm">📝 نقط</a>
                    <a href="{{ route('admin.absences',$s) }}" class="btn btn-outline btn-sm">📅 غياب</a>
                    <a href="{{ route('admin.students.edit',$s) }}" class="btn btn-outline btn-sm">✏️</a>
                    <form method="POST" action="{{ route('admin.students.delete',$s) }}" onsubmit="return confirm('حذف؟')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">🗑️</button>
                    </form>
                </div>
            </td>
        </tr>
        @empty
        <tr><td colspan="6"><div class="empty-state"><div class="empty-icon">👥</div><p>لا يوجد طلبة</p></div></td></tr>
        @endforelse
        </tbody>
    </table>
</div>
{{ $students->appends(request()->query())->links() }}
@endsection