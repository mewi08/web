<?php

session_start();

require_once __DIR__ . '/../database/Connection.php';
require_once __DIR__ . '/../services/LTIService.php';
require_once __DIR__ . '/../models/UserModel.php';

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
        $userModel->save($_POST);
        
        $_SESSION['course_id'] = $_POST['context_id']  ?? null;
        $_SESSION['user_id'] = $_POST['user_id'];
        $_SESSION['roles']   = $_POST['roles'] ?? '';
        $_SESSION['name_full'] = $_POST['lis_person_name_full'] ?? 'User';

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