<?php include './Connection.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Deleting Record...</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body { background: #f8f9fa; display: flex; align-items: center; justify-content: center; height: 100vh; font-family: 'Segoe UI', sans-serif; }
        .delete-box { text-align: center; background: white; padding: 40px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .loader { color: #e74a3b; font-size: 4rem; margin-bottom: 20px; }
    </style>
</head>
<body>

<div class="delete-box">
    <div class="loader">
        <i class="fas fa-circle-notch fa-spin"></i>
    </div>
    <h4 class="text-secondary">Processing Request...</h4>
    <p class="text-muted">Please wait while we update the database.</p>
</div>

<?php
$id= $_GET['id'];
$query = "DELETE FROM student WHERE id = '$id'";
$data = mysqli_query($con , $query);

if($data){
    ?>
    <script>
        setTimeout(function() {
            alert("Data Delete Successfull");
            window.open("view.php" , "_self");
        }, 800); 
    </script>
    <?php
} else{
    ?>
    <script>
        alert("Please Try Again");
        window.open("view.php" , "_self");
    </script>
    <?php
}
?>

</body>
</html>