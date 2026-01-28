<?php
include "../config/db.php";
$doctors = $conn->query("SELECT id, doctor_name FROM doctors");


if(isset($_POST['submit'])){

    $name = $_POST['patient_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $age = $_POST['age'];
    $gender = $_POST['gender'];
    $diagnosis = $_POST['diagnosis'];
    $doctor_id = $_POST['doctor_id'] ?? NULL;



    $sql = "INSERT INTO patients 
(patient_name, email, phone, age, gender, diagnosis, doctor_id)
VALUES 
('$name', '$email', '$phone', '$age', '$gender', '$diagnosis', '$doctor_id')";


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
    <title>Add Patient</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">

<h2>Add Patient</h2>

<form method="POST">

    <div class="mb-3">
        <label>Name</label>
        <input type="text" name="patient_name" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Phone</label>
        <input type="text" name="phone" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Age</label>
        <input type="number" name="age" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Gender</label>
        <select name="gender" class="form-control">
            <option>Male</option>
            <option>Female</option>
            <option>Other</option>
        </select>
    </div>

    <div class="mb-3">
        <label>Diagnosis</label>
        <textarea name="diagnosis" class="form-control" required></textarea>
    </div>

    <div class="mb-3">
    <label class="form-label">Assign Doctor</label>
    <select name="doctor_id" class="form-control">
        <option value="">-- Select Doctor --</option>
        <?php while($doc = $doctors->fetch_assoc()): ?>
            <option value="<?php echo $doc['id']; ?>">
                <?php echo $doc['doctor_name']; ?>
            </option>
        <?php endwhile; ?>
    </select>
</div>


    <button type="submit" name="submit" class="btn btn-primary">Save Patient</button>
    <a href="list.php" class="btn btn-secondary">Back</a>

</form>

</div>
</body>
</html>
