@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>الجامعات</h1>
    <a href="{{ route('universities.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> إضافة جامعة
    </a>
</div>

<div class="card">
    <div class="card-body">
        @if($universities->count() > 0)
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>الاسم</th>
                        <th>عدد الأقسام</th>
                        <th>عدد الطلاب</th>
                        <th>تاريخ الإنشاء</th>
                        <th>الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($universities as $university)
                    <tr>
                        <td>{{ $university->name }}</td>
                        <td>{{ $university->sections_count }}</td>
                        <td>{{ $university->students_count }}</td>
                        <td>{{ $university->created_at->format('Y-m-d') }}</td>
                        <td>
                            <a href="{{ route('universities.show', $university) }}" class="btn btn-sm btn-info">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('universities.edit', $university) }}" class="btn btn-sm btn-warning">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('universities.destroy', $university) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('هل أنت متأكد؟')">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <p class="text-muted text-center">لا توجد جامعات</p>
        @endif
    </div>
</div>
@endsection
