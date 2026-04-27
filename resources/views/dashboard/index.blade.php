@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-12">
        <h1>لوحة التحكم</h1>
        <p class="text-muted">مرحباً {{ auth()->user()->name }}</p>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-3 mb-4">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h5 class="card-title">الجامعات</h5>
                        <h2 class="card-text">{{ $stats['universities_count'] }}</h2>
                    </div>
                    <i class="bi bi-building display-6 opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="card text-white bg-success">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h5 class="card-title">الأقسام</h5>
                        <h2 class="card-text">{{ $stats['sections_count'] }}</h2>
                    </div>
                    <i class="bi bi-diagram-3 display-6 opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="card text-white bg-warning">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h5 class="card-title">الطلاب</h5>
                        <h2 class="card-text">{{ $stats['students_count'] }}</h2>
                    </div>
                    <i class="bi bi-people display-6 opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="card text-white bg-info">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h5 class="card-title">حضور اليوم</h5>
                        <h2 class="card-text">{{ $stats['today_attendances'] }}</h2>
                    </div>
                    <i class="bi bi-clipboard-check display-6 opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5>آخر عمليات الحضور</h5>
            </div>
            <div class="card-body">
                @if($recent_attendances->count() > 0)
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>الطالب</th>
                                <th>الجامعة</th>
                                <th>القسم</th>
                                <th>الحالة</th>
                                <th>التاريخ</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recent_attendances as $attendance)
                            <tr>
                                <td>{{ $attendance->student->name }}</td>
                                <td>{{ $attendance->university->name }}</td>
                                <td>{{ $attendance->section->name }}</td>
                                <td>
                                    <span class="badge bg-{{ $attendance->status == 'حاضر' ? 'success' : ($attendance->status == 'متاخر' ? 'warning' : 'danger') }}">
                                        {{ $attendance->status }}
                                    </span>
                                </td>
                                <td>{{ $attendance->created_at->format('Y-m-d H:i') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <p class="text-muted text-center">لا توجد سجلات حضور حديثة</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
