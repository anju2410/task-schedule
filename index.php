<?php
session_start();
include 'db.php';


if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];


if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_task'])) {
    $task_name = $_POST['task_name'];
    $due_date = $_POST['due_date']; 
    
    
    $stmt = $conn->prepare("INSERT INTO tasks (user_id, task_name, due_date) VALUES (?, ?, ?)");
    $stmt->bind_param("iss", $user_id, $task_name, $due_date);
    $stmt->execute();
    $stmt->close();
    header("Location: index.php");
}


$result = $conn->query("SELECT * FROM tasks WHERE user_id = $user_id ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Task Schedule</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark mb-4">
    <div class="container">
        <span class="navbar-brand">Task Schedule</span>
        <div class="d-flex">
            <span class="text-light me-3">Welcome, <?php echo htmlspecialchars($username); ?>!</span>
            <a href="logout.php" class="btn btn-outline-danger btn-sm">Logout</a>
        </div>
    </div>
</nav>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                   <form method="POST" class="row g-2">
    <div class="col-md-6">
        <input type="text" name="task_name" class="form-control" placeholder="What needs to be done?" required>
    </div>
    <div class="col-md-4">
        <input type="date" name="due_date" class="form-control" min="<?php echo date('Y-m-d'); ?>" required>
    </div>
    <div class="col-md-2 d-grid">
        <button type="submit" name="add_task" class="btn btn-success">Add</button>
    </div>
</form>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-body">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Task</th>
                                <th>Status</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['task_name']); ?></td>
                                <td>
                                    <span class="badge <?php echo $row['status'] == 'completed' ? 'bg-success' : 'bg-warning'; ?>">
                                        <?php echo $row['status']; ?>
                                    </span>
                                </td>
                                <td class="text-end">
                                    <a href="update_status.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-primary">Done</a>
                                    <a href="delete_task.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this task?')">Delete</a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</div>

</body>
</html>