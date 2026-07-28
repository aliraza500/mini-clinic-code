<?php
include 'connect.php';

if(!isset($_SESSION['uid'])){
    header('Location: index.php');
    exit();
}

// EXPORT TO CSV CODE
if(isset($_GET['export']) && $_GET['export'] == 'csv'){
    $filename = "Staff_Salary_Report_" . date('Y-m-d') . ".csv";
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=' . $filename);
    
    $output = fopen('php://output', 'w');
    fputcsv($output, array('ID', 'Staff Name', 'Role / Designation', 'Salary (Rs.)'));
    
    // FIX: CSV export mein bhi sequence 1, 2, 3, 4 kar di hai
    $query = "SELECT id, name, role, salary FROM `staff` ORDER BY id ASC";
    $result = mysqli_query($conn, $query);
    
    while($row = mysqli_fetch_assoc($result)){
        fputcsv($output, array($row['id'], $row['name'], $row['role'], $row['salary']));
    }
    
    fclose($output);
    exit();
}

// UPDATE CODE
if(isset($_POST['btnUpdateSalary'])){
    $user_id = $_POST['user_id'];
    $name    = mysqli_real_escape_string($conn, $_POST['name']);
    $role    = mysqli_real_escape_string($conn, $_POST['role']);
    $salary  = mysqli_real_escape_string($conn, $_POST['salary']);

    $updateQuery = "UPDATE `staff` SET name = '$name', role = '$role', salary = '$salary' WHERE id = '$user_id'";
    
    if(mysqli_query($conn, $updateQuery)){
        echo "<script> alert('Staff Record Updated Successfully'); window.location.href='demoreport.php'; </script>";
    } else {
        echo "<script> alert('Error: " . mysqli_error($conn) . "'); </script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff & Salary Report</title>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        .report-header { background: linear-gradient(135deg, #1e3c72, #2a5298); color: white; border-radius: 8px; padding: 20px; margin-bottom: 25px; }
        .table-card { border: none; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); background: white; }
        .font-weight-bold { font-weight: bold; }
        /* FIX: Light Gray Color for Role Badge */
        .badge-role { background-color: #f8f9fa; color: #495057; padding: 6px 14px; border-radius: 4px; font-weight: 600; border: 1px solid #dee2e6; font-size: 14px; }
    </style>
</head>
<body>
    
    <?php include 'header.php' ?>

    <div class="container mt-4">
        <div class="report-header d-flex justify-content-between align-items-center shadow-sm">
            <div>
                <h3 class="mb-1"><i class="fa-solid fa-money-check-dollar me-2"></i>Staff Salary Report</h3>
                <p class="mb-0 text-white-50">Manage clinic staff members financial data</p>
            </div>
            <div>
                <a href="add_staff.php" class="btn btn-success me-2"><i class="fa-solid fa-plus me-1"></i> Add New Staff</a>
                <a href="demoreport.php?export=csv" class="btn btn-light text-primary font-weight-bold shadow-sm">
                    <i class="fa-solid fa-file-csv me-2"></i>Download CSV Report
                </a>
            </div>
        </div>

        <div class="card table-card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 text-center">
                        <thead class="table-light">
                            <tr>
                                <th width="10%">#</th>
                                <th width="30%" class="text-start ps-4">Staff Name</th>
                                <th width="20%">Role</th>
                                <th width="20%">Salary</th>
                                <th width="20%">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            // FIX: ORDER BY id ASC kiya hai taake sequence 1, 2, 3, 4 chale
                            $query = "SELECT id, name, role, salary FROM `staff` ORDER BY id ASC";
                            $result = mysqli_query($conn, $query);

                            if($result && mysqli_num_rows($result) > 0){
                                while($row = mysqli_fetch_array($result)){
                                    ?>
                                    <tr>
                                        <td><strong><?= $row['id'] ?></strong></td>
                                        <td class="text-start ps-4"><strong><?= htmlspecialchars($row['name']) ?></strong></td>
                                        <td>
                                            <span class="badge-role">
                                                <?= !empty($row['role']) ? htmlspecialchars($row['role']) : 'Staff' ?>
                                            </span>
                                        </td>
                                        <td class="text-success font-weight-bold"><strong>Rs. <?= number_format($row['salary']) ?></strong></td>
                                        <td>
                                            <button type="button" class="btn btn-outline-primary btn-sm px-3 btn-edit" 
                                                    data-id="<?= $row['id'] ?>" 
                                                    data-name="<?= htmlspecialchars($row['name']) ?>" 
                                                    data-role="<?= htmlspecialchars($row['role']) ?>" 
                                                    data-salary="<?= $row['salary'] ?>"
                                                    data-toggle="modal" data-target="#editSalaryModal">
                                                <i class="fa-solid fa-pen-to-square me-1"></i> Edit
                                            </button>
                                        </td>
                                    </tr>
                                    <?php
                                }
                            } else {
                                echo "<tr><td colspan='5' class='text-center py-4 text-muted'>No staff records found. Click 'Add New Staff' to add data.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="editSalaryModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title"><i class="fa-solid fa-user-pen me-2"></i>Edit Staff Information</h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="demoreport.php" method="post">
                    <div class="modal-body text-left" style="text-align: left;">
                        <input type="hidden" name="user_id" id="modal_user_id">
                        
                        <div class="form-group mb-3">
                            <label class="font-weight-bold">Staff Name</label>
                            <input type="text" name="name" id="modal_name" class="form-control" required>
                        </div>

                        <div class="form-group mb-3">
                            <label class="font-weight-bold">Role / Designation</label>
                            <select name="role" id="modal_role" class="form-control" required>
                                <option value="Receptionist">Receptionist</option>
                                <option value="Compounder">Compounder</option>
                                <option value="Nurse">Nurse</option>
                                <option value="Manager">Manager</option>
                                <option value="Staff">Staff</option>
                            </select>
                        </div>
                        
                        <div class="form-group mb-3">
                            <label class="font-weight-bold">Salary Amount</label>
                            <input type="number" name="salary" id="modal_salary" class="form-control" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" name="btnUpdateSalary" class="btn btn-success px-4">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const editButtons = document.querySelectorAll('.btn-edit');
            editButtons.forEach(button => {
                button.addEventListener('click', function() {
                    document.getElementById('modal_user_id').value = this.getAttribute('data-id');
                    document.getElementById('modal_name').value = this.getAttribute('data-name');
                    document.getElementById('modal_role').value = this.getAttribute('data-role') || 'Staff';
                    document.getElementById('modal_salary').value = this.getAttribute('data-salary');
                });
            });
        });
    </script>
</body>
</html>

<?php

include 'footer.php';

?>