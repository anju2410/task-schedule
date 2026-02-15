<?php
session_start();
include 'db.php';


if (isset($_SESSION['user_id']) && isset($_GET['id'])) {
    $task_id = $_GET['id'];
    $user_id = $_SESSION['user_id'];

    
    $stmt = $conn->prepare("DELETE FROM tasks WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $task_id, $user_id);
    
    if ($stmt->execute()) {
        header("Location: index.php?msg=deleted");
    } else {
        echo "Error deleting task.";
    }
    $stmt->close();
} else {
    header("Location: index.php");
}
?>