<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($title) ? $title . ' – VB Support' : 'VB Support' ?></title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-light vb-navbar">
    <a class="navbar-brand" href="<?= base_url('tickets') ?>">
        <span class="brand-v">V</span><span class="brand-b">B</span><sup class="brand-dot">®</sup>
    </a>
    <div class="ml-auto d-flex align-items-center">
        <div class="nav-links mr-4 d-none d-lg-flex">
            <a href="<?= base_url('tickets') ?>" class="nav-link <?= uri_string() == 'tickets' ? 'active' : '' ?>">
                <i class="fas fa-ticket-alt mr-1"></i> Tickets
            </a>
            <a href="<?= base_url('analytics') ?>" class="nav-link <?= strpos(uri_string(),'analytics') !== FALSE ? 'active' : '' ?>">
                <i class="fas fa-chart-bar mr-1"></i> Analytics
            </a>
            <?php if (in_array($this->session->userdata('user_role'), ['employee','helpdesk','admin','hr'])): ?>
            <a href="<?= base_url('tickets/create') ?>" class="nav-link <?= strpos(uri_string(),'create') !== FALSE ? 'active' : '' ?>">
                <i class="fas fa-plus mr-1"></i> New Ticket
            </a>
            <?php endif; ?>
        </div>
        <div class="notif-bell mr-3 position-relative">
            <i class="fas fa-bell fa-lg text-secondary"></i>
            <span class="notif-badge">4</span>
        </div>
        <div class="dropdown">
            <button class="btn btn-link user-btn dropdown-toggle" data-toggle="dropdown">
                <div class="avatar-circle mr-2"><i class="fas fa-user"></i></div>
                <?= $this->session->userdata('user_name') ?>
            </button>
            <div class="dropdown-menu dropdown-menu-right">
                <span class="dropdown-item-text text-muted small"><?= ucfirst($this->session->userdata('user_role')) ?></span>
                <div class="dropdown-divider"></div>
                <a class="dropdown-item text-danger" href="<?= base_url('logout') ?>"><i class="fas fa-sign-out-alt mr-2"></i>Logout</a>
            </div>
        </div>
    </div>
</nav>

<!-- Flash messages -->
<div class="container-fluid px-4 mt-3">
<?php if ($this->session->flashdata('success')): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <i class="fas fa-check-circle mr-2"></i><?= $this->session->flashdata('success') ?>
        <button type="button" class="close" data-dismiss="alert">&times;</button>
    </div>
<?php endif; ?>
<?php if ($this->session->flashdata('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show">
        <i class="fas fa-exclamation-circle mr-2"></i><?= $this->session->flashdata('error') ?>
        <button type="button" class="close" data-dismiss="alert">&times;</button>
    </div>
<?php endif; ?>
</div>

<div class="page-wrapper">
