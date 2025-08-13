<div class="app-content-header"> <!--begin::Container-->
    <div class="container-fluid"> <!--begin::Row-->
        <div class="row">
            <div class="col-sm-6">
                <h3 class="mb-0">Edit Materi</h3>
            </div>
        </div> <!--end::Row-->
    </div> <!--end::Container-->
</div> <!--end::App Content Header--> <!--begin::App Content-->
<div class="app-content"> <!--begin::Container-->
    <div class="container-fluid">
        <!--begin::Row-->
        <div class="row"> <!-- Start col -->
            <div class="col-lg-12 col-12 connectedSortable">
                <div class="card card-primary card-outline mb-4" style="box-shadow:none;border-top: 3px solid #30645b;">
                    <!--begin::Header-->
                    <div class="card-header">
                        <div class="card-title">Isi Detail Materi</div>
                    </div>
                    <!--end::Header-->

                    <!--begin::Form-->
                    <form method="post" enctype="multipart/form-data">
                        <!--begin::Body-->
                        <div class="card-body">
                            
                            <div class="mb-3">
                                <label for="judul" class="form-label">Judul</label>
                                <input type="text" class="form-control" id="judul" name="judul" required value="<?= $materi['judul'] ?>">
                            </div>

                            <div class="mb-3">
                                <label for="deskripsi" class="form-label">Deskripsi</label>
                                <textarea class="form-control" id="deskripsi" name="deskripsi" required><?= $materi['deskripsi'] ?></textarea>
                            </div>
                            <script type="text/javascript">
                                new FroalaEditor("#deskripsi");
                            </script>

                            <div class="mb-3">
                                <label for="pertemuan_ke" class="form-label">Pertemuan Ke</label>
                                <select class="form-control" id="pertemuan_ke" name="pertemuan_id" required>
                                    <option value="">Pilih Pertemuan</option>
                                    <?php foreach($pertemuan as $item): ?>
                                    <option value="<?= $item['id'] ?>">Pertemuan Ke <?= $item['pertemuan_ke'] ?></option>
                                    <?php endforeach ?>
                                </select>
                                <script type="text/javascript">
                                    document.querySelector('#pertemuan_ke').value = '<?= $materi['pertemuan_id'] ?>'
                                </script>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">File</label>
                                <div>
                                    <?= $materi['file'] ? '<a href="'.base_url('assets/uploads/'.$materi['file']).'">'.$materi['file'].'</a>' : '-' ?>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="banner" class="form-label">Ubah File</label>
                                <input type="file" class="form-control" id="banner" name="banner">
                            </div>
                        </div>
                        <!--end::Body-->

                        <!--begin::Footer-->
                        <div class="card-footer">
                            <button type="submit" class="btn btn-primary" style="background: #30645b; border-color:#30645b;">Simpan</button>
                        </div>
                        <!--end::Footer-->
                    </form>
                    <!--end::Form-->
                </div>

            </div> <!-- /.Start col -->
        </div> <!-- /.row (main row) -->
    </div> <!--end::Container-->
</div> <!--end::App Content-->