
<?php

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$database = "db_permohonan";

$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if form is submitted
if (isset($_POST['hantar'])) {

    // Get form data
    $nama = trim($_POST['nama']);
    $no_ic = trim($_POST['no_ic']);
    $email = trim($_POST['email']);
    $telefon = trim($_POST['telefon']);
    $jantina = $_POST['jantina'];
    $program = $_POST['program'];
    $sebab = trim($_POST['sebab']);

    // Validate required fields
    if (
        empty($nama) || empty($no_ic) ||
        empty($email) || empty($telefon) ||
        empty($jantina) || empty($program) ||
        empty($sebab) || !filter_var($email, FILTER_VALIDATE_EMAIL)
    ) {
        die("Sila isi semua maklumat dengan betul.");
    }

    // Insert data into MySQL
    $sql = "INSERT INTO permohonan
            (nama, no_ic, email, telefon, jantina, program, sebab)
            VALUES (?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "sssssss",
        $nama,
        $no_ic,
        $email,
        $telefon,
        $jantina,
        $program,
        $sebab
    );

    if ($stmt->execute()) {
        $message = "Permohonan berjaya dihantar!";
        $status = "success";
    } else {
        $message = "Permohonan gagal dihantar: " . $stmt->error;
        $status = "danger";
    }

    $stmt->close();

} else {
    header("Location: index.php");
    exit();
}

$conn->close();

?>

<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Permohonan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow">
        <div class="card-body text-center">

            <div class="alert alert-<?php echo $status; ?>">
                <h4><?php echo htmlspecialchars($message); ?></h4>
            </div>

            <a href="index.php" class="btn btn-primary">
                Kembali ke Borang
            </a>

        </div>
    </div>

</div>

</body>
</html>
