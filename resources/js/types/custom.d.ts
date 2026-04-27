// تصريح للوحدات
declare module '*.vue' {
    import Vue from 'vue';
    export default Vue;
}

// تعريف أنواع لبيئة Laravel
interface Window {
    Laravel: {
        csrfToken: string;
        // ------------- new
        user?: {
            id: number;
            name: string;
        };
        // ------------- end new
    };
}
