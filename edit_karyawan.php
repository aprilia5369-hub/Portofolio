<?php
session_start();
include 'koneksi.php';

/* CEK LOGIN */
if (!isset($_SESSION['username'])) {
    die("Silakan login terlebih dahulu");
}

$username = $_SESSION['username'];

/* AMBIL DATA */
$q = mysqli_query($koneksi, "
    SELECT 
        k.nomor_induk,
        k.username,
        k.nama,
        k.jenis_kelamin,
        k.tanggal_masuk,
        k.id_jabatan,
        k.id_cabang,
        k.foto_kyw,
        j.nama_jabatan,
        c.nama_cabang,
        d.alamat_lengkap,
        d.no_telp,
        d.email,
        d.pend_terakhir,
        d.no_darurat
    FROM karyawan k
    LEFT JOIN jabatan j ON k.id_jabatan = j.id_jabatan
    LEFT JOIN cabang c ON k.id_cabang = c.id_cabang
    LEFT JOIN detail_karyawan d ON k.nomor_induk = d.nomor_induk
    WHERE k.username = '$username'
") or die(mysqli_error($koneksi));

$data = mysqli_fetch_assoc($q);

if (!$data) {
    die("Data karyawan tidak ditemukan");
}

/* ================= UPDATE DATA ================= */
if (isset($_POST['simpan'])) {

    $nama          = $_POST['nama'];
    $jk            = $_POST['jenis_kelamin'];
    $tanggal_masuk = $_POST['tanggal_masuk'];
    $id_jabatan    = $_POST['id_jabatan'];
    $id_cabang     = $_POST['id_cabang'];

    $alamat        = $_POST['alamat_lengkap'];
    $telp          = $_POST['no_telp'];
    $email         = $_POST['email'];
    $pendidikan    = $_POST['pend_terakhir'];
    $darurat       = $_POST['no_darurat'];

    /* FOTO */
        if (!empty($_FILES['foto_kyw']['name'])) {

            // HAPUS FOTO LAMA
            if (!empty($data['foto_kyw']) && $data['foto_kyw'] != 'default.png') {
                $foto_lama = "images2/" . $data['foto_kyw'];
                if (file_exists($foto_lama)) {
                    unlink($foto_lama);
                }
            }

            // UPLOAD FOTO BARU
            $foto = time().'_'.str_replace(' ','_',$_FILES['foto_kyw']['name']);
            $tmp  = $_FILES['foto_kyw']['tmp_name'];
            move_uploaded_file($tmp, "images2/".$foto);

            mysqli_query($koneksi, "
                UPDATE karyawan SET
                    nama='$nama',
                    jenis_kelamin='$jk',
                    tanggal_masuk='$tanggal_masuk',
                    id_jabatan='$id_jabatan',
                    id_cabang='$id_cabang',
                    foto_kyw='$foto'
                WHERE nomor_induk='{$data['nomor_induk']}'
            ");
        }


    /* DETAIL KARYAWAN (INSERT / UPDATE) */
    $cek = mysqli_query($koneksi,"
        SELECT nomor_induk FROM detail_karyawan 
        WHERE nomor_induk='{$data['nomor_induk']}'
    ");

    if (mysqli_num_rows($cek) > 0) {
        mysqli_query($koneksi, "
            UPDATE detail_karyawan SET
                alamat_lengkap='$alamat',
                no_telp='$telp',
                email='$email',
                pend_terakhir='$pendidikan',
                no_darurat='$darurat'
            WHERE nomor_induk='{$data['nomor_induk']}'
        ");
    } else {
        mysqli_query($koneksi, "
            INSERT INTO detail_karyawan VALUES (
                '{$data['nomor_induk']}',
                '$alamat',
                '$telp',
                '$email',
                '$pendidikan',
                '$darurat'
            )
        ");
    }

    echo "<script>alert('Data berhasil diperbarui');location='edit_karyawan.php';</script>";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Data Karyawan</title>
    <link rel="stylesheet" href="css/edit-karyawan.css">
</head>
<body>

<div class="navbar">
  <div class="nav-container">
    <a href="index.php">← Kembali</a>
    <div class="nav-title">Edit Data Karyawan</div>
  </div>
</div>


<div class="container">

<form method="POST" enctype="multipart/form-data">

<!-- FOTO -->
<div class="foto-box">
    <?php
    $foto = !empty($data['foto_kyw']) ? $data['foto_kyw'] : 'default.png';
    ?>
    <img src="images2/<?= $foto ?>" alt="Foto Karyawan">

    <input type="file" name="foto_kyw" accept="image/*" onchange="previewFoto(this)">
    <script>
      function previewFoto(input){
          const img = document.querySelector('.foto-box img');
          if(input.files && input.files[0]){
              const reader = new FileReader();
              reader.onload = e => img.src = e.target.result;
              reader.readAsDataURL(input.files[0]);
          }
      }
      </script>

</div>

<h3>Data Karyawan</h3>

<label>Nomor Induk</label>
<input type="text" value="<?= $data['nomor_induk']; ?>" readonly>

<label>Username</label>
<input type="text" value="<?= $data['username']; ?>" readonly>

<label>Nama</label>
<input type="text" name="nama" value="<?= $data['nama']; ?>">

<label>Jenis Kelamin</label>
<select name="jenis_kelamin">
    <option value="L" <?= $data['jenis_kelamin']=='L'?'selected':'' ?>>Laki-laki</option>
    <option value="P" <?= $data['jenis_kelamin']=='P'?'selected':'' ?>>Perempuan</option>
</select>

<label>Tanggal Masuk</label>
<input type="date" name="tanggal_masuk" value="<?= $data['tanggal_masuk']; ?>">

<label>Jabatan</label>
<select name="id_jabatan">
<?php
$j = mysqli_query($koneksi,"SELECT * FROM jabatan");
while($r=mysqli_fetch_assoc($j)){
    $sel = $data['id_jabatan']==$r['id_jabatan']?'selected':'';
    echo "<option value='$r[id_jabatan]' $sel>$r[nama_jabatan]</option>";
}
?>
</select>

<label>Cabang</label>
<select name="id_cabang">
<?php
$c = mysqli_query($koneksi,"SELECT * FROM cabang");
while($r=mysqli_fetch_assoc($c)){
    $sel = $data['id_cabang']==$r['id_cabang']?'selected':'';
    echo "<option value='$r[id_cabang]' $sel>$r[nama_cabang]</option>";
}
?>
</select>

<h3>Detail Karyawan</h3>

<label>Alamat Lengkap</label>
<textarea name="alamat_lengkap"><?= $data['alamat_lengkap']; ?></textarea>

<label>No Telepon</label>
<input type="text" name="no_telp" value="<?= $data['no_telp']; ?>">

<label>Email</label>
<input type="email" name="email" value="<?= $data['email']; ?>">

<label>Pendidikan Terakhir</label>
<select name="pend_terakhir">
    <option value="SMA" <?= $data['pend_terakhir']=='SMA'?'selected':'' ?>>SMA</option>
    <option value="D3" <?= $data['pend_terakhir']=='D3'?'selected':'' ?>>D3</option>
    <option value="S1" <?= $data['pend_terakhir']=='S1'?'selected':'' ?>>S1</option>
    <option value="S2" <?= $data['pend_terakhir']=='S2'?'selected':'' ?>>S2</option>
</select>

<label>No Darurat</label>
<input type="text" name="no_darurat" value="<?= $data['no_darurat']; ?>">

<div class="btn">
    <button type="submit" name="simpan">Simpan</button>
    <a href="dashboard.php">Batalkan</a>
</div>

</form>
</div>

</body>
</html>
