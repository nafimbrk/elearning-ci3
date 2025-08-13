<!-- App Content Header -->
<div class="app-content-header">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h3 class="mb-0">Mahasiswa</h3>
            </div>
        </div>
    </div>
</div>

<!-- App Content -->
<div class="app-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12 col-12 connectedSortable">
                <div class="card mb-4" style="box-shadow:none;">
                    <div class="p-3 d-flex justify-content-between align-items-center" style="border-bottom:1px solid gainsboro;">
                        <h3 class="card-title">Daftar Mahasiswa</h3>
                        <a href="<?= base_url() ?>admin/mahasiswa?t=add">
                            <button class="btn btn-primary" style="background:#30645b;border-color:#30645b;">
                                <i class="bi bi-plus"></i> Mahasiswa Baru
                            </button>
                        </a>
                    </div>
                    <div class="card-body">

                        <!-- Tombol Cetak -->
                        <div class="mb-3">
                            <button class="btn btn-success" onclick="cetakLaporanMahasiswa()"><i class="bi bi-printer"></i> Cetak Laporan</button>
                        </div>

                        <table id="myTable" class="display nowrap" style="width:100%">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Foto</th>
                                    <th>NPM</th>
                                    <th>Nama</th>
                                    <th>No HP</th>
                                    <th>Email</th>
                                    <th>Tahun Masuk</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $index = 0; ?>
                                <?php foreach($mahasiswa as $item): ?>
                                    <?php $index += 1; ?>
                                    <tr>
                                        <td><?= $index ?></td>
                                        <td>
                                            <img src="<?= base_url() ?>assets/<?= $item['foto'] !== '-' ? 'uploads/'.$item['foto'] : 'img/user2-160x160.jpg' ?>"
                                                 style="width: 64px; height: 64px; object-fit: cover; border-radius: 50%;">
                                        </td>
                                        <td><?= $item['npm'] ?></td>
                                        <td><?= $item['nama'] ?></td>
                                        <td><?= $item['no_hp'] ?></td>
                                        <td><?= $item['email'] ?></td>
                                        <td><?= $item['tahun_masuk'] ?></td>
                                        <td>
                                            <div class="d-flex gap-2">
                                                <a href="<?= base_url() ?>admin/mahasiswa?t=edit&id=<?= $item['user_id'] ?>">
                                                    <button class="btn btn-secondary"><i class="bi bi-pen"></i></button>
                                                </a>
                                                <a href="<?= base_url() ?>admin/mahasiswa?t=delete&id=<?= $item['user_id'] ?>" onclick="return confirm('Yakin hapus data ini?')">
                                                    <button class="btn btn-danger"><i class="bi bi-trash"></i></button>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Script & DataTables -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<link rel="stylesheet" href="https://cdn.datatables.net/2.1.8/css/dataTables.dataTables.css" />
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.js"></script>

<script>
    let table = new DataTable('#myTable');

    function cetakLaporanMahasiswa() {
        let rows = '';
        $('#myTable tbody tr').each(function () {
            let tds = $(this).find('td');
            let cols = `
                <td>${$(tds[0]).html()}</td>
                <td>${$(tds[2]).html()}</td>
                <td>${$(tds[3]).html()}</td>
                <td>${$(tds[4]).html()}</td>
                <td>${$(tds[5]).html()}</td>
                <td>${$(tds[6]).html()}</td>
            `;
            rows += `<tr>${cols}</tr>`;
        });

        const html = `
            <html>
            <head>
                <title>Laporan Data Mahasiswa</title>
                <style>
                    body { font-family: Arial, sans-serif; font-size: 12pt; }
                    .kop {
                        display: flex;
                        align-items: center;
                        gap: 15px;
                        margin-bottom: 10px;
                    }
                    .kop img {
                        width: 80px;
                        height: 80px;
                    }
                    .kop .text {
                        flex-grow: 1;
                        text-align: center;
                    }
                    .kop .text h4, .kop .text h5, .kop .text p {
                        margin: 0;
                        padding: 0;
                    }
                    hr {
                        border: 1px solid black;
                        margin: 10px 0;
                    }
                    h3 {
                        text-align: center;
                        margin: 20px 0;
                    }
                    table {
                        width: 100%;
                        border-collapse: collapse;
                        margin-top: 10px;
                    }
                    th, td {
                        border: 1px solid #000;
                        padding: 6px;
                        text-align: left;
                    }
                </style>
            </head>
            <body>
                <div class="kop">
                    <div><img src="<?= base_url('assets/img/logo-STTP.png') ?>" alt="Logo"></div>
                    <div class="text">
                        <h4>Program Studi D3-Teknik Komputer</h4>
                        <h5>SEKOLAH TINGGI TEKNOLOGI PAYAKUMBUH</h5>
                        <p>Jln.Khatib Sulaiman Sawah Padang, Telp. 0752-796063</p>
                    </div>
                </div>
                <hr>
                <h3>LAPORAN DATA MAHASISWA</h3>
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>NPM</th>
                            <th>Nama</th>
                            <th>No HP</th>
                            <th>Email</th>
                            <th>Tahun Masuk</th>
                        </tr>
                    </thead>
                    <tbody>
                        ${rows}
                    </tbody>
                </table>

                <br><br>
                <div style="width: 100%; text-align: right; margin-top: 50px;">
                    <p>Payakumbuh, <?= date('d-m-Y') ?></p>
                    <br><br><br>
                    <p style="margin-bottom:1;">Arif Budiman, S.Kom., M.Kom</p>
                    <p style="margin-top:0;">Ketua Prodi Teknik Komputer</p>
                </div>
            </body>
            </html>
        `;

        const printWindow = window.open('', '', 'width=900,height=650');
        printWindow.document.write(html);
        printWindow.document.close();
        printWindow.focus();
        printWindow.print();
    }
</script>
