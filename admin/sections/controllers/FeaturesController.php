<?php
require_once __DIR__ . '/../../db.php';
require_once __DIR__ . '/../models/FeaturesModel.php';

class FeaturesController {
    private $model;

    public function __construct($conn) {
        $this->model = new FeaturesModel($conn);
    }

    public function handleRequest() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {
            $icon = $_POST['icon'];
            $title = $_POST['title'];
            $description = $_POST['description'];
            $imageName = null;

            if (!empty($_FILES['image']['name'])) {
                $uploadDir = realpath(__DIR__ . '/../../upload');
                $fileName = time() . '_' . basename($_FILES['image']['name']);
                $targetPath = "$uploadDir/$fileName";

                if (move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
                    $imageName = 'upload/' . $fileName;
                }
            }

            $this->model->addFeature($icon, $title, $description, $imageName);
        }

        if (isset($_GET['delete'])) {
            $id = (int) $_GET['delete'];
            $this->model->deleteFeature($id);
        }

        return $this->model->getAllFeatures();
    }
}
