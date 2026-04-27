@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4>تفاصيل الجامعة: {{ $university->name }}</h4>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h5>المعلومات الأساسية</h5>
                        <p><strong>الاسم:</strong> {{ $university->name }}</p>
                        <p><strong>تاريخ الإنشاء:</strong> {{ $university->created_at->format('Y-m-d') }}</p>
                    </div>
                    <div class="col-md-6">
                        <h5>الإحصائيات</h5>
                        <p><strong>عدد الأقسام:</strong> {{ $university->sections->count() }}</p>
                        <p><strong>عدد المستويات:</strong> {{ $university->levels->count() }}</p>
                        <p><strong>عدد الطلاب:</strong> {{ $university->students->count() }}</p>
                    </div>
                </div>

                @if($university->sections->count() > 0)
                <h5>الأقسام</h5>
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>اسم القسم</th>
                                <th>عدد المستويات</th>
                                <th>عدد الطلاب</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($university->sections as $section)
                            <tr>
                                <td>{{ $section->name }}</td>
                                <td>{{ $section->levels->count() }}</td>
                                <td>{{ $section->students->count() }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @endif

                <div class="mt-3">
                    <a href="{{ route('universities.index') }}" class="btn btn-secondary">رجوع</a>
                    <a href="{{ route('universities.edit', $university) }}" class="btn btn-warning">تعديل</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
