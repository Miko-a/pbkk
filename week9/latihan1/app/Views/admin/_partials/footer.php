<footer class="sticky-footer bg-white">
    <div class="container my-auto">
        <div class="copyright text-center my-auto">
            <span>
                &copy; <?= date('Y') ?> <?= esc(config('Biodata')->nama) ?> &middot;
                Latihan 1 PBKK &middot; CodeIgniter <?= esc(\CodeIgniter\CodeIgniter::CI_VERSION) ?>
            </span>
        </div>
    </div>
</footer>

<!-- Tombol kembali ke atas -->
<a class="scroll-to-top rounded" href="#page-top" aria-label="Kembali ke atas">
    <i class="fas fa-angle-up"></i>
</a>

<!-- Modal konfirmasi logout -->
<div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="logoutModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="logoutModalLabel">Yakin ingin keluar?</h5>
                <button class="close" type="button" data-dismiss="modal" aria-label="Tutup">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">Pilih "Logout" untuk mengakhiri sesi ini.</div>
            <div class="modal-footer">
                <button class="btn btn-secondary" type="button" data-dismiss="modal">Batal</button>
                <a class="btn btn-primary" href="<?= site_url('logout') ?>">Logout</a>
            </div>
        </div>
    </div>
</div>
