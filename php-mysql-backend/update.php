<?php
include "config.php";


if (!isset($_GET["id"])) {
    header("Location: index.php");
    exit();
}

$id = $_GET["id"];


if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $ime = $_POST["ime"];
    $prezime = $_POST["prezime"];
    $email = $_POST["email"];

    $stmt = $conn->prepare("UPDATE users SET ime=?, prezime=?, email=? WHERE id=?");
    $stmt->bind_param("sssi", $ime, $prezime, $email, $id);

    if ($stmt->execute()) {
        header("Location: index.php");
        exit();
    } else {
        echo "Greška pri ažuriranju!";
    }

    $stmt->close();
}


$stmt = $conn->prepare("SELECT * FROM users WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

if (!$row) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Uredi korisnika</title>

    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow p-4">
        <h3 class="mb-4">Uredi korisnika</h3>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Ime</label>
                <input type="text" name="ime" class="form-control"
                       value="<?php echo $row['ime']; ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Prezime</label>
                <input type="text" name="prezime" class="form-control"
                       value="<?php echo $row['prezime']; ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control"
                       value="<?php echo $row['email']; ?>" required>
            </div>

            <button type="submit" class="btn btn-success">Spasi promjene</button>
            <a href="index.php" class="btn btn-secondary">Nazad</a>
        </form>
    </div>
</div>

</body>
</html>