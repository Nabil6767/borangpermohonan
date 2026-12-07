<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Borang Permohonan</title>
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">


</head>
<body class="bg-light">
    <h1>BORANG PERMOHONAN PENUKARAN POLITEKNIK</h1>

    <div class="card-shadow">
<div class="card-header bg-warning text-white text-center">

<p>Sila lengkapkan maklumat di bawah</p>
</div>

<div class="card-body">
    <form action="proses.php" method="$_POST">
        <div class="mb-3">

        <label class="form-label"> No. Kad Pengenalan </label>
        <input type="text" name="no ic" class="form-control"
        placeholder="Contoh: 012345-67-8910" required>

        </div>

        <div class="mb-3">
            <label class="form-label"> Email </label>
            <input type="email" name="email" class="form-control"
            placeholder="Contoh: ali@gmail.com" required>
        </div>

        <div class="mb-3">
            <label for="form-label">No.Telefon</label>
            <input type="text" name="telefon" class="form-control"
            placeholder="Masukkan Nombor Telefon">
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
                    <option value="">-- Pilih Program --< </option>
                    <option value="Diploma Teknologi Maklumat"></option>
                    <option value="Diploma Kejuruteraan"></option>
                    <option value="Diploma Perakaunan"></option>
                </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Sebab Permohonan</label>
                    <textarea name="sebab" class="form-control" rows="4"
                    placeholder="nyatakan sebab permohonan anda " required></textarea>
                </div>

                <div class="d-grid">
                    <button type="submit" name="hantar" class="btn btn-primary">
                        Hantar Permohonan
                    </button>

                </div>
    </form>
</div>
    </div>
</body>
</html>