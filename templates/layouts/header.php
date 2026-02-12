<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jobedia - Find Your Dream Job</title>
    <!-- Basic CSS -->
    <link rel="stylesheet" href="<?php echo asset('css/style.css'); ?>">
</head>
<body>
    <header class="site-header">
        <div class="container">
            <div class="site-branding">
                <a href="<?php echo url('/'); ?>">Jobedia</a>
            </div>
            <nav class="site-navigation">
                <ul>
                    <li><a href="<?php echo url('/'); ?>">Home</a></li>
                    <li><a href="<?php echo url('/jobs'); ?>">Find Jobs</a></li>
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <li><a href="<?php echo url('/dashboard'); ?>">Dashboard</a></li>
                        <li><a href="<?php echo url('/logout'); ?>">Logout</a></li>
                    <?php else: ?>
                        <li><a href="<?php echo url('/login'); ?>">Login</a></li>
                        <li><a href="<?php echo url('/register'); ?>">Register</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </header>
    <div class="site-content">
        <?php if ($msg = Session::flash('success')): ?>
            <div class="alert alert-success"><?php echo $msg; ?></div>
        <?php endif; ?>
        <?php if ($msg = Session::flash('error')): ?>
            <div class="alert alert-danger"><?php echo $msg; ?></div>
        <?php endif; ?>
