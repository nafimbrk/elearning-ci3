<div class="app-content-header">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h3 class="mb-0">Kelas yang Diampu</h3>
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
                        <h3 class="card-title">Daftar Kelas</h3>
                    </div>
                    <div class="card-body">
                        <table id="myTable" class="display">
                            <thead>
                                <tr>
                                    <th style="width:100px !important;">No</th>
                                    <th>Nama</th>
                                    <th>Mata Kuliah</th>
                                    <th>Semester</th>
                                    <th>Tahun Ajar</th>
                                    <th>Jumlah SKS</th>
									<th>Mahasiswa</th>
                                    <!-- Tidak ada tombol gabung untuk dosen -->
                                </tr>
                            </thead>
                            <tbody>
                                <?php $index = 0; ?>
                                <?php foreach($kelas as $item): ?>
                                <?php $index++; ?>
                                <tr>
                                    <td style="width:100px !important;"><?= $index ?></td>
                                    <td><?= $item['nama_kelas'] ?></td>
                                    <td><?= $item['nama_matkul'] ?></td>
                                    <td><?= $item['semester'] ?></td>
                                    <td><?= $item['tahun_ajaran'] ?></td>
                                    <td><?= $item['sks'] ?></td>
									<td>
  <a class="btn btn-primary" href="<?= base_url('dosen/mhs/'.$item['kelas_id']) ?>">
    <i class="bi bi-people"></i> Mahasiswa
  </a>
</td>

                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div> 
            </div> 
        </div> 
    </div> 
</div>

<!-- DataTables JS -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<link rel="stylesheet" href="https://cdn.datatables.net/2.1.8/css/dataTables.dataTables.css" />
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.js"></script>

<script type="text/javascript">
    let table = new DataTable('#myTable', {
        // config options...
    });
</script>
