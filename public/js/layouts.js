document.addEventListener("scroll", function () {
    const menu = document.querySelector(".menu-toggle");

    // Cek apakah sudah mencapai bawah halaman
    const scrollPosition = window.innerHeight + window.scrollY;
    const pageHeight = document.body.offsetHeight;

    if (scrollPosition >= pageHeight - 10) {
        menu.style.opacity = "0";
        menu.style.pointerEvents = "none"; // agar tidak bisa diklik saat hilang
    } else {
        menu.style.opacity = "1";
        menu.style.pointerEvents = "auto";
    }
});
