<?php
include "../config/db.php";

if(isset($_GET['id'])){
    $id = $_GET['id'];
    $result = $conn->query("SELECT * FROM patients WHERE id=$id");
    $row = $result->fetch_assoc();
}

if(isset($_POST['update'])){

    $id = $_POST['id'];
    $name = $_POST['patient_name'];
    $email = $_POST['email'];
    $age = $_POST['age'];
    $diagnosis = $_POST['diagnosis'];

    $sql = "UPDATE patients SET
            patient_name='$name',
            email='$email',
            age='$age',
            diagnosis='$diagnosis'
            WHERE id=$id";

    if($conn->query($sql)){
        header("Location: list.php");
        exit;
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Patient</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">

<h2>Edit Patient</h2>

<form method="POST">

    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

    <div class="mb-3">
        <label>Name</label>
        <input type="text" name="patient_name" 
               value="<?php echo $row['patient_name']; ?>" 
               class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" 
               value="<?php echo $row['email']; ?>" 
               class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Age</label>
        <input type="number" name="age" 
               value="<?php echo $row['age']; ?>" 
               class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Diagnosis</label>
        <textarea name="diagnosis" 
                  class="form-control" required><?php echo $row['diagnosis']; ?></textarea>
    </div>

    <button type="submit" name="update" class="btn btn-primary">Update</button>
    <a href="list.php" class="btn btn-secondary">Back</a>

</form>

</div>
</body>
</html>
