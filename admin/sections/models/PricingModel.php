<?php
class PricingModel {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function getAllPlans() {
        $result = $this->conn->query("SELECT * FROM pricing");
        $plans = [];
        while ($row = $result->fetch_assoc()) {
            $plans[] = $row;
        }
        return $plans;
    }

    public function addPlan($icon, $plan_name, $price, $benefits, $imageName) {
        $stmt = $this->conn->prepare(
            "INSERT INTO pricing (icon, plan_name, price, benefits, image) VALUES (?, ?, ?, ?, ?)"
        );
        $stmt->bind_param("ssdss", $icon, $plan_name, $price, $benefits, $imageName);
        return $stmt->execute();
    }

    public function deletePlan($id) {
        $stmt = $this->conn->prepare("DELETE FROM pricing WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
