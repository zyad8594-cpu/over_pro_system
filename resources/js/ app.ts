import './bootstrap';

import { OverProAPP, App, Basecs } from './utils/helpers';
const APP = OverProAPP();

APP.doc().addEventListener('DOMContentLoaded', () => {

});

// إغلاق السايدبار عند النقر خارجها في الشاشات الصغيرة
APP.doc().addEventListener('click', function(event) {

    if (APP.width < 768) {
        if (APP.doc().html().body().sideBar().contains(event.target) && !APP.doc().html().body().header().childe('.navbar-toggler').contains(event.target)) {
            APP.doc().html().body().sideBar().classes.add('d-none').remove('d-block');
        }
    }
});

    // إعادة تعيين السايدبار عند تغيير حجم الشاشة
window.addEventListener('resize', function() {
    if (APP.width >= 768) {
        APP.doc().html().body().sideBar().classes.remove('d-none', 'd-block');
    } else {
        APP.doc().html().body().sideBar().classes.add('d-none');
    }
});

APP.doc().addEventListener('DOMContentLoaded', function() {
    // التحقق من التفضيل المحفوظ
    const savedTheme = localStorage.getItem('theme') || 'light';
    APP.attr.set('data-bs-theme', savedTheme);

    // تحديث الأيقونة بناءً على الوضع الحالي
    updateThemeIcon(savedTheme, APP.doc().html().body().header().themeSwitcher());

    // تبديل الوضع عند النقر
    APP.doc().html().body().header().themeSwitcher().get?.addEventListener('click', function() {
        const newTheme =  APP.doc().html().attr.get('data-bs-theme') === 'light' ? 'dark' : 'light';
        localStorage.setItem('theme', APP.doc().html().attr.set('data-bs-theme', newTheme).get('data-bs-theme')!);
        updateThemeIcon(newTheme, APP.doc().html().body().header().themeSwitcher());
    });

    function updateThemeIcon(theme: string, themeSwitcher: Basecs) {
        const lightIcon = document.querySelector('.light-mode-icon') as HTMLElement;
        const darkIcon = document.querySelector('.dark-mode-icon') as HTMLElement;


        if (theme === 'dark') {
            lightIcon.style.display = 'none';
            darkIcon.style.display = 'inline-block';
            if(themeSwitcher) themeSwitcher.attr.set('title', "تبديل الوضع الفاتح");
        }
        else {
            lightIcon.style.display = 'inline-block';
            darkIcon.style.display = 'none';
            if(themeSwitcher) themeSwitcher.attr.set('title', "تبديل الوضع الداكن");
        }
    }

    // تحميل البيانات الديناميكية للـ selects
    function initializeDynamicSelects() {
        // جامعة -> أقسام
        const universitySelects = document.querySelectorAll('select[id$="university_id"]');
        universitySelects.forEach(select => {
            select.addEventListener('change', function() {
                const universityId = select.getAttribute('value');
                const sectionSelect = select.closest('form')?.querySelector('select[id$="section_id"]');
                const levelSelect = select.closest('form')?.querySelector('select[id$="level_id"]');
                const groupSelect = select.closest('form')?.querySelector('select[id$="group_id"]');

                if (sectionSelect) sectionSelect.innerHTML = '<option value="">اختر القسم</option>';
                if (levelSelect) levelSelect.innerHTML = '<option value="">اختر المستوى</option>';
                if (groupSelect) groupSelect.innerHTML = '<option value="">اختر المجموعة</option>';

                if (universityId) {
                    fetch(`/api/universities/${universityId}/sections`)
                        .then(response => response.json())
                        .then(data => {
                            if (data.success && sectionSelect) {
                                (data.data as any[]).forEach(section => {
                                    const option = document.createElement('option');
                                    option.value = section.id;
                                    option.textContent = section.name;
                                    sectionSelect.appendChild(option);
                                });
                            }
                        });
                }
            });
        });

        // قسم -> مستويات
        const sectionSelects = document.querySelectorAll('select[id$="section_id"]');
        sectionSelects.forEach(select => {
            select.addEventListener('change', function() {
                const sectionId = select.getAttribute('value');
                const levelSelect = select.closest('form')?.querySelector('select[id$="level_id"]');
                const groupSelect = select.closest('form')?.querySelector('select[id$="group_id"]');

                if (levelSelect) levelSelect.innerHTML = '<option value="">اختر المستوى</option>';
                if (groupSelect) groupSelect.innerHTML = '<option value="">اختر المجموعة</option>';

                if (sectionId) {
                    fetch(`/api/sections/${sectionId}/levels`)
                        .then(response => response.json())
                        .then(data => {
                            if (data.success && levelSelect) {
                                (data.data as any[]).forEach((level) => {
                                    const option = document.createElement('option');
                                    option.value = level.id;
                                    option.textContent = level.name;
                                    levelSelect.appendChild(option);
                                });
                            }
                        });
                }
            });
        });

        // مستوى -> مجموعات
        const levelSelects = document.querySelectorAll('select[id$="level_id"]');
        levelSelects.forEach(select => {
            select.addEventListener('change', function() {
                const levelId = select.getAttribute('value');
                const groupSelect = select.closest('form')?.querySelector('select[id$="group_id"]');

                if (groupSelect) groupSelect.innerHTML = '<option value="">اختر المجموعة</option>';

                if (levelId) {
                    fetch(`/api/levels/${levelId}/groups`)
                        .then(response => response.json())
                        .then(data => {
                            if (data.success && groupSelect) {
                                (data.data as any[]).forEach(group => {
                                    const option = document.createElement('option');
                                    option.value = group.id;
                                    option.textContent = `المجموعة ${group.number}`;
                                    groupSelect.appendChild(option);
                                });
                            }
                        });
                }
            });
        });
    }

    // تهيئة الـ selects الديناميكية
    initializeDynamicSelects();
});
