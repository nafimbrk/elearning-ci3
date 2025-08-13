<!-- App Content Header -->
<div class="app-content-header">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h3 class="mb-0">Penilaian</h3>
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
                        <h3 class="card-title">Daftar Nilai</h3>
                        <div class="d-flex gap-2 flex-wrap align-items-center">
                            <!-- Filter Kelas -->
                            <div class="d-flex gap-2 align-items-center" style="padding: 0px 10px; background: whitesmoke; border: 1px solid gainsboro; border-radius: 10px;">
                                <i class="bi bi-building"></i>
                                <select class="form-control" id="kelas_id" style="border:none;">
                                    <option value="">Semua Kelas</option>
                                    <?php foreach($kelas_mahasiswa as $item): ?>
                                    <option value="<?= $item['kelas_id'] ?>">Kelas <?= $item['nama_kelas'] ?></option>
                                    <?php endforeach ?>
                                </select>
                            </div>

                            <!-- Filter Pertemuan -->
                            <?php if(isset($_GET['k'])): ?>
                            <div class="d-flex gap-2 align-items-center" style="padding: 0px 10px; background: whitesmoke; border: 1px solid gainsboro; border-radius: 10px;">
                                <i class="bi bi-clock"></i>
                                <select class="form-control" id="pertemuan_id" style="border:none;">
                                    <option value="">Semua Pertemuan</option>
                                    <?php foreach($pertemuan as $item): ?>
                                    <option value="<?= $item['id'] ?>">Pertemuan Ke-<?= $item['pertemuan_ke'] ?></option>
                                    <?php endforeach ?>
                                </select>
                            </div>
                            <?php endif ?>

                            <!-- Tombol Cetak -->
                            <button class="btn btn-success" onclick="cetakLaporanPenilaian()">
                                <i class="bi bi-printer"></i> Cetak Laporan
                            </button>
                        </div>

                        <!-- Script Filter -->
                        <script>
                            document.querySelector('#kelas_id').onchange = function(){
                                if(this.value === ''){
                                    return location.href = "<?= base_url() ?>mahasiswa/penilaian";    
                                }
                                location.href = "<?= base_url() ?>mahasiswa/penilaian?k="+this.value;
                            }
                            document.querySelector('#kelas_id').value = "<?= $_GET['k'] ?? '' ?>"

                            <?php if(isset($_GET['k'])): ?>
                            document.querySelector('#pertemuan_id').onchange = function(){
                                if(this.value === ''){
                                    return location.href = "<?= base_url() ?>mahasiswa/penilaian?k=<?= $_GET['k'] ?>";    
                                }
                                location.href = "<?= base_url() ?>mahasiswa/penilaian?k=<?= $_GET['k'] ?>&p="+this.value;
                            }
                            document.querySelector('#pertemuan_id').value = "<?= $_GET['p'] ?? '' ?>"
                            <?php endif ?>
                        </script>
                    </div>

                    <div class="card-body">
                        <?php 
                        function getGrade($nilai) {
                            if ($nilai >= 81) return 'A';
                            elseif ($nilai >= 61) return 'B';
                            elseif ($nilai >= 41) return 'C';
                            elseif ($nilai >= 21) return 'D';
                            else return 'E';
                        }
                        ?>
                        <table id="myTable" class="display">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Kelas</th>
                                    <th>Nama Dosen</th>
                                    <th>Judul/Topik</th>
                                    <th>Tanggal Pengumpulan</th>
                                    <th>Nilai</th>
                                    <th>Grade</th>
                                    <th>Pertemuan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $index = 0; ?>
                                <?php foreach($tugas as $item): ?>
                                <?php $index += 1; ?>
                                <tr>
                                    <td><?= $index ?></td>
                                    <td><?= $item['nama_kelas'] ?></td>
                                    <td><?= $item['nama_dosen'] ?></td>
                                    <td><?= $item['judul'] ?></td>
                                    <td><?= $item['tanggal_kumpul'] ?></td>
                                    <td><?= $item['nilai'] ?></td>
                                    <td><?= getGrade($item['nilai']) ?></td>
                                    <td>Pertemuan Ke-<?= $item['pertemuan_ke'] ?></td>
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

<!-- Script Cetak -->
<script>
function cetakLaporanPenilaian() {
    let rows = '';
    $('#myTable tbody tr').each(function () {
        const tds = $(this).find('td');
        rows += `
            <tr>
                <td>${$(tds[0]).html()}</td>
                <td>${$(tds[1]).html()}</td>
                <td>${$(tds[2]).html()}</td>
                <td>${$(tds[3]).html()}</td>
                <td>${$(tds[5]).html()}</td>
                <td>${$(tds[6]).html()}</td>
                <td>${$(tds[7]).html()}</td>
            </tr>`;
    });

    const html = `
    <html>
    <head>
        <title>Laporan Penilaian</title>
        <style>
            body { font-family: Arial; font-size: 12pt; }
            .kop {
                display: flex; align-items: center; gap: 15px; margin-bottom: 10px;
            }
            .kop img {
                width: 80px; height: 80px;
            }
            .kop .text {
                flex-grow: 1;
                text-align: center;
            }
            .kop .text h4, .kop .text h5, .kop .text p {
                margin: 0;
            }
            hr { border: 1px solid black; margin: 10px 0; }
            table {
                width: 100%; border-collapse: collapse; margin-top: 10px;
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
        <h3 style="text-align:center;">LAPORAN PENILAIAN MAHASISWA</h3>
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Kelas</th>
                    <th>Nama Dosen</th>
                    <th>Judul/Topik</th>
                    <th>Nilai</th>
                    <th>Grade</th>
                    <th>Pertemuan</th>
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
