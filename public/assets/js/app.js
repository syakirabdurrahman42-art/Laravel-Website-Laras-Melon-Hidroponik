// Tampilkan / sembunyikan kata sandi
document.querySelectorAll('[data-toggle-password]').forEach(function (tombol) {
    tombol.addEventListener('click', function () {
        var input = document.getElementById(tombol.dataset.togglePassword);
        if (!input) return;

        var tampil = input.type === 'password';
        input.type = tampil ? 'text' : 'password';
        tombol.setAttribute('aria-label', tampil ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
        tombol.querySelector('.ikon-tampil').hidden = tampil;
        tombol.querySelector('.ikon-sembunyi').hidden = !tampil;
    });
});

// Tutup menu avatar saat klik di luar
document.addEventListener('click', function (e) {
    document.querySelectorAll('.menu-avatar[open]').forEach(function (menu) {
        if (!menu.contains(e.target)) menu.removeAttribute('open');
    });
});

// Konfirmasi sebelum menghapus: <form data-konfirmasi="Hapus data ini?">
document.querySelectorAll('form[data-konfirmasi]').forEach(function (form) {
    form.addEventListener('submit', function (e) {
        if (!window.confirm(form.dataset.konfirmasi)) e.preventDefault();
    });
});

// Pratinjau gambar sebelum diunggah: <input type="file" data-preview="id-img">
document.querySelectorAll('input[type="file"][data-preview]').forEach(function (input) {
    input.addEventListener('change', function () {
        var img = document.getElementById(input.dataset.preview);
        var file = input.files && input.files[0];
        if (!img || !file) return;
        img.src = URL.createObjectURL(file);
        img.hidden = false;
        var kosong = document.getElementById(input.dataset.preview + '-kosong');
        if (kosong) kosong.hidden = true;
    });
});
