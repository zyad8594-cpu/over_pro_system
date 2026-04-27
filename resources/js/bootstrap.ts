// resources/js/bootstrap.ts
import axios from 'axios';

// إعداد axios globally
window.axios = axios;
window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

// إعدادات TypeScript
declare global {
    interface Window {
        axios: any;
    }
}
