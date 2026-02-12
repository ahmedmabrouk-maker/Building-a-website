<?php view('layouts/header'); ?>

<div class="jobs-listing">
    <div class="container">
        <h1>Latest Jobs</h1>

        <?php if (!empty($jobs)): ?>
            <div class="job-list">
                <?php foreach ($jobs as $job): ?>
                    <div class="job-item">
                        <h3><a href="<?php echo url('/job/' . $job['slug']); ?>"><?php echo htmlspecialchars($job['title']); ?></a></h3>
                        <p class="job-excerpt"><?php echo htmlspecialchars($job['excerpt'] ?? substr($job['content'], 0, 100)); ?></p>
                        <span class="job-date">Posted on <?php echo date('M d, Y', strtotime($job['created_at'])); ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p>No jobs found.</p>
        <?php endif; ?>
    </div>
</div>

<?php view('layouts/footer'); ?>
