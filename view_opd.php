<?php

include 'connect.php';

if(!isset($_SESSION['uid'])){
    header('Location: index.php');
}

// appointment ya opd approve ka code (id update check)
if(isset($_GET['approveid'])){
    $approveid = $_GET['approveid'];
    $query = "update opd set status = 'Approve' where id = '$approveid'";
    if(mysqli_query($conn, $query)){
        echo "<script> alert('Appointment Approved'); window.location.href='view_opd.php' </script>";
    }
}

// appointment delete code (id check)
if(isset($_GET['delid'])){
    $delid = $_GET['delid'];
    $query = "delete from opd where id = '$delid'";
    if(mysqli_query($conn, $query)){
        echo "<script> alert('Appointment Successfully Deleted'); window.location.href='view_opd.php' </script>";
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View OPD</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <?php include 'header.php' ?>

    <div class="container mt-4">
    <a href="add_opd.php" class="btn btn-primary mb-2">Add New Appointment</a>
      <table class="table table-bordered table-striped">
         <thead>
            <tr>
                <th>#</th>
                <th>Token No</th>
                <th>Doctor</th>
                <th>Patient/Father</th>
                <th>Fee</th>
                <th>Date</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
         </thead>
         <tbody>
            <?php
            // Query bilkul aapke naye table (id aur total_opd) ke mutabik hai
            // INNER JOIN ki jagah LEFT JOIN laga diya hai taake data laazmi show ho
            $query = "SELECT opd.id, opd.doctorid, doctors.name, doctors.speciality, 
                      doctors.fee, opd.patient, opd.father, opd.token_no, opd.date, 
                      opd.total_opd, opd.status 
                      FROM `opd` LEFT JOIN doctors ON doctors.doctorid = opd.doctorid";
            $result = mysqli_query($conn, $query);
            
            if($result && mysqli_num_rows($result) > 0){
                while($opd = mysqli_fetch_array($result)){
                    ?>
                    <tr>
                        <td><?= $opd['id'] ?></td>
                        <td><?= $opd['token_no'] ?></td>
                        <td><?= $opd['name'] ?? 'N/A' ?> - <?= $opd['speciality'] ?? 'N/A' ?>  </td>
                        <td><?= $opd['patient'] ?>/<?= $opd['father'] ?></td>
                        
                        <td><?= $opd['total_opd'] ?></td>
                        
                        <td><?= $opd['date'] ?></td>
                        <td>
                            <?php  if($opd['status'] == "Approve"){
                                echo "<span class='badge bg-success'>Approve</span>";
                            }else{
                                 echo "<span class='badge bg-warning'>Pending</span>";
                            } ?>
                        </td>
                        <td>
                            <?php 
                             if($opd['status'] != "Approve"){
                                ?>
                                 <a href="view_opd.php?approveid=<?= $opd['id'] ?>" onClick="return confirm('Are you sure you want to approve?')" ><span class="fa fa-check text-primary"></span></a>
                                <?php
                             }
                            ?>
                            <a href="edit_opd.php?id=<?= $opd['id'] ?>"><span class="fa fa-edit text-info"></span></a>
                            <a href="view_opd.php?delid=<?= $opd['id'] ?>" onClick="return confirm('Are you sure you want to delete?')" ><span class="fa fa-trash text-danger"></span></a>
                            <a href="print_token.php?id=<?= $opd['id'] ?>"><span class="fa fa-print text-success"></span></a>
                        
                            <a href="master.php?id=<?= $opd['doctorid'] ?>" class="btn btn-warning btn-sm" >Master File</a>
                        </td>
                    </tr>
                    <?php
                }
            } else {
                echo "<tr><td colspan='8' class='text-center'>No Records Found!</td></tr>";
            }
            ?>
         </tbody>
      </table>

    </div>
</body>
</html>

<?php

include 'footer.php';

?>