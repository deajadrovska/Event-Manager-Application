<?php
include 'db_connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $id = intval($_POST['id']);
    $title = $_POST['title'];
    $due_date = $_POST['due_date'];
    $priority = $_POST['priority'];
    $status = $_POST['status'];

    $validPriorities = ['Low', 'Medium', 'High'];
    $validStatuses = ['Pending', 'Done'];

    if (empty($title) || empty($due_date) || !in_array($priority, $validPriorities) || !in_array($status, $validStatuses)) {
        echo "Please fill in all fields correctly.";
        exit;
    }


    $db = connectDatabase();

    // Update student details
    $stmt = $db->prepare("UPDATE tasks SET title = :title, due_date = :due_date, priority = :priority, status = :status WHERE id = :id");
    $stmt->bindValue(':title', $title, SQLITE3_TEXT);
    $stmt->bindValue(':due_date', $due_date, SQLITE3_TEXT);
    $stmt->bindValue(':priority', $priority, SQLITE3_TEXT);
    $stmt->bindValue(':status', $status, SQLITE3_TEXT);
    $stmt->bindValue(':id', $id, SQLITE3_INTEGER);
    $stmt->execute();

    // Close the database connection
    $db->close();

    // Redirect back to the view page
    header("Location: index.php");
    exit();
} else {
    echo "Invalid request.";
}
?>