<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Update Student</title>
</head>
<body>
<form action="add_task.php" method="POST">
    <label for="title">Title:</label>
    <input type="text" name="title" id="title" required>
    <br />
    <label for="due_date">Due Date:</label>
    <input type="text" name="due_date" id="due_date" required>
    <br />

    <label for="priority">Priority:</label>
    <label>
        <select name="priority" required>
            <option value="">--Select--</option>
            <option value="Low">Low</option>
            <option value="Medium">Medium</option>
            <option value="High">High</option>
        </select>
    </label><br><br>

    <label for="status">Status:</label>
    <label>
        <select name="status" required>
            <option value="">--Select--</option>
            <option value="Pending">Pending</option>
            <option value="Done">Done</option>
        </select>
    </label><br><br>
    <button type="submit">Add Student</button>
</form>
</body>