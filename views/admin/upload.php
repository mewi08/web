<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Upload Video</title>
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

    <div class="card shadow-sm" style="max-width: 600px;">
        <div class="card-body">
            <h5 class="card-title mb-4">Upload New Video</h5>
            <div id="uploadMessage" class="mb-3"></div>
            <div class="mb-3">
                <label class="form-label">Title</label>
                <input type="text" id="title" class="form-control" maxlength="50" placeholder="Video title">
            </div>
            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea id="description" class="form-control" rows="3" placeholder="Video description"></textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Duration (seconds)</label>
                <input type="number" id="duration" class="form-control" min="1" placeholder="e.g. 120">
            </div>
            <div class="mb-3">
                <label class="form-label">Video file (mp4, webm, ogg — max 500MB)</label>
                <input type="file" id="video-file" class="form-control" accept="video/mp4,video/webm,video/ogg">
            </div>
            <div class="progress mb-3 d-none" id="progressContainer">
                <div id="progressFill" class="progress-bar" style="width: 0%">0%</div>
            </div>
            <button class="btn btn-primary w-100" id="uploadBtn" onclick="uploadVideo()">
                Upload Video
            </button>
        </div>
    </div>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="/web/public/js/upload.js"></script>
</body>
</html>