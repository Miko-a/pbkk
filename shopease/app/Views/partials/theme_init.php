<?php /** Pasang tema sebelum halaman digambar supaya tidak berkedip. Pilihan pengguna diutamakan, lalu setelan sistem. */ ?>
<script>
    (function () {
        var theme = null;
        try { theme = localStorage.getItem('shopease-theme'); } catch (e) {}
        if (theme !== 'dark' && theme !== 'light') {
            theme = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
        }
        document.documentElement.setAttribute('data-bs-theme', theme);
    })();
</script>
