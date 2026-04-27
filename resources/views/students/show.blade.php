@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4>تفاصيل الطالب: {{ $student->name }}</h4>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h5>المعلومات الشخصية</h5>
                        <p><strong>الاسم:</strong> {{ $student->name }}</p>
                        <p><strong>الرقم الأكاديمي:</strong> {{ $student->academic_number }}</p>
                        <p><strong>تاريخ التسجيل:</strong> {{ $student->created_at->format('Y-m-d') }}</p>
                    </div>
                    <div class="col-md-6">
                        <h5>المعلومات الأكاديمية</h5>
                        <p><strong>الجامعة:</strong> {{ $student->university->name }}</p>
                        <p><strong>القسم:</strong> {{ $student->section->name }}</p>
                        <p><strong>المستوى:</strong> {{ $student->level->name }}</p>
                        <p><strong>المجموعة:</strong> {{ $student->group->number }}</p>
                    </div>
                </div>

                @if($student->attendances->count() > 0)
                <h5>سجل الحضور</h5>
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>التاريخ</th>
                                <th>الحالة</th>
                                <th>الجامعة</th>
                                <th>القسم</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($student->attendances as $attendance)
                            <tr>
                                <td>{{ $attendance->date->format('Y-m-d') }}</td>
                                <td>
                                    <span class="badge bg-{{ $attendance->status == 'حاضر' ? 'success' : ($attendance->status == 'متاخر' ? 'warning' : 'danger') }}">
                                        {{ $attendance->status }}
                                    </span>
                                </td>
                                <td>{{ $attendance->university->name }}</td>
                                <td>{{ $attendance->section->name }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <p class="text-muted">لا توجد سجلات حضور للطالب</p>
                @endif

                <div class="mt-3">
                    <a href="{{ route('students.index') }}" class="btn btn-secondary">رجوع</a>
                    <a href="{{ route('students.edit', $student) }}" class="btn btn-warning">تعديل</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
