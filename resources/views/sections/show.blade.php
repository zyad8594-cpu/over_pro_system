@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4>تفاصيل القسم: {{ $section->name }}</h4>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h5>المعلومات الأساسية</h5>
                        <p><strong>الاسم:</strong> {{ $section->name }}</p>
                        <p><strong>الجامعة:</strong> {{ $section->university->name }}</p>
                        <p><strong>تاريخ الإنشاء:</strong> {{ $section->created_at->format('Y-m-d') }}</p>
                    </div>
                    <div class="col-md-6">
                        <h5>الإحصائيات</h5>
                        <p><strong>عدد المستويات:</strong> {{ $section->levels->count() }}</p>
                        <p><strong>عدد المجموعات:</strong> {{ $section->groups->count() }}</p>
                        <p><strong>عدد الطلاب:</strong> {{ $section->students->count() }}</p>
                    </div>
                </div>

                @if($section->levels->count() > 0)
                <h5>المستويات</h5>
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>اسم المستوى</th>
                                <th>عدد المجموعات</th>
                                <th>عدد الطلاب</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($section->levels as $level)
                            <tr>
                                <td>{{ $level->name }}</td>
                                <td>{{ $level->groups->count() }}</td>
                                <td>{{ $level->students->count() }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @endif

                <div class="mt-3">
                    <a href="{{ route('sections.index') }}" class="btn btn-secondary">رجوع</a>
                    <a href="{{ route('sections.edit', $section) }}" class="btn btn-warning">تعديل</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
