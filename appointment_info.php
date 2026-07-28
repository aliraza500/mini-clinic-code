<?php

include 'connect.php';

// Security ke liye id ko integer mein convert karein ya prepare statement use karein
$id = intval($_GET['id']);

$sql = "SELECT * FROM opd WHERE doctorid = '$id'";
$rs = mysqli_query($conn, $sql);
?>

<table class="table">
    <tr>
        <th>Token No</th>
        <th>Date</th>
        <th>Fee</th>
        <th>Status</th>
    </tr>
    <?php 
    // Agar multiple rows aa sakti hain toh while loop lagayein
    while ($opdData = mysqli_fetch_array($rs)) { 
    ?>
    <tr>
        <td><?= htmlspecialchars($opdData['token_no']) ?></td>
        <td><?= htmlspecialchars($opdData['date']) ?></td>
        <td><?= htmlspecialchars($opdData['amount']) ?></td>
        <td><?= htmlspecialchars($opdData['status']) ?></td>
    </tr>
    <?php } ?>
</table>

<?php

include 'footer.php';

?>