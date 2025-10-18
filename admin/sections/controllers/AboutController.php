<?php
require_once __DIR__ . '/../../db.php';
require_once __DIR__ . '/../models/AboutModel.php';

class AboutController {
    private $model;

    public function __construct($conn) {
        $this->model = new AboutModel($conn);
    }

    public function handleRequest() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $content = $_POST['content'];
            $imageName = null;

            if (!empty($_FILES['image']['name'])) {
                $uploadDir = realpath(__DIR__ . '/../../upload');
                $fileName = time() . '_' . basename($_FILES['image']['name']);
                $targetPath = "$uploadDir/$fileName";

                if (move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
                    $imageName = 'upload/' . $fileName;
                }
            }

            $this->model->saveAbout($content, $imageName);
        }

        return $this->model->getAbout();
    }
}
