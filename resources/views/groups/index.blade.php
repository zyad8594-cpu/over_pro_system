@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>المجموعات</h1>
    <a href="{{ route('groups.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> إضافة مجموعة
    </a>
</div>

<div class="card">
    <div class="card-body">
        @if($groups->count() > 0)
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>رقم المجموعة</th>
                        <th>الجامعة</th>
                        <th>القسم</th>
                        <th>المستوى</th>
                        <th>عدد الطلاب</th>
                        <th>الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($groups as $group)
                    <tr>
                        <td>المجموعة {{ $group->number }}</td>
                        <td>{{ $group->university->name }}</td>
                        <td>{{ $group->section->name }}</td>
                        <td>{{ $group->level->name }}</td>
                        <td>{{ $group->students_count ?? 0 }}</td>
                        <td>
                            <a href="{{ route('groups.show', $group) }}" class="btn btn-sm btn-info">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('groups.edit', $group) }}" class="btn btn-sm btn-warning">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('groups.destroy', $group) }}" method="POST" class="d-inline">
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
        <p class="text-muted text-center">لا توجد مجموعات</p>
        @endif
    </div>
</div>
@endsection
