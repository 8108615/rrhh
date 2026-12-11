import Alpine from 'alpinejs';
import Swal from 'sweetalert2';

window.Alpine = Alpine;
window.Swal = Swal.mixin({
    background: '#1f2937', // gray-800 dark mode
    color: '#f3f4f6', // gray-100
    confirmButtonColor: '#2563eb',
    cancelButtonColor: '#dc2626',
});

Alpine.start();