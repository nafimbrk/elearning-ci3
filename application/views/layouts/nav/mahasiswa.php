<nav class="mt-2"> <!--begin::Sidebar Menu-->
<h5 style="background: rgba(255, 255, 255, 0.2); backdrop-filter: blur(10px); padding: 10px 20px; border-radius: 10px; color: #fff; font-family: 'Segoe UI', sans-serif;">Mahasiswa</h5>
<hr class="sidebar-divider-black"> <!-- Garis pembatas hitam -->
    <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="menu" data-accordion="false">
        <li class="nav-item"> <a href="<?= base_url() ?>mahasiswa" class="nav-link <?= $active === 'dashboard' ? 'active' : '' ?>"> <i class="nav-icon bi bi-speedometer"></i>
                <p>
                    Dashboard
                </p>
            </a>
        </li>
        <li class="nav-item"> <a href="<?= base_url().'mahasiswa/kelas' ?>" class="nav-link <?= $active === 'kelas' ? 'active' : '' ?>"> <i class="nav-icon bi bi-building"></i>
                <p>
                    Kelas
                </p>
            </a>
        </li>
        <li class="nav-item"> <a href="<?= base_url().'mahasiswa/materi' ?>" class="nav-link <?= $active === 'materi' ? 'active' : '' ?>"> <i class="nav-icon bi bi-book"></i>
                <p>
                    Materi
                </p>
            </a>
        </li>
        <li class="nav-item"> <a href="<?= base_url().'mahasiswa/tugas' ?>" class="nav-link <?= $active === 'tugas' ? 'active' : '' ?>"> <i class="nav-icon bi bi-list-check"></i>
                <p>
                    Tugas
                </p>
            </a>
        </li>
        <li class="nav-item"> <a href="<?= base_url().'mahasiswa/penilaian' ?>" class="nav-link <?= $active === 'penilaian' ? 'active' : '' ?>"> <i class="nav-icon bi bi-bar-chart"></i>
                <p>
                    Penilaian
                </p>
            </a>
        </li>
        <li class="nav-item"> <a href="<?= base_url().'logout' ?>" class="nav-link"> <i class="nav-icon bi bi-box-arrow-in-left"></i>
                <p>
                    Logout
                </p>
            </a>
        </li>
    </ul>
</nav>