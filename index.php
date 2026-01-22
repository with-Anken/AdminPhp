<?php
// 1. DATABASE CONNECTION SETTINGS
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "stochem_db";

$conn = mysqli_connect($host, $user, $pass, $dbname);

// Check connection para iwas error sa simula
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// 2. REGISTRATION LOGIC
if (isset($_POST['register'])) {
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $account_type = mysqli_real_escape_string($conn, $_POST['account_type']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']); 

    $sql = "INSERT INTO users (full_name, email, account_type, password) VALUES ('$full_name', '$email', '$account_type', '$password')";
    
    if (mysqli_query($conn, $sql)) {
        // Redirection base sa pinili niyang account type habang nag-register
        if ($account_type == 'Admin') {
            echo "<script>alert('Account Created! Welcome Admin.'); window.location='Borrowers(admin).html';</script>";
        } else {
            echo "<script>alert('Account Created! Welcome Consumer.'); window.location='Dashboard.html';</script>";
        }
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

// 3. LOGIN LOGIC (Redirection base sa Account Type)
if (isset($_POST['login'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // Kinukuha natin ang lahat ng info ng user base sa email at password
    $result = mysqli_query($conn, "SELECT * FROM users WHERE email='$email' AND password='$password'");
    
    if (mysqli_num_rows($result) > 0) {
        $user_data = mysqli_fetch_assoc($result);
        $role = $user_data['account_type']; // Dito natin malalaman kung Admin o Consumer

        // PAGPILI NG DESTINATION:
        if ($role == 'Admin') {
            // Mapupunta sa Borrower Management (Pangalawang Picture)
            header("Location: Account(Admin).php");
        } else {
            // Mapupunta sa StoChem Dashboard (Unang Picture)
            header("Location: Dashboard.html");
        }
        exit();
    } else {
        echo "<script>alert('Wrong Email or Password!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>STOCHEM</title>
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    <link href="https://fonts.googleapis.com/css?family=Varela+Round" rel="stylesheet" />
    <link href="css/styles.css" rel="stylesheet" />
    <style>
        .masthead { height: 100vh; background: linear-gradient(to bottom, rgba(0, 0, 0, 0.3) 0%, rgba(0, 0, 0, 0.7) 100%), url('assets/img/bg-masthead.jpg'); background-size: cover; }
    </style>
</head>
<body class="masthead">
    <div class="container px-4 px-lg-5 d-flex h-100 align-items-center justify-content-center">
        <div class="text-center">
            <h1 class="mx-auto my-0 text-uppercase text-white">STOCHEM</h1>
            <h2 class="text-white-50 mx-auto mt-2 mb-5">Online inventory management for chemistry laboratories.</h2>
            <a class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#loginModal">Get Started</a>
        </div>
    </div>

    <div class="modal fade" id="loginModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content text-dark">
                <div class="modal-header">
                    <h5 class="modal-title font-weight-bold">STOCHEM Login</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Email address</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <button type="submit" name="login" class="btn btn-primary w-100 mb-3">Login</button>
                    </form>
                    <div class="text-center">
                        <p class="small mb-0">Don't have an account?</p>
                        <a href="#" class="text-primary font-weight-bold" data-bs-toggle="modal" data-bs-target="#registerModal" data-bs-dismiss="modal">Create New Account</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="registerModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content text-dark">
                <div class="modal-header">
                    <h5 class="modal-title w-100 text-center">Join STOCHEM</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="full_name" class="form-control" placeholder="Juan Dela Cruz" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Account Type</label>
                            <select name="account_type" class="form-select">
                                <option value="Consumer">Consumer</option>
                                <option value="Admin">Admin</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <button type="submit" name="register" class="btn btn-success w-100">Create Account</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>