<?php
//// Include the database connection file
//include 'db_connection.php';
//
//// Connect to the SQLite database
//$db = connectDatabase();
//
//// Fetch all students from the database
//$query = "SELECT * FROM tasks";
//$result = $db->query($query);
//
//if (!$result) {
//    die("Error fetching students: " . $db->lastErrorMsg());
//}
//?>
<!---->
<!--<!DOCTYPE html>-->
<!--<html lang="en">-->
<!--<head>-->
<!--    <meta charset="UTF-8">-->
<!--    <title>View Tasks</title>-->
<!--    <style>-->
<!--        table {-->
<!--            width: 100%;-->
<!--            border-collapse: collapse;-->
<!--        }-->
<!--        table, th, td {-->
<!--            border: 1px solid #ddd;-->
<!--            padding: 8px;-->
<!--        }-->
<!--        th {-->
<!--            background-color: #f2f2f2;-->
<!--            text-align: left;-->
<!--        }-->
<!--    </style>-->
<!--</head>-->
<!--<body>-->
<!--<div style="display: flex; align-items: center; justify-content: space-between">-->
<!--    <h1>Student List</h1>-->
<!--    <a href="add_task_form.php">-->
<!--        Add Task-->
<!--    </a>-->
<!--</div>-->
<!--<table>-->
<!--    <thead>-->
<!--    <tr>-->
<!--        <th>ID</th>-->
<!--        <th>Title</th>-->
<!--        <th>Due Date</th>-->
<!--        <th>Priority</th>-->
<!--        <th>Status</th>-->
<!--        <th>Actions</th>-->
<!--    </tr>-->
<!--    </thead>-->
<!--    <tbody>-->
<!--    --><?php //if ($result): ?>
<!--        --><?php //while ($task = $result->fetchArray(SQLITE3_ASSOC)): ?>
<!--            <tr>-->
<!--                <td>--><?php //echo htmlspecialchars($task['id']); ?><!--</td>-->
<!--                <td>--><?php //echo htmlspecialchars($task['title']); ?><!--</td>-->
<!--                <td>--><?php //echo htmlspecialchars($task['due_date']); ?><!--</td>-->
<!--                <td>--><?php //echo htmlspecialchars($task['priority']); ?><!--</td>-->
<!--                <td>--><?php //echo htmlspecialchars($task['status']); ?><!--</td>-->
<!--                <td>-->
<!--                    <form action="delete_task.php" method="post" style="display:inline;">-->
<!--                        <input type="hidden" name="id" value="--><?php //echo $task['id']; ?><!--">-->
<!--                        <button type="submit">Delete</button>-->
<!--                    </form>-->
<!--                    <form action="update_task_form.php" method="get" style="display:inline;">-->
<!--                        <input type="hidden" name="id" value="--><?php //echo $task['id']; ?><!--">-->
<!--                        <button type="submit">Update</button>-->
<!--                    </form>-->
<!--                </td>-->
<!--            </tr>-->
<!--        --><?php //endwhile; ?>
<!--    --><?php //else: ?>
<!--        <tr>-->
<!--            <td colspan="5">No students found.</td>-->
<!--        </tr>-->
<!--    --><?php //endif; ?>
<!--    </tbody>-->
<!--</table>-->
<!--</body>-->
<!--</html>-->

<?php

include 'db_connection.php';


$db = connectDatabase();


$filter_priority = isset($_GET['priority']) ? $_GET['priority'] : '';
$filter_status = isset($_GET['status']) ? $_GET['status'] : '';


$query = "SELECT * FROM tasks WHERE 1=1";

if (!empty($filter_priority)) {
    $query .= " AND priority = '" . SQLite3::escapeString($filter_priority) . "'";
}

if (!empty($filter_status)) {
    $query .= " AND status = '" . SQLite3::escapeString($filter_status) . "'";
}

$result = $db->query($query);

if (!$result) {
    die("Error fetching students: " . $db->lastErrorMsg());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Tasks</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table, th, td {
            border: 1px solid #ddd;
            padding: 8px;
        }
        th {
            background-color: #f2f2f2;
            text-align: left;
        }
    </style>
</head>
<body>
<div style="display: flex; align-items: center; justify-content: space-between">
    <h1>Student List</h1>
    <a href="add_task_form.php">
        Add Task
    </a>
</div>


<form method="GET" action="index.php" style="margin-bottom: 20px;">
    <label for="priority">Priority:</label>
    <select name="priority" id="priority">
        <option value="">All</option>
        <option value="Low" <?= $filter_priority === 'Low' ? 'selected' : '' ?>>Low</option>
        <option value="Medium" <?= $filter_priority === 'Medium' ? 'selected' : '' ?>>Medium</option>
        <option value="High" <?= $filter_priority === 'High' ? 'selected' : '' ?>>High</option>
    </select>

    <label for="status">Status:</label>
    <select name="status" id="status">
        <option value="">All</option>
        <option value="Pending" <?= $filter_status === 'Pending' ? 'selected' : '' ?>>Pending</option>
        <option value="Done" <?= $filter_status === 'Done' ? 'selected' : '' ?>>Done</option>
    </select>

    <button type="submit">Filter</button>
    <a href="index.php">Clear</a>
</form>

<table>
    <thead>
    <tr>
        <th>ID</th>
        <th>Title</th>
        <th>Due Date</th>
        <th>Priority</th>
        <th>Status</th>
        <th>Actions</th>
    </tr>
    </thead>
    <tbody>
    <?php if ($result): ?>
        <?php while ($task = $result->fetchArray(SQLITE3_ASSOC)): ?>
            <tr>
                <td><?php echo htmlspecialchars($task['id']); ?></td>
                <td><?php echo htmlspecialchars($task['title']); ?></td>
                <td><?php echo htmlspecialchars($task['due_date']); ?></td>
                <td><?php echo htmlspecialchars($task['priority']); ?></td>
                <td><?php echo htmlspecialchars($task['status']); ?></td>
                <td>
                    <form action="delete_task.php" method="post" style="display:inline;">
                        <input type="hidden" name="id" value="<?php echo $task['id']; ?>">
                        <button type="submit">Delete</button>
                    </form>
                    <form action="update_task_form.php" method="get" style="display:inline;">
                        <input type="hidden" name="id" value="<?php echo $task['id']; ?>">
                        <button type="submit">Update</button>
                    </form>
                </td>
            </tr>
        <?php endwhile; ?>
    <?php else: ?>
        <tr>
            <td colspan="5">No students found.</td>
        </tr>
    <?php endif; ?>
    </tbody>
</table>
</body>
</html>