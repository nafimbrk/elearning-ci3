<div class="app-content-header">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h3 class="mb-0">Dashboard Admin</h3>
            </div>
        </div>
    </div>
</div>

<div class="app-content">
    <div class="container-fluid">
        <div class="row">
            <!-- Semester Aktif -->
            <div class="col-12 col-sm-6 col-md-3 mb-4">
                <div class="info-box">
                    <span class="info-box-icon shadow-sm" style="background: linear-gradient(90deg, #4c8479, #2b5f56); color:white;">
                        <i class="bi bi-calendar"></i>
                    </span>
                    <div class="info-box-content">
                        <span class="info-box-text">Semester Aktif</span>
                        <span class="info-box-number"><?= $settings['semester'] ?></span>
                    </div>
                </div>
            </div>

            <!-- Total Dosen -->
            <div class="col-12 col-sm-6 col-md-3 mb-4">
                <a href="admin/dosen" class="text-decoration-none">
                    <div class="info-box">
                        <span class="info-box-icon shadow-sm" style="background: linear-gradient(90deg, #4c8479, #2b5f56); color:white;">
                            <i class="bi bi-people"></i>
                        </span>
                        <div class="info-box-content">
                            <span class="info-box-text">Total Dosen</span>
                            <span class="info-box-number"><?= number_format($dosen) ?></span>
                        </div>
                    </div>
                </a>
            </div>

            <!-- Total Mahasiswa -->
            <div class="col-12 col-sm-6 col-md-3 mb-4">
                <a href="admin/mahasiswa" class="text-decoration-none">
                    <div class="info-box">
                        <span class="info-box-icon shadow-sm" style="background: linear-gradient(90deg, #4c8479, #2b5f56); color:white;">
                            <i class="bi bi-people"></i>
                        </span>
                        <div class="info-box-content">
                            <span class="info-box-text">Total Mahasiswa</span>
                            <span class="info-box-number"><?= number_format($mahasiswa) ?></span>
                        </div>
                    </div>
                </a>
            </div>

            <!-- Total Kelas -->
            <div class="col-12 col-sm-6 col-md-3 mb-4">
                <a href="admin/kelas" class="text-decoration-none">
                    <div class="info-box">
                        <span class="info-box-icon shadow-sm" style="background: linear-gradient(90deg, #4c8479, #2b5f56); color:white;">
                            <i class="bi bi-building"></i>
                        </span>
                        <div class="info-box-content">
                            <span class="info-box-text">Total Kelas</span>
                            <span class="info-box-number"><?= number_format($kelas) ?></span>
                        </div>
                    </div>
                </a>
            </div>

            <!-- Total Mata Kuliah -->
            <div class="col-12 col-sm-6 col-md-3 mb-4">
                <a href="admin/mata-kuliah" class="text-decoration-none">
                    <div class="info-box">
                        <span class="info-box-icon shadow-sm" style="background: linear-gradient(90deg, #4c8479, #2b5f56); color:white;">
                            <i class="bi bi-book"></i>
                        </span>
                        <div class="info-box-content">
                            <span class="info-box-text">Total Mata Kuliah</span>
                            <span class="info-box-number"><?= number_format($mata_kuliah) ?></span>
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </div>
</div>
