<?php
// 1. Database Connection
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "stochem_db";

$conn = mysqli_connect($host, $user, $pass, $dbname);
if (!$conn) { die("Connection failed: " . mysqli_connect_error()); }

// --- LOGIC PARA SA DELETE ---
if (isset($_GET['delete_id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['delete_id']);
    $sql = "DELETE FROM users WHERE id = '$id'";
    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Account Deleted Successfully!'); window.location='Account(Admin).php';</script>";
        exit();
    }
}

// --- LOGIC PARA SA UPDATE ---
if (isset($_POST['btn_update'])) {
    $id = mysqli_real_escape_string($conn, $_POST['user_id']);
    $name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $type = mysqli_real_escape_string($conn, $_POST['account_type']);
    
    if (!empty($_POST['new_password'])) {
        $pass = password_hash($_POST['new_password'], PASSWORD_DEFAULT);
        $sql = "UPDATE users SET full_name='$name', email='$email', account_type='$type', password='$pass' WHERE id='$id'";
    } else {
        $sql = "UPDATE users SET full_name='$name', email='$email', account_type='$type' WHERE id='$id'";
    }

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Account Updated Successfully!'); window.location='Account(Admin).php';</script>";
        exit();
    }
}

// Kunin ang data
$query = "SELECT * FROM users";
$result = mysqli_query($conn, $query);
$users_list = [];
while($row = mysqli_fetch_assoc($result)) { $users_list[] = $row; }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>Accounts - StoChem Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
    <link href="css/styles.css" rel="stylesheet" />
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    <style>
        :root { --stochem-navy: #001d3d; --stochem-blue: #003566; }
        body { background-color: #f0f2f5; font-family: 'Inter', sans-serif; }
        .bg-stochem-dark { background-color: var(--stochem-navy) !important; }
        .sb-sidenav-dark { background: linear-gradient(180deg, var(--stochem-navy) 0%, #000814 100%); }
        .custom-glass-card { background: #ffffff; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); border: none; }
        .stochem-header { background-color: var(--stochem-blue); color: white; padding: 1.2rem; border-radius: 20px 20px 0 0; }
        
        /* Buttons styling */
        .btn-edit-custom { background-color: #ffc107; color: #000; border: none; font-weight: bold; border-radius: 8px; padding: 6px 14px; font-size: 0.8rem; cursor: pointer; text-decoration: none; }
        .btn-delete-custom { background-color: #dc3545; color: #fff; border: none; font-weight: bold; border-radius: 8px; padding: 6px 14px; font-size: 0.8rem; cursor: pointer; text-decoration: none; }
    </style>
</head>
<body class="sb-nav-fixed">
    <nav class="sb-topnav navbar navbar-expand navbar-dark bg-stochem-dark shadow">
        <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle"><i class="fas fa-bars"></i></button>
        <a class="navbar-brand ps-3 fw-bold fs-4" href="Dashboard.html">StoChem <span class="text-info">System</span></a>
    </nav>

    <div id="layoutSidenav">
        <div id="layoutSidenav_nav">
            <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
                <div class="sb-sidenav-menu">
                    <div class="nav">
                        <div class="sb-sidenav-menu-heading text-white-50">Core</div>
                        <a class="nav-link active text-white" href="Account(Admin).php">
                            <div class="sb-nav-link-icon"><i class="fas fa-users-cog text-info"></i></div>ACCOUNTS
                        </a>
                        <a class="nav-link" href="Equipment(Admin).php">
                            <div class="sb-nav-link-icon"><i class="fas fa-vials text-info"></i></div>EQUIPMENTS
                        </a>
                        <a class="nav-link" href="Borrowers(admin).php">
                            <div class="sb-nav-link-icon"><i class="fas fa-user-tag text-info"></i></div>BORROWERS
                        </a>
                        <a class="nav-link" href="charts(Admin).php">
                            <div class="sb-nav-link-icon"><i class="fas fa-file-alt text-info"></i></div>REPORTS
                        </a>    
                    </div>
                </div>
                <div class="sb-sidenav-footer">
                    <div class="small">Logged in as:</div>
                    <span class="text-info fw-bold">Admin_User</span>
                </div>
            </nav>
        </div>
        
        <div id="layoutSidenav_content">
            <main>
                <div class="container-fluid px-4">
                    <h1 class="mt-4 fw-bold" style="color: var(--stochem-navy);">User Account Management</h1>
                    <div class="card custom-glass-card mb-4 mt-4">
                        <div class="stochem-header">
                            <h5 class="mb-0 fw-bold"><i class="fas fa-user-shield me-2 text-info"></i>User Records</h5>
                        </div>
                        <div class="card-body p-4">
                            <table id="datatablesSimple" class="table table-hover align-middle">
                                <thead>
                                    <tr>
                                        <th>Full Name</th>
                                        <th>Email Address</th>
                                        <th class="text-center">Account Type</th>
                                        <th class="text-center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($users_list as $row): ?>
                                    <tr>
                                        <td class="fw-bold"><?php echo htmlspecialchars($row['full_name']); ?></td>
                                        <td><?php echo htmlspecialchars($row['email']); ?></td>
                                        <td class="text-center">
                                            <span class="badge <?php echo ($row['account_type'] == 'Admin') ? 'bg-primary' : 'bg-info'; ?> rounded-pill px-3"><?php echo $row['account_type']; ?></span>
                                        </td>
                                        <td class="text-center">
                                            <div class="d-flex justify-content-center gap-2">
                                                <button type="button" class="btn-edit-custom" data-bs-toggle="modal" data-bs-target="#editUser<?php echo $row['id']; ?>">
                                                    <i class="fas fa-edit"></i> Edit
                                                </button>
                                                <a href="Account(Admin).php?delete_id=<?php echo $row['id']; ?>" class="btn-delete-custom" onclick="return confirm('Delete this account?')">
                                                    <i class="fas fa-trash"></i> Delete
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <?php foreach ($users_list as $row): ?>
    <div class="modal fade" id="editUser<?php echo $row['id']; ?>" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content shadow-lg">
                <div class="stochem-header"><h5 class="modal-title fw-bold text-white">Edit User Account</h5></div>
                <form action="Account(Admin).php" method="POST">
                    <div class="modal-body p-4 text-start">
                        <input type="hidden" name="user_id" value="<?php echo $row['id']; ?>">
                        <div class="mb-3"><label class="form-label fw-bold">Full Name</label><input type="text" name="full_name" class="form-control" value="<?php echo htmlspecialchars($row['full_name']); ?>" required></div>
                        <div class="mb-3"><label class="form-label fw-bold">Email</label><input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($row['email']); ?>" required></div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Account Type</label>
                            <select name="account_type" class="form-select">
                                <option value="Consumer" <?php if($row['account_type'] == 'Consumer') echo 'selected'; ?>>Consumer</option>
                                <option value="Admin" <?php if($row['account_type'] == 'Admin') echo 'selected'; ?>>Admin</option>
                            </select>
                        </div>
                        <div class="mb-2"><label class="form-label fw-bold text-danger">New Password (Optional)</label><input type="password" name="new_password" class="form-control" placeholder="Leave blank to keep current"></div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" name="btn_update" class="btn btn-primary">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <?php endforeach; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js"></script>
    <script>
        window.addEventListener('DOMContentLoaded', event => {
            const datatablesSimple = document.getElementById('datatablesSimple');
            if (datatablesSimple) { new simpleDatatables.DataTable(datatablesSimple); }
            const sidebarToggle = document.body.querySelector('#sidebarToggle');
            if (sidebarToggle) {
                sidebarToggle.addEventListener('click', event => {
                    event.preventDefault();
                    document.body.classList.toggle('sb-sidenav-toggled');
                });
            }
        });
    </script>
</body>
</html>