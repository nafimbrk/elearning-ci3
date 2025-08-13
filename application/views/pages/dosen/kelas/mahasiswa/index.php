<div class="app-content-header">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h3 class="mb-0">Mahasiswa Kelas <?= isset($kelas['nama_kelas']) ? $kelas['nama_kelas'] : 'Unknown' ?></h3>
            </div>
        </div>
    </div>
</div>

<div class="app-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12 col-12 connectedSortable">
                <div class="card mb-4" style="box-shadow:none;">
                    <div class="p-3 d-flex justify-content-between align-items-center" style="border-bottom:1px solid gainsboro;">
                        <h3 class="card-title">Daftar Mahasiswa</h3>
                        <!-- Hapus tombol tambah karena ini untuk dosen, bukan admin -->
                        <a href="<?= base_url('dosen/kelas') ?>" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Kembali
                        </a>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($mahasiswa)): ?>
                        <table id="myTable" class="display">
                            <thead>
                                <tr>
                                    <th style="width:100px !important;">No</th>
                                    <th>Foto</th>
                                    <th>NIM</th>
                                    <th>Nama</th>
                                    <th>No HP</th>
                                    <th>Email</th>
                                    <th>Tahun Masuk</th>
                                    <!-- Hapus kolom Action karena dosen tidak perlu menghapus mahasiswa -->
                                </tr>
                            </thead>
                            <tbody>
                                <?php $index = 0; ?>
                                <?php foreach($mahasiswa as $item): ?>
                                <?php $index += 1; ?>
                                <tr>
                                    <td style="width:100px !important;"><?= $index ?></td>
                                    <td>
                                        <img src="<?= base_url() ?>assets/<?= (!empty($item['foto']) && $item['foto'] !== '-') ? 'uploads/'.$item['foto'] : 'img/user2-160x160.jpg' ?>" 
                                             style="width: 64px;height: 64px;object-fit: cover;border-radius: 50%;">
                                    </td>
                                    <td><?= isset($item['npm']) ? $item['npm'] : (isset($item['nim']) ? $item['nim'] : '-') ?></td>
                                    <td><?= isset($item['nama']) ? $item['nama'] : (isset($item['nama_mahasiswa']) ? $item['nama_mahasiswa'] : '-') ?></td>
                                    <td><?= isset($item['no_hp']) ? $item['no_hp'] : '-' ?></td>
                                    <td><?= isset($item['email']) ? $item['email'] : '-' ?></td>
                                    <td><?= isset($item['tahun_masuk']) ? $item['tahun_masuk'] : '-' ?></td>
                                </tr>
                                <?php endforeach ?>
                            </tbody>
                        </table>
                        <?php else: ?>
                        <div class="alert alert-info">
                            <i class="bi bi-info-circle"></i> Belum ada mahasiswa terdaftar di kelas ini.
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<link rel="stylesheet" href="https://cdn.datatables.net/2.1.8/css/dataTables.dataTables.css" />
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.js"></script>

<script type="text/javascript">
    <?php if (!empty($mahasiswa)): ?>
    let table = new DataTable('#myTable', {
        // config options...
        "pageLength": 25,
        "responsive": true
    });
    <?php endif; ?>
</script>
