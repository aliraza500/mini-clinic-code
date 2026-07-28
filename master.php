<?php
// master.php se connection mil raha hai, agar alag se connect karna ho toh check lagaya hai
if (!isset($conn)) {
    include 'connect.php';
}

// Master ID check kar rha hai jo view_opd se pass hui thi
$doctor_id = isset($_GET['id']) ? $_GET['id'] : 0;
?>

<div class="table-responsive">
    <h4 class="mb-3">Doctor's Appointments Ledger</h4>
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>#</th>
                <th>Token No</th>
                <th>Patient Name</th>
                <th>Father Name</th>
                <th>Fee Charged</th>
                <th>Date</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // FIX: opd.opdid -> id, opd.amount -> total_opd aur filter doctor_id se lagaya hai
            $query = "SELECT opd.id, opd.token_no, opd.patient, opd.father, opd.total_opd, opd.date, opd.status 
                      FROM `opd` 
                      WHERE opd.doctorid = '$doctor_id'";
            
            $result = mysqli_query($conn, $query);

            if ($result && mysqli_num_rows($result) > 0) {
                while ($appointment = mysqli_fetch_array($result)) {
                    ?>
                    <tr>
                        <td><?= $appointment['id'] ?></td>
                        <td><?= $appointment['token_no'] ?></td>
                        <td><?= $appointment['patient'] ?></td>
                        <td><?= $appointment['father'] ?></td>
                        <td>Rs. <?= $appointment['total_opd'] ?></td>
                        <td><?= $appointment['date'] ?></td>
                        <td>
                            <?php if ($appointment['status'] == "Approve") {
                                echo "<span class='badge bg-success'>Approve</span>";
                            } else {
                                echo "<span class='badge bg-warning'>Pending</span>";
                            } ?>
                        </td>
                    </tr>
                    <?php
                }
            } else {
                echo "<tr><td colspan='7' class='text-center'>Is Doctor Ka Koi Appointment Data Nahi Mila!</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>


<?php

include 'footer.php';

?>


<!-- 

Master File kya hai?

Master file ya reporting ka yeh hissa (jaise wo ledger table hai) is maqsad ke liye hota hai ke yeh dekha ja sake ke kis doctor ne kitne aur kis kis ke appointments/tokens liye hain, kiski fee kitni aayi hai, aur kiska status pending ya complete hai.

-->