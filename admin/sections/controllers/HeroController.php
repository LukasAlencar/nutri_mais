<?php
require_once __DIR__ . '/../../db.php';
require_once __DIR__ . '/../models/HeroModel.php';

class HeroController {
    private $model;

    public function __construct($conn) {
        $this->model = new HeroModel($conn);
    }

    public function handleRequest() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $headline = $_POST['headline'] ?? '';
            $subtitle = $_POST['subtitle'] ?? '';
            $cta_text = $_POST['cta_text'] ?? '';
            $cta_link = $_POST['cta_link'] ?? '';
            $imageName = null;

            if (!empty($_FILES['image']['name'])) {
                $uploadDir = realpath(__DIR__ . '/../../upload');
                $fileName = time() . '_' . basename($_FILES['image']['name']);
                $targetPath = "$uploadDir/$fileName";

                if (move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
                    $imageName = 'upload/' . $fileName;
                }
            }

            $this->model->saveHero($headline, $subtitle, $cta_text, $cta_link, $imageName);
        }

        return $this->model->getHero();
    }
}
