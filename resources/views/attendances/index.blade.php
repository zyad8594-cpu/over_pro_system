@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>سجلات الحضور</h1>
    <div>
        <a href="{{ route('attendances.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> إضافة حضور
        </a>
        <a href="#" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#bulkAttendanceModal">
            <i class="bi bi-cloud-upload"></i> رفع جماعي
        </a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        @if($attendances->count() > 0)
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>الطالب</th>
                        <th>الرقم الأكاديمي</th>
                        <th>الجامعة</th>
                        <th>القسم</th>
                        <th>المستوى</th>
                        <th>المجموعة</th>
                        <th>الحالة</th>
                        <th>التاريخ</th>
                        <th>الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($attendances as $attendance)
                    <tr>
                        <td>{{ $attendance->student->name }}</td>
                        <td>{{ $attendance->student->academic_number }}</td>
                        <td>{{ $attendance->university->name }}</td>
                        <td>{{ $attendance->section->name }}</td>
                        <td>{{ $attendance->level->name }}</td>
                        <td>{{ $attendance->group->number }}</td>
                        <td>
                            <span class="badge bg-{{ $attendance->status == 'حاضر' ? 'success' : ($attendance->status == 'متاخر' ? 'warning' : 'danger') }}">
                                {{ $attendance->status }}
                            </span>
                        </td>
                        <td>{{ $attendance->date->format('Y-m-d') }}</td>
                        <td>
                            <a href="{{ route('attendances.show', $attendance) }}" class="btn btn-sm btn-info">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('attendances.edit', $attendance) }}" class="btn btn-sm btn-warning">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('attendances.destroy', $attendance) }}" method="POST" class="d-inline">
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
        <p class="text-muted text-center">لا توجد سجلات حضور</p>
        @endif
    </div>
</div>

<!-- Modal للرفع الجماعي -->
<div class="modal fade" id="bulkAttendanceModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">رفع الحضور الجماعي</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('attendances.bulk') }}" method="POST" id="bulkAttendanceForm">
                    @csrf
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="bulk_university_id" class="form-label">الجامعة</label>
                            <select class="form-control" id="bulk_university_id" name="university_id" required>
                                <option value="">اختر الجامعة</option>
                                @foreach(auth()->user()->universities as $university)
                                    <option value="{{ $university->id }}">{{ $university->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="bulk_date" class="form-label">التاريخ</label>
                            <input type="date" class="form-control" id="bulk_date" name="date" value="{{ date('Y-m-d') }}" required>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label for="bulk_section_id" class="form-label">القسم</label>
                            <select class="form-control" id="bulk_section_id" name="section_id" required>
                                <option value="">اختر القسم</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label for="bulk_level_id" class="form-label">المستوى</label>
                            <select class="form-control" id="bulk_level_id" name="level_id" required>
                                <option value="">اختر المستوى</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label for="bulk_group_id" class="form-label">المجموعة</label>
                            <select class="form-control" id="bulk_group_id" name="group_id" required>
                                <option value="">اختر المجموعة</option>
                            </select>
                        </div>
                    </div>

                    <div id="studentsList" class="mb-3" style="display: none;">
                        <h6>قائمة الطلاب</h6>
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>الطالب</th>
                                        <th>الرقم الأكاديمي</th>
                                        <th>الحالة</th>
                                    </tr>
                                </thead>
                                <tbody id="studentsTableBody">
                                    <!-- سيتم ملؤها بالJavaScript -->
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                        <button type="submit" class="btn btn-primary">حفظ الحضور</button>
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

    // JavaScript للتعامل مع الـ Modal والبيانات الديناميكية
    document.addEventListener('DOMContentLoaded', function() {
        const bulkUniversitySelect = document.getElementById('bulk_university_id');
        const bulkSectionSelect = document.getElementById('bulk_section_id');
        const bulkLevelSelect = document.getElementById('bulk_level_id');
        const bulkGroupSelect = document.getElementById('bulk_group_id');
        const studentsList = document.getElementById('studentsList');
        const studentsTableBody = document.getElementById('studentsTableBody');

        // تحديث الأقسام عند تغيير الجامعة
        bulkUniversitySelect.addEventListener('change', function() {
            /* const section = bulkSectionSelect;
            const level = bulkLevelSelect;
            updateOptions(bulkSectionSelect, this, "bulk_university_id");
            updateOptions(bulkLevelSelect, bulkSectionSelect, "bulk_section_id"); */

            const universityId = this.value;
            bulkSectionSelect.innerHTML = '<option value="">اختر القسم</option>';
            bulkLevelSelect.innerHTML = '<option value="">اختر المستوى</option>';
            bulkGroupSelect.innerHTML = '<option value="">اختر المجموعة</option>';
            studentsList.style.display = 'none';

            if (universityId) {
                fetch(`/api/universities/${universityId}/sections`)
                    .then(response => response.json())
                    .then(data => {
                        data.data.forEach(section => {
                            const option = document.createElement('option');
                            option.value = section.id;
                            option.textContent = section.name;
                            bulkSectionSelect.appendChild(option);
                        });
                    });
            }
        });

        // تحديث المستويات عند تغيير القسم
        bulkSectionSelect.addEventListener('change', function() {
            const sectionId = this.value;
            bulkLevelSelect.innerHTML = '<option value="">اختر المستوى</option>';
            bulkGroupSelect.innerHTML = '<option value="">اختر المجموعة</option>';
            studentsList.style.display = 'none';

            if (sectionId) {
                fetch(`/api/sections/${sectionId}/levels`)
                    .then(response => response.json())
                    .then(data => {
                        data.data.forEach(level => {
                            const option = document.createElement('option');
                            option.value = level.id;
                            option.textContent = level.name;
                            bulkLevelSelect.appendChild(option);
                        });
                    });
            }
        });

        // تحديث المجموعات عند تغيير المستوى
        bulkLevelSelect.addEventListener('change', function() {
            const levelId = this.value;
            bulkGroupSelect.innerHTML = '<option value="">اختر المجموعة</option>';
            studentsList.style.display = 'none';

            if (levelId) {
                fetch(`/api/levels/${levelId}/groups`)
                    .then(response => response.json())
                    .then(data => {
                        data.data.forEach(group => {
                            const option = document.createElement('option');
                            option.value = group.id;
                            option.textContent = `المجموعة ${group.number}`;
                            bulkGroupSelect.appendChild(option);
                        });
                    });
            }
        });

        // تحميل الطلاب عند اختيار المجموعة
        bulkGroupSelect.addEventListener('change', function() {
            const groupId = this.value;

            if (groupId) {
                fetch(`/api/groups/${groupId}/students`)
                    .then(response => response.json())
                    .then(data => {
                        studentsTableBody.innerHTML = '';
                        data.data.forEach(student => {
                            const row = document.createElement('tr');
                            row.innerHTML = `
                                <td>${student.name}</td>
                                <td>${student.academic_number}</td>
                                <td>
                                    <select name="attendances[${student.id}][status]" class="form-select form-select-sm" required>
                                        <option value="حاضر">حاضر</option>
                                        <option value="غايب">غايب</option>
                                        <option value="متاخر">متاخر</option>
                                    </select>
                                    <input type="hidden" name="attendances[${student.id}][student_id]" value="${student.id}">
                                </td>
                            `;
                            studentsTableBody.appendChild(row);
                        });
                        studentsList.style.display = 'block';
                    });
            } else {
                studentsList.style.display = 'none';
            }
        });
    });
</script>
@endsection
