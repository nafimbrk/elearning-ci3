<div class="app-content-header"> <!--begin::Container-->
    <div class="container-fluid"> <!--begin::Row-->
        <div class="row">
            <div class="col-sm-6">
                <h3 class="mb-0">Pengaturan Web</h3>
            </div>
        </div> <!--end::Row-->
    </div> <!--end::Container-->
</div> <!--end::App Content Header--> <!--begin::App Content-->
<div class="app-content"> <!--begin::Container-->
    <div class="container-fluid">
        <!--begin::Row-->
        <div class="row"> <!-- Start col -->
            <div class="col-lg-12 col-12 connectedSortable">
                <div class="card card-primary card-outline mb-4" style="box-shadow:none;border-top: 3px solid #30645b;"> <!--begin::Header-->
                    <div class="card-header">
                        <div class="card-title">Isi data pengaturan web</div>
                    </div> <!--end::Header--> <!--begin::Form-->
                    <form method="post" enctype="multipart/form-data"> <!--begin::Body-->
                        <div class="card-body">
                            <div class="mb-3"> <label for="exampleInputEmail1" class="form-label">Nama Web</label> <input type="text" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" name="web_title" required value="<?= $settings_data['web_title'] ?>">
                            </div>
                            <div class="mb-3"> <label for="exampleInputEmail1" class="form-label">Web Icon</label>
                                <div>
                                    <img src="<?= base_url('assets/uploads/').$settings_data['web_icon'] ?>" style="width: 48px;height: 48px;object-fit: cover;">
                                </div>
                            </div>
                            <div class="mb-3"> <label for="exampleInputEmail1" class="form-label">Ubah Icon</label> <input type="file" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" name="banner" accept="image/*">
                            </div>
                            <div class="mb-3"> <label for="exampleInputEmail1" class="form-label">Copyright</label> <input type="text" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" name="copy" required value="<?= $settings_data['copy'] ?>">
                            </div>
                            <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Semester Aktif</label>
    <select class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" name="semester" required>
        <option value="">Pilih Semester Aktif</option>
        <?php 
            $current_year = date('Y');
            for ($i = 0; $i < 5; $i++) {
                $start = $current_year + $i;
                $end   = $start + 1;
                $tahun_ajaran = "$start/$end";

                $ganjil_val = "Ganjil - $tahun_ajaran";
                $genap_val  = "Genap - $tahun_ajaran";
        ?>
            <option value="<?= $ganjil_val ?>" <?= $settings['semester'] === $ganjil_val ? 'selected' : '' ?>>
                <?= $ganjil_val ?>
            </option>
            <option value="<?= $genap_val ?>" <?= $settings['semester'] === $genap_val ? 'selected' : '' ?>>
                <?= $genap_val ?>
            </option>
        <?php } ?>
    </select>
</div>

                            </div>
                            <!-- <div class="mb-3"> <label for="exampleInputEmail1" class="form-label">Map</label> <input type="text" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" name="map" required value="<?= $settings_data['map'] ?>">
                            </div> -->
                        </div> <!--end::Body--> <!--begin::Footer-->
                        <div class="card-footer"> <button type="submit" class="btn btn-primary" style="background:#30645b;border-color:#30645b;">Simpan</button> </div> <!--end::Footer-->
                    </form> <!--end::Form-->
                </div> <!--end::Quick Example-->
            </div> <!-- /.Start col -->
        </div> <!-- /.row (main row) -->
    </div> <!--end::Container-->
</div> <!--end::App Content-->
