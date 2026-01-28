<?php
include "../config/db.php";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Patients List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">

<h2 class="mb-4">Patients List</h2>

<form method="GET" class="mb-3 d-flex">
    <input type="text" name="search" class="form-control me-2"
           placeholder="Search by name or diagnosis"
           value="<?php echo $_GET['search'] ?? ''; ?>">
    <button class="btn btn-primary">Search</button>
</form>

<a href="create.php" class="btn btn-success mb-3">Add New Patient</a>


<table class="table table-bordered">
   

<tr>
    <th>ID</th>
    <th>
        Name
        <a href="?sort=patient_name&order=ASC">↑</a>
        <a href="?sort=patient_name&order=DESC">↓</a>
    </th>
    <th>Email</th>
    <th>
        Age
        <a href="?sort=age&order=ASC">↑</a>
        <a href="?sort=age&order=DESC">↓</a>
    </th>
    <th>Diagnosis</th>
    <th>Doctor</th>
    <th>Action</th>
</tr>


<?php
$limit = 5;
$page = $_GET['page'] ?? 1;
$start = ($page - 1) * $limit;

$sort  = $_GET['sort'] ?? 'id';
$order = $_GET['order'] ?? 'ASC';


$search = $_GET['search'] ?? '';

$allowedSort = ['id', 'patient_name', 'age'];
if (!in_array($sort, $allowedSort)) {
    $sort = 'id';
}



$sql = "SELECT patients.*, doctors.doctor_name
        FROM patients
        LEFT JOIN doctors ON patients.doctor_id = doctors.id
        WHERE patients.patient_name LIKE '%$search%' 
           OR patients.diagnosis LIKE '%$search%'
        ORDER BY patients.$sort $order
        LIMIT $start, $limit";


$result = $conn->query($sql);


while($row = $result->fetch_assoc()){
?>


    <tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['patient_name']; ?></td>
    <td><?php echo $row['email']; ?></td>
    <td><?php echo $row['age']; ?></td>
    <td><?php echo $row['diagnosis']; ?></td>
    <td><?php echo $row['doctor_name'] ?? 'Not Assigned'; ?></td>


    <td>
    <a href="edit.php?id=<?php echo $row['id']; ?>" 
       class="btn btn-warning btn-sm">
       Edit
    </a>

    <a href="delete.php?id=<?php echo $row['id']; ?>" 
       class="btn btn-danger btn-sm"
       onclick="return confirm('Are you sure?')">
       Delete
    </a>
</td>

</tr>

<?php } ?>

</table>

<?php
$countResult = $conn->query("
    SELECT COUNT(*) AS total 
    FROM patients 
    WHERE patient_name LIKE '%$search%' 
    OR diagnosis LIKE '%$search%'
");
$count = $countResult->fetch_assoc();
$totalPages = ceil($count['total'] / $limit);
?>

<nav>
<ul class="pagination justify-content-center">

<?php if($page > 1): ?>
<li class="page-item">
    <a class="page-link" 
       href="?page=<?php echo $page-1; ?>&search=<?php echo $search; ?>&sort=<?php echo $sort; ?>&order=<?php echo $order; ?>">
        Previous
    </a>
</li>
<?php endif; ?>

<?php if($page < $totalPages): ?>
<li class="page-item">
    <a class="page-link" 
       href="?page=<?php echo $page+1; ?>&search=<?php echo $search; ?>&sort=<?php echo $sort; ?>&order=<?php echo $order; ?>">
        Next
    </a>
</li>
<?php endif; ?>

</ul>
</nav>

</div>
</div>
</body>
</html>
