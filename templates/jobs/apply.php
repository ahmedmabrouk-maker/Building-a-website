<?php view('layouts/header'); ?>

<div class="job-apply">
    <div class="container">
        <h1>Apply for: <?php echo htmlspecialchars($job['title']); ?></h1>

        <form action="<?php echo url('/job/' . $job['slug'] . '/apply'); ?>" method="POST">
            <?php csrf_field(); ?>
            <div class="form-group">
                <label for="cover_letter">Cover Letter / Note</label>
                <textarea name="cover_letter" id="cover_letter" class="form-control" rows="10" required></textarea>
            </div>

            <button type="submit" class="btn btn-primary">Submit Application</button>
        </form>
    </div>
</div>

<?php view('layouts/footer'); ?>
