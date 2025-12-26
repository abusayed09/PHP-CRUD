<?php 
include 'Connection.php';

if(isset($_GET['id'])) {
    $id = $_GET['id'];
    $fetch_query = "SELECT * FROM student WHERE id = '$id'";
    $data = mysqli_query($con, $fetch_query);
    $row = mysqli_fetch_array($data);
} else {
    header("Location: view.php"); 
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Student</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background: #f4f7f6; padding: 50px 0; }
        .update-card { max-width: 600px; margin: auto; background: white; border-radius: 15px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); border: none; }
        .card-header { background: #f39c12; color: white; border-radius: 15px 15px 0 0 !important; text-align: center; padding: 20px; }
        .form-label { font-weight: 600; font-size: 0.9rem; color: #555; }
        .input-group-text { background: #fffbe6; color: #f39c12; }
    </style>
</head>
<body>

<div class="container">
    <div class="card update-card">
        <div class="card-header">
            <h3><i class="fas fa-user-pen me-2"></i>Edit Student Information</h3>
        </div>
        <div class="card-body p-4">
            <form action="" method="POST">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">First Name</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-user"></i></span>
                            <input type="text" name="firstname" value="<?php echo $row['First Name']; ?>" class="form-control" required>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Last Name</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-user-tag"></i></span>
                            <input type="text" name="lastname" value="<?php echo $row['Last Name']; ?>" class="form-control" required>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                        <input type="email" name="email" value="<?php echo $row['Email']; ?>" class="form-control">
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Phone</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-phone"></i></span>
                            <input type="text" name="phone" value="<?php echo $row['Phone']; ?>" class="form-control">
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Age</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-calendar"></i></span>
                            <input type="number" name="age" value="<?php echo $row['Age']; ?>" class="form-control">
                        </div>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Gender</label>
                        <select name="gender" class="form-select">
                            <option value="Male" <?php if($row['Gender'] == 'Male') echo 'selected'; ?>>Male</option>
                            <option value="Female" <?php if($row['Gender'] == 'Female') echo 'selected'; ?>>Female</option>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Department</label>
                        <select name="dept" class="form-select">
                            <option value="CSE" <?php if($row['Department'] == 'CSE') echo 'selected'; ?>>CSE</option>
                            <option value="EEE" <?php if($row['Department'] == 'EEE') echo 'selected'; ?>>EEE</option>
                            <option value="BBA" <?php if($row['Department'] == 'BBA') echo 'selected'; ?>>BBA</option>
                        </select>
                    </div>
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" name="update_btn" class="btn btn-warning fw-bold py-2">Update Records</button>
                    <a href="view.php" class="btn btn-light border py-2">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php
if(isset($_POST['update_btn'])){
    $fname  = $_POST['firstname'];
    $lname  = $_POST['lastname'];
    $email  = $_POST['email'];
    $phone  = $_POST['phone'];
    $age    = $_POST['age'];
    $gender = $_POST['gender'];
    $dept   = $_POST['dept'];
    
    $update_query = "UPDATE student SET 
        `First Name` = '$fname', 
        `Last Name` = '$lname', 
        `Email` = '$email',
        `Phone` = '$phone',
        `Age` = '$age', 
        `Gender` = '$gender',
        `Department` = '$dept' 
        WHERE id = '$id'";

    $result = mysqli_query($con, $update_query);

    if($result){
        echo "<script>
            alert('Data Updated Successfully!');
            window.location.href='view.php';
        </script>";
    } else {
        echo "<div class='alert alert-danger mt-3 text-center'>Error: " . mysqli_error($con) . "</div>";
    }
}
?>

</body>
</html>