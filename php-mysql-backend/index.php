<?php 
include "config.php"; 

$search = "";
if (isset($_GET['search'])) {
    $search = $_GET['search'];
}

$limit = 5;
$page = isset($_GET['page']) ? $_GET['page'] : 1;
$start = ($page - 1) * $limit;

$count_sql = "SELECT COUNT(*) as total FROM users 
              WHERE ime LIKE ? OR prezime LIKE ? OR email LIKE ?";
$stmt = $conn->prepare($count_sql);
$search_param = "%$search%";
$stmt->bind_param("sss", $search_param, $search_param, $search_param);
$stmt->execute();
$count_result = $stmt->get_result();
$total = $count_result->fetch_assoc()['total'];
$total_pages = ceil($total / $limit);
$stmt->close();

$sql = "SELECT * FROM users 
        WHERE ime LIKE ? OR prezime LIKE ? OR email LIKE ?
        LIMIT ?, ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sssii", $search_param, $search_param, $search_param, $start, $limit);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>CRUD Aplikacija</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <script src="assets/script.js"></script>
</head>
<body class="bg-light">

<div class="container mt-5">

<h2 class="mb-4">CRUD Aplikacija</h2>

<div class="card p-4 mb-4">
<h4>Dodaj novog korisnika</h4>

<form name="userForm" action="create.php" method="POST" onsubmit="return validateForm()">
    <div class="row">
        <div class="col-md-3">
            <input type="text" name="ime" class="form-control" placeholder="Ime" required>
        </div>
        <div class="col-md-3">
            <input type="text" name="prezime" class="form-control" placeholder="Prezime" required>
        </div>
        <div class="col-md-3">
            <input type="email" name="email" class="form-control" placeholder="Email" required>
        </div>
        <div class="col-md-3">
            <button type="submit" class="btn btn-primary w-100">Dodaj</button>
        </div>
    </div>
</form>
</div>

<div class="card p-4 mb-4">
<h4>Pretraga korisnika</h4>

<form method="GET" class="row">
    <div class="col-md-10">
        <input type="text" name="search" class="form-control" placeholder="Pretraži..." value="<?php echo $search; ?>">
    </div>
    <div class="col-md-2">
        <button type="submit" class="btn btn-secondary w-100">Pretraži</button>
    </div>
</form>
</div>

<div class="card p-4">
<h4>Lista korisnika</h4>

<table class="table table-striped table-bordered mt-3">
<tr>
    <th>ID</th>
    <th>Ime</th>
    <th>Prezime</th>
    <th>Email</th>
    <th>Akcija</th>
</tr>

<?php
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>".$row["id"]."</td>
                <td>".$row["ime"]."</td>
                <td>".$row["prezime"]."</td>
                <td>".$row["email"]."</td>
                <td>
                    <a href='update.php?id=".$row["id"]."' class='btn btn-warning btn-sm'>Edit</a>
                    <a href='delete.php?id=".$row["id"]."' onclick='return confirmDelete()' class='btn btn-danger btn-sm'>Delete</a>
                </td>
              </tr>";
    }
} else {
    echo "<tr><td colspan='5' class='text-center'>Nema rezultata</td></tr>";
}
?>

</table>

<nav>
<ul class="pagination">
<?php
for ($i = 1; $i <= $total_pages; $i++) {
    $active = ($i == $page) ? "active" : "";
    echo "<li class='page-item $active'>
            <a class='page-link' href='?page=$i&search=$search'>$i</a>
          </li>";
}
?>
</ul>
</nav>

</div>
</div>

</body>
</html>