import './lib/jquery';

function Is(obj)
{
    return {
        _value: false,

        _object: {
            value: obj,
            get reset(){ this.value = undefined; return this.value; },
            valIsSame(ob){ return this.value === ob; },
            valIsNotSame(ob){ return this.value !== ob; },
            typIsSame(ob){ return typeof(this.value) === ob; },
            typIsNotSame(ob){ return typeof(this.value) !== ob; },
            issame(typ = false, _not = false){
                return typ? (_not? this.typIsNotSame : this.typIsSame) : (_not? this.valIsNotSame : this.valIsSame) ;
            }

        },

        _not: {
            value: false,
            get reset(){ this.value = this.false; return this.value; },

            set()
            {
                this.value = !this.value;
            },

            get(val){
                var ch = this.value;
                this.value = false;

                return (ch? (val? false : true) : (val? true : false));
            }
        },

        _sep: {
            value: '',
            get reset(){ this.value = ''; return this.value; },

            set(val = '')
            {
                this.value = val;
            },

            get(self, issame, obj){
                switch(this.value.toLowerCase())
                {
                    case 'and': self._value &&=  self._not.get(issame(obj)); break;
                    case 'or': self._value ||=  self._not.get(issame(obj)); break;
                    default: self._value =  self._not.get(issame(obj)); break;
                }
                this.set();
                return val? true : false;
            }
        },

        get reset(){
            this._value = false;
            this._not.reset;
            this._sep.reset;
            this._object.reset;
            delete this;
        },

        get get(){
            var ret = this._value;
            this.reset;
            return ret;
        },

        get not(){ this._not.set(); return this; },
        get and(){ this._sep.set('and'); return this; },
        get or(){ this._sep.set('or'); return this; },

        get number(){
            this._sep.get(this, this._object.issame(true), 'number');
            return this;
        },

        get null(){
            this._sep.get(this, this._object.issame(false), null);
            return this;
        },

        get undefined(){
            this._sep.get(this, this._object.issame(false), undefined);
            return this;
        },

        get string(){
            this._sep.get(this, this._object.issame(true), 'string');
            return this;
        }
    };
}

class Toolse{
    static zip(...iterabls)
    {
        function Iitems(index)
        {
            if(typeof index !== 'number') throw "";

            var check = true;
            var _items = [];
            iterabls.forEach(iter=>{

                if(iter.length == undefined) throw "";
                if(typeof iter.length !== 'number') throw "";
                var length = +iter.length;

                var newindex = index >= 0? index : index + +iter.length;
                if(newindex >= length || newindex < 0)
                {
                    _items.push(undefined);
                }
                else
                {
                    _items.push(iter[newindex]);
                    check = false;
                }
            });
            return check? undefined : _items;
        }
        var ret = [];
        var i = 0;
        while (true) {
            var items = Iitems(i++);
            if(items == undefined) return ret;
            ret.push(items)
        }
    }



    static range(r)
    {
        const isNumeric = (start, end = undefined, step = 1) => (Toolse.isNumber(start) &&
            (Toolse.isNumber(end) || Toolse.isUnd(end)) &&
            typeof(step) === 'number'
        ) ;

        function ass(start, end = undefined, step = 1){
            if( typeof(start) !== 'number' ||
                (typeof(end) !== 'number' && typeof(end) !== 'undefined') ||
                typeof(step) !== 'number'
            ) throw ""
            var _start = start? +start : 0;
            var _end = start? +start : 0;
        }
        if(typeof r === 'number')
        {

        }
        else if(r.start)
        {

        }
    }
}

function abc(ob={
    name: 'zyad',
    age: 22,
    phone: '773663853',

}){
    Object.is(1, number);
     Toolse.zip(Object.keys(ob), Object.values(ob)).forEach();
    Object.entries(ob).forEach(
        key => console.log(`${key[0]}: ${key[1]}`)
    );
}
$(document).ready(function(){
    const sideBar = $('#sideBar').toggleClass('d-none').toggleClass('d-block');
    const $htmlElement = $(document.documentElement);

    $(this).on('click', function(event) {
        if ($(this).width() < 768 && !sideBar.has(event.target) && !$('.navbar-toggler').has(event.target)) {
            sideBar.addClass('d-none').removeClass('d-block');
        }
    });

    $(window).on('resize', function(event) {
        ($(this).width() >= 768)?
            sideBar.removeClass('d-none', 'd-block') :
            sideBar.addClass('d-none');
    });

    // تحديث الأيقونة بناءً على الوضع الحالي
    updateThemeIcon(
        $htmlElement.attr('data-bs-theme',
            localStorage.getItem('theme') || 'light' // التحقق من التفضيل المحفوظ
        ).attr('data-bs-theme'),
        $('#themeSwitcher')
    ).on('click', function() { // تبديل الوضع عند النقر
        const newTheme = ($htmlElement.attr('data-bs-theme') === 'light')? 'dark' : 'light';
        // $('nav#sidebar.sidebar').removeClass('bg-light');
        $htmlElement.attr('data-bs-theme', newTheme);
        localStorage.setItem('theme', newTheme);

        updateThemeIcon(newTheme, $(this));
    });

    function updateThemeIcon(theme = 'light', themeSwitcher = null){
        return ((
            $lightIcon = $('.light-mode-icon'),
            $darkIcon = $('.dark-mode-icon'),
            $themeSwitcher = themeSwitcher || $('#themeSwitcher')
        )=>(theme === 'dark')?
            [$lightIcon.hide(), $darkIcon.show(), $themeSwitcher.attr('title', "تبديل الوضع الفاتح")].pop() :
            [$lightIcon.show(), $darkIcon.hide(), $themeSwitcher.attr('title', "تبديل الوضع الداكن")].pop()
        )() || $('#themeSwitcher');
    }

    // تهيئة الـ selects الديناميكية
    initializeDynamicSelects();
});

function attrs(self = $(window)){
    return {
        has(qualifiedName){
            return self.attr(qualifiedName)? true : false;
        },
        get(qualifiedName){
            return self.attr(qualifiedName)
        },
        set(qualifiedName, value){
            self.attr(qualifiedName, value);
            return this;
        },
        add(...attrs){
            attrs.forEach(attr => {
                for (const key in attr) {
                    if (!Object.hasOwn(attr, key)) continue;
                    const value = attr[key];
                    self.setAttribute(key, value);
                }
            });
            return this;
        },

        remove(qualifiedName){
            if(this.has(qualifiedName)) self.removeAttribute(qualifiedName);
            return this;
        },

        toggle(qualifiedName, value = ""){
            if(this.has(qualifiedName))
                return this.remove(qualifiedName);
            return this.set(qualifiedName, value);
        },
        toggleVal(qualifiedName, value, toggleValue){
            if(!this.has(qualifiedName) || this.get(qualifiedName) == toggleValue)
                return this.set(qualifiedName, value);
            return this.set(qualifiedName, value);
        },
    };
};

function classes(self = new Element()){
    return {
        has(token){
            return self.classList.contains(token)
        },
        get(index){
            return self.classList.item(index)
        },
        add(...tokens){
            self.classList.add(...tokens);
            return this;
        },
        remove(...tokens){
            tokens.forEach(cls => {
                if(self.classList.contains(cls))
                    self.classList.remove(cls);
            });
            return this;
        },

        toggle(token){
            self.classList.toggle(token);
            return this;
        },
        toggleVal(token, toggleValue){
            if(self.classList.contains(token))
            {
                self.classList.remove(token);
                self.classList.add(toggleValue);
            }

            else if(self.classList.contains(toggleValue))
            {
                self.classList.remove(toggleValue);
                self.classList.add(token);
            }
            else self.classList.add(token);
            return this;
        },
    };
};

function basecOverPro(properties = {}){
    const ret = function(proper = {
        get parent(){ return this; },
        get selector(){ return '' },
        get get(){ return document.querySelector(this.selector); },
        get attr(){ return attrs(this.get) },
        get classes(){ return classes(this.get) },
        contains: function(other){ return this.get.contains(other) },
        childe(select = ''){ return  basecOverPro({parent: this, selector: select}) }
    }){
        proper = proper || {};
        return {
            get parent(){ return proper.parent || null; },
            get selector(){ return proper.selector || '' },
            get get(){ return proper.get || document.querySelector(this.selector); },
            get attrs(){ return proper.attr || attrs(this.get) },
            get classes(){ return proper.classes || classes(this.get) },
            contains(other){ return  this.get?.contains(other) },
            childe(select){ return  (proper.childe || basecOverPro)(proper.childe? select : {parent: this, selector: select}) }
        };
    };

    return properties? ret(properties) : ret();
}

function OverProAPP(){
    return {
        ...basecOverPro({selector: "body"}),
        screen: {
            width: window.innerWidth,
            height: window.innerHeight,
            size: {
                width: window.innerWidth,
                height: window.innerHeight,
            },
        },

        main: basecOverPro({parent: this, selector: `${this.parent.selector} main#main`}),
        topBar: basecOverPro({parent: this, selector: `${this.parent.selector} header#topbar`}),
        sideBar: basecOverPro({parent: this, selector: `${this.parent.selector} nav#sidebar.sidebar`}),
    };
};


const APP = OverProAPP();

function toggleSidebar() {
    APP.sideBar.classes.toggle('d-none').toggle('d-block');
}

// إغلاق السايدبار عند النقر خارجها في الشاشات الصغيرة
document.addEventListener('click', function(event) {
    // const navbarToggler = document.querySelector('.navbar-toggler');

    if (APP.screen.width < 768) {
        if (!APP.sideBar.contains(event.target) && !APP.main.topBar.childe('.navbar-toggler').contains(event.target)) {
            APP.sideBar.classes.add('d-none').remove('d-block');
        }
    }
});

    // إعادة تعيين السايدبار عند تغيير حجم الشاشة
window.addEventListener('resize', function() {
    if (APP.screen.width >= 768) {
        APP.sideBar.classes.remove('d-none', 'd-block');
    } else {
        APP.sideBar.classes.add('d-none');
    }
});

document.addEventListener('DOMContentLoaded', function() {
    const themeSwitcher = document.getElementById('themeSwitcher');
    const htmlElement = document.documentElement;

    // التحقق من التفضيل المحفوظ
    const savedTheme = localStorage.getItem('theme') || 'light';
    htmlElement.setAttribute('data-bs-theme', savedTheme);

    // تحديث الأيقونة بناءً على الوضع الحالي
    updateThemeIcon(savedTheme, themeSwitcher);

    // تبديل الوضع عند النقر
    themeSwitcher.addEventListener('click', function() {
        const currentTheme = htmlElement.getAttribute('data-bs-theme');
        const newTheme = currentTheme === 'light' ? 'dark' : 'light';
        // APP.sideBar.classes.remove('bg-light');
        htmlElement.setAttribute('data-bs-theme', newTheme);
        localStorage.setItem('theme', newTheme);
        updateThemeIcon(newTheme, themeSwitcher);
    });

    function updateThemeIcon(theme, themeSwitcher = null) {
        const lightIcon = document.querySelector('.light-mode-icon');
        const darkIcon = document.querySelector('.dark-mode-icon');


        if (theme === 'dark') {
            lightIcon.style.display = 'none';
            darkIcon.style.display = 'inline-block';
            if(themeSwitcher) themeSwitcher.setAttribute('title', "تبديل الوضع الفاتح");
        }
        else {
            lightIcon.style.display = 'inline-block';
            darkIcon.style.display = 'none';
            if(themeSwitcher) themeSwitcher.setAttribute('title', "تبديل الوضع الداكن");
        }
    }

    // تحميل البيانات الديناميكية للـ selects
    function initializeDynamicSelects() {
        // جامعة -> أقسام
        const universitySelects = document.querySelectorAll('select[id$="university_id"]');
        universitySelects.forEach(select => {
            select.addEventListener('change', function() {
                const universityId = this.value;
                const sectionSelect = this.closest('form').querySelector('select[id$="section_id"]');
                const levelSelect = this.closest('form').querySelector('select[id$="level_id"]');
                const groupSelect = this.closest('form').querySelector('select[id$="group_id"]');

                if (sectionSelect) sectionSelect.innerHTML = '<option value="">اختر القسم</option>';
                if (levelSelect) levelSelect.innerHTML = '<option value="">اختر المستوى</option>';
                if (groupSelect) groupSelect.innerHTML = '<option value="">اختر المجموعة</option>';

                if (universityId) {
                    fetch(`/api/universities/${universityId}/sections`)
                        .then(response => response.json())
                        .then(data => {
                            if (data.success && sectionSelect) {
                                data.data.forEach(section => {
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
                const sectionId = this.value;
                const levelSelect = this.closest('form').querySelector('select[id$="level_id"]');
                const groupSelect = this.closest('form').querySelector('select[id$="group_id"]');

                if (levelSelect) levelSelect.innerHTML = '<option value="">اختر المستوى</option>';
                if (groupSelect) groupSelect.innerHTML = '<option value="">اختر المجموعة</option>';

                if (sectionId) {
                    fetch(`/api/sections/${sectionId}/levels`)
                        .then(response => response.json())
                        .then(data => {
                            if (data.success && levelSelect) {
                                data.data.forEach(level => {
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
                const levelId = this.value;
                const groupSelect = this.closest('form').querySelector('select[id$="group_id"]');

                if (groupSelect) groupSelect.innerHTML = '<option value="">اختر المجموعة</option>';

                if (levelId) {
                    fetch(`/api/levels/${levelId}/groups`)
                        .then(response => response.json())
                        .then(data => {
                            if (data.success && groupSelect) {
                                data.data.forEach(group => {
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

// document.addEventListener('DOMContentLoaded', function() {

//     const themeSwitcher = document.getElementById('themeSwitcher');
//     const htmlElement = document.documentElement;

//     // التحقق من التفضيل المحفوظ
//     const savedTheme = localStorage.getItem('theme') || 'light';
//     htmlElement.setAttribute('data-bs-theme', savedTheme);

//     // تحديث الأيقونة بناءً على الوضع الحالي
//     updateThemeIcon(savedTheme, themeSwitcher);

//     // تبديل الوضع عند النقر
//     themeSwitcher.addEventListener('click', function() {
//         const currentTheme = htmlElement.getAttribute('data-bs-theme');
//         const newTheme = currentTheme === 'light' ? 'dark' : 'light';

//         htmlElement.setAttribute('data-bs-theme', newTheme);
//         localStorage.setItem('theme', newTheme);
//         updateThemeIcon(newTheme, themeSwitcher);
//     });

//     function updateThemeIcon(theme, themeSwitcher = null) {
//         const lightIcon = document.querySelector('.light-mode-icon');
//         const darkIcon = document.querySelector('.dark-mode-icon');


//         if (theme === 'dark') {
//             lightIcon.style.display = 'none';
//             darkIcon.style.display = 'inline-block';
//             if(themeSwitcher) themeSwitcher.setAttribute('title', "تبديل الوضع الفاتح");
//         }
//         else {
//             lightIcon.style.display = 'inline-block';
//             darkIcon.style.display = 'none';
//             if(themeSwitcher) themeSwitcher.setAttribute('title', "تبديل الوضع الداكن");
//         }
//     }

//     // تحميل البيانات الديناميكية للـ selects
//     function initializeDynamicSelects() {
//         // جامعة -> أقسام
//         const universitySelects = document.querySelectorAll('select[id$="university_id"]');
//         universitySelects.forEach(select => {
//             select.addEventListener('change', function() {
//                 const universityId = this.value;
//                 const sectionSelect = this.closest('form').querySelector('select[id$="section_id"]');
//                 const levelSelect = this.closest('form').querySelector('select[id$="level_id"]');
//                 const groupSelect = this.closest('form').querySelector('select[id$="group_id"]');

//                 if (sectionSelect) sectionSelect.innerHTML = '<option value="">اختر القسم</option>';
//                 if (levelSelect) levelSelect.innerHTML = '<option value="">اختر المستوى</option>';
//                 if (groupSelect) groupSelect.innerHTML = '<option value="">اختر المجموعة</option>';

//                 if (universityId) {
//                     fetch(`/api/universities/${universityId}/sections`)
//                         .then(response => response.json())
//                         .then(data => {
//                             if (data.success && sectionSelect) {
//                                 data.data.forEach(section => {
//                                     const option = document.createElement('option');
//                                     option.value = section.id;
//                                     option.textContent = section.name;
//                                     sectionSelect.appendChild(option);
//                                 });
//                             }
//                         });
//                 }
//             });
//         });

//         // قسم -> مستويات
//         const sectionSelects = document.querySelectorAll('select[id$="section_id"]');
//         sectionSelects.forEach(select => {
//             select.addEventListener('change', function() {
//                 const sectionId = this.value;
//                 const levelSelect = this.closest('form').querySelector('select[id$="level_id"]');
//                 const groupSelect = this.closest('form').querySelector('select[id$="group_id"]');

//                 if (levelSelect) levelSelect.innerHTML = '<option value="">اختر المستوى</option>';
//                 if (groupSelect) groupSelect.innerHTML = '<option value="">اختر المجموعة</option>';

//                 if (sectionId) {
//                     fetch(`/api/sections/${sectionId}/levels`)
//                         .then(response => response.json())
//                         .then(data => {
//                             if (data.success && levelSelect) {
//                                 data.data.forEach(level => {
//                                     const option = document.createElement('option');
//                                     option.value = level.id;
//                                     option.textContent = level.name;
//                                     levelSelect.appendChild(option);
//                                 });
//                             }
//                         });
//                 }
//             });
//         });

//         // مستوى -> مجموعات
//         const levelSelects = document.querySelectorAll('select[id$="level_id"]');
//         levelSelects.forEach(select => {
//             select.addEventListener('change', function() {
//                 const levelId = this.value;
//                 const groupSelect = this.closest('form').querySelector('select[id$="group_id"]');

//                 if (groupSelect) groupSelect.innerHTML = '<option value="">اختر المجموعة</option>';

//                 if (levelId) {
//                     fetch(`/api/levels/${levelId}/groups`)
//                         .then(response => response.json())
//                         .then(data => {
//                             if (data.success && groupSelect) {
//                                 data.data.forEach(group => {
//                                     const option = document.createElement('option');
//                                     option.value = group.id;
//                                     option.textContent = `المجموعة ${group.number}`;
//                                     groupSelect.appendChild(option);
//                                 });
//                             }
//                         });
//                 }
//             });
//         });
//     }

//     // تهيئة الـ selects الديناميكية
//     initializeDynamicSelects();
// });
