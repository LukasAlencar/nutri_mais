<?php
class FaqModel {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function getAllFaqs() {
        $result = $this->conn->query("SELECT * FROM faq");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function addFaq($question, $answer, $imageName) {
        $stmt = $this->conn->prepare("INSERT INTO faq (question, answer, image) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $question, $answer, $imageName);
        return $stmt->execute();
    }

    public function deleteFaq($id) {
        $stmt = $this->conn->prepare("DELETE FROM faq WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
