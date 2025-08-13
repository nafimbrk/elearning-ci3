<div class="app-content-header"> <!--begin::Container-->
    <div class="container-fluid"> <!--begin::Row-->
        <div class="row">
            <div class="col-sm-6">
                <h3 class="mb-0">Mahasiswa</h3>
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
                        <h3 class="card-title">Daftar Mahasiswa</h3>
                        <div class="d-flex gap-2 flex-wrap align-items-center">
                            <div class="d-flex gap-2 align-items-center" style="
                                padding: 0px 10px;
                                background: whitesmoke;
                                border: 1px solid gainsboro;
                                border-radius: 10px;
                            ">
                                <i class="bi bi-building"></i>
                                <select class="form-control" id="kelas_id" style="border:none;">
                                    <option value="">Semua Kelas</option>
                                    <?php foreach($kelas_dosen as $item): ?>
                                    <option value="<?= $item['id'] ?>">Kelas <?= $item['nama_kelas'] ?></option>
                                    <?php endforeach ?>
                                </select>
                                <script type="text/javascript">
                                    document.querySelector('#kelas_id').onchange = function(){
                                        if(this.value === ''){
                                            return location.href = "<?= base_url() ?>dosen/mahasiswa";    
                                        }
                                        location.href = "<?= base_url() ?>dosen/mahasiswa?k="+this.value;
                                    }
                                    document.querySelector('#kelas_id').value = "<?= $_GET['k'] ?>"
                                </script>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <table id="myTable" class="display">
                            <thead>
                                <tr>
                                    <th style="width:100px !important;">No</th>
                                    <th>Foto</th>
                                    <th>Kelas</th>
                                    <th>Npm</th>
                                    <th>Nama</th>
                                    <th>No Hp</th>
                                    <th>Email</th>
                                    <th>Tahun Masuk</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $index = 0; ?>
                                <?php foreach($mahasiswa as $item): ?>
                                <?php $index += 1; ?>
                                <tr>
                                    <td style="width:100px !important;"><?= $index ?></td>
                                    <td><img src="<?= base_url() ?>assets/uploads/<?= $item['foto'] ?>" style="width: 128px;height: 128px;object-fit: cover;"></td>
                                    <td><?= $item['nama_kelas'] ?></td>
                                    <td><?= $item['npm'] ?></td>
                                    <td><?= $item['nama'] ?></td>
                                    <td><?= $item['no_hp'] ?></td>
                                    <td><?= $item['email'] ?></td>
                                    <td><?= $item['tahun_masuk'] ?></td>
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