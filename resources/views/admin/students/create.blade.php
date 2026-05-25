@extends('layouts.app')
@section('title','إضافة طالب')
@section('content')
<div class="page-header">
    <h2>➕ إضافة طالب جديد</h2>
</div>
<div class="card" style="max-width:760px">
    <div class="card-header">
        <h3>📋 بيانات الطالب</h3>
        <a href="{{ route('admin.students') }}" class="btn btn-outline btn-sm">← رجوع</a>
    </div>
    <div style="padding:28px">
        <form method="POST" action="{{ route('admin.students.store') }}">
            @csrf
            <div class="form-grid-2">
                <div class="form-group">
                    <label>الاسم الشخصي *</label>
                    <input type="text" name="first_name" value="{{ old('first_name') }}" required>
                    @error('first_name')<span style="color:#f87171;font-size:12px">{{ $message }}</span>@enderror
                </div>
                <div class="form-group">
                    <label>اسم العائلة *</label>
                    <input type="text" name="last_name" value="{{ old('last_name') }}" required>
                </div>
            </div>
            <div class="form-grid-2">
                <div class="form-group">
                    <label>البريد الإلكتروني *</label>
                    <input type="email" name="email" value="{{ old('email') }}" required>
                    @error('email')<span style="color:#f87171;font-size:12px">{{ $message }}</span>@enderror
                </div>
                <div class="form-group">
                    <label>الشعبة *</label>
                    <select name="section_id" required>
                        <option value="">اختر...</option>
                        @foreach($sections as $sec)
                            <option value="{{ $sec->id }}" {{ old('section_id')==$sec->id?'selected':'' }}>{{ $sec->icon }} {{ $sec->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="form-grid-3">
                <div class="form-group">
                    <label>الجنس *</label>
                    <select name="gender" required>
                        <option value="male">👦 ذكر</option>
                        <option value="female">👧 أنثى</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>تاريخ الميلاد</label>
                    <input type="date" name="birth_date">
                </div>
                <div class="form-group">
                    <label>الهاتف</label>
                    <input type="text" name="phone">
                </div>
            </div>
            <div class="form-grid-2">
                <div class="form-group">
                    <label>CIN</label>
                    <input type="text" name="cin">
                </div>
                <div class="form-group">
                    <label>العنوان</label>
                    <input type="text" name="address">
                </div>
            </div>
            <div style="background:rgba(108,99,255,.08);border:1px solid rgba(108,99,255,.2);border-radius:10px;padding:14px;margin-bottom:20px;font-size:13px;color:var(--muted)">
                💡 كلمة المرور الافتراضية: <strong style="color:#a78bfa">student123</strong>
            </div>
            <div style="display:flex;gap:10px">
                <button type="submit" class="btn btn-primary">💾 حفظ</button>
                <a href="{{ route('admin.students') }}" class="btn btn-outline">إلغاء</a>
            </div>
        </form>
    </div>
</div>
@endsection