<?php if (!isset($aktif)) $aktif = ''; ?>


<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="<?= base_url('dashboard') ?>">
        <div class="sidebar-brand-icon rotate-n-15">
            <i class="fas fa-boxes"></i>
        </div>
        <div class="sidebar-brand-text mx-3">Inventori</div>
    </a>

    <hr class="sidebar-divider my-0">

    <!-- Dashboard -->
    <li class="nav-item <?= $aktif == 'dashboard' ? 'active' : '' ?>">
        <a class="nav-link" href="<?= base_url('dashboard') ?>">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span>
        </a>
    </li>

    <hr class="sidebar-divider">

    <!-- Heading -->
    <div class="sidebar-heading">Master</div>

    <!-- Barang -->
    <li class="nav-item <?= $aktif == 'barang' ? 'active' : '' ?>">
        <a class="nav-link" href="<?= base_url('barang') ?>">
            <i class="fas fa-fw fa-box"></i>
            <span>Master Barang</span>
        </a>
    </li>

    <!-- Kategori -->
    <li class="nav-item <?= $aktif == 'kategori' ? 'active' : '' ?>">
        <a class="nav-link" href="<?= base_url('kategori') ?>">
            <i class="fas fa-fw fa-tags"></i>
            <span>Master Kategori</span>
        </a>
    </li>

    <!-- Supplier -->
    <li class="nav-item <?= $aktif == 'supplier' ? 'active' : '' ?>">
        <a class="nav-link" href="<?= base_url('supplier') ?>">
            <i class="fas fa-fw fa-truck"></i>
            <span>Master Supplier</span>
        </a>
    </li>

    <!-- Petugas -->
    <li class="nav-item <?= $aktif == 'petugas' ? 'active' : '' ?>">
        <a class="nav-link" href="<?= base_url('petugas') ?>">
            <i class="fas fa-fw fa-users"></i>
            <span>Master Petugas</span>
        </a>
    </li>

    <hr class="sidebar-divider">

    <!-- Heading -->
    <div class="sidebar-heading">Transaksi</div>

    <!-- Barang Masuk -->
    <li class="nav-item <?= $aktif == 'barang_masuk' ? 'active' : '' ?>">
        <a class="nav-link" href="<?= base_url('barang_masuk') ?>">
            <i class="fas fa-fw fa-arrow-down"></i>
            <span>Barang Masuk</span>
        </a>
    </li>

    <!-- Barang Keluar -->
    <li class="nav-item <?= $aktif == 'barang_keluar' ? 'active' : '' ?>">
        <a class="nav-link" href="<?= base_url('barang_keluar') ?>">
            <i class="fas fa-fw fa-arrow-up"></i>
            <span>Barang Keluar</span>
        </a>
    </li>

    <hr class="sidebar-divider">

    <!-- Heading -->
    <div class="sidebar-heading">Analisis</div>

    <!-- EOQ -->
    <li class="nav-item <?= $aktif == 'eoq' ? 'active' : '' ?>">
        <a class="nav-link" href="<?= base_url('eoq') ?>">
            <i class="fas fa-fw fa-calculator"></i>
            <span>EOQ</span>
        </a>
    </li>

    <?php if ($this->session->userdata('login') && isset($this->session->login['role']) && $this->session->login['role'] == 'admin'): ?>
        <hr class="sidebar-divider">
        <div class="sidebar-heading">Pengaturan</div>

        <!-- Pengguna -->
        <li class="nav-item <?= $aktif == 'pengguna' ? 'active' : '' ?>">
            <a class="nav-link" href="<?= base_url('pengguna') ?>">
                <i class="fas fa-fw fa-users"></i>
                <span>Manajemen Pengguna</span>
            </a>
        </li>

        <!-- Profil Toko -->
        <li class="nav-item <?= $aktif == 'toko' ? 'active' : '' ?>">
            <a class="nav-link" href="<?= base_url('toko') ?>">
                <i class="fas fa-fw fa-building"></i>
                <span>Profil Toko</span>
            </a>
        </li>
    <?php endif; ?>

    <hr class="sidebar-divider d-none d-md-block">

    <!-- Sidebar Toggler -->
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>
</ul>
