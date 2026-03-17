<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Videos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-4">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="mb-0">My Videos</h4>
            <span class="text-muted">Hello, <?= htmlspecialchars($name) ?></span>
        </div>

        <div class="row g-4" id="videoList"></div>

    </div>

    <div class="modal fade" id="videoModal" tabindex="-1">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="videoTitle"></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-0">
                    <video id="video" class="w-100" controls
                        data-user-id="<?= htmlspecialchars($user_id) ?>"
                        data-course-id="<?= htmlspecialchars($course_id) ?>"
                        data-course-name="<?= htmlspecialchars($course_name ?? '') ?>">
                        <source id="videoSource" src="" type="video/mp4">
                        Your browser does not support the video element.
                    </video>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <?php if (!$profile_complete): ?>
        <div class="modal fade" id="profileModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Complete your profile</h5>
                    </div>
                    <div class="modal-body">
                        <div id="profileMessage" class="mb-3"></div>
                        <div class="mb-3">
                            <label for="document_type" class="form-label">Document type</label>
                            <select id="document_type" class="form-select">
                                <option value="">Select...</option>
                                <option value="DNI">DNI</option>
                                <option value="Passport">Passport</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="document_number" class="form-label">Document number</label>
                            <input type="text" id="document_number" class="form-control" maxlength="12">
                        </div>
                        <div class="mb-3">
                            <label for="phone" class="form-label">Phone</label>
                            <input type="text" id="phone" class="form-control" maxlength="9">
                        </div>
                        <div class="mb-3">
                            <label for="company_rol" class="form-label">Company role</label>
                            <select id="company_rol" class="form-select">
                                <option value="">Select...</option>
                                <option value="Restaurante">Restaurante</option>
                                <option value="Ventas">Ventas</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-primary w-100" onclick="saveProfile()">Save</button>
                    </div>
                </div>
            </div>
        </div>
        <script src="/web/public/js/profile.js"></script>
        <script>
            const profileModal = new bootstrap.Modal(document.getElementById('profileModal'));
            profileModal.show();
        </script>
    <?php endif; ?>

    <script src="/web/public/js/video_progress.js"></script>
    <script src="/web/public/js/student.js"></script>
    <script>
        const STUDENT_DATA = <?= json_encode(['videos' => $videos]) ?>;
        document.addEventListener("DOMContentLoaded", function() {
            renderVideos(STUDENT_DATA.videos);
        });
    </script>
</body>
</html>