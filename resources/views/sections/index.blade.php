@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>الأقسام</h1>
    <a href="{{ route('sections.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> إضافة قسم
    </a>
</div>

<div class="card">
    <div class="card-body">
        @if($sections->count() > 0)
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>الاسم</th>
                        <th>الجامعة</th>
                        <th>تاريخ الإنشاء</th>
                        <th>الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($sections as $section)
                    <tr>
                        <td>{{ $section->name }}</td>
                        <td>{{ $section->university->name }}</td>
                        <td>{{ $section->created_at->format('Y-m-d') }}</td>
                        <td>
                            <a href="{{ route('sections.show', $section) }}" class="btn btn-sm btn-info">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('sections.edit', $section) }}" class="btn btn-sm btn-warning">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('sections.destroy', $section) }}" method="POST" class="d-inline">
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
        <p class="text-muted text-center">لا توجد أقسام</p>
        @endif
    </div>
</div>
@endsection
