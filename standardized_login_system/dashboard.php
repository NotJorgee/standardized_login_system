<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: index.html"); // Updated path
    exit;
}

$userName = htmlspecialchars($_SESSION['user_name']);
?>

<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secure Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css"> </head>
<body class="bg-dark custom-bg">

    <nav class="navbar navbar-expand-lg navbar-dark bg-transparent pt-4 pb-3">
        <div class="container">
            <a class="navbar-brand fw-bold text-light fs-3" href="#">System<span class="text-primary">Dash</span></a>
            <div class="d-flex align-items-center">
                <span class="text-light opacity-75 me-4 d-none d-md-block">
                    Welcome back, <span class="fw-bold text-white"><?php echo $userName; ?></span>
                </span>
                <a href="logout.php" class="btn custom-btn-outline px-4 fw-bold">Logout</a> </div>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="row g-4">
            <div class="col-12">
                <div class="card custom-card p-4 p-md-5 text-center">
                    <h2 class="fw-bold text-light mb-3">Authentication Successful</h2>
                    <p class="text-light opacity-75 mb-5">You are currently viewing a securely protected route.</p>
                    
                    <div class="row g-4 justify-content-center">
                        <div class="col-md-4">
                            <div class="p-4 border border-secondary rounded-4 bg-dark bg-opacity-25 h-100">
                                <h3 class="fw-bold text-primary mb-1">Active</h3>
                                <span class="text-light opacity-50 small">Account Status</span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-4 border border-secondary rounded-4 bg-dark bg-opacity-25 h-100">
                                <h3 class="fw-bold text-success mb-1">Protected</h3>
                                <span class="text-light opacity-50 small">Session State</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>