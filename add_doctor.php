<?php

include 'connect.php';

if(!isset($_SESSION['uid'])){
    header('Location: index.php');
}

// PHP Code ko HTML se pehle chalana behtar hota hai taake redirect sahi se kaam kare
if(isset($_POST['btnAdd'])){

    $name         = $_POST['name'];
    $education    = $_POST['education'];
    $speciality   = $_POST['speciality'];
    $days_timing  = $_POST['days_timing'];
    $fee          = $_POST['fee'];

    // FIX: Aapke database table ke mutabik columns ke naam 'day_timing' aur 'status' daal diye hain (status default 1 rakha hai)
    $sql = "INSERT INTO `doctors` (`name`, `education`, `speciality`, `day_timing`, `fee`, `status`) 
            VALUES ('$name', '$education', '$speciality', '$days_timing', '$fee', '1')";

    $query = mysqli_query($conn, $sql);

    if($query){
        echo "<script> alert('Doctor Added Successfully'); window.location.href='view_doctor.php'; </script>";
    }else{
        // Agar fail ho toh actual error screen par show ho jaye debug karne ke liye
        echo "<script> alert('Doctor Not Added! Error: " . mysqli_error($conn) . "'); </script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Doctor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <?php include 'header.php' ?>

    <div class="container mt-4">
        <div class="card max-auto" style="max-width: 600px; margin: 0 auto;">
            <div class="card-header bg-primary text-white">
                <h4>Add New Doctor</h4>
            </div>
            <div class="card-body">
                <form action="add_doctor.php" method="post" class="row g-3">
                    <div class="col-12">
                        <label class="form-label font-weight-bold">Doctor Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    
                    <div class="col-12">
                        <label class="form-label">Education / Degree</label>
                        <input type="text" name="education" class="form-control" required>
                    </div>
                    
                    <div class="col-12">
                        <label class="form-label">Speciality</label>
                        <input type="text" name="speciality" class="form-control" required>
                    </div>
                    
                    <div class="col-md-6">
                        <label class="form-label">Days / Timings</label>
                        <input type="text" name="days_timing" class="form-control" placeholder="e.g. 10 am" required>
                    </div>
                    
                    <div class="col-md-6">
                        <label class="form-label">Consultation Fee</label>
                        <input type="number" name="fee" class="form-control" required>
                    </div>
                    
                    <div class="col-12 mt-3">
                        <input type="submit" name="btnAdd" value="Add Doctor" class="btn btn-primary w-100">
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

 
