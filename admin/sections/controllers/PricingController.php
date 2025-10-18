<?php
require_once __DIR__ . '/../../db.php';
require_once __DIR__ . '/../models/PricingModel.php';

class PricingController {
    private $model;

    public function __construct($conn) {
        $this->model = new PricingModel($conn);
    }

    public function handleRequest() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {
            $icon = $_POST['icon'] ?? '';
            $plan_name = $_POST['plan_name'] ?? '';
            $price = $_POST['price'] ?? 0;
            $benefits = $_POST['benefits'] ?? '';
            $imageName = null;

            if (!empty($_FILES['image']['name'])) {
                $uploadDir = realpath(__DIR__ . '/../../upload');
                $fileName = time() . '_' . basename($_FILES['image']['name']);
                $targetPath = "$uploadDir/$fileName";

                if (move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
                    $imageName = 'upload/' . $fileName;
                }
            }

            $this->model->addPlan($icon, $plan_name, $price, $benefits, $imageName);
        }

        if (isset($_GET['delete'])) {
            $this->model->deletePlan($_GET['delete']);
        }

        return $this->model->getAllPlans();
    }
}
