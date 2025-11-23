/**
 * appDashboard.js
 * Versi modern yang sudah diubah untuk Vite.
 */
const { BASE_URL, SITE_URL, CSRF_KEY, CSRF_TOKEN } = window.App || {};

// Import CSS global
import 'bootstrap/dist/css/bootstrap.min.css';
import '../css/app.css';


// 1. Impor semua dependensi yang dibutuhkan di paling atas
import $ from 'jquery';
//  Jadikan jQuery tersedia secara global
window.jQuery = $;
window.$ = $;

import moment from 'moment';
window.moment = moment;
//import 'bootstrap/dist/js/bootstrap.bundle.min.js';
import './common/bootstrap-hub.js';
import Waves from 'node-waves';
import Swal from 'sweetalert2';
import 'node-waves/dist/waves.min.js';
import 'metismenu';
import '../../public/assets/js/simplebar/simplebar.min.js';
import { initUiButtons } from './components/uiButtons';
import { setupGlobalAjaxCsrf, setupAjaxCsrfErrorRetryOnce } from './common/csrf.js';
initUiButtons();
// Inisialisasi CSRF hooks global
setupGlobalAjaxCsrf();
setupAjaxCsrfErrorRetryOnce();

// --- Mulai Logika Aplikasi ---
window.addEventListener('resize', initMenuOnResize);



function initMetisMenu() {
    //metis menu
    $("#side-menu").metisMenu();
}

function initMenuOnResize() {
    const windowWidth = $(window).width();
    $('.vertical-menu').removeClass('d-none');
    $('body').addClass('sidebar-enable');
    if (windowWidth < 992 && windowWidth > 768) {
        //$('body').toggleClass('vertical-collpsed');
        $('body').addClass('vertical-collpsed');
        //$('body').removeClass('sidebar-enable');
    } else if (windowWidth < 768) {
        //$('body').addClass('sidebar-enable');
        // $('body').removeClass('vertical-collpsed');
        $('.vertical-menu').addClass('d-none');
    } else {

    }
}

function initLeftMenuCollapse() {
    //$('.vertical-menu').removeClass('d-none');

    $('#vertical-menu-btn').on('click', function (event) {
        event.preventDefault();
        const windowWidth = $(window).width();
        $('body').toggleClass('sidebar-enable');

        /*  if ($(window).width() >= 992) {
             $('body').toggleClass('vertical-collpsed');
         } else {
             $('body').removeClass('vertical-collpsed');
         } */
        if (windowWidth > 992) {
            $('body').toggleClass('vertical-collpsed');
        }
        else if (windowWidth < 992 ) {
            //$('body').toggleClass('vertical-collpsed');
            console.log('windowWidth < 992 && windowWidth > 768');
            $('body').addClass('vertical-collpsed');
            $('.vertical-menu').toggleClass('d-none');
            $('body').toggleClass('sidebar-enable');
        } else {

        }

        // $('body').toggleClass('vertical-collpsed');

    });



}

function initActiveMenu() {
    // === following js will activate the menu in left side bar based on url ====
    $("#sidebar-menu a").each(function () {
        var pageUrl = window.location.href.split(/[?#]/)[0];
        if (this.href == pageUrl) {
            $(this).addClass("active");
            $(this).parent().addClass("mm-active"); // add active to li of the current link
            $(this).parent().parent().addClass("mm-show");
            $(this).parent().parent().prev().addClass("mm-active"); // add active class to an anchor
            $(this).parent().parent().parent().addClass("mm-active");
            $(this).parent().parent().parent().parent().addClass("mm-show"); // add active to li of the current link
            $(this).parent().parent().parent().parent().parent().addClass("mm-active");
        }
    });
}

function initMenuItemScroll() {
    // focus active menu in left sidebar
    $(function () {
        if ($("#sidebar-menu").length > 0 && $("#sidebar-menu .mm-active .active").length > 0) {
            var activeMenu = $("#sidebar-menu .mm-active .active").offset().top;
            if (activeMenu > 300) {
                activeMenu = activeMenu - 300;
                $(".vertical-menu .simplebar-content-wrapper").animate({ scrollTop: activeMenu }, "slow");
            }
        }
    });
}

function initHoriMenuActive() {
    $(".navbar-nav a").each(function () {
        var pageUrl = window.location.href.split(/[?#]/)[0];
        if (this.href == pageUrl) {
            $(this).addClass("active");
            $(this).parent().addClass("active");
            $(this).parent().parent().addClass("active");
            $(this).parent().parent().parent().addClass("active");
            $(this).parent().parent().parent().parent().addClass("active");
            $(this).parent().parent().parent().parent().parent().addClass("active");
            $(this).parent().parent().parent().parent().parent().parent().addClass("active");
        }
    });
}

function initFullScreen() {
    $('[data-bs-toggle="fullscreen"]').on("click", function (e) {
        e.preventDefault();
        $('body').toggleClass('fullscreen-enable');
        if (!document.fullscreenElement && /* alternative standard method */ !document.mozFullScreenElement && !document.webkitFullscreenElement) {  // current working methods
            if (document.documentElement.requestFullscreen) {
                document.documentElement.requestFullscreen();
            } else if (document.documentElement.mozRequestFullScreen) {
                document.documentElement.mozRequestFullScreen();
            } else if (document.documentElement.webkitRequestFullscreen) {
                document.documentElement.webkitRequestFullscreen(Element.ALLOW_KEYBOARD_INPUT);
            }
        } else {
            if (document.cancelFullScreen) {
                document.cancelFullScreen();
            } else if (document.mozCancelFullScreen) {
                document.mozCancelFullScreen();
            } else if (document.webkitCancelFullScreen) {
                document.webkitCancelFullScreen();
            }
        }
    });
    document.addEventListener('fullscreenchange', exitHandler);
    document.addEventListener("webkitfullscreenchange", exitHandler);
    document.addEventListener("mozfullscreenchange", exitHandler);
    function exitHandler() {
        if (!document.webkitIsFullScreen && !document.mozFullScreen && !document.msFullscreenElement) {
            console.log('pressed');
            $('body').removeClass('fullscreen-enable');
        }
    }
}

function initRightSidebar() {
    // right side-bar toggle
    $('.right-bar-toggle').on('click', function (e) {
        $('body').toggleClass('right-bar-enabled');
    });

    $(document).on('click', 'body', function (e) {
        if ($(e.target).closest('.right-bar-toggle, .right-bar').length > 0) {
            return;
        }

        $('body').removeClass('right-bar-enabled');
        return;
    });
}

function initDropdownMenu() {
    if (document.getElementById("topnav-menu-content")) {
        var elements = document.getElementById("topnav-menu-content").getElementsByTagName("a");
        for (var i = 0, len = elements.length; i < len; i++) {
            elements[i].onclick = function (elem) {
                if (elem.target.getAttribute("href") === "#") {
                    elem.target.parentElement.classList.toggle("active");
                    elem.target.nextElementSibling.classList.toggle("show");
                }
            }
        }
        window.addEventListener("resize", updateMenu);
    }
}

function updateMenu() {
    var elements = document.getElementById("topnav-menu-content").getElementsByTagName("a");
    for (var i = 0, len = elements.length; i < len; i++) {
        if (elements[i].parentElement.getAttribute("class") === "nav-item dropdown active") {
            elements[i].parentElement.classList.remove("active");
            if (elements[i].nextElementSibling !== null) {
                elements[i].nextElementSibling.classList.remove("show");
            }
        }
    }

}

function initComponents() {
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl)
    });

    var popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'))
    var popoverList = popoverTriggerList.map(function (popoverTriggerEl) {
        return new bootstrap.Popover(popoverTriggerEl)
    });

    var offcanvasElementList = [].slice.call(document.querySelectorAll('.offcanvas'))
    var offcanvasList = offcanvasElementList.map(function (offcanvasEl) {
        return new bootstrap.Offcanvas(offcanvasEl)
    })
}

function initPreloader() {
    $(window).on('load', function () {
        $('#status').fadeOut();
        $('#preloader').delay(350).fadeOut('slow');
    });
}

function initSettings() {
    if (window.sessionStorage) {
        var alreadyVisited = sessionStorage.getItem("is_visited");
        if (!alreadyVisited) {
            sessionStorage.setItem("is_visited", "light-mode-switch");
        } else {
            $(".right-bar input:checkbox").prop('checked', false);
            $("#" + alreadyVisited).prop('checked', true);

        }
    }
    $("#light-mode-switch, #dark-mode-switch, #rtl-mode-switch, #dark-rtl-mode-switch").on("change", function (e) {

    });

    // show password input value
    $("#password-addon").on('click', function () {
        if ($(this).siblings('input').length > 0) {
            $(this).siblings('input').attr('type') == "password" ? $(this).siblings('input').attr('type', 'input') : $(this).siblings('input').attr('type', 'password');
        }
    })
}



function initCheckAll() {
    $('#checkAll').on('change', function () {
        $('.table-check .form-check-input').prop('checked', $(this).prop("checked"));
    });
    $('.table-check .form-check-input').change(function () {
        if ($('.table-check .form-check-input:checked').length == $('.table-check .form-check-input').length) {
            $('#checkAll').prop('checked', true);
        } else {
            $('#checkAll').prop('checked', false);
        }
    });
}

function init() {
    initMetisMenu();
    initLeftMenuCollapse();
    initActiveMenu();
    initMenuItemScroll();
    initHoriMenuActive();
    initFullScreen();
    initRightSidebar();
    initDropdownMenu();
    initComponents();
    initSettings();
    initPreloader();
    Waves.init();
    initCheckAll();
    initMenuOnResize()
}

init();

