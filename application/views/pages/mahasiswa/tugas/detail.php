<div class="app-content-header"> <!--begin::Container-->
    <div class="container-fluid"> <!--begin::Row-->
        <div class="row">
            <div class="col-sm-6">
                <h3 class="mb-0">Detail Tugas</h3>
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
                        <div class="card-title">Isi Detail Tugas</div>
                    </div>
                    <!--end::Header-->

                    <!--begin::Form-->
                    <div method="post" enctype="multipart/form-data">
                        <!--begin::Body-->
                        <div class="card-body">
                            
                            <div class="mb-3">
                                <label for="judul" class="form-label">Judul</label>
                                <input readonly type="text" class="form-control" id="judul" name="judul" required value="<?= $tugas['judul'] ?>">
                            </div>

                            <div class="mb-3">
                                <label for="pertemuan_ke" class="form-label">Pertemuan Ke</label>
                                <select class="form-control" id="pertemuan_ke" name="pertemuan_id" required>
                                    <?php foreach($pertemuan as $item): ?>
                                    <?php if($item['id'] === $tugas['pertemuan_id']): ?>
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
                                "><?= $tugas['deskripsi'] ?></div>
                            </div>

                            
                            <div class="mb-3">
                                <label class="form-label">Preview File</label>
                                <div>
                                    <?php 
                                        $format = explode('.',$tugas['file'])[1];
                                    ?>
                                    <?php if(
                                        $format === 'png' ||
                                        $format === 'webp' ||
                                        $format === 'jpeg' ||
                                        $format === 'jpg'
                                    ): ?>
                                        <img src="<?= base_url('assets/uploads/'.$tugas['file']) ?>" style="width: 300px;height: 300px;object-fit: cover;">
                                    <?php elseif(
                                        $format === 'pdf' ||
                                        $format === 'word' ||
                                        $format === 'html'
                                    ): ?>
                                        <iframe src="<?= base_url('assets/uploads/'.$tugas['file']) ?>" style="width: 500px;height: 500px;object-fit: cover;"></iframe>
                                    <?php elseif(
                                        $format === 'mp4'
                                    ): ?>
                                        <video src="<?= base_url('assets/uploads/'.$tugas['file']) ?>" style="width: 500px;height: auto;object-fit: contain;" controls></video>
                                    <?php elseif(
                                        $format === 'mp3' ||
                                        $format === 'ogg'
                                    ): ?>
                                        <audio src="<?= base_url('assets/uploads/'.$tugas['file']) ?>" controls></audio>
                                    <?php else: ?>
                                        -
                                    <?php endif ?>
                                    
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="minimal_pengerjaan" class="form-label">Tanggal Pengerjaan</label>
                                <input type="date" class="form-control" id="minimal_pengerjaan" name="minimal_pengerjaan" required readonly value="<?= $tugas['minimal_pengerjaan'] ?>">
                            </div>
                            <div class="mb-3">
                                <label for="deadline" class="form-label">Deadline</label>
                                <input type="date" readonly class="form-control" id="deadline" name="deadline" required value="<?= $tugas['deadline'] ?>">
                            </div>
                            <?php if($tugas['status'] === 'Sudah Dikerjakan'): ?>
                            <div class="mb-3">
                                <label for="Jawaban" class="form-label">Tanggal Pengumpulan</label>
                                <input type="text" readonly class="form-control" id="deadline" name="deadline" required value="<?= $tugas['tanggal_kumpul'] ?>">
                            </div>
                            
                            <div class="mb-3">
                                <label for="Jawaban" class="form-label">Jawaban Anda</label>
                                <div>
                                    <a href="<?= base_url() ?>assets/uploads/<?= $tugas['file'] ?>"><?= $tugas['file'] ?></a>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="Jawaban" class="form-label">Nilai Anda</label>
                                <input type="text" readonly class="form-control" id="deadline" name="deadline" required value="<?= $tugas['nilai'] ?>">
                            </div>
                            <?php endif ?>
                        </div>
                        <!--end::Body-->

                        <!--begin::Footer-->
                        <div class="card-footer">
                            <a href="<?= base_url() ?>mahasiswa/tugas" style="color:white;">
                                <button type="submit" class="btn btn-secondary" style="background: #30645b; border-color:#30645b;">Kembali</button>
                            </a>
                            <?php if($tugas['status'] === 'Belum Dikerjakan'): ?>
                            <a href="<?= base_url() ?>mahasiswa/tugas?t=post-answer&id=<?= $_GET['id'] ?>">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-plus"></i> Kerjakan</button>
                            </a>
                            <?php elseif($tugas['nilai'] === 'Belum Dinilai'): ?>
                            <a href="<?= base_url() ?>mahasiswa/tugas?t=delete-answer&id=<?= $_GET['id'] ?>">
                                <button type="submit" class="btn btn-danger">
                                    <i class="bi bi-trash"></i> Hapus Jawaban</button>
                            </a>
                            <?php endif ?>
                        </div>
                        <!--end::Footer-->
                    </div>
                    <!--end::Form-->
                </div>

            </div> <!-- /.Start col -->
        </div> <!-- /.row (main row) -->
    </div> <!--end::Container-->
</div> <!--end::App Content-->