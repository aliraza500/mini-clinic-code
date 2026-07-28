<?php

include 'connect.php';

// Check karein ke URL mein 'id' mojood hai ya nahi
if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id = $_GET['id'];

    $sql = "select * from opd where doctorid = '$id'";
    $rs = mysqli_query($conn, $sql);
    
    // Check karein ke query execute ho gayi hai aur record mil gaya hai
    if ($rs && mysqli_num_rows($rs) > 0) {
        $patientData = mysqli_fetch_array($rs);
    } else {
        $patientData = null;
    }

} else {
    $patientData = null;
}

?>

<table class="table">
    <tr>
        <th>Name</th>
        <th>Father</th>
        <th>Contact</th>
    </tr>
    <?php if (!empty($patientData)): ?>
        <tr>
            <td><?= htmlspecialchars($patientData['patient']) ?></td>
            <td><?= htmlspecialchars($patientData['father']) ?></td>
            <td><?= htmlspecialchars($patientData['contact']) ?></td>
        </tr>
    <?php else: ?>
        <tr>
            <td colspan="3">record not found</td>
        </tr>
    <?php endif; ?>
</table>


<?php

include 'footer.php';

?>