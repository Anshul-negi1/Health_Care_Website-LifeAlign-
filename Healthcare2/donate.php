<?php
session_start();
include 'db_connect.php'; // Include database connection

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_SESSION['user_id'])) { // Ensure user is logged in
        $user_id = $_SESSION['user_id'];
        $category = $_POST['category'];
        $amount = floatval($_POST['amount']);

        if (empty($category) || $amount <= 0) {
            echo json_encode(["status" => "error", "message" => "Invalid category or amount."]);
            exit();
        }

        // Insert donation into the database
        $stmt = $conn->prepare("INSERT INTO donations (user_id, category, amount) VALUES (?, ?, ?)");
        $stmt->bind_param("isd", $user_id, $category, $amount);

        if ($stmt->execute()) {
            echo json_encode(["status" => "success", "total_donated" => $amount]);
        } else {
            echo json_encode(["status" => "error", "message" => "Database error: " . $conn->error]);
        }

        $stmt->close();
    } else {
        echo json_encode(["status" => "error", "message" => "User not logged in."]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Invalid request."]);
}
?>
