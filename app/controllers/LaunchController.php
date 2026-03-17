<?php
namespace App\Controllers;

use App\Database\Connection;
use App\Services\LTIService;
use App\Models\UserModel;


class LaunchController {

    public function handleLaunch()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            die('Unauthorized access');
        }

        $lti = new LTIService();

        if (!$lti->validate($_POST)) {
            die("Invalid LTI request");
        }

        if (!isset($_POST['user_id'])) {
            die("Invalid LTI user");
        }

        $pdo = Connection::getInstance()->getConnection();

        $userModel = new UserModel($pdo);
        $userModel->saveSession($_POST);
        
        $_SESSION['course_id']   = $_POST['context_id']  ?? null;
        $_SESSION['course_name'] = $_POST['context_title'] ?? null;
        $_SESSION['user_id']     = $_POST['user_id'];
        $_SESSION['roles']       = $_POST['roles'] ?? '';
        $_SESSION['name_full']   = $_POST['lis_person_name_full'] ?? 'User';
        
        $this->redirect();
    }

    private function redirect()
    {
        if (str_contains($_SESSION['roles'], 'Administrator')) {
            header("Location: /web/app/controllers/AdminUploadController.php");
        } else {
            header("Location: /web/app/controllers/StudentController.php");
        }
        exit;
    }

}
