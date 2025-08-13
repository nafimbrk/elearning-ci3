<div class="app-content-header"> <!--begin::Container-->
    <div class="container-fluid"> <!--begin::Row-->
        <div class="row">
            <div class="col-sm-6">
                <h3 class="mb-0">Edit Features</h3>
            </div>
        </div> <!--end::Row-->
    </div> <!--end::Container-->
</div> <!--end::App Content Header--> <!--begin::App Content-->
<div class="app-content"> <!--begin::Container-->
    <div class="container-fluid">
        <!--begin::Row-->
        <div class="row"> <!-- Start col -->
            <div class="col-lg-12 col-12 connectedSortable">
                <div class="card card-primary card-outline mb-4" style="box-shadow:none;border-top: 3px solid #1676bc;"> <!--begin::Header-->
                    <div class="card-header">
                        <div class="card-title">Fill the feature detail</div>
                    </div> <!--end::Header--> <!--begin::Form-->
                    <form method="post" enctype="multipart/form-data"> <!--begin::Body-->
                        <div class="card-body">
                            <div class="mb-3"> <label for="exampleInputEmail1" class="form-label">Icon</label> <input type="text" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" name="icon" required value="<?= $features['icon'] ?>">
                            </div>
                            <div class="mb-3"> <label for="exampleInputEmail1" class="form-label">Title</label> <input type="text" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" name="title" required value="<?= $features['title'] ?>">
                            </div>
                            <div class="mb-3"> <label for="exampleInputEmail1" class="form-label">Description</label> <input type="text" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" name="description" required value="<?= $features['description'] ?>">
                            </div>
                        </div> <!--end::Body--> <!--begin::Footer-->
                        <div class="card-footer"> <button type="submit" class="btn btn-primary">Simpan</button> </div> <!--end::Footer-->
                    </form> <!--end::Form-->
                </div> <!--end::Quick Example-->
            </div> <!-- /.Start col -->
        </div> <!-- /.row (main row) -->
    </div> <!--end::Container-->
</div> <!--end::App Content-->