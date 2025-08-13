<div class="app-content-header"> <!--begin::Container-->
    <div class="container-fluid"> <!--begin::Row-->
        <div class="row">
            <div class="col-sm-6">
                <h3 class="mb-0">Kelas</h3>
            </div>
        </div> <!--end::Row-->
    </div> <!--end::Container-->
</div> <!--end::App Content Header--> <!--begin::App Content-->
<div class="app-content"> <!--begin::Container-->
    <div class="container-fluid">
        <!--begin::Row-->
        <div class="row"> <!-- Start col -->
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
                                    <th>Dosen</th>
                                    <th>Mata Kuliah</th>
                                    <th>Semester</th>
                                    <th>Tahun Ajar</th>
                                    <th>Jumlah SKS</th>
                                    <th>Gabung Kelas</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $index = 0; ?>
                                <?php foreach($kelas as $item): ?>
                                <?php $index += 1; ?>
                                <tr>
                                    <td style="width:100px !important;"><?= $index ?></td>
                                    <td><?= $item['nama_kelas'] ?></td>
                                    <td><?= $item['dosen'] ?></td>
                                    <td><?= $item['mata_kuliah'] ?></td>
                                    <td><?= $item['semester'] ?></td>
                                    <td><?= $item['tahun_ajaran'] ?></td>
                                    <td><?= $item['jumlah_sks'] ?></td>
                                    <td>
                                        <div class="d-flex gap-2">
                                            <?php if(!isset($item['active'])): ?>
                                            <a href="<?= base_url() ?>mahasiswa/kelas?t=join&id=<?= $item['kelas_id'] ?>" style="width: 100%;">
                                                <button class="btn btn-primary" style="width: 100%;">
                                                    <i class="bi bi-person-plus"></i> Gabung
                                                </button>
                                            </a>
                                            <?php else: ?>
                                                <button class="btn btn-secondary" style="width: 100%;" disabled>
                                                    Telah Bergabung
                                                </button>
                                            <?php endif ?>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach ?>
                            </tbody>
                        </table>
                    </div>
                </div> <!-- /.card -->
            </div> <!-- /.Start col -->
        </div> <!-- /.row (main row) -->
    </div> <!--end::Container-->
</div> <!--end::App Content-->
<script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
<link rel="stylesheet" href="https://cdn.datatables.net/2.1.8/css/dataTables.dataTables.css" />
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.js"></script>
<script type="text/javascript">
    let table = new DataTable('#myTable', {
        // config options...
    });
</script>