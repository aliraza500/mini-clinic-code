<?php
include 'connect.php';

if (!isset($_SESSION['uid'])) {
    header('Location: index.php');
    exit();
}

if (isset($_POST['btnAddStaff'])) {
    $name    = mysqli_real_escape_string($conn, $_POST['name']);
    $role    = mysqli_real_escape_string($conn, $_POST['role']);
    $contact = mysqli_real_escape_string($conn, $_POST['contact']);
    $salary  = mysqli_real_escape_string($conn, $_POST['salary']);

    // FIX: Ab data seedha 'staff' table mein jayega
    $sql = "INSERT INTO `staff` (`name`, `role`, `contact`, `salary`) VALUES ('$name', '$role', '$contact', '$salary')";

    if (mysqli_query($conn, $sql)) {
        echo "<script> alert('Staff Member Added Successfully!'); window.location.href='demoreport.php'; </script>";
    } else {
        echo "<script> alert('Database Error: " . mysqli_error($conn) . "'); </script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Clinic Staff</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body class="bg-light">
    <?php include 'header.php' ?>
    <div class="container mt-5">
        <div class="card mx-auto shadow-sm" style="max-width: 550px; border-radius: 12px;">
            <div class="card-header bg-primary text-white p-3">
                <h5 class="mb-0"><i class="fa-solid fa-user-plus me-2"></i>Add Clinic Staff Member</h5>
            </div>
            <div class="card-body p-4">
                <form action="add_staff.php" method="post" class="row g-3">
                    <div class="col-12">
                        <label class="form-label font-weight-bold">Full Name</label>
                        <input type="text" name="name" class="form-control" placeholder="Enter full name" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Role / Designation</label>
                        <select name="role" class="form-select" required>
                            <option value="Receptionist">Receptionist</option>
                            <option value="Compounder">Compounder</option>
                            <option value="Nurse">Nurse</option>
                            <option value="Manager">Manager</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Contact Number</label>
                        <input type="text" name="contact" class="form-control" placeholder="03xxxxxxxxx" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Monthly Salary</label>
                        <input type="number" name="salary" class="form-control" placeholder="Enter salary amount" required>
                    </div>
                    <div class="col-12 mt-4 d-flex gap-2">
                        <button type="submit" name="btnAddStaff" class="btn btn-primary flex-grow-1 py-2">Save Staff</button>
                        <a href="demoreport.php" class="btn btn-secondary px-4">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>

</html>


<?php

include 'footer.php';

?>