
<?php

session_start();

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$database = "db_permohonan";


// ======================================
// BUTTON SESSION, COOKIES AND MYSQL
// ======================================

if (isset($_POST['pilih'])) {

    $pilih = $_POST['pilih'];


    // SESSION
    if ($pilih == "session") {

        header("Location: index.php?papar=session");
        exit();

    }


    // COOKIES
    elseif ($pilih == "cookies") {

        header("Location: index.php?papar=cookies");
        exit();

    }


    // MYSQL
    elseif ($pilih == "mysql") {

        $conn = new mysqli(
            $servername,
            $username,
            $password,
            $database
        );

        if ($conn->connect_error) {

            $_SESSION['mesej'] = "Database connection failed.";
            $_SESSION['jenis_mesej'] = "danger";

            header("Location: index.php");
            exit();

        }

        // Retrieve data from MySQL
        $sql = "SELECT * FROM permohonan";

        $result = $conn->query($sql);

        $rekod = array();

        if ($result) {

            while ($row = $result->fetch_assoc()) {

                $rekod[] = $row;

            }

        }

        // Store retrieved records in SESSION
        $_SESSION['rekod'] = $rekod;

        $conn->close();

        header("Location: index.php?papar=mysql");
        exit();

    }

    else {

        header("Location: index.php");
        exit();

    }

}


// ======================================
// FORM SUBMISSION
// ======================================

elseif (isset($_POST['hantar'])) {

    // Get form data
    $nama = trim($_POST['nama'] ?? '');
    $no_ic = trim($_POST['no_ic'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $telefon = trim($_POST['telefon'] ?? '');
    $jantina = $_POST['jantina'] ?? '';
    $program = $_POST['program'] ?? '';
    $sebab = trim($_POST['sebab'] ?? '');


    // Validate required fields
    if (
        empty($nama) ||
        empty($no_ic) ||
        empty($email) ||
        empty($telefon) ||
        empty($jantina) ||
        empty($program) ||
        empty($sebab) ||
        !filter_var($email, FILTER_VALIDATE_EMAIL)
    ) {

        $_SESSION['mesej'] = "Sila isi semua maklumat dengan betul.";
        $_SESSION['jenis_mesej'] = "danger";

        header("Location: index.php");
        exit();

    }


    // Database connection
    $conn = new mysqli(
        $servername,
        $username,
        $password,
        $database
    );

    if ($conn->connect_error) {

        $_SESSION['mesej'] = "Database connection failed.";
        $_SESSION['jenis_mesej'] = "danger";

        header("Location: index.php");
        exit();

    }


    // Insert data into MySQL
    $sql = "INSERT INTO permohonan
            (nama, no_ic, email, telefon, jantina, program, sebab)
            VALUES (?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    if (!$stmt) {

        $_SESSION['mesej'] = "Database query failed.";
        $_SESSION['jenis_mesej'] = "danger";

        $conn->close();

        header("Location: index.php");
        exit();

    }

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


    // Execute query
    if ($stmt->execute()) {

        // SESSION
        $_SESSION['nama'] = $nama;
        $_SESSION['status'] = "Permohonan berjaya dihantar!";

        // COOKIES - 7 days
        setcookie(
            "nama",
            $nama,
            time() + (86400 * 7),
            "/"
        );

        $_SESSION['mesej'] = "Permohonan berjaya dihantar!";
        $_SESSION['jenis_mesej'] = "success";

    } else {

        $_SESSION['mesej'] = "Permohonan gagal dihantar.";
        $_SESSION['jenis_mesej'] = "danger";

    }


    $stmt->close();
    $conn->close();

    // Return to index.php
    header("Location: index.php");
    exit();

}


// ======================================
// INVALID REQUEST
// ======================================

else {

    header("Location: index.php");
    exit();

}

?>
