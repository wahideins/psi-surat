document.addEventListener('DOMContentLoaded', () => {
    const dropdownToggles = document.querySelectorAll('.dropdown-toggle');

    dropdownToggles.forEach(toggle => {
        toggle.addEventListener('click', (e) => {
            e.stopPropagation(); // hindari trigger global click
            const parent = toggle.closest('.dropdown');

            // Tutup dropdown lain yang terbuka
            document.querySelectorAll('.dropdown').forEach(drop => {
                if (drop !== parent) drop.classList.remove('active');
            });

            // Toggle dropdown saat ini
            parent.classList.toggle('active');
        });
    });

    // Tutup dropdown jika klik di luar area
    document.addEventListener('click', () => {
        document.querySelectorAll('.dropdown').forEach(drop => {
            drop.classList.remove('active');
        });
    });
});

document.addEventListener("scroll", () => {
    const menu = document.querySelector(".menu-toggle");

    const scrollPosition = window.innerHeight + window.scrollY;
    const pageHeight = document.documentElement.scrollHeight;

    // Jika sudah berada sangat dekat dengan bawah halaman
    if (scrollPosition >= pageHeight - 20) {
        menu.classList.add("hide-menu");
    } else {
        menu.classList.remove("hide-menu");
    }
});
