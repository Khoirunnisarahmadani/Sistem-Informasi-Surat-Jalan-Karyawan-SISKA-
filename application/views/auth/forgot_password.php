<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SISKA - Pemulihan Kata Sandi</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <!-- Custom styling -->
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
    <style>
        body {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .login-card {
            width: 100%;
            max-width: 450px;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(255, 255, 255, 0.2);
            overflow: hidden;
            backdrop-filter: blur(10px);
        }
        .login-header {
            background-color: var(--secondary-color);
            color: #FFFFFF;
            padding: 24px;
            text-align: center;
        }
        .login-header h3 {
            font-weight: 800;
            margin-bottom: 5px;
            letter-spacing: 1px;
        }
        .login-header p {
            color: rgba(255, 255, 255, 0.7);
            font-size: 13px;
            margin-bottom: 0;
        }
        .login-body {
            padding: 30px 24px;
        }
        .btn-reset {
            background-color: var(--secondary-color);
            color: #FFFFFF;
            font-weight: 700;
            letter-spacing: 0.5px;
            padding: 12px;
            border-radius: 8px;
            border: none;
            width: 100%;
            transition: all 0.3s ease;
            margin-top: 10px;
        }
        .btn-reset:hover {
            background-color: var(--primary-color);
            box-shadow: 0 5px 15px rgba(0, 0, 128, 0.4);
        }
        .back-link {
            text-align: center;
            margin-top: 20px;
        }
        .back-link a {
            color: var(--dark-neutral);
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
        }
        .back-link a:hover {
            color: var(--primary-color);
            text-decoration: underline;
        }
    </style>
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

<div class="login-card">
    <div class="login-header">
        <h3>LUPA PASSWORD</h3>
        <p>Verifikasi Data & Setel Ulang Password Anda</p>
    </div>
    
    <div class="login-body">
        <form action="<?= base_url('auth/forgot_password') ?>" method="POST">
            <div class="form-group">
                <label class="form-label" for="username"><i class="fas fa-user mr-2 text-muted"></i>Username</label>
                <input type="text" name="username" id="username" class="form-control" placeholder="Masukkan username Anda..." required value="<?= set_value('username') ?>">
            </div>
            
            <div class="form-group">
                <label class="form-label" for="employee_id"><i class="fas fa-id-card mr-2 text-muted"></i>Register ID (No. Karyawan)</label>
                <input type="text" name="employee_id" id="employee_id" class="form-control" placeholder="Masukkan Register ID Anda..." required>
            </div>
            
            <div class="form-group">
                <label class="form-label" for="new_password"><i class="fas fa-lock mr-2 text-muted"></i>Password Baru</label>
                <input type="password" name="new_password" id="new_password" class="form-control" placeholder="Tentukan password baru minimal 5 karakter..." required>
                <?= form_error('new_password', '<small class="text-danger">', '</small>') ?>
            </div>
            
            <button type="submit" class="btn-reset">VERIFIKASI & RESET PASSWORD</button>
        </form>
        
        <div class="back-link">
            <a href="<?= base_url('auth/login') ?>"><i class="fas fa-arrow-left mr-2"></i>Kembali ke Login</a>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<?php if ($this->session->flashdata('error')): ?>
<script>
    Swal.fire({
        icon: 'error',
        title: 'Verifikasi Gagal',
        text: '<?= $this->session->flashdata("error") ?>',
        confirmButtonColor: '#3A2525'
    });
</script>
<?php endif; ?>

</body>
</html>
