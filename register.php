<?php
include 'db.php'; 

$message = ""; 
$status_class = ""; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = $_POST['username'];
    $pass = $_POST['password'];
    $conf_pass = $_POST['confirm_password']; 

    
    if ($pass !== $conf_pass) {
        $message = "Error: Passwords do not match!";
        $status_class = "alert-danger";
    } 
    
    elseif (strlen($pass) < 6) {
        $message = "Error: Password must be at least 6 characters.";
        $status_class = "alert-danger";
    }
    else {
        
        $hashed_password = password_hash($pass, PASSWORD_DEFAULT);

        $stmt = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
        $stmt->bind_param("ss", $user, $hashed_password);

        if ($stmt->execute()) {
            $message = "Success! Account created. <a href='login.php' class='alert-link'>Login here</a>";
            $status_class = "alert-success";
        } else {
            $message = "Error: This username is already taken.";
            $status_class = "alert-danger";
        }
        $stmt->close();
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Task Schedule</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .register-container { margin-top: 100px; max-width: 400px; }
    </style>
</head>
<body>

<div class="container d-flex justify-content-center">
    <div class="card shadow register-container w-100">
        <div class="card-body p-4">
            <h3 class="card-title text-center mb-4">Task Schedule</h3>
            <h6 class="text-muted text-center mb-4">Create your account</h6>

            <?php if ($message): ?>
                <div class="alert <?php echo $status_class; ?> small" role="alert">
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>

           <form method="POST" action="">
    <div class="mb-3">
        <label class="form-label">Username</label>
        <input type="text" name="username" class="form-control" placeholder="Choose a username" required>
    </div>
    
    <div class="mb-3">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control" placeholder="Create a password" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Confirm Password</label>
        <input type="password" name="confirm_password" class="form-control" placeholder="Repeat your password" required>
    </div>
    <div class="d-grid">
        <button type="submit" class="btn btn-primary">Sign Up</button>
    </div>
</form>
            
            <div class="text-center mt-3">
                <small>Already have an account? <a href="login.php">Log In</a></small>
            </div>
        </div>
    </div>
</div>

</body>
</html>