<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "stochem_db";

$conn = mysqli_connect($host, $user, $pass, $dbname);
if (!$conn) { die("Connection failed: " . mysqli_connect_error()); }

// --- AUTOMATIC TABLE MAKER ---
mysqli_query($conn, "CREATE TABLE IF NOT EXISTS borrowers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    equipment_name VARCHAR(255),
    borrow_date DATE
)");

// --- LOGIC: MONTHLY BORROWING ---
$current_year = "2026";
$month_names = ["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"];
$borrow_counts = array_fill(0, 12, 0);  // Initialize counts to zero

$monthly_query = "SELECT MONTH(borrow_date) as month_num, COUNT(*) as total 
                  FROM borrowers 
                  WHERE YEAR(borrow_date) = '$current_year' 
                  GROUP BY MONTH(borrow_date)";

$monthly_result = mysqli_query($conn, $monthly_query);
if ($monthly_result) {
    while($row = mysqli_fetch_assoc($monthly_result)) {
        $index = (int)$row['month_num'] - 1; // Convert month number to zero-based index
        $borrow_counts[$index] = (int)$row['total'];
    }
}

// --- LOGIC: TOP BORROWED EQUIPMENT ---
$equip_names = ["Beakers", "Weighing scale", "Funnels", "Test tubebrush", "Test tongs", "Test tuberocks", "Filter paper", "Petridish", "Wash bottle", "Stirring rod", "Alcohol lamps", "Test tube", "Goggles and gloves"];
$equip_totals = [5, 6, 7, 10, 10, 10, 10, 10, 10, 11, 13, 19, 20];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>Reports - StoChem</title>
    <link href="css/styles.css" rel="stylesheet" />
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    <style>
        :root { --stochem-navy: #001d3d; --stochem-blue: #003566; }
        body { background-color: #f0f2f5; font-family: 'Inter', sans-serif; }
        .bg-stochem-dark { background-color: var(--stochem-navy) !important; }
        .sb-sidenav-dark { background: linear-gradient(180deg, var(--stochem-navy) 0%, #000814 100%); }
        .custom-glass-card { background: #ffffff; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); border: none; margin-bottom: 2rem; }
        .card-header { background-color: var(--stochem-blue) !important; color: white !important; font-weight: 600; padding: 1rem; }
        .chart-container { position: relative; height: 350px; width: 100%; padding: 1rem; }
    </style>
</head>
<body class="sb-nav-fixed">
    <nav class="sb-topnav navbar navbar-expand navbar-dark bg-stochem-dark shadow">
        <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle"><i class="fas fa-bars"></i></button>
        <a class="navbar-brand ps-3 fw-bold fs-4" href="#">StoChem <span class="text-info">System</span></a>
    </nav>

    <div id="layoutSidenav">
        <div id="layoutSidenav_nav">
            <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
                <div class="sb-sidenav-menu">
                    <div class="nav">
                        <div class="sb-sidenav-menu-heading text-white-50">Core</div>
                        <a class="nav-link" href="Account(Admin).php"><div class="sb-nav-link-icon"><i class="fas fa-users-cog text-info"></i></div>ACCOUNTS</a>
                        <a class="nav-link" href="Equipment(Admin).php"><div class="sb-nav-link-icon"><i class="fas fa-vials text-info"></i></div>EQUIPMENTS</a>
                        <a class="nav-link" href="Borrowers(admin).php"><div class="sb-nav-link-icon"><i class="fas fa-user-tag text-info"></i></div>BORROWERS</a>
                        <a class="nav-link active text-white" href="charts(Admin).php"><div class="sb-nav-link-icon"><i class="fas fa-file-alt text-info"></i></div>REPORTS</a>
                    </div>
                </div>
            </nav>
        </div>
        
        <div id="layoutSidenav_content">
            <main>
                <div class="container-fluid px-4">
                    <h1 class="mt-4 fw-bold" style="color: var(--stochem-navy);">Analytical Reports</h1>
                    <hr class="mb-4">
                    
                    <div class="row">
                        <div class="col-xl-12">
                            <div class="card custom-glass-card">
                                <div class="card-header"><i class="fas fa-chart-area me-1"></i> Monthly Borrowing Activity (Year <?php echo $current_year; ?>)</div>
                                <div class="chart-container"><canvas id="myAreaChart"></canvas></div>
                            </div>
                        </div>

                        <div class="col-xl-12">
                            <div class="card custom-glass-card">
                                <div class="card-header"><i class="fas fa-chart-bar me-1"></i> Most Borrowed Equipment (Total Count)</div>
                                <div class="chart-container"><canvas id="myBarChart"></canvas></div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js"></script>
    <script>
        window.addEventListener('DOMContentLoaded', event => {
            const sidebarToggle = document.body.querySelector('#sidebarToggle');
            if (sidebarToggle) { sidebarToggle.addEventListener('click', e => { e.preventDefault(); document.body.classList.toggle('sb-sidenav-toggled'); }); }


            const chartOptions = (max, step) => ({
                maintainAspectRatio: false,
                scales: {
                    yAxes: [{
                        ticks: { beginAtZero: true, max: max, stepSize: step },
                        gridLines: { color: "rgba(0, 0, 0, .05)" }
                    }],
                    xAxes: [{ gridLines: { display: false } }]
                },
                legend: { display: false }
            });

            // AREA CHART
            new Chart(document.getElementById("myAreaChart"), {
                type: 'line',
                data: {
                    labels: <?php echo json_encode($month_names); ?>,
                    datasets: [{
                        label: "Borrows",
                        backgroundColor: "rgba(0, 119, 182, 0.1)",
                        borderColor: "rgba(0, 119, 182, 1)",
                        data: <?php echo json_encode($borrow_counts); ?>,
                        lineTension: 0.3
                    }]
                },
                options: chartOptions(35, 5)
            });

            // BAR CHART
            new Chart(document.getElementById("myBarChart"), {
                type: 'bar',
                data: {
                    labels: <?php echo json_encode($equip_names); ?>,
                    datasets: [{
                        backgroundColor: "#003566",
                        data: <?php echo json_encode($equip_totals); ?>
                    }]
                },
                options: chartOptions(20, 2)
            });
        });
    </script>
</body>
</html>