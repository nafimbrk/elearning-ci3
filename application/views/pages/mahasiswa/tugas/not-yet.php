<div class="container mt-4">
    <div class="alert alert-danger d-flex fade show flex-column" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2" style="font-size:32px;"></i>
        <h3>Tugas baru bisa dikerjakan pada tanggal <?= $minimal_pengerjaan ?>!</h3>
        <div>Segera hubungi dosen / administrator</div>
    </div>
    <div>
        <a href="<?= base_url() ?>mahasiswa/tugas?t=detail&id=<?= $_GET['id'] ?>">
            <button class="btn btn-secondary">Kembali</button>
        </a>
    </div>
</div>