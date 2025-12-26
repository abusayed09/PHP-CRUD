<?php include 'Connection.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body { background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%); min-height: 100vh; font-family: 'Segoe UI', sans-serif; padding: 40px 0; }
        .main-card { max-width: 600px; margin: auto; border: none; border-radius: 20px; overflow: hidden; box-shadow: 0 15px 35px rgba(0,0,0,0.1); background: #fff; }
        .header-section { background: #4e73df; padding: 25px; text-align: center; color: white; }
        .form-body { padding: 30px; }
        .input-group-text { background-color: #f8f9fa; color: #4e73df; border-right: none; }
        .form-control, .form-select { border-left: none; padding: 10px; }
        .btn-save { background: #4e73df; border: none; padding: 12px; font-weight: 600; border-radius: 10px; transition: 0.3s; }
        .btn-save:hover { background: #2e59d9; transform: translateY(-2px); }
    </style>
</head>
<body>

<div class="container">
    <div class="main-card">
        <div class="header-section">
            <i class="fas fa-user-graduate fa-3x mb-2"></i>
            <h2 class="fw-bold m-0">Student Enrollment</h2>
            <p class="small text-white-50">Please fill in the details below</p>
        </div>
        
        <div class="form-body">
            <form action="" method="POST">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label small fw-bold">First Name</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-user"></i></span>
                            <input type="text" name="firstname" class="form-control" placeholder="Enter Your First Name" required>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label small fw-bold">Last Name</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-user-tag"></i></span>
                            <input type="text" name="lastname" class="form-control" placeholder="Enter Your Last Name" required>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold">Email Address</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                        <input type="email" name="email" class="form-control" placeholder="example@mail.com" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-7 mb-3">
                        <label class="form-label small fw-bold">Phone Number</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-phone"></i></span>
                            <input type="text" name="phone" class="form-control" placeholder="+880 1XXX-XXXXXX">
                        </div>
                    </div>
                    <div class="col-md-5 mb-3">
                        <label class="form-label small fw-bold">Age</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-birthday-cake"></i></span>
                            <input type="number" name="age" class="form-control" placeholder="Enter Your Age">
                        </div>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-6 mb-3">
                        <label class="form-label small fw-bold">Gender</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-venus-mars"></i></span>
                            <select name="gender" class="form-select">
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label small fw-bold">Department</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-book"></i></span>
                            <select name="dept" class="form-select">
                                <option value="CSE">CSE</option>
                                <option value="EEE">EEE</option>
                                <option value="BBA">BBA</option>
                                <option value="English">English</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" name="save_btn" class="btn btn-primary btn-save">
                        <i class="fas fa-check-circle me-2"></i> Register Student
                    </button>
                    <a href="./view.php" class="btn btn-outline-secondary py-2 border-0">
                        <i class="fas fa-arrow-right me-1"></i> Go to Student List
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php
if(isset($_POST['save_btn'])){
    $fname = $_POST['firstname'];
    $lname = $_POST['lastname'];
    $age   = $_POST['age'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $gender= $_POST['gender'];
    $dept  = $_POST['dept'];

    $query = "INSERT INTO student(`First Name`, `Last Name`, `Age`, `Email`, `Phone`, `Gender`, `Department`) 
              VALUES ('$fname', '$lname', '$age', '$email', '$phone', '$gender', '$dept')";
    
    $data = mysqli_query($con, $query);

    if($data){
        echo "<script>alert('Student Registered Successfully!');</script>";
    } else {
        echo "<div class='alert alert-danger'>Error: " . mysqli_error($con) . "</div>";
    }
}
?>

</body>
</html>