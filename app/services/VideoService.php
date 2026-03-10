<?php

require_once __DIR__ . '/../database/Connection.php';
require_once __DIR__ . '/../models/VideoModel.php';

class VideoService {

    private VideoModel $video;

    public function __construct(PDO $pdo) {
        $this->video = new VideoModel($pdo);
    }

    public function getData(): array {
        return [
            'videos' => $this->video->getAll()
        ];
    }

    public function getVideos(): array {
        return $this->video->getAll();
    }

    public function toggleVideo(int $id): bool {
        if ($id <= 0) {
            return false;
        }
        return $this->video->toggle($id);
    }

}