<?php
class FeaturesModel {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function getAllFeatures() {
        $result = $this->conn->query("SELECT * FROM features");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function addFeature($icon, $title, $description, $imageName) {
        $stmt = $this->conn->prepare("INSERT INTO features (icon, title, description, image) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $icon, $title, $description, $imageName);
        return $stmt->execute();
    }

    public function deleteFeature($id) {
        $stmt = $this->conn->prepare("DELETE FROM features WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
