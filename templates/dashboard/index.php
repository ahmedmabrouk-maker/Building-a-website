<?php view('layouts/header'); ?>

<div class="dashboard-page">
    <div class="container">
        <h1>Welcome, <?php echo htmlspecialchars($user['username']); ?></h1>

        <?php if ($user['role'] === 'employer'): ?>
            <div class="dashboard-section">
                <h2>Your Posted Jobs</h2>
                <a href="<?php echo url('/jobs/create'); ?>" class="btn btn-primary">Post New Job</a>
                <?php if (!empty($jobs)): ?>
                    <ul class="job-list-dashboard">
                        <?php foreach ($jobs as $job): ?>
                            <li>
                                <a href="<?php echo url('/job/' . $job['slug']); ?>"><?php echo htmlspecialchars($job['title']); ?></a>
                                - <span class="status"><?php echo ucfirst($job['status']); ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <p>You haven't posted any jobs yet.</p>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <div class="dashboard-section">
                <h2>Your Applications</h2>
                <?php if (!empty($applications)): ?>
                    <ul class="job-list-dashboard">
                        <?php foreach ($applications as $app): ?>
                            <li>
                                <a href="<?php echo url('/job/' . $app['job_slug']); ?>"><?php echo htmlspecialchars($app['job_title']); ?></a>
                                - <span class="status"><?php echo ucfirst($app['status']); ?></span>
                                <small>(Applied on <?php echo date('M d, Y', strtotime($app['created_at'])); ?>)</small>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <p>You haven't applied to any jobs yet.</p>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php view('layouts/footer'); ?>
