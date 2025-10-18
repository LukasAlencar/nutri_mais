<?php
class AboutModel {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function getAbout() {
        $sql = "SELECT * FROM about LIMIT 1";
        $result = $this->conn->query($sql);
        return $result->fetch_assoc();
    }

    public function saveAbout($content, $imageName) {
        // apenas um registro
        $this->conn->query("DELETE FROM about");
        $stmt = $this->conn->prepare("INSERT INTO about (content, image) VALUES (?, ?)");
        $stmt->bind_param("ss", $content, $imageName);
        return $stmt->execute();
    }
}
