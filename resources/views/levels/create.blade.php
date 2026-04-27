@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4>إضافة مستوى جديد</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('levels.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="name" class="form-label">اسم المستوى</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror"
                               id="name" name="name" value="{{ old('name') }}" required>
                        @error('name')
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
                            <option value="" university_id="">اختر القسم</option>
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

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('levels.index') }}" class="btn btn-secondary">رجوع</a>
                        <button type="submit" class="btn btn-primary">حفظ</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('university_id').addEventListener('change', function() {
    const universityId = this.value;
    const sections = document.querySelectorAll('select#section_id option');


    sections.forEach(function(val, i, par){
        if(universityId == val.getAttribute('university_id'))
        {
            if(val.hasAttribute('style')) val.removeAttribute('style');
        }
        else val.setAttribute('style', "display: none;");
    });
});
</script>
@endsection
