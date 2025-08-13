<!-- Header -->
<div class="app-content-header">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h3 class="mb-0">Kelas</h3>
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
                        <h3 class="card-title">Daftar Kelas</h3>
                        <a href="<?= base_url() ?>admin/kelas?t=add">
                            <button class="btn btn-primary" style="background:#30645b;border-color:#30645b;"><i class="bi bi-plus"></i> Kelas Baru</button>
                        </a>
                    </div>
                    <div class="card-body">

                        <!-- Filter dan Tombol Cetak -->
                        <div class="d-flex gap-3 mb-3 align-items-end">
                            <div>
                                <label for="filterSemester" class="form-label">Filter Semester</label>
                                <select id="filterSemester" class="form-select" style="width:200px;">
                                    <option value="">Semua</option>
                                    <option value="ganjil">Semester Ganjil</option>
                                    <option value="genap">Semester Genap</option>
                                </select>
                            </div>
                            <div class="d-flex gap-2">
                                <button class="btn btn-success" onclick="cetakLaporanKelas()"><i class="bi bi-printer"></i> Cetak Laporan</button>
                            </div>
                        </div>

                        <!-- Table -->
                        <table id="myTable" class="display">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama</th>
                                    <th>Dosen</th>
                                    <th>Mata Kuliah</th>
                                    <th>Semester</th>
                                    <th>Tahun Ajar</th>
                                    <th>Jumlah SKS</th>
                                    <th>Mahasiswa</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $index = 0; ?>
                                <?php foreach($kelas as $item): ?>
                                    <?php $index += 1; ?>
                                    <tr>
                                        <td><?= $index ?></td>
                                        <td><?= $item['nama_kelas'] ?></td>
                                        <td><?= $item['dosen'] ?></td>
                                        <td><?= $item['mata_kuliah'] ?></td>
                                        <td><?= $item['semester'] ?></td>
                                        <td><?= $item['tahun_ajaran'] ?></td>
                                        <td><?= $item['jumlah_sks'] ?></td>
                                        <td>
                                            <a href="<?= base_url() ?>admin/kelas?t=mahasiswa&id=<?= $item['kelas_id'] ?>">
                                                <button class="btn btn-primary"><i class="bi bi-people"></i> Mahasiswa</button>
                                            </a>
                                        </td>
                                        <td>
                                            <div class="d-flex gap-2">
                                                <a href="<?= base_url() ?>admin/kelas?t=edit&id=<?= $item['kelas_id'] ?>">
                                                    <button class="btn btn-secondary"><i class="bi bi-pen"></i></button>
                                                </a>
                                                <a href="<?= base_url() ?>admin/kelas?t=delete&id=<?= $item['kelas_id'] ?>">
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

<!-- DataTables -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<link rel="stylesheet" href="https://cdn.datatables.net/2.1.8/css/dataTables.dataTables.css" />
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.js"></script>

<!-- Script Filter & Cetak -->
<script>
    let table = new DataTable('#myTable');

    document.getElementById('filterSemester').addEventListener('change', function () {
        let val = this.value;
        if (val === "ganjil") {
            table.column(4).search('^(1|3|5|7|9)$', true, false).draw();
        } else if (val === "genap") {
            table.column(4).search('^(2|4|6|8|10)$', true, false).draw();
        } else {
            table.column(4).search('').draw(); // Semua
        }
    });

    function cetakLaporanKelas() {
        let rows = '';
        $('#myTable tbody tr').each(function () {
            let cols = '';
            $(this).find('td').each(function (i) {
                // Ambil hanya kolom 0-6 (tanpa Mahasiswa dan Aksi)
                if (i < 7) {
                    cols += `<td>${$(this).html()}</td>`;
                }
            });
            rows += `<tr>${cols}</tr>`;
        });

        const html = `
            <html>
            <head>
                <title>Laporan Data Kelas</title>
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
                <h3>LAPORAN DATA KELAS</h3>
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Dosen</th>
                            <th>Mata Kuliah</th>
                            <th>Semester</th>
                            <th>Tahun Ajar</th>
                            <th>Jumlah SKS</th>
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
