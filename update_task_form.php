<?php
include 'db_connection.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $db = connectDatabase();

    // Fetch the current details of the student
    $stmt = $db->prepare("SELECT * FROM tasks WHERE id = :id");
    $stmt->bindValue(':id', $id, SQLITE3_INTEGER);
    $result = $stmt->execute();
    $task = $result->fetchArray(SQLITE3_ASSOC);

    $db->close();
} else {
    die("Invalid student ID.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Update Task</title>
</head>
<body>
<h1>Update Task</h1>

<?php if ($task): ?>
    <form action="update_task.php" method="post">

        <input type="hidden" name="id" value="<?= $task['id'] ?>">

        <label>Title:</label>
        <input type="text" name="title" value="<?= htmlspecialchars($task['title']) ?>" required><br><br>

        <label>Due Date:</label>
        <input type="text" name="due_date" value="<?= htmlspecialchars($task['due_date']) ?>" required><br><br>

        <label>Priority:</label>
        <select name="priority" required>
            <?php foreach (['Low', 'Medium', 'High'] as $p): ?>
                <option value="<?= $p ?>" <?= $task['priority'] === $p ? 'selected' : '' ?>><?= $p ?></option>
            <?php endforeach; ?>
        </select><br><br>

        <label>Status:</label>
        <select name="status" required>
            <?php foreach (['Pending', 'Done'] as $s): ?>
                <option value="<?= $s ?>" <?= $task['status'] === $s ? 'selected' : '' ?>><?= $s ?></option>
            <?php endforeach; ?>
        </select><br><br>


        <button type="submit">Update Student</button>
    </form>
<?php else: ?>
    <p>Student not found.</p>
<?php endif; ?>
</body>
</html>