<div class="app-content-header"> <!--begin::Container-->
    <div class="container-fluid"> <!--begin::Row-->
        <div class="row">
            <div class="col-sm-6">
                <h3 class="mb-0">Edit Tugas</h3>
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
                    <form method="post" enctype="multipart/form-data">
                        <!--begin::Body-->
                        <div class="card-body">
                            
                            <div class="mb-3">
                                <label for="judul" class="form-label">Judul/Topik</label>
                                <input type="text" class="form-control" id="judul" name="judul" required value="<?= $tugas['judul'] ?>">
                            </div>

                            <div class="mb-3">
                                <label for="pertemuan_ke" class="form-label">Kelas</label>
                                <select class="form-control" id="kelas_id" name="kelas_id" required>
                                    <option value="">Pilih Kelas</option>
                                    <?php foreach($kelas as $item): ?>
                                    <option value="<?= $item['id'] ?>">Kelas <?= $item['nama_kelas'] ?></option>
                                    <?php endforeach ?>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="pertemuan_id" class="form-label">Pertemuan Ke</label>
                                <select class="form-control" id="pertemuan_id" name="pertemuan_id" required>
                                    <option value="">Pilih Pertemuan</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="deskripsi" class="form-label">Deskripsi</label>
                                <textarea class="form-control" id="deskripsi" name="deskripsi" required><?= $tugas['deskripsi'] ?></textarea>
                            </div>
                            <script type="text/javascript">
                                new FroalaEditor('#deskripsi', {
                                    fileUploadURL: '<?= base_url('upload/file') ?>',
                                    imageUploadURL: '<?= base_url('upload/image') ?>',
                                    videoUploadURL: '<?= base_url('upload/video') ?>',

                                    fileUploadParam: 'file',
                                    imageUploadParam: 'image',
                                    videoUploadParam: 'video',
                                  });
                            </script>

                            

                            <script type="text/javascript">
                                const kelas_ = document.querySelector('#kelas_id');
                                const pertemuan_ = document.querySelector('#pertemuan_id');
                                kelas_.onchange = ()=>{
                                    pertemuan_.innerHTML = '<option value="">Pilih Pertemuan</option>';
                                    <?= json_encode($pertemuan) ?>.forEach((item)=>{
                                        if(kelas_.value !== '' && kelas_.value === item.kelas_id){
                                            pertemuan_.innerHTML += `
                                                <option value="${item.id}">Pertemuan Ke-${item.pertemuan_ke}</option>
                                            `;
                                        }
                                    })
                                }
                                // working on first init data
                                <?= json_encode($pertemuan) ?>.forEach((item)=>{
                                    if(item.id === '<?= $tugas['pertemuan_id'] ?>'){
                                        kelas_.value = item.kelas_id;
                                    }
                                });
                                <?= json_encode($pertemuan) ?>.forEach((item)=>{
                                    if(kelas_.value !== '' && kelas_.value === item.kelas_id){
                                        if(item.id === '<?= $tugas['pertemuan_id'] ?>'){
                                            pertemuan_.innerHTML += `
                                                <option selected value="${item.id}">Pertemuan Ke-${item.pertemuan_ke}</option>
                                            `;
                                            return;    
                                        }
                                        pertemuan_.innerHTML += `
                                            <option value="${item.id}">Pertemuan Ke-${item.pertemuan_ke}</option>
                                        `;
                                    }
                                });
                            </script>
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
                                <label class="form-label">File</label>
                                <div>
                                    <?= $tugas['file'] ? '<a href="'.base_url('assets/uploads/'.$tugas['file']).'">'.$tugas['file'].'</a>' : '-' ?>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="banner" class="form-label">Ubah File</label>
                                <input type="file" class="form-control" id="banner" name="banner">
                            </div>
                            <div class="mb-3">
                                <label for="minimal_pengerjaan" class="form-label">Tanggal Pengerjaan</label>
                                <input type="date" class="form-control" id="minimal_pengerjaan" name="minimal_pengerjaan" required value="<?= $tugas['minimal_pengerjaan'] ?>">
                            </div>
                            <div class="mb-3">
                                <label for="deadline" class="form-label">Deadline</label>
                                <input type="date" class="form-control" id="deadline" name="deadline" required value="<?= $tugas['deadline'] ?>">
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