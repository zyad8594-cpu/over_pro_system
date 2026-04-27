@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4>إضافة طالب جديد</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('students.store') }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="name" class="form-label">اسم الطالب</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror"
                                   id="name" name="name" value="{{ old('name') }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="academic_number" class="form-label">الرقم الأكاديمي</label>
                            <input type="text" class="form-control @error('academic_number') is-invalid @enderror"
                                   id="academic_number" name="academic_number" value="{{ old('academic_number') }}" required>
                            @error('academic_number')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="university_id" class="form-label">الجامعة</label>
                            <select class="form-select @error('university_id') is-invalid @enderror"
                                    id="university_id" name="university_id" required>
                                <option value="">اختر الجامعة</option>
                                @foreach($universities as $university)
                                    <option value="{{ $university->id }}" {{ old('university_id') == $university->id ? 'selected' : '' }}>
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
                            <select class="form-select @error('section_id') is-invalid @enderror"
                                    id="section_id" name="section_id" required
                                    placeholder="القسم" disabled>

                                <option value="">اختر القسم</option>
                                @foreach($sections as $section)
                                    <option
                                        value="{{ $section->id }}"
                                        university_id="{{ $section->university_id }}"
                                        style="display: none;"
                                        {{ old('section_id') == $section->id ? 'selected' : '' }}>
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
                            <select class="form-select @error('level_id') is-invalid @enderror"
                                    id="level_id" name="level_id" required
                                    placeholder="المستوى" disabled>
                                <option value="">اختر المستوى</option>
                                @foreach($levels as $level)
                                    <option
                                        value="{{ $level->id }}"
                                        section_id="{{ $level->section_id }}"
                                        style="display: none;"
                                        {{ old('level_id') == $level->id ? 'selected' : '' }}>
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
                            <select class="form-select @error('group_id') is-invalid @enderror"
                                    id="group_id" name="group_id" required
                                    placeholder="المجموعة" disabled>
                                <option value="">اختر المجموعة</option>
                                @foreach($groups as $group)
                                    <option
                                        value="{{ $group->id }}"
                                        section_id="{{ $group->section_id }}"
                                        level_id="{{ $group->level_id }}"
                                        style="display: none;"
                                        {{ old('group_id') == $group->id ? 'selected' : '' }}>
                                        المجموعة {{ $group->number }}
                                    </option>
                                @endforeach
                            </select>
                            @error('group_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('students.index') }}" class="btn btn-secondary">رجوع</a>
                        <button type="submit" class="btn btn-primary">حفظ</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    function updateOptions(select, parent, parent_id, disabld = (s){})
    {
        const options = select.querySelectorAll('option');
        if(parent.value == "")
            select.item(0).setAttribute('selected', '');

        else if(select.item(0).hasAttribute('selected')) select.item(0).removeAttribute('selected');

        options.forEach(function(val, i, par){
            if(i > 0)
            {
                if(parent.value == val.getAttribute(parent_id))
                {
                    if(val.hasAttribute('style')) val.removeAttribute('style');
                }
                else val.setAttribute('style', "display: none;");
            }
        });
    }

document.getElementById('university_id').addEventListener('change', function() {
    const section = document.getElementById("section_id");
    const level = document.getElementById("level_id");
    const group = document.getElementById("group_id");
    updateOptions(section, this, "university_id");
    updateOptions(level, section, "section_id");
    updateOptions(group, level, "level_id");

});

document.getElementById('section_id').addEventListener('change', function() {
    const level = document.getElementById("level_id");
    const group = document.getElementById("group_id");
    updateOptions(level, this, "section_id");
    updateOptions(group, level, "level_id");

});


document.getElementById('level_id').addEventListener('change', function() {
    const group = document.getElementById("group_id");
    updateOptions(group, this, "level_id");
});
</script>
@endsection
