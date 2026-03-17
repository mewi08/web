<?php
namespace App\Controllers;

use App\Database\Connection;
use App\Models\VideoModel;

class VideoController {

    public function upload() {
        $title       = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');

        if (empty($title) || empty($description)) {
            echo json_encode(["error" => "Title and description are required"]);
            return;
        }

        if (!isset($_FILES['video']) || $_FILES['video']['error'] !== UPLOAD_ERR_OK) {
            echo json_encode(["error" => "No video file received"]);
            return;
        }

        $file    = $_FILES['video'];
        $allowed = ['video/mp4', 'video/webm', 'video/ogg'];
        $maxSize = 500 * 1024 * 1024;

        if (!in_array($file['type'], $allowed)) {
            echo json_encode(["error" => "Invalid file type"]);
            return;
        }

        if ($file['size'] > $maxSize) {
            echo json_encode(["error" => "File too large"]);
            return;
        }

        //Automatic duration with getID3
        $getID3           = new \getID3();
        $fileInfo         = $getID3->analyze($file['tmp_name']);
        $duration_seconds = isset($fileInfo['playtime_seconds'])
            ? (int) round($fileInfo['playtime_seconds'])
            : 0;

        if ($duration_seconds <= 0) {
            echo json_encode(["error" => "Could not determine video duration"]);
            return;
        }

        $extension  = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename   = uniqid('video_') . '.' . $extension;
        $uploadDir  = __DIR__ . '/../../public/video/';
        $uploadPath = $uploadDir . $filename;

        if (!move_uploaded_file($file['tmp_name'], $uploadPath)) {
            echo json_encode(["error" => "Failed to save video"]);
            return;
        }

        try {
            $pdo      = Connection::getInstance()->getConnection();
            $video    = new VideoModel($pdo);
            $video_id = $video->save([
                'title'            => $title,
                'description'      => $description,
                'duration_seconds' => $duration_seconds,
                'video_url'        => '/web/public/video/' . $filename
            ]);

            echo json_encode([
                "status"   => "success",
                "video_id" => $video_id
            ]);

        } catch (\Exception $e) {
            unlink($uploadPath);
            echo json_encode(["error" => $e->getMessage()]);
        }
    }

    public function toggle() {
        $data = json_decode(file_get_contents("php://input"), true);
        $id   = isset($data['id']) ? (int)$data['id'] : null;

        if (!$id) {
            echo json_encode(["error" => "Missing video id"]);
            return;
        }

        try {
            $pdo    = Connection::getInstance()->getConnection();
            $video  = new VideoModel($pdo);
            $result = $video->toggle($id);

            echo json_encode([
                "status" => $result ? "success" : "error"
            ]);

        } catch (\Exception $e) {
            echo json_encode(["error" => $e->getMessage()]);
        }
    }
}