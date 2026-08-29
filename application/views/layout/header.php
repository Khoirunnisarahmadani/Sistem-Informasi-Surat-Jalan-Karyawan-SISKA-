<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($title) ? $title . ' - ' : '' ?>SISKA (Sistim Informasi Surat jalan KAryawan)</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/box-shadow.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <!-- FontAwesome Free Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap4.min.css">
    <!-- Custom styles -->
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

<?php
// Retrieve active menus for user
$role_id = $this->session->userdata('role_id');
$role_name = $this->session->userdata('role_name');
$menu_ids = $this->session->userdata('menu_ids');
$user_name = $this->session->userdata('full_name');
$photo = $this->session->userdata('path_pass_photo');
if (!$photo) {
    $photo = 'assets/img/default-photo.png';
}

$CI =& get_instance();
$CI->load->model('User_model');
$user_menus = $CI->User_model->get_menus_by_ids($menu_ids);
$current_page = $this->uri->segment(1);
?>

<!-- Sidebar -->
<nav class="sidebar">
    <div class="sidebar-header">
        <a href="<?= base_url('dashboard') ?>" class="sidebar-brand">
            SISKA<span>.</span>
        </a>
    </div>
    
    <ul class="sidebar-menu">
        <li class="menu-header">Menu Utama</li>
        <?php foreach ($user_menus as $menu): ?>
            <?php if ($menu->is_header == 0): ?>
                <li class="menu-item <?= ($current_page == $menu->url) ? 'active' : '' ?>">
                    <a href="<?= base_url($menu->url) ?>">
                        <i class="fas <?= $menu->icon ?>"></i>
                        <span><?= $menu->menu_name ?></span>
                    </a>
                </li>
            <?php endif; ?>
        <?php endforeach; ?>
        
        <li class="menu-header">Pengaturan</li>
        <li class="menu-item <?= ($current_page == 'auth' && $this->uri->segment(2) == 'change_password') ? 'active' : '' ?>">
            <a href="<?= base_url('auth/change_password') ?>">
                <i class="fas fa-key"></i>
                <span>Ganti Password</span>
            </a>
        </li>
    </ul>
    
    <div class="sidebar-footer">
        <div class="user-profile">
            <img src="<?= base_url($photo) ?>" alt="Avatar" class="user-avatar">
            <div class="user-info">
                <div class="user-name" title="<?= $user_name ?>"><?= $user_name ?></div>
                <div class="user-role"><?= $role_name ?></div>
            </div>
            <a href="<?= base_url('auth/logout') ?>" class="text-white ml-2" title="Keluar" style="opacity: 0.6; transition: opacity 0.2s;" onmouseover="this.style.opacity='1'" onmouseout="this.style.opacity='0.6'">
                <i class="fas fa-sign-out-alt"></i>
            </a>
        </div>
    </div>
</nav>

<!-- Main Wrapper -->
<div class="main-wrapper">
    <!-- Topbar -->
    <header class="topbar">
        <div class="page-title"><?= isset($title) ? $title : 'Dashboard' ?></div>

    </header>
    
    <!-- Content Body -->
    <main class="content-body">
