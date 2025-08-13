<div class="app-content-header"> <!--begin::Container-->
    <div class="container-fluid"> <!--begin::Row-->
        <div class="row">
            <div class="col-sm-6">
                <h3 class="mb-0">Kelas Baru</h3>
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
                        <div class="card-title">Isi Detail Kelas</div>
                    </div>
                    <!--end::Header-->

                    <!--begin::Form-->
                    <form method="post" enctype="multipart/form-data">
                        <!--begin::Body-->
                        <div class="card-body">
                            <div class="mb-3">
                                <label for="nama_kelas" class="form-label">Nama Kelas</label>
                                <input type="text" class="form-control" id="nama_kelas" name="nama_kelas" required value="<?= $kelas['nama_kelas'] ?>">
                            </div>

                            <div class="mb-3">
                                <label for="tahun_ajaran" class="form-label">Tahun Ajar</label>
                                <select class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" name="tahun_ajaran" required>
    <option value="">Pilih Semester Aktif</option>
    <?php
    $current_year = date('Y');
    $selected_tahun = $kelas['tahun_ajaran'] ?? ''; // Ambil data tahun_ajaran dari record yang sedang di-edit

    for ($i = 0; $i < 5; $i++) {
        $start = $current_year + $i;
        $end   = $start + 1;
        $tahun_ajaran = "$start/$end";

        $ganjil_val = "Ganjil - $tahun_ajaran";
        $genap_val  = "Genap - $tahun_ajaran";
    ?>
        <option value="<?= $ganjil_val ?>" <?= ($selected_tahun === $ganjil_val) ? 'selected' : '' ?>>
            <?= $ganjil_val ?>
        </option>
        <option value="<?= $genap_val ?>" <?= ($selected_tahun === $genap_val) ? 'selected' : '' ?>>
            <?= $genap_val ?>
        </option>
    <?php } ?>
</select>

                            </div>

                            <div class="mb-3">
                                <label for="dosen_id" class="form-label">Dosen</label>
                                <select class="form-control" id="dosen_id" name="dosen_id" required>
                                    <option value="">Pilih Dosen</option>
                                    <?php foreach($dosen as $item): ?>
                                    <option <?= $kelas['dosen_id'] === $item['id'] ? 'selected' : '' ?> value="<?= $item['id'] ?>"><?= $item['nidn'] ?> | <?= $item['nama'] ?></option>
                                    <?php endforeach ?>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="mata_kuliah_id" class="form-label">Mata Kuliah</label>
                                <select class="form-control" id="mata_kuliah_id" name="mata_kuliah_id" required>
                                    <option value="">Pilih Mata Kuliah</option>
                                    <?php foreach($mata_kuliah as $item): ?>
                                    <option <?= $kelas['mata_kuliah_id'] === $item['id'] ? 'selected' : '' ?> value="<?= $item['id'] ?>"><?= $item['kode_matkul'] ?>|<?= $item['nama_matkul'] ?></option>
                                    <?php endforeach ?>
                                </select>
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
