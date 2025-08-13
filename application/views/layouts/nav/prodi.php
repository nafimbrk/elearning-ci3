<nav class="mt-2"> <!--begin::Sidebar Menu-->
<h5 style="background: rgba(255, 255, 255, 0.2); backdrop-filter: blur(10px); padding: 10px 20px; border-radius: 10px; color: #fff; font-family: 'Segoe UI', sans-serif;">Prodi</h5>
<hr class="sidebar-divider-black"> <!-- Garis pembatas hitam -->
    <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="menu" data-accordion="false">
        <li class="nav-item"> <a href="<?= base_url() ?>prodi" class="nav-link <?= $active === 'dashboard' ? 'active' : '' ?>"> <i class="nav-icon bi bi-speedometer"></i>
                <p>
                    Dashboard
                </p>
            </a>
        </li>
        <li class="nav-item"> <a href="<?= base_url().'prodi/dosen' ?>" class="nav-link <?= $active === 'dosen' ? 'active' : '' ?>"> <i class="nav-icon bi bi-people"></i>
                <p>
                    Dosen
                </p>
            </a>
        </li>
        <li class="nav-item"> <a href="<?= base_url().'prodi/mahasiswa' ?>" class="nav-link <?= $active === 'mahasiswa' ? 'active' : '' ?>"> <i class="nav-icon bi bi-people"></i>
                <p>
                    Mahasiswa
                </p>
            </a>
        </li>
        <li class="nav-item"> <a href="<?= base_url().'prodi/kelas' ?>" class="nav-link <?= $active === 'kelas' ? 'active' : '' ?>"> <i class="nav-icon bi bi-building"></i>
                <p>
                    Kelas
                </p>
            </a>
        </li>
        <li class="nav-item"> <a href="<?= base_url().'prodi/mata-kuliah' ?>" class="nav-link <?= $active === 'mata-kuliah' ? 'active' : '' ?>"> <i class="nav-icon bi bi-book"></i>
                <p>
                    Mata Kuliah
                </p>
            </a>
        </li>
        <li class="nav-item"> <a href="<?= base_url().'prodi/settings' ?>" class="nav-link <?= $active === 'settings' ? 'active' : '' ?>"> <i class="nav-icon bi bi-gear"></i>
                <p>
                    Pengaturan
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
