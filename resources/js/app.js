import Alpine from 'alpinejs';
import servicePicker from './service-picker';

window.Alpine = Alpine;

Alpine.data('servicePicker', servicePicker);
Alpine.start();
