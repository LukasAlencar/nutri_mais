<?php
class HeroModel {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function getHero() {
        $result = $this->conn->query("SELECT * FROM hero LIMIT 1");
        return $result->fetch_assoc();
    }

    public function saveHero($headline, $subtitle, $cta_text, $cta_link, $imageName) {
        // Apaga o registro atual
        $this->conn->query("DELETE FROM hero");

        $stmt = $this->conn->prepare(
            "INSERT INTO hero (headline, subtitle, cta_text, cta_link, image) VALUES (?, ?, ?, ?, ?)"
        );
        $stmt->bind_param("sssss", $headline, $subtitle, $cta_text, $cta_link, $imageName);
        return $stmt->execute();
    }
}
