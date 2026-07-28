
<?php

include 'connect.php';

//login secure kr rha hau url access nahi hoga logout k bad
if(!isset($_SESSION['uid'])){
    header('Location: index.php');
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OPD report</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <?php include 'header.php' ?>
    <div class="container mt-4">
        <form action="opd_report.php" method="post" class="row g-3 mb-4">
            <div class="col-md-4">
                <input type="date" name="start" class="form-control" required> 
            </div>
            <div class="col-md-4">
                <input type="date" name="end" class="form-control" required> 
            </div>
            <div class="col-md-4">
                <input type="submit" name="btnReport" value="Generate Report" class="btn btn-primary w-100"> 
            </div>
        </form>

        <table class="table table-bordered table-striped">
         <thead>
            <tr>
                <th>Token#</th>
                <th>Patient</th>
                <th>Doctor</th>
                <th>Contact</th>
                <th>Fee</th>
                <th>Date</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
         </thead>
         <tbody>
             <?php
          if(isset($_POST['btnReport'])){

            $start = $_POST['start'];
            $end = $_POST['end'];

            $total_fees = 0;

            // FIX: opd.opdid ko opd.id kiya aur opd.amount ko opd.total_opd kiya
            $sql = "SELECT opd.id, opd.patient, doctors.name as 'doctor_name', opd.token_no, opd.contact, opd.total_opd, opd.status, opd.date
                    FROM opd
                    INNER JOIN doctors ON doctors.doctorid = opd.doctorid
                    WHERE opd.date BETWEEN '$start' AND '$end'";

            $result = mysqli_query($conn, $sql);

            if($result && mysqli_num_rows($result) > 0){
                while($opdData = mysqli_fetch_array($result)){
                    
                    // FIX: amount ki jagah total_opd plus hoga
                    $total_fees = $total_fees + $opdData['total_opd'];
                    ?>

                    <tr>
                         <td><?= $opdData['token_no'] ?>    </td>
                         <td><?= $opdData['patient']  ?>     </td>
                         <td><?= $opdData['doctor_name'] ?> </td>
                         <td><?= $opdData['contact'] ?>     </td>
                         <td><?= $opdData['total_opd'] ?>   </td>
                         <td><?= $opdData['date'] ?>        </td>
                        
                         <td>
                            <?php if($opdData['status'] == "Approve")
                            {
                                echo "<span class='badge bg-success'>Approve</span>";
                            }
                            else
                                {
                                 echo "<span class='badge bg-warning'>Pending</span>";
                            } ?>
                         </td>
                         <td>
                            <?php 
                             if($opdData['status'] == "Pending"){
                                ?>
                                 <a href="view_opd.php?approveid=<?= $opdData['id'] ?>" onClick="return confirm('Are you sure you want to approve?')" ><span class="fa fa-check text-primary"></span></a>
                                <?php
                             }
                            ?>
                            <a href="edit_opd.php?id=   <?= $opdData['id'] ?>"><span class="fa fa-edit text-info"></span></a>
                            <a href="view_opd.php?delid=<?= $opdData['id'] ?>" onClick="return confirm('Are you sure you want to delete?')" ><span class="fa fa-trash text-danger"></span></a>
                            <a href="print_token.php?id=<?= $opdData['id'] ?>"><span class="fa fa-print text-success"></span></a>
                         </td>
                    </tr>
                    <?php
                }
            } else {
                echo "<tr><td colspan='8' class='text-center'>No Records Found For Selected Dates!</td></tr>";
            }
            ?>
         </tbody>
         <tfoot>
            <tr>
                <td colspan="4" class="text-end font-weight-bold"><strong>Total Fees Summary:</strong></td>
                <td colspan="4"><strong>Rs. <?= $total_fees ?></strong></td>
            </tr>
         </tfoot>
         <?php
         }
        ?>
        </table>
    </div>
</body>
</html>


<?php

include 'footer.php';

?>