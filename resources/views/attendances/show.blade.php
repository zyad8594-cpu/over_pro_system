@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4>تفاصيل سجل الحضور</h4>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h5>معلومات الطالب</h5>
                        <p><strong>الاسم:</strong> {{ $attendance->student->name }}</p>
                        <p><strong>الرقم الأكاديمي:</strong> {{ $attendance->student->academic_number }}</p>
                        <p><strong>الحالة:</strong>
                            <span class="badge bg-{{ $attendance->status == 'حاضر' ? 'success' : ($attendance->status == 'متاخر' ? 'warning' : 'danger') }}">
                                {{ $attendance->status }}
                            </span>
                        </p>
                    </div>
                    <div class="col-md-6">
                        <h5>المعلومات الأكاديمية</h5>
                        <p><strong>الجامعة:</strong> {{ $attendance->university->name }}</p>
                        <p><strong>القسم:</strong> {{ $attendance->section->name }}</p>
                        <p><strong>المستوى:</strong> {{ $attendance->level->name }}</p>
                        <p><strong>المجموعة:</strong> {{ $attendance->group->number }}</p>
                        <p><strong>التاريخ:</strong> {{ $attendance->date->format('Y-m-d') }}</p>
                        <p><strong>وقت التسجيل:</strong> {{ $attendance->created_at->format('Y-m-d H:i') }}</p>
                    </div>
                </div>

                <div class="mt-3">
                    <a href="{{ route('attendances.index') }}" class="btn btn-secondary">رجوع</a>
                    <a href="{{ route('attendances.edit', $attendance) }}" class="btn btn-warning">تعديل</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
