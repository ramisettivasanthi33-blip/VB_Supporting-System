<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login – VB Support</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>
<body class="login-body">
<div class="login-container">
    <div class="login-card">
        <div class="login-brand">
            <span class="brand-v">V</span><span class="brand-b">B</span><sup class="brand-dot">®</sup>
        </div>
        <h4 class="login-title">Support Portal</h4>
        <p class="login-sub text-muted">Sign in to your account</p>

        <?php if ($this->session->flashdata('error')): ?>
            <div class="alert alert-danger"><i class="fas fa-exclamation-circle mr-1"></i><?= $this->session->flashdata('error') ?></div>
        <?php endif; ?>

        <form action="<?= base_url('login') ?>" method="POST">
            <div class="form-group">
                <label>Email Address</label>
                <div class="input-group">
                    <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-envelope"></i></span></div>
                    <input type="email" name="email" class="form-control" placeholder="you@vb.com" required>
                </div>
            </div>
            <div class="form-group">
                <label>Password</label>
                <div class="input-group">
                    <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-lock"></i></span></div>
                    <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                </div>
            </div>
            <button type="submit" class="btn btn-primary btn-block btn-vb mt-3">Sign In</button>
        </form>

        <div class="login-hint mt-4">
            <small class="text-muted">Demo accounts (password: <strong>password</strong>)</small><br>
            <small>Employee: <code>john@vb.com</code></small><br>
            <small>Helpdesk: <code>helpdesk@vb.com</code></small><br>
            <small>Support: <code>alex@vb.com</code></small><br>
            <small>HR: <code>hradmin@vb.com</code></small>
        </div>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
