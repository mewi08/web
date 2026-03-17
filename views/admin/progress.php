<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Student Progress</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0">Admin Panel</h4>
        <span class="text-muted">Hello, <?= htmlspecialchars($name) ?></span>
    </div>

    <ul class="nav nav-tabs mb-4">
        <li class="nav-item"><a class="nav-link active" href="/web/app/controllers/AdminUploadController.php">Upload Video</a></li>
        <li class="nav-item"><a class="nav-link" href="/web/app/controllers/AdminVideosController.php">Videos</a></li>
        <li class="nav-item"><a class="nav-link" href="/web/app/controllers/AdminProgressController.php">Student Progress</a></li>
        <li class="nav-item"><a class="nav-link" href="/web/app/controllers/AdminStatsController.php">Statistics</a></li>
    </ul>
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5>Student Progress</h5>
        <a href="/web/api/export_progress.php" class="btn btn-success">
            <i class="bi bi-file-earmark-excel"></i> Export Excel
        </a>
    </div>
    <div class="table-responsive">
        <table class="table table-bordered table-hover bg-white shadow-sm">
            <thead class="table-dark">
                <tr>
                    <th>Student</th>
                    <th>Course</th>
                    <th>Video</th>
                    <th>Percentage</th>
                    <th>Status</th>
                    <th>Started</th>
                    <th>Completed</th>
                    <th>Last Activity</th>
                </tr>
            </thead>
            <tbody id="progressTable"></tbody>
        </table>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="/web/public/js/admin.js"></script>
<script>
    const ADMIN_DATA = <?= json_encode(['progress' => $progress]) ?>;
</script>
</body>
</html>