@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>المستويات</h1>
    <a href="{{ route('levels.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> إضافة مستوى
    </a>
</div>

<div class="card">
    <div class="card-body">
        @if($levels->count() > 0)
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>الاسم</th>
                        <th>الجامعة</th>
                        <th>القسم</th>
                        <th>عدد المجموعات</th>
                        <th>عدد الطلاب</th>
                        <th>الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($levels as $level)
                    <tr>
                        <td>{{ $level->name }}</td>
                        <td>{{ $level->university->name }}</td>
                        <td>{{ $level->section->name }}</td>
                        <td>{{ $level->groups_count ?? 0 }}</td>
                        <td>{{ $level->students_count ?? 0 }}</td>
                        <td>
                            <a href="{{ route('levels.show', $level) }}" class="btn btn-sm btn-info">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('levels.edit', $level) }}" class="btn btn-sm btn-warning">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('levels.destroy', $level) }}" method="POST" class="d-inline">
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
        <p class="text-muted text-center">لا توجد مستويات</p>
        @endif
    </div>
</div>
@endsection
