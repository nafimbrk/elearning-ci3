<div class="app-content-header"> <!--begin::Container-->
    <div class="container-fluid"> <!--begin::Row-->
        <div class="row">
            <div class="col-sm-6">
                <h3 class="mb-0">Edit Mata Kuliah</h3>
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
                        <div class="card-title">Isi Detail Mata Kuliah</div>
                    </div>
                    <!--end::Header-->

                    <!--begin::Form-->
                    <form method="post" enctype="multipart/form-data">
                        <!--begin::Body-->
                        <div class="card-body">
                            
                            <div class="mb-3">
                                <label for="kode_matkul" class="form-label">Kode Matkul</label>
                                <input type="text" class="form-control" id="kode_matkul" name="kode_matkul" required value="<?= $mata_kuliah['kode_matkul'] ?>">
                            </div>

                            <div class="mb-3">
                                <label for="nama_matkul" class="form-label">Nama Matkul</label>
                                <input type="text" class="form-control" id="nama_matkul" name="nama_matkul" required value="<?= $mata_kuliah['nama_matkul'] ?>">
                            </div>

                            <div class="mb-3">
                                <label for="kode_matkul" class="form-label">Semester</label>
                                <input type="text" class="form-control" id="kode_matkul" name="semester" required value="<?= $mata_kuliah['semester'] ?>">
                            </div>

                            <div class="mb-3">
                                <label for="nama_matkul" class="form-label">Jumlah SKS</label>
                                <input type="text" class="form-control" id="nama_matkul" name="sks" required value="<?= $mata_kuliah['sks'] ?>">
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