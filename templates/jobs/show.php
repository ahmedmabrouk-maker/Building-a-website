<?php view('layouts/header'); ?>

<div class="job-single">
    <div class="container">
        <h1><?php echo htmlspecialchars($job['title']); ?></h1>
        <div class="job-meta">
            <span class="job-date">Posted on <?php echo date('M d, Y', strtotime($job['created_at'])); ?></span>
            <span class="job-type"><?php echo htmlspecialchars($job['type']); ?></span>
        </div>

        <div class="job-content">
            <?php echo nl2br(htmlspecialchars($job['content'])); ?>
        </div>

        <?php if (Session::has('user_id')): ?>
            <div class="job-actions">
                <a href="<?php echo url('/job/' . $job['slug'] . '/apply'); ?>" class="btn btn-primary">Apply Now</a>
            </div>
        <?php else: ?>
            <div class="job-actions">
                <p>Please <a href="<?php echo url('/login'); ?>">login</a> to apply.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php view('layouts/footer'); ?>
