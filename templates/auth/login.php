<?php view('layouts/header'); ?>

<div class="auth-container">
    <h2>Login</h2>
    <form action="<?php echo url('/login'); ?>" method="POST">
        <?php csrf_field(); ?>
        <div class="form-group">
            <label for="email">Email:</label>
            <input type="email" name="email" id="email" required>
        </div>
        <div class="form-group">
            <label for="password">Password:</label>
            <input type="password" name="password" id="password" required>
        </div>
        <button type="submit" class="btn btn-primary">Login</button>
    </form>
    <p>Don't have an account? <a href="<?php echo url('/register'); ?>">Register here</a>.</p>
</div>

<?php view('layouts/footer'); ?>
