<div class="app-content-header"> <!--begin::Container-->
    <div class="container-fluid"> <!--begin::Row-->
        <div class="row">
            <div class="col-sm-6">
                <h3 class="mb-0">Detail Materi</h3>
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
                        <div class="card-title">Detail Materi</div>
                    </div>
                    <!--end::Header-->

                    <!--begin::Form-->
                    <div method="post" enctype="multipart/form-data">
                        <!--begin::Body-->
                        <div class="card-body">
                            
                            <div class="mb-3">
                                <label for="judul" class="form-label">Judul/Topik</label>
                                <input readonly type="text" class="form-control" id="judul" name="judul" required value="<?= $materi['judul'] ?>">
                            </div>

                            <div class="mb-3">
                                <label for="pertemuan_ke" class="form-label">Pertemuan Ke</label>
                                <select class="form-control" id="pertemuan_ke" name="pertemuan_id" required>
                                    <?php foreach($pertemuan as $item): ?>
                                    <?php if($item['id'] === $materi['pertemuan_id']): ?>
                                    <option value="<?= $item['id'] ?>">Pertemuan Ke <?= $item['pertemuan_ke'] ?></option>
                                    <?php endif ?>
                                    <?php endforeach ?>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="deskripsi" class="form-label">Deskripsi</label>
                                <div style="
                                    padding:20px;
                                    background: whitesmoke;
                                    border: 1px solid gainsboro;
                                    border-radius: 10px;
                                "><?= $materi['deskripsi'] ?></div>
                            </div>

                            
                            <div class="mb-3">
                                <label class="form-label">Preview File</label>
                                <div>
                                    <?php 
                                        $format = explode('.',$materi['file'])[1];
                                    ?>
                                    <?php if(
                                        $format === 'png' ||
                                        $format === 'webp' ||
                                        $format === 'jpeg' ||
                                        $format === 'jpg'
                                    ): ?>
                                        <img src="<?= base_url('assets/uploads/'.$materi['file']) ?>" style="width: 300px;height: 300px;object-fit: cover;">
                                    <?php elseif(
                                        $format === 'pdf' ||
                                        $format === 'html'
                                    ): ?>
                                        <iframe src="<?= base_url('assets/uploads/'.$materi['file']) ?>" style="width: 500px;height: 500px;object-fit: cover;"></iframe>
                                    <?php elseif(
                                        $format === 'mp4'
                                    ): ?>
                                        <video src="<?= base_url('assets/uploads/'.$materi['file']) ?>" style="width: 500px;height: auto;object-fit: contain;" controls></video>
                                    <?php elseif(
                                        $format === 'mp3' ||
                                        $format === 'ogg'
                                    ): ?>
                                        <audio src="<?= base_url('assets/uploads/'.$materi['file']) ?>" controls></audio>
                                    <?php else: ?>
                                        -
                                    <?php endif ?>
                                    
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">File</label>
                                <div>
                                    <?= $materi['file'] ? '<a href="'.base_url('assets/uploads/'.$materi['file']).'">'.$materi['file'].'</a>' : '-' ?>
                                </div>
                            </div>
                        </div>
                        <!--end::Body-->

                        <!--begin::Footer-->
                        <div class="card-footer">
                            <a href="<?= base_url() ?>mahasiswa/materi">
                                <button type="submit" class="btn btn-secondary" style="background: #30645b; border-color:#30645b;">Kembali</button>
                            </a>
                        </div>
                        <!--end::Footer-->
                    </div>
                    <!--end::Form-->
                </div>

            </div> <!-- /.Start col -->
        </div> <!-- /.row (main row) -->
    </div> <!--end::Container-->
</div> <!--end::App Content-->