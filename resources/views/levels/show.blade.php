@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4>تفاصيل المستوى: {{ $level->name }}</h4>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h5>المعلومات الأساسية</h5>
                        <p><strong>الاسم:</strong> {{ $level->name }}</p>
                        <p><strong>الجامعة:</strong> {{ $level->university->name }}</p>
                        <p><strong>القسم:</strong> {{ $level->section->name }}</p>
                        <p><strong>تاريخ الإنشاء:</strong> {{ $level->created_at->format('Y-m-d') }}</p>
                    </div>
                    <div class="col-md-6">
                        <h5>الإحصائيات</h5>
                        <p><strong>عدد المجموعات:</strong> {{ $level->groups->count() }}</p>
                        <p><strong>عدد الطلاب:</strong> {{ $level->students->count() }}</p>
                    </div>
                </div>

                @if($level->groups->count() > 0)
                <h5>المجموعات</h5>
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>رقم المجموعة</th>
                                <th>عدد الطلاب</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($level->groups as $group)
                            <tr>
                                <td>المجموعة {{ $group->number }}</td>
                                <td>{{ $group->students->count() }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @endif

                <div class="mt-3">
                    <a href="{{ route('levels.index') }}" class="btn btn-secondary">رجوع</a>
                    <a href="{{ route('levels.edit', $level) }}" class="btn btn-warning">تعديل</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
