<?php view('layouts/header'); ?>

<div class="job-create">
    <div class="container">
        <h1>Post a Job</h1>

        <form action="<?php echo url('/jobs/create'); ?>" method="POST">
            <?php csrf_field(); ?>
            <div class="form-group">
                <label for="title">Job Title</label>
                <input type="text" name="title" id="title" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="content">Job Description</label>
                <textarea name="content" id="content" class="form-control" rows="10" required></textarea>
            </div>

            <button type="submit" class="btn btn-primary">Post Job</button>
        </form>
    </div>
</div>

<?php view('layouts/footer'); ?>
