@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4>تعديل سجل الحضور</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('attendances.update', $attendance) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="student_id" class="form-label">الطالب</label>
                            <select class="form-control @error('student_id') is-invalid @enderror"
                                    id="student_id" name="student_id" required>
                                <option value="">اختر الطالب</option>
                                @foreach($students as $student)
                                    <option value="{{ $student->id }}" {{ old('student_id', $attendance->student_id) == $student->id ? 'selected' : '' }}>
                                        {{ $student->name }} - {{ $student->academic_number }}
                                    </option>
                                @endforeach
                            </select>
                            @error('student_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="status" class="form-label">الحالة</label>
                            <select class="form-control @error('status') is-invalid @enderror"
                                    id="status" name="status" required>
                                <option value="">اختر الحالة</option>
                                <option value="حاضر" {{ old('status', $attendance->status) == 'حاضر' ? 'selected' : '' }}>حاضر</option>
                                <option value="غايب" {{ old('status', $attendance->status) == 'غايب' ? 'selected' : '' }}>غايب</option>
                                <option value="متاخر" {{ old('status', $attendance->status) == 'متاخر' ? 'selected' : '' }}>متاخر</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="university_id" class="form-label">الجامعة</label>
                            <select class="form-control @error('university_id') is-invalid @enderror"
                                    id="university_id" name="university_id" required>
                                <option value="">اختر الجامعة</option>
                                @foreach($universities as $university)
                                    <option value="{{ $university->id }}" {{ old('university_id', $attendance->university_id) == $university->id ? 'selected' : '' }}>
                                        {{ $university->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('university_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="section_id" class="form-label">القسم</label>
                            <select class="form-control @error('section_id') is-invalid @enderror"
                                    id="section_id" name="section_id" required>
                                <option value="">اختر القسم</option>
                                @foreach($sections as $section)
                                    <option value="{{ $section->id }}" {{ old('section_id', $attendance->section_id) == $section->id ? 'selected' : '' }}>
                                        {{ $section->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('section_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="level_id" class="form-label">المستوى</label>
                            <select class="form-control @error('level_id') is-invalid @enderror"
                                    id="level_id" name="level_id" required>
                                <option value="">اختر المستوى</option>
                                @foreach($levels as $level)
                                    <option value="{{ $level->id }}" {{ old('level_id', $attendance->level_id) == $level->id ? 'selected' : '' }}>
                                        {{ $level->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('level_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="group_id" class="form-label">المجموعة</label>
                            <select class="form-control @error('group_id') is-invalid @enderror"
                                    id="group_id" name="group_id" required>
                                <option value="">اختر المجموعة</option>
                                @foreach($groups as $group)
                                    <option value="{{ $group->id }}" {{ old('group_id', $attendance->group_id) == $group->id ? 'selected' : '' }}>
                                        المجموعة {{ $group->number }}
                                    </option>
                                @endforeach
                            </select>
                            @error('group_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="date" class="form-label">التاريخ</label>
                            <input type="date" class="form-control @error('date') is-invalid @enderror"
                                   id="date" name="date" value="{{ old('date', $attendance->date->format('Y-m-d')) }}" required>
                            @error('date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('attendances.index') }}" class="btn btn-secondary">رجوع</a>
                        <button type="submit" class="btn btn-primary">تحديث</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
