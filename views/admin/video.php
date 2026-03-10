<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Videos</title>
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

    <div class="table-responsive">
        <table class="table table-bordered table-hover bg-white shadow-sm">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Description</th>
                    <th>Duration</th>
                    <th>Status</th>
                    <th>Created</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody id="videosTable"></tbody>
        </table>
    </div>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const ADMIN_DATA = <?= json_encode(['videos' => $videos]) ?>;
</script>
<script src="/web/public/js/admin.js"></script>
<script src="/web/public/js/toggle.js"></script>

</body>
</html>