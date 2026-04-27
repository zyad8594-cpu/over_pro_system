@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4>إضافة مجموعة جديدة</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('groups.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="number" class="form-label">رقم المجموعة</label>
                        <input type="number" class="form-control @error('number') is-invalid @enderror"
                               id="number" name="number" value="{{ old('number') }}" min="1" required>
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
                                <option value="{{ $university->id }}" {{ old('university_id') == $university->id ? 'selected' : '' }}>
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

                    <div class="mb-3">
                        <label for="level_id" class="form-label">المستوى</label>
                        <select class="form-control @error('level_id') is-invalid @enderror"
                                id="level_id" name="level_id" required>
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

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('groups.index') }}" class="btn btn-secondary">رجوع</a>
                        <button type="submit" class="btn btn-primary">حفظ</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    function updateOptions(select, parent, parent_id){
        const options = select.querySelectorAll('option');
        if(parent.value == "") select.item(0).setAttribute('selected', '');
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
        updateOptions(section, this, "university_id");
        updateOptions(level, section, "section_id");

    });

    document.getElementById('section_id').addEventListener('change', function() {
        const group = document.getElementById("group_id");
        updateOptions(level, this, "section_id");

    });
</script>
@endsection
