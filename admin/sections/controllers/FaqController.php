<?php
require_once __DIR__ . '/../../db.php';
require_once __DIR__ . '/../models/FaqModel.php';

class FaqController {
    private $model;

    public function __construct($conn) {
        $this->model = new FaqModel($conn);
    }

    public function handleRequest() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {
            $question = $_POST['question'];
            $answer = $_POST['answer'];
            $imageName = null;

            if (!empty($_FILES['image']['name'])) {
                $uploadDir = realpath(__DIR__ . '/../../upload');
                $fileName = time() . '_' . basename($_FILES['image']['name']);
                $targetPath = "$uploadDir/$fileName";

                if (move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
                    $imageName = 'upload/' . $fileName;
                }
            }

            $this->model->addFaq($question, $answer, $imageName);
        }

        if (isset($_GET['delete'])) {
            $id = (int) $_GET['delete'];
            $this->model->deleteFaq($id);
        }

        return $this->model->getAllFaqs();
    }
}
