<?php
$conn = new mysqli('localhost','root','','db_peminjaman_alat');
if ($conn->connect_error) { die('Connection failed: '.$conn->connect_error); }
$sql = 'SELECT p.id_peminjaman, d.id_alat, d.qty FROM peminjaman p LEFT JOIN detail_peminjaman d ON p.id_peminjaman=d.id_peminjaman WHERE p.status="dipinjam"';
$result = $conn->query($sql);
if ($result && $result->num_rows>0) {
    while($row = $result->fetch_assoc()) {
        echo "peminjaman=".$row['id_peminjaman']." -> alat=".($row['id_alat']??'NULL')." qty=".($row['qty']??'NULL')."\n";
    }
} else { echo "No dipinjam peminjaman\n"; }
$conn->close();
?>