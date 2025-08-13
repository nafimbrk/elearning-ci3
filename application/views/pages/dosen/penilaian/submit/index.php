<!-- App Content Header -->
<div class="app-content-header">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h3 class="mb-0">Penilaian Tugas <?= $nama_tugas ?></h3>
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
                    <div class="p-3 d-flex justify-content-between align-items-center flex-wrap gap-3" style="border-bottom:1px solid gainsboro;">
                        <h3 class="card-title">Daftar Pengumpulan Tugas</h3>
                        <button class="btn btn-success" onclick="cetakLaporanTugas()">
                            <i class="bi bi-printer"></i> Cetak Laporan
                        </button>
                    </div>
                    <div class="card-body">
                        <table id="myTable" class="display">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Pertemuan</th>
                                    <th>NPM</th>
                                    <th>Nama</th>
                                    <th>Tanggal Pengerjaan</th>
                                    <th>Deadline</th>
                                    <th>Nilai</th>
                                    <th>Grade</th> <!-- Kolom Grade -->
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $index = 0; ?>
                                <?php foreach($tugas as $item): ?>
                                <?php 
                                    $index++;
                                    $nilai = (int) ($item['nilai'] ?? 0);
                                    if ($nilai >= 81) {
                                        $grade = "A";
                                    } elseif ($nilai >= 61) {
                                        $grade = "B";
                                    } elseif ($nilai >= 41) {
                                        $grade = "C";
                                    } elseif ($nilai >= 21) {
                                        $grade = "D";
                                    } else {
                                        $grade = "E";
                                    }

                                    $gradeClass = '';
                                    switch ($grade) {
                                        case 'A': $gradeClass = 'bg-success text-white'; break; //Hijau
                                        case 'B': $gradeClass = 'bg-primary text-white'; break; //Biru
                                        case 'C': $gradeClass = 'bg-warning text-dark'; break; //Kuning
                                        case 'D': $gradeClass = 'bg-orange text-white'; break; //Oren
                                        case 'E': $gradeClass = 'bg-danger text-white'; break; //Merah
                                    }
                                ?>
                                <tr>
                                    <td><?= $index ?></td>
                                    <td>Pertemuan Ke-<?= $item['pertemuan_ke'] ?></td>
                                    <td><?= $item['npm'] ?></td>
                                    <td><?= $item['nama'] ?></td>
                                    <td><?= $item['tanggal_kumpul'] ?></td>
                                    <td><?= $item['deadline'] ?></td>
                                    <td><?= $item['nilai'] ?? 'Belum Dinilai' ?></td>
                                    <td>
                                        <?php if ($item['nilai'] !== null): ?>
                                            <span class="badge <?= $gradeClass ?>" style="padding:6px 10px;font-size:13px;"><?= $grade ?></span>
                                        <?php else: ?>
                                            -
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="d-flex gap-2">
                                            <a href="<?= base_url() ?>dosen/penilaian?t=submit-nilai&id=<?= $item['tugas_id'] ?>&id-tugas=<?= $item['tugas_mahasiswa_id'] ?>">
                                                <button class="btn btn-primary d-flex gap-2">
                                                    <i class="bi bi-eye"></i> Cek
                                                </button>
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
<script>
    new DataTable('#myTable');
</script>

<!-- CSS Tambahan untuk Warna Orange -->
<style>
.bg-orange { background-color: #ff9800 !important; }
</style>

<!-- Script Cetak -->
<script>
function cetakLaporanTugas() {
    let rows = '';
    $('#myTable tbody tr').each(function () {
        const tds = $(this).find('td');
        rows += `
            <tr>
                <td>${$(tds[0]).html()}</td>
                <td>${$(tds[1]).html()}</td>
                <td>${$(tds[2]).html()}</td>
                <td>${$(tds[3]).html()}</td>
                <td>${$(tds[4]).html()}</td>
                <td>${$(tds[5]).html()}</td>
                <td>${$(tds[6]).text()}</td>
                <td>${$(tds[7]).text()}</td>
            </tr>`;
    });

    const html = `
    <html>
    <head>
        <title>Laporan Penilaian Tugas</title>
        <style>
            body { font-family: Arial; font-size: 12pt; }
            .kop { display: flex; align-items: center; gap: 15px; margin-bottom: 10px; }
            .kop img { width: 80px; height: 80px; }
            .kop .text { flex-grow: 1; text-align: center; }
            .kop .text h4, .kop .text h5, .kop .text p { margin: 0; }
            hr { border: 1px solid black; margin: 10px 0; }
            table { width: 100%; border-collapse: collapse; margin-top: 10px; }
            th, td { border: 1px solid #000; padding: 6px; text-align: left; }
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
        <h3 style="text-align:center;">LAPORAN PENILAIAN TUGAS: <?= $nama_tugas ?><br></h3>
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Pertemuan</th>
                    <th>NPM</th>
                    <th>Nama</th>
                    <th>Tanggal</th>
                    <th>Deadline</th>
                    <th>Nilai</th>
                    <th>Grade</th>
                </tr>
            </thead>
            <tbody>${rows}</tbody>
        </table>

        <br><br>
        <div style="width: 100%; text-align: right; margin-top: 50px;">
            <p>Payakumbuh, <?= date('d-m-Y') ?></p>
            <br><br><br>
            <p style="margin-bottom:1;">Arif Budiman, S.Kom., M.Kom</p>
            <p style="margin-top:0;">Ketua Prodi Teknik Komputer</p>
        </div>
    </body>
    </html>`;

    const printWindow = window.open('', '', 'width=900,height=650');
    printWindow.document.write(html);
    printWindow.document.close();
    printWindow.focus();
    printWindow.print();
}
</script>
