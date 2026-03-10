<?php

require_once __DIR__ . '/../database/Connection.php';
require_once __DIR__ . '/../models/VideoModel.php';
require_once __DIR__ . '/../models/VideoTrackingModel.php';

class VideoTrackingService {

    private VideoModel $video;
    private VideoTrackingModel $tracking;

    public function __construct(PDO $pdo)
    {
        $this->video    = new VideoModel($pdo);
        $this->tracking = new VideoTrackingModel($pdo);
    }

    public function getData(): array
    {
        return [
            'videos'   => $this->getVideos(),
            'progress' => $this->getProgress(),
            'stats'    => $this->getStats()
        ];
    }

    public function getVideos(): array
    {
        return $this->video->getAllAdmin();
    }

    public function getProgress(): array
    {
        return $this->tracking->getAllProgress();
    }

    public function getStats(): array
    {
        return $this->tracking->getStats();
    }

}