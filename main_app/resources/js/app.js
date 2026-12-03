import "./bootstrap";
import.meta.glob(["../images/**"]);
import $ from "jquery";
window.jQuery = window.$ = $;
import "slick-carousel";
import ScrollReveal from "scrollreveal";
// Flowbite
import "flowbite";
import { DataTable } from "simple-datatables";

//Alert
import { cAlert, oAlert, cConfirm } from "./alert";
window.cAlert = cAlert;
window.oAlert = oAlert;
window.cConfirm = cConfirm;

//Loading
import { loading, removeLoading } from "./loading";
window.loading = loading;
window.removeLoading = removeLoading;

//modal
import { Modal } from "flowbite";
window.modal = Modal;

//Moment.js
import moment from "moment";
window.moment = moment;

//Apex Js
import ApexCharts from "apexcharts";
window.ApexCharts = ApexCharts;

// ---------- Header website publik ----------
// Header transparan di atas banner (#first-div.header-besar), putih setelah
// di-scroll atau saat mega menu terbuka. Warna diatur lewat .is-solid di CSS.
const $siteHeader = $("#site-header");
let menuCloseTimer;

function syncHeader() {
    if (!$siteHeader.length) return;
    document.documentElement.style.setProperty(
        "--header-h",
        $siteHeader.outerHeight() + "px"
    );
    const solid =
        !$("#first-div").hasClass("header-besar") ||
        $(window).scrollTop() > 50 ||
        $(".sub-menu.active").length > 0;
    $siteHeader.toggleClass("is-solid", solid);
}

function closeMenus() {
    clearTimeout(menuCloseTimer);
    $(".sub-menu").removeClass("flex active").addClass("hidden");
    $(".has-submenu").attr("aria-expanded", "false");
    syncHeader();
}

function openMenu(button) {
    clearTimeout(menuCloseTimer);
    const target = $(button).data("target");
    $(".sub-menu").not(target).removeClass("flex active").addClass("hidden");
    $(".has-submenu").not(button).attr("aria-expanded", "false");
    $(target).removeClass("hidden").addClass("flex active");
    $(button).attr("aria-expanded", "true");
    syncHeader();
}

function scheduleCloseMenus() {
    clearTimeout(menuCloseTimer);
    menuCloseTimer = setTimeout(closeMenus, 200);
}

$(".has-submenu")
    .on("mouseenter", function () {
        openMenu(this);
    })
    .on("click", function () {
        openMenu(this);
    })
    .on("mouseleave", scheduleCloseMenus);
$(".sub-menu")
    .on("mouseenter", function () {
        clearTimeout(menuCloseTimer);
    })
    .on("mouseleave", scheduleCloseMenus);
$(document).on("click", function (e) {
    if (!$(e.target).closest(".has-submenu, .sub-menu").length) closeMenus();
});
$(document).on("keydown", function (e) {
    if (e.key === "Escape") closeMenus();
});

$(".open-main-menu").on("click", function () {
    $("#mobile-menu").removeClass("hidden").addClass("flex");
    $(this).attr("aria-expanded", "true");
});
$(".tutup-menu").on("click", function () {
    $("#mobile-menu").removeClass("flex").addClass("hidden");
    $(".open-main-menu").attr("aria-expanded", "false");
});
$(".mobile-submenu").on("click", function () {
    var target = $(this).data("target");

    if ($(target).hasClass("active")) {
        $(target)
            .removeClass("mt-2 visible max-h-200 opacity-100 active ease-out")
            .addClass("invisible max-h-0 opacity-0 ease-in");
        $(this).find("svg").removeClass("rotate-180");
        $(this).attr("aria-expanded", "false");
    } else {
        $(target)
            .addClass("mt-2 visible max-h-200 opacity-100 active ease-out")
            .removeClass("invisible max-h-0 opacity-0 ease-in");
        $(this).find("svg").addClass("rotate-180");
        $(this).attr("aria-expanded", "true");
    }
});
syncHeader();
$(window).on("load scroll", syncHeader);

// ---------- Karosel (website publik) ----------
const carouselArrow = (d, label, cls) =>
    `<button type="button" class="${cls}" aria-label="${label}"><svg class="size-5" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="${d}"/></svg></button>`;
window.carouselArrows = (cls, prevLabel, nextLabel) => ({
    prevArrow: carouselArrow("M12.5 15L7.5 10l5-5", prevLabel, cls),
    nextArrow: carouselArrow("M7.5 15l5-5-5-5", nextLabel, cls),
});

// Karosel kartu berita: 3 kartu (desktop), 2 (tablet), 1 + titik (ponsel)
window.initNewsCarousel = function (selector, arrowsSelector) {
    $(selector).slick({
        infinite: true,
        speed: 500,
        slidesToShow: 3,
        slidesToScroll: 1,
        arrows: true,
        appendArrows: $(arrowsSelector),
        ...window.carouselArrows(
            "news-arrow",
            "Berita sebelumnya",
            "Berita berikutnya"
        ),
        responsive: [
            {
                breakpoint: 1024,
                settings: { slidesToShow: 2, slidesToScroll: 1 },
            },
            {
                breakpoint: 640,
                settings: { slidesToShow: 1, slidesToScroll: 1, dots: true },
            },
        ],
    });
};

ScrollReveal().reveal(".reveal", {
    distance: "20px",
    easing: "ease-in-out",
});
ScrollReveal().reveal(".reveal-250", {
    distance: "20px",
    easing: "ease-in-out",
    delay: 250,
});
ScrollReveal().reveal(".reveal-500", {
    distance: "20px",
    easing: "ease-in-out",
    delay: 500,
});
ScrollReveal().reveal(".reveal-750", {
    distance: "20px",
    easing: "ease-in-out",
    delay: 750,
});
ScrollReveal().reveal(".reveal-1000", {
    distance: "20px",
    easing: "ease-in-out",
    delay: 1000,
});

if (document.getElementById("table-sekolah")) {
    const dataTable = new DataTable("#table-sekolah", {
        searchable: true,
        sortable: true,
        pagination: true,
        perPage: 10,
        perPageSelect: [10, 25, 50, 100],
        labels: {
            placeholder: "Cari...",
            perPage: "baris per halaman",
            noRows: "Tidak ada data yang ditemukan",
            info: "Menampilkan {start}–{end} dari {rows} data",
            noResults: "Tidak ada data yang cocok dengan pencarian",
        },
    });
}
import Mask from "jquery-mask-plugin";
window.mask = Mask;