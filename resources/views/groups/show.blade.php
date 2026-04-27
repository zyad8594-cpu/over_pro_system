@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4>تفاصيل المجموعة: {{ $group->number }}</h4>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h5>المعلومات الأساسية</h5>
                        <p><strong>رقم المجموعة:</strong> {{ $group->number }}</p>
                        <p><strong>الجامعة:</strong> {{ $group->university->name }}</p>
                        <p><strong>القسم:</strong> {{ $group->section->name }}</p>
                        <p><strong>المستوى:</strong> {{ $group->level->name }}</p>
                        <p><strong>تاريخ الإنشاء:</strong> {{ $group->created_at->format('Y-m-d') }}</p>
                    </div>
                    <div class="col-md-6">
                        <h5>الإحصائيات</h5>
                        <p><strong>عدد الطلاب:</strong> {{ $group->students->count() }}</p>
                    </div>
                </div>

                @if($group->students->count() > 0)
                <h5>الطلاب في هذه المجموعة</h5>
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>اسم الطالب</th>
                                <th>الرقم الأكاديمي</th>
                                <th>تاريخ التسجيل</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($group->students as $student)
                            <tr>
                                <td>{{ $student->name }}</td>
                                <td>{{ $student->academic_number }}</td>
                                <td>{{ $student->created_at->format('Y-m-d') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <p class="text-muted">لا توجد طلاب في هذه المجموعة</p>
                @endif

                <div class="mt-3">
                    <a href="{{ route('groups.index') }}" class="btn btn-secondary">رجوع</a>
                    <a href="{{ route('groups.edit', $group) }}" class="btn btn-warning">تعديل</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
