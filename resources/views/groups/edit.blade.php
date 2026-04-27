@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4>تعديل المجموعة: {{ $group->number }}</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('groups.update', $group) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="number" class="form-label">رقم المجموعة</label>
                        <input type="number" class="form-control @error('number') is-invalid @enderror"
                               id="number" name="number" value="{{ old('number', $group->number) }}" min="1" required>
                        @error('number')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="university_id" class="form-label">الجامعة</label>
                        <select class="form-control @error('university_id') is-invalid @enderror"
                                id="university_id" name="university_id" required>
                            <option value="">اختر الجامعة</option>
                            @foreach($universities as $university)
                                <option value="{{ $university->id }}" {{ old('university_id', $group->university_id) == $university->id ? 'selected' : '' }}>
                                    {{ $university->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('university_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="section_id" class="form-label">القسم</label>
                        <select class="form-control @error('section_id') is-invalid @enderror"
                                id="section_id" name="section_id" required>
                            <option value="">اختر القسم</option>
                            @foreach($sections as $section)
                                <option value="{{ $section->id }}" {{ old('section_id', $group->section_id) == $section->id ? 'selected' : '' }}>
                                    {{ $section->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('section_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="level_id" class="form-label">المستوى</label>
                        <select class="form-control @error('level_id') is-invalid @enderror"
                                id="level_id" name="level_id" required>
                            <option value="">اختر المستوى</option>
                            @foreach($levels as $level)
                                <option value="{{ $level->id }}" {{ old('level_id', $group->level_id) == $level->id ? 'selected' : '' }}>
                                    {{ $level->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('level_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('groups.index') }}" class="btn btn-secondary">رجوع</a>
                        <button type="submit" class="btn btn-primary">تحديث</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('university_id').addEventListener('change', function() {
    const universityId = this.value;
    const sectionSelect = document.getElementById('section_id');
    const levelSelect = document.getElementById('level_id');

    sectionSelect.innerHTML = '<option value="">اختر القسم</option>';
    levelSelect.innerHTML = '<option value="">اختر المستوى</option>';

    if (universityId) {
        fetch(`/api/universities/${universityId}/sections`)
            .then(response => response.json())
            .then(data => {
                data.data.forEach(section => {
                    const option = document.createElement('option');
                    option.value = section.id;
                    option.textContent = section.name;
                    sectionSelect.appendChild(option);
                });
            });
    }
});

document.getElementById('section_id').addEventListener('change', function() {
    const sectionId = this.value;
    const levelSelect = document.getElementById('level_id');

    levelSelect.innerHTML = '<option value="">اختر المستوى</option>';

    if (sectionId) {
        fetch(`/api/sections/${sectionId}/levels`)
            .then(response => response.json())
            .then(data => {
                data.data.forEach(level => {
                    const option = document.createElement('option');
                    option.value = level.id;
                    option.textContent = level.name;
                    levelSelect.appendChild(option);
                });
            });
    }
});
</script>
@endsection
