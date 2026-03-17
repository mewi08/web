<?php
namespace App\Services;

use PDO;
use App\Models\VideoModel;
use App\Models\VideoTrackingModel;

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