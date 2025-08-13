<div class="app-content-header"> <!--begin::Container-->
    <div class="container-fluid"> <!--begin::Row-->
        <div class="row">
            <div class="col-sm-6">
                <h3 class="mb-0">Upload Media Baru</h3>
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
                        <div class="card-title">Pilih file untuk diupload</div>
                    </div> <!--end::Header--> <!--begin::Form-->
                    <form method="post" enctype="multipart/form-data"> <!--begin::Body-->
                        <div class="card-body">
                            <div class="mb-3"> <label for="exampleInputEmail1" class="form-label">File</label> <input type="file" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" name="banner" required accept="image/*,application/pdf,video/*">
                            </div>
                            <!-- <div class="mb-3"> <label for="exampleInputEmail1" class="form-label">Name</label> <input type="text" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" name="name" required>
                            </div> -->
                            <?php if(isset($_GET['result'])): ?>
                            <div class="mb-3"> <label for="exampleInputEmail1" class="form-label">Result Link</label> <input type="text" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" required value="<?= base_url('assets/uploads/'.$_GET['result']) ?>">
                            </div>
                            <?php endif ?>
                            <!-- <div class="mb-3"> <label for="exampleInputEmail1" class="form-label">Features</label> <textarea type="text" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" name="features" required></textarea>
                            </div>
                            <div class="mb-3"> <label for="exampleInputEmail1" class="form-label">Fee</label> <input type="number" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" name="fee" required>
                            </div>
                            <div class="input-group mb-3"> <input type="file" class="form-control" id="inputGroupFile02" name=banner required> <label class="input-group-text" for="inputGroupFile02">Upload About Banner</label> </div> -->
                        </div> <!--end::Body--> <!--begin::Footer-->
                        <div class="card-footer"> <button type="submit" class="btn btn-primary" style="background: #30645b;border-color:#30645b;">Upload</button> </div> <!--end::Footer-->
                    </form> <!--end::Form-->
                </div> <!--end::Quick Example-->
            </div> <!-- /.Start col -->
        </div> <!-- /.row (main row) -->
    </div> <!--end::Container-->
</div> <!--end::App Content-->