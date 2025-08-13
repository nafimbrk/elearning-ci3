<div class="app-content-header"> <!--begin::Container-->
    <div class="container-fluid"> <!--begin::Row-->
        <div class="row">
            <div class="col-sm-6">
                <h3 class="mb-0">Materi</h3>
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
                    <div class="p-3 d-flex justify-content-between align-items-center flex-wrap gap-3" style="border-bottom:1px solid gainsboro;">
                        <h3 class="card-title">Daftar Materi</h3>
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
                                    <?php foreach($kelas_mahasiswa as $item): ?>
                                    <option value="<?= $item['kelas_id'] ?>">Kelas <?= $item['nama_kelas'] ?></option>
                                    <?php endforeach ?>
                                </select>
                                <script type="text/javascript">
                                    document.querySelector('#kelas_id').onchange = function(){
                                        if(this.value === ''){
                                            return location.href = "<?= base_url() ?>mahasiswa/materi";    
                                        }
                                        location.href = "<?= base_url() ?>mahasiswa/materi?k="+this.value;
                                    }
                                    document.querySelector('#kelas_id').value = "<?= $_GET['k'] ?>"
                                </script>
                            </div>
                            <?php if(isset($_GET['k'])): ?>
                            <div class="d-flex gap-2 align-items-center" style="
                                padding: 0px 10px;
                                background: whitesmoke;
                                border: 1px solid gainsboro;
                                border-radius: 10px;
                            ">
                                <i class="bi bi-clock"></i>
                                <select class="form-control" id="pertemuan_id" style="border:none;">
                                    <option value="">Semua Pertemuan</option>
                                    <?php foreach($pertemuan as $item): ?>
                                    <?php
                                        $is_active = false;
                                        foreach($materi as $jtem){
                                            if($item['id'] === $jtem['pertemuan_id']){
                                                $is_active = true;
                                            }
                                        }
                                    ?>
                                    <option <?= !$is_active ? 'disabled' : '' ?> value="<?= $item['id'] ?>">Pertemuan Ke-<?= $item['pertemuan_ke'] ?></option>
                                    <?php endforeach ?>
                                </select>
                                <script type="text/javascript">
                                    document.querySelector('#pertemuan_id').onchange = function(){
                                        if(this.value === ''){
                                            return location.href = "<?= base_url() ?>mahasiswa/materi?k=<?= $_GET['k'] ?>";    
                                        }
                                        location.href = "<?= base_url() ?>mahasiswa/materi?k=<?= $_GET['k'] ?>&p="+this.value;
                                    }
                                    document.querySelector('#pertemuan_id').value = "<?= $_GET['p'] ?>"
                                </script>
                            </div>
                            <?php endif ?>
                        </div>
                    </div>
                    <div class="card-body">
                        <table id="myTable" class="display">
                            <thead>
                                <tr>
                                    <th style="width:100px !important;">No</th>
                                    <th>Kelas</th>
                                    <th>Dosen</th>
                                    <th>Nidn</th>
                                    <th>Mata Kuliah</th>
                                    <th>Semester</th>
                                    <th>Judul</th>
                                    <th>Deskripsi</th>
                                    <th>File</th>
                                    <th>Pertemuan</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $index = 0; ?>
                                <?php foreach($materi as $item): ?>
                                <?php $index += 1; ?>
                                <tr>
                                    <td style="width:100px !important;"><?= $index ?></td>
                                    <td><?= $item['nama_kelas'] ?></td>
                                    <td><?= $item['nama_dosen'] ?></td>
                                    <td><?= $item['nidn_dosen'] ?></td>
                                    <td><?= $item['kode_matkul'] ?> | <?= $item['nama_matkul'] ?></td>
                                    <td><?= $item['semester'] ?></td>
                                    <td><?= $item['judul'] ?></td>
                                    <td><?= substr(strip_tags($item['deskripsi']),0,50) ?>...</td>
                                    <td><?= $item['file'] ? '<a href="'.base_url('assets/uploads/'.$item['file']).'">'.$item['file'].'</a>' : '-' ?></td>
                                    <td>Pertemuan Ke-<?= $item['pertemuan_ke'] ?></td>
                                    <td>
                                        <div class="d-flex gap-2">
                                            <a href="<?= base_url() ?>mahasiswa/materi?t=detail&id=<?= $item['materi_id'] ?>&k=<?= $item['kelas_id'] ?>">
                                                <button class="btn btn-primary d-flex gap-2">
                                                    <i class="bi bi-eye"></i>
                                                    Periksa
                                                </button>
                                            </a>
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