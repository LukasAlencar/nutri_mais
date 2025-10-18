<?php
class SectionModel {
    private $conn;

    public function __construct(mysqli $conn) {
        $this->conn = $conn;
    }

    public function getHero(): ?array {
        $res = $this->conn->query("SELECT * FROM hero LIMIT 1");
        return $res ? $res->fetch_assoc() : null;
    }

    public function getAbout(): ?array {
        $res = $this->conn->query("SELECT * FROM about LIMIT 1");
        return $res ? $res->fetch_assoc() : null;
    }

    public function getFeatures(): array {
        $res = $this->conn->query("SELECT * FROM features ORDER BY id ASC");
        return $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function getPricing(): array {
        $res = $this->conn->query("SELECT * FROM pricing ORDER BY id ASC");
        return $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function getFaq(): array {
        $res = $this->conn->query("SELECT * FROM faq ORDER BY id ASC");
        return $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
    }
}
