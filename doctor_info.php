<?php
// Agar yeh page direct khule toh connection include karega, master.php ke andar safely chalega
if (!isset($conn)) {
    include 'connect.php';
}

// URL se Doctor ki ID grab karna, agar na ho toh safety ke liye 0 set karna
$id = isset($_GET['id']) ? $_GET['id'] : 0;

if ($id > 0) {
    $sql = "SELECT * FROM `doctors` WHERE doctorid = '$id'";
    $rs = mysqli_query($conn, $sql);
    $doctorData = mysqli_fetch_array($rs);
}
?>

<div class="card shadow-sm border-0 mb-4">
    <div class="card-header bg-dark text-white">
        <h5 class="mb-0"><i class="fa-solid fa-user-doctor me-2"></i>Doctor Profile Details</h5>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-3">Doctor Name</th>
                    <th>Available Timing / Days</th>
                    <th>Consultation Fee</th>
                </tr>
            </thead>
            <tbody>
                <?php if (isset($doctorData) && $doctorData): ?>
                    <tr>
                        <td class="ps-3"><strong>Dr. <?= htmlspecialchars($doctorData['name']) ?></strong></td>
                        <td><span class="badge bg-info text-dark"><?= htmlspecialchars($doctorData['day_timing']) ?></span></td>
                        <td class="text-primary font-weight-bold"><strong>Rs. <?= number_format($doctorData['fee']) ?></strong></td>
                    </tr>
                <?php else: ?>
                    <tr>
                        <td colspan="3" class="text-center text-muted py-3">No doctor selected or record not found!</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php

include 'footer.php';

?>