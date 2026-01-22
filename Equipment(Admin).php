<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>Equipments - StoChem Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
    <link href="css/styles.css" rel="stylesheet" />
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    <style>
        :root {
            --stochem-navy: #001d3d;
            --stochem-blue: #003566;
            --stochem-accent: #0077b6;
        }

        body { background-color: #f0f2f5; font-family: 'Inter', sans-serif; }
        .bg-stochem-dark { background-color: var(--stochem-navy) !important; }
        .sb-sidenav-dark { background: linear-gradient(180deg, var(--stochem-navy) 0%, #000814 100%); }

        .custom-glass-card {
            background: #ffffff;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            overflow: hidden;
            border: none;
        }
        .stochem-header {
            background-color: var(--stochem-blue);
            color: white;
            padding: 1.2rem;
        }

        /* Status Badges */
        .status-pill {
            padding: 5px 12px;
            border-radius: 10px;
            font-size: 0.75rem;
            font-weight: 700;
        }
        .bg-excellent { background-color: #e0f7fa; color: #00838f; }
        .bg-good { background-color: #e3f2fd; color: #1565c0; }
        .bg-poor { background-color: #fff3e0; color: #ef6c00; }

        /* NEW CUSTOM BUTTONS (Based on your image) */
        .btn-edit-custom {
            background-color: #ffc107; /* Yellow */
            color: #000;
            border: none;
            font-weight: bold;
            border-radius: 8px;
            padding: 6px 15px;
            transition: 0.3s;
        }
        .btn-edit-custom:hover { background-color: #e0a800; color: #000; }

        .btn-delete-custom {
            background-color: #dc3545; /* Red */
            color: #fff;
            border: none;
            font-weight: bold;
            border-radius: 8px;
            padding: 6px 15px;
            transition: 0.3s;
        }
        .btn-delete-custom:hover { background-color: #c82333; color: #fff; }

        .modal-content { border-radius: 20px; border: none; }
    </style>
</head>
<body class="sb-nav-fixed">
    <nav class="sb-topnav navbar navbar-expand navbar-dark bg-stochem-dark shadow">
        <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle"><i class="fas fa-bars"></i></button>
        <a class="navbar-brand ps-3 fw-bold fs-4" href="Dashboard.html">StoChem <span class="text-info">System</span></a>
        <ul class="navbar-nav ms-auto me-3 me-lg-4">
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" id="navbarDropdown" href="#" role="button" data-bs-toggle="dropdown"><i class="fas fa-user-circle fa-lg text-info"></i></a>
                <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                    <li><a class="dropdown-item text-danger fw-bold" href="login.html" onclick="return confirm('Logout?')">Logout</a></li>
                </ul>
            </li>
        </ul>
    </nav>

    <div id="layoutSidenav">
        <div id="layoutSidenav_nav">
            <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
                <div class="sb-sidenav-menu">
                    <div class="nav">
                <div class="sb-sidenav-menu-heading text-white-50">Core</div>
                        <a class="nav-link" href="Account(Admin).php">
                            <div class="sb-nav-link-icon"><i class="fas fa-users-cog text-info"></i></div>ACCOUNTS
                        </a>
                        <a class="nav-link active text-white" href="Equipment(Admin).php"><div class="sb-nav-link-icon"><i class="fas fa-vials text-info"></i></div>EQUIPMENTS</a>
                        <a class="nav-link" href="Borrowers(admin).php"><div class="sb-nav-link-icon"><i class="fas fa-user-tag text-info"></i></div>BORROWERS</a>
                        <a class="nav-link" href="charts(Admin).php"><div class="sb-nav-link-icon"><i class="fas fa-file-alt text-info"></i></div>REPORTS</a>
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
                    <div class="d-flex justify-content-between align-items-center">
                        <h1 class="mt-4 fw-bold text-navy">Equipment Inventory (Admin)</h1>
                        <div class="mt-4">
                            <button class="btn btn-success shadow-sm rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#addItemModal">
                                <i class="fas fa-plus me-2"></i>Add New Item
                            </button>
                        </div>
                    </div>
                    <hr class="mb-4">

                    <div class="card custom-glass-card mb-4">
                        <div class="stochem-header d-flex justify-content-between align-items-center">
                            <h5 class="mb-0 fw-bold"><i class="fas fa-clipboard-list me-2 text-info"></i>Available Items List</h5>
                        </div>
                        <div class="card-body p-4">
                            <table id="datatablesSimple" class="table table-hover align-middle">
                                <thead>
                                    <tr>
                                        <th>Item Name</th>
                                        <th class="text-center">Quantity</th>
                                        <th class="text-center">Condition</th>
                                        <th class="text-center">Status</th>
                                        <th class="text-center">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="fw-bold text-navy">Mortar and Pestle</td>
                                        <td class="text-center">10</td>
                                        <td class="text-center"><span class="status-pill bg-excellent">Excellent</span></td>
                                        <td class="text-center"><span class="badge bg-success">Active</span></td>
                                        <td class="text-center">
                                            <div class="d-flex justify-content-center gap-2">
                                                <button class="btn-edit-custom d-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#editItemModal">
                                                    <i class="fas fa-edit"></i> Edit
                                                </button>
                                                <button class="btn-delete-custom d-flex align-items-center gap-2" onclick="return confirm('Delete this item?')">
                                                    <i class="fas fa-trash"></i> Delete
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <div class="modal fade" id="addItemModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content shadow-lg">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title fw-bold"><i class="fas fa-plus-circle me-2"></i>Add New Equipment</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form>
                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label class="form-label fw-bold small">Item Name</label>
                            <input type="text" class="form-control" placeholder="e.g. Erlenmeyer Flask" required>
                        </div>
                        <div class="row mb-3">
                            <div class="col-6">
                                <label class="form-label fw-bold small">Quantity</label>
                                <input type="number" class="form-control" placeholder="0" required>
                            </div>
                            <div class="col-6">
                                <label class="form-label fw-bold small">Condition</label>
                                <select class="form-select">
                                    <option>Excellent</option>
                                    <option>Good</option>
                                    <option>Poor</option>
                                </select>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold small">Status</label>
                            <select class="form-select">
                                <option value="Active">Active</option>
                                <option value="Maintenance">Under Maintenance</option>
                                <option value="Archived">Archived</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-success rounded-pill px-4">Save Item</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="editItemModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content shadow-lg">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title fw-bold"><i class="fas fa-edit me-2"></i>Edit Equipment Details</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form>
                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label class="form-label fw-bold small">Item Name</label>
                            <input type="text" class="form-control" value="Mortar and Pestle" required>
                        </div>
                        <div class="row mb-3">
                            <div class="col-6">
                                <label class="form-label fw-bold small">Quantity</label>
                                <input type="number" class="form-control" value="10" required>
                            </div>
                            <div class="col-6">
                                <label class="form-label fw-bold small">Condition</label>
                                <select class="form-select">
                                    <option selected>Excellent</option>
                                    <option>Good</option>
                                    <option>Poor</option>
                                </select>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold small">Status</label>
                            <select class="form-select">
                                <option value="Active" selected>Active</option>
                                <option value="Maintenance">Returned</option>
                                <option value="Archived">Lost</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer border-0">
                        <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary rounded-pill px-4">Update Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js"></script>
    <script>
        window.addEventListener('DOMContentLoaded', event => {
            const datatablesSimple = document.getElementById('datatablesSimple');
            if (datatablesSimple) {
                new simpleDatatables.DataTable(datatablesSimple);
            }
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