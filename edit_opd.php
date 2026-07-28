<?php

include 'connect.php';

if(!isset($_SESSION['uid'])){
    header('Location: index.php');
}

// URL se appointment ki ID nikalna
$id = isset($_GET['id']) ? $_GET['id'] : 0;

// Agar ID galat ho toh wapas bhej dein
if($id == 0){
    header('Location: view_opd.php');
    exit();
}

// 1. UPDATE CODE: Jab form submit ho
if(isset($_POST['btnUpdate'])){
    $patient    = $_POST['patient'];
    $father     = $_POST['father'];
    $gender     = $_POST['gender'];
    $contact    = $_POST['contact'];
    $token_no   = $_POST['token_no'];
    $doctorid   = $_POST['doctorid'];
    $total_opd  = $_POST['total_opd'];
    $date       = $_POST['date'];
    $status     = $_POST['status'];

    // Naye table columns (id, total_opd) ke mutabik update query
    $updateQuery = "UPDATE `opd` SET 
                    patient   = '$patient', 
                    father    = '$father', 
                    gender    = '$gender', 
                    contact   = '$contact', 
                    token_no  = '$token_no', 
                    doctorid  = '$doctorid', 
                    total_opd = '$total_opd', 
                    date      = '$date',
                    status    = '$status'
                    WHERE id  = '$id'";

    if(mysqli_query($conn, $updateQuery)){
        echo "<script> alert('Appointment Updated Successfully'); 
        window.location.href='view_opd.php' </script>";
    } else {
        echo "<script> alert('Update Failed: " . mysqli_error($conn) . "'); </script>";
    }
}

// 2. FETCH CODE: Form mein purana data pehle se show karne ke liye
$selectQuery = "SELECT * FROM `opd` WHERE id = '$id'";
$result = mysqli_query($conn, $selectQuery);
$opdData = mysqli_fetch_array($result);

if(!$opdData){
    die("<div class='container mt-5'>
    <div class='alert alert-danger'>Record Not Found!</div>
    </div>");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Appointment</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <?php include 'header.php' ?>

    <div class="container mt-4 mb-5">
        <div class="card">
            <div class="card-header bg-info text-white">
                <h4>Edit Appointment (Token:
             <?= htmlspecialchars($opdData['token_no']) ?>)
                </h4>
            </div>
            <div class="card-body">
                <form action="edit_opd.php?id=<?= $id ?>" method="post" class="row g-3">
                    
                    <div class="col-md-6">
        <label class="form-label font-weight-bold">Patient Name</label>
                        <input type="text" name="patient" class="form-control" 
        value="<?= htmlspecialchars($opdData['patient']) ?>" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Father Name</label>
                        <input type="text" name="father" class="form-control" 
         value="<?= htmlspecialchars($opdData['father']) ?>" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Gender</label>
                        <select name="gender" class="form-select" required>
                            <option value="Male" 
        <?= $opdData['gender'] == 'Male' ? 'selected' : '' ?>>Male</option>
                            <option value="Female"
        <?= $opdData['gender'] == 'Female' ? 'selected' : '' ?>>Female</option>
                            <option value="Other" 
        <?= $opdData['gender'] == 'Other' ? 'selected' : '' ?>>Other</option>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Contact</label>
                        <input type="text" name="contact" class="form-control" 
        value="<?= htmlspecialchars($opdData['contact']) ?>" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Token Number</label>
                        <input type="text" name="token_no" class="form-control" value="<?= htmlspecialchars($opdData['token_no']) ?>" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Select Doctor</label>
                    <select name="doctorid" class="form-select" required>
                            <?php
                            // Doctors list nikalna takay dropdown ban sake
                            $docQuery = "SELECT doctorid, name, speciality FROM doctors";
                            $docResult = mysqli_query($conn, $docQuery);
                            while($doc = mysqli_fetch_array($docResult)){
                                $selected = ($doc['doctorid'] == $opdData['doctorid']) ? 'selected' : '';
                                echo "<option value='".$doc['doctorid']."' $selected>".$doc['name']." (".$doc['speciality'].")</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Fee (Rs.)</label>
                        <input type="number" name="total_opd" class="form-control" 
        value="<?= htmlspecialchars($opdData['total_opd']) ?>" required>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Status</label>
                 <select name="status" class="form-select" required>
                            <option value="Pending" 
            <?= $opdData['status'] == 'Pending' ? 'selected' : '' ?>>Pending</option>
                            <option value="Approve"
             <?= $opdData['status'] == 'Approve' ? 'selected' : '' ?>>Approve</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Date</label>
                        <input type="date" name="date" class="form-control"
         value="<?= htmlspecialchars($opdData['date']) ?>" required>
                    </div>

                <div class="col-12 mt-4">
            <button type="submit" name="btnUpdate" 
                class="btn btn-success px-4">
                Update Appointment
            </button>
                        <a href="view_opd.php" class="btn btn-secondary px-4">Cancel</a>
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