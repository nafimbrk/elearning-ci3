<div class="app-content-header"> <!--begin::Container-->
    <div class="container-fluid"> <!--begin::Row-->
        <div class="row">
            <div class="col-sm-6">
                <h3 class="mb-0">Detail Jawaban</h3>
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
                        <div class="card-title">Detail Jawaban</div>
                    </div>
                    <!--end::Header-->

                    <!--begin::Form-->
                    <form method="post" enctype="multipart/form-data">
                        <!--begin::Body-->
                        <div class="card-body">
                            <div class="mb-3">
                                <label for="Jawaban" class="form-label">Preview Jawaban</label>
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
                                <label for="Jawaban" class="form-label">Jawaban Mahasiswa</label>
                                <div>
                                    <a href="<?= base_url() ?>assets/uploads/<?= $tugas['file'] ?>"><?= $tugas['file'] ?></a>
                                </div>
                            </div>
                            <div class="mb-3">
    <label for="nilai" class="form-label">Nilai</label>
    <input type="number" class="form-control" id="nilai" name="nilai" required value="<?= $tugas['nilai'] ?>">
</div>

<div class="mb-3">
    <label class="form-label">Grade</label>
    <input type="text" class="form-control" id="grade" value="" readonly>
</div>

<script>
    function hitungGrade(nilai) {
        if (nilai >= 86) return "A";
        if (nilai >= 61) return "B";
        if (nilai >= 41) return "C";
        if (nilai >= 21) return "D";
        return "E";
    }

    document.addEventListener("DOMContentLoaded", function() {
        let nilaiInput = document.getElementById("nilai");
        let gradeInput = document.getElementById("grade");

        // Set nilai awal dari PHP
        gradeInput.value = hitungGrade(parseInt(nilaiInput.value) || 0);

        // Ubah grade saat mengetik
        nilaiInput.addEventListener("input", function() {
            let nilai = parseInt(this.value) || 0;
            gradeInput.value = hitungGrade(nilai);
        });
    });
</script>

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