<?php view('layouts/header'); ?>

<div class="auth-container">
    <h2>Register</h2>
    <form action="<?php echo url('/register'); ?>" method="POST">
        <?php csrf_field(); ?>
        <div class="form-group">
            <label for="username">Username:</label>
            <input type="text" name="username" id="username" required>
        </div>
        <div class="form-group">
            <label for="email">Email:</label>
            <input type="email" name="email" id="email" required>
        </div>
        <div class="form-group">
            <label for="password">Password:</label>
            <input type="password" name="password" id="password" required>
        </div>
        <div class="form-group">
            <label for="role">Role:</label>
            <select name="role" id="role">
                <option value="subscriber">Candidate</option>
                <option value="employer">Employer</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Register</button>
    </form>
    <p>Already have an account? <a href="<?php echo url('/login'); ?>">Login here</a>.</p>
</div>

<?php view('layouts/footer'); ?>
