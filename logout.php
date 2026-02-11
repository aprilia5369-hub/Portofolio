<?php
session_start();
session_unset();   // hapus semua variabel session
session_destroy(); // hancurkan session

echo "<script>
        alert('Anda telah berhasil keluar');
        window.location='index.php';
      </script>";
exit;
?>
