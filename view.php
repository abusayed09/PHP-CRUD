<?php include 'Connection.php' ; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View All Student Records</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body { background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%); min-height: 100vh; font-family: 'Segoe UI', sans-serif; padding: 40px 0; }
        .container-fluid { max-width: 1200px; background: #fff; padding: 30px; border-radius: 20px; box-shadow: 0 15px 35px rgba(0,0,0,0.1); }
        .table-title { border-bottom: 2px solid #f0f2f5; padding-bottom: 20px; margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; }
        .table thead { background-color: #4e73df; color: white; white-space: nowrap; }
        .btn-edit { color: #4e73df; background: #eaecf4; border: none; padding: 6px 12px; border-radius: 8px; transition: 0.3s; text-decoration: none; font-weight: 500; }
        .btn-edit:hover { background: #4e73df; color: white; }
        .badge-info { background: #36b9cc; color: white; padding: 5px 10px; border-radius: 50px; font-size: 0.8rem; }
        .badge-dept { background: #1cc88a; color: white; padding: 5px 10px; border-radius: 5px; font-size: 0.8rem; }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="table-title">
        <h3 class="m-0 text-primary"><i class="fas fa-database me-2"></i>Student Directory</h3>
        <a href="./index.php" class="btn btn-outline-primary fw-bold">
            <i class="fas fa-plus-circle me-1"></i> Add New Student
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle text-center">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Full Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Age</th>
                    <th>Gender</th>
                    <th>Department</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $query = "SELECT * FROM student";
                $data = mysqli_query($con ,$query);
                $result = mysqli_num_rows($data);

                if($result){
                    while($row = mysqli_fetch_array($data)){
                        ?>
                        <tr>
                            <td class="text-muted small">#<?php echo $row['Id']; ?></td>
                            <td class="fw-bold">
                                <?php echo $row['First Name'] . " " . $row['Last Name']; ?>
                            </td>
                            <td><i class="fas fa-envelope-open text-muted me-1"></i> <?php echo $row['Email']; ?></td>
                            <td><i class="fas fa-phone-alt text-muted me-1"></i> <?php echo $row['Phone']; ?></td>
                            <td><span class="badge rounded-pill bg-danger"><?php echo $row['Age']; ?></span></td>
                            <td><span class="badge-info"><?php echo $row['Gender']; ?></span></td>
                            <td><span class="badge-dept"><?php echo $row['Department']; ?></span></td>
                            <td> 
                                <a href="update.php?id=<?php echo $row['Id']; ?>" class="btn-edit">
                                    <i class="fas fa-user-pen me-1"></i> Edit
                                </a> 
                            </td>
                            <td>
                                <a href="delete.php?id=<?php echo $row['Id']; ?>" 
                                 class="btn btn-danger btn-sm" 
                               onclick="return confirm('Are you sure you want to delete this record?')">
                                <i class="fas fa-trash-alt"></i> Delete</a>
                            </td>
                        </tr>
                        <?php       
                    } 
                }
                else{
                    ?>
                    <tr>
                        <td colspan="8" class="py-5 text-muted">
                            <i class="fas fa-folder-open d-block mb-3" style="font-size: 3rem;"></i>
                            No Records Found in Database
                        </td>
                    </tr>
                    <?php
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>