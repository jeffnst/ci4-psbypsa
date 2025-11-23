// frontend/js/app.js
import $ from 'jquery';
//  Jadikan jQuery tersedia secara global
window.jQuery = $;
window.$ = $;
// Import CSS global
import 'bootstrap/dist/css/bootstrap.min.css';


// Import JS global
import 'bootstrap'; // Ini akan mengimpor bootstrap.bundle.min.js
import '@fortawesome/fontawesome-free/js/all.min.js';
import '@popperjs/core';


//import '../../public/assets/css/app.min.css'; // Contoh file CSS custom Anda
import Swal from 'sweetalert2';
import '../js/appDashboard.js';

console.log('Global app.js loaded!');