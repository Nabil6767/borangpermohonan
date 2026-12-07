
<?php
session_start();

$papar = $_GET['papar'] ?? '';
?>

<!DOCTYPE html>
<html lang="ms">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Borang Permohonan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<!-- NAVBAR -->
<nav class="navbar navbar-dark bg-dark">
    <div class="container-fluid justify-content-end">

        <form action="proses.php" method="POST">

            <button type="submit" name="pilih" value="session"
                class="btn btn-success btn-sm me-2">
                SESSION
            </button>

            <button type="submit" name="pilih" value="cookies"
                class="btn btn-warning btn-sm me-2">
                COOKIES
            </button>

            <button type="submit" name="pilih" value="mysql"
                class="btn btn-primary btn-sm">
                MYSQL
            </button>

        </form>

    </div>
</nav>


<div class="container mt-5">

    <h1 class="text-center">
        BORANG PERMOHONAN PENUKARAN POLITEKNIK
    </h1>


    <!-- SESSION DISPLAY -->
    <?php if ($papar == "session") { ?>

        <div class="card shadow mt-4">

            <div class="card-header bg-success text-white">
                <h5>MAKLUMAT SESSION</h5>
            </div>

            <div class="card-body">

                <?php if (isset($_SESSION['nama'])) { ?>

                    <p>
                        <strong>Nama:</strong>
                        <?php echo htmlspecialchars($_SESSION['nama']); ?>
                    </p>

                    <p>
                        <strong>Status:</strong>
                        <?php echo htmlspecialchars($_SESSION['status']); ?>
                    </p>

                    <div class="alert alert-success">
                        Session berjaya digunakan!
                    </div>

                <?php } else { ?>

                    <div class="alert alert-warning">
                        Tiada session. Sila hantar borang dahulu.
                    </div>

                <?php } ?>

            </div>
        </div>

    <?php } ?>


    <!-- COOKIES DISPLAY -->
    <?php if ($papar == "cookies") { ?>

        <div class="card shadow mt-4">

            <div class="card-header bg-warning text-dark">
                <h5>MAKLUMAT COOKIES</h5>
            </div>

            <div class="card-body">

                <?php if (isset($_COOKIE['nama'])) { ?>

                    <p>
                        <strong>Nama:</strong>
                        <?php echo htmlspecialchars($_COOKIE['nama']); ?>
                    </p>

                    <p><strong>Tempoh:</strong> 7 hari</p>

                    <div class="alert alert-success">
                        Cookies berjaya digunakan!
                    </div>

                <?php } else { ?>

                    <div class="alert alert-warning">
                        Tiada cookies. Sila hantar borang dahulu.
                    </div>

                <?php } ?>

            </div>
        </div>

    <?php } ?>


    <!-- MYSQL DISPLAY -->
    <?php if ($papar == "mysql") { ?>

        <div class="card shadow mt-4">

            <div class="card-header bg-primary text-white">
                <h5>SENARAI PERMOHONAN MYSQL</h5>
            </div>

            <div class="card-body">

                <?php if (isset($_SESSION['rekod'])) { ?>

                    <?php if (count($_SESSION['rekod']) > 0) { ?>

                        <div class="table-responsive">

                            <table class="table table-bordered table-striped">

                                <thead class="table-dark">
                                    <tr>
                                        <th>Nama</th>
                                        <th>No IC</th>
                                        <th>Email</th>
                                        <th>Telefon</th>
                                        <th>Jantina</th>
                                        <th>Program</th>
                                        <th>Sebab</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    <?php foreach ($_SESSION['rekod'] as $row) { ?>

                                        <tr>
                                            <td><?php echo htmlspecialchars($row['nama']); ?></td>
                                            <td><?php echo htmlspecialchars($row['no_ic']); ?></td>
                                            <td><?php echo htmlspecialchars($row['email']); ?></td>
                                            <td><?php echo htmlspecialchars($row['telefon']); ?></td>
                                            <td><?php echo htmlspecialchars($row['jantina']); ?></td>
                                            <td><?php echo htmlspecialchars($row['program']); ?></td>
                                            <td><?php echo htmlspecialchars($row['sebab']); ?></td>
                                        </tr>

                                    <?php } ?>

                                </tbody>

                            </table>

                        </div>

                    <?php } else { ?>

                        <div class="alert alert-warning">
                            Tiada rekod permohonan dalam database.
                        </div>

                    <?php } ?>

                <?php } else { ?>

                    <div class="alert alert-warning">
                        Tiada data dijumpai.
                    </div>

                <?php } ?>

            </div>
        </div>

    <?php } ?>


    <!-- SUCCESS MESSAGE -->
    <?php if (isset($_SESSION['mesej'])) { ?>

        <div class="alert alert-<?php echo htmlspecialchars($_SESSION['jenis_mesej']); ?> mt-4">
            <?php echo htmlspecialchars($_SESSION['mesej']); ?>
        </div>

        <?php
        unset($_SESSION['mesej']);
        unset($_SESSION['jenis_mesej']);
        ?>

    <?php } ?>


    <!-- APPLICATION FORM -->
    <div class="card shadow mt-4">

        <div class="card-header bg-warning text-dark text-center">
            <p class="mb-0">Sila lengkapkan maklumat di bawah</p>
        </div>

        <div class="card-body">

            <form action="proses.php" method="POST">

                <div class="mb-3">
                    <label class="form-label">Nama Penuh</label>
                    <input type="text" name="nama" class="form-control"
                        placeholder="Masukkan Nama Penuh" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">No. Kad Pengenalan</label>
                    <input type="text" name="no_ic" class="form-control"
                        placeholder="Contoh: 012345-67-8910" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control"
                        placeholder="Contoh: ali@gmail.com" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">No. Telefon</label>
                    <input type="text" name="telefon" class="form-control"
                        placeholder="Masukkan Nombor Telefon" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Jantina</label>

                    <select name="jantina" class="form-select" required>
                        <option value="">-- Pilih Jantina --</option>
                        <option value="Lelaki">Lelaki</option>
                        <option value="Perempuan">Perempuan</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Program Dipohon</label>

                    <select name="program" class="form-select" required>
                        <option value="">-- Pilih Program --</option>
                        <option value="Diploma Teknologi Maklumat">Diploma Teknologi Maklumat</option>
                        <option value="Diploma Kejuruteraan">Diploma Kejuruteraan</option>
                        <option value="Diploma Perakaunan">Diploma Perakaunan</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Sebab Permohonan</label>

                    <textarea name="sebab" class="form-control" rows="4"
                        placeholder="Nyatakan sebab permohonan anda" required></textarea>
                </div>

                <div class="d-grid">
                    <button type="submit" name="hantar" class="btn btn-primary">
                        Hantar Permohonan
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>

</body>
</html>
