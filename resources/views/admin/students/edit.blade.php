@extends('layouts.app')
@section('title','تعديل الطالب')
@section('content')
<div class="page-header">
    <h2>✏️ تعديل — {{ $student->full_name }}</h2>
</div>
<div class="card" style="max-width:760px">
    <div class="card-header">
        <h3>📋 تعديل البيانات</h3>
        <a href="{{ route('admin.students') }}" class="btn btn-outline btn-sm">← رجوع</a>
    </div>
    <div style="padding:28px">
        <form method="POST" action="{{ route('admin.students.update',$student) }}">
            @csrf @method('PUT')
            <div class="form-grid-2">
                <div class="form-group">
                    <label>الاسم الشخصي *</label>
                    <input type="text" name="first_name" value="{{ old('first_name',$student->first_name) }}" required>
                </div>
                <div class="form-group">
                    <label>اسم العائلة *</label>
                    <input type="text" name="last_name" value="{{ old('last_name',$student->last_name) }}" required>
                </div>
            </div>
            <div class="form-grid-2">
                <div class="form-group">
                    <label>الشعبة *</label>
                    <select name="section_id" required>
                        @foreach($sections as $sec)
                            <option value="{{ $sec->id }}" {{ old('section_id',$student->section_id)==$sec->id?'selected':'' }}>{{ $sec->icon }} {{ $sec->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label>الحالة</label>
                    <select name="status">
                        <option value="active" {{ $student->status==='active'?'selected':'' }}>✅ نشط</option>
                        <option value="inactive" {{ $student->status==='inactive'?'selected':'' }}>⏸ معطل</option>
                        <option value="graduated" {{ $student->status==='graduated'?'selected':'' }}>🎓 متخرج</option>
                    </select>
                </div>
            </div>
            <div class="form-grid-3">
                <div class="form-group">
                    <label>الجنس</label>
                    <select name="gender">
                        <option value="male" {{ $student->gender==='male'?'selected':'' }}>👦 ذكر</option>
                        <option value="female" {{ $student->gender==='female'?'selected':'' }}>👧 أنثى</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>تاريخ الميلاد</label>
                    <input type="date" name="birth_date" value="{{ old('birth_date',$student->birth_date) }}">
                </div>
                <div class="form-group">
                    <label>الهاتف</label>
                    <input type="text" name="phone" value="{{ old('phone',$student->phone) }}">
                </div>
            </div>
            <div class="form-grid-2">
                <div class="form-group">
                    <label>CIN</label>
                    <input type="text" name="cin" value="{{ old('cin',$student->cin) }}">
                </div>
                <div class="form-group">
                    <label>العنوان</label>
                    <input type="text" name="address" value="{{ old('address',$student->address) }}">
                </div>
            </div>
            <div style="display:flex;gap:10px">
                <button type="submit" class="btn btn-primary">💾 حفظ</button>
                <a href="{{ route('admin.students') }}" class="btn btn-outline">إلغاء</a>
            </div>
        </form>
    </div>
</div>
@endsection