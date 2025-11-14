<?php
include ('koneksi.php');
$db = new database();
$data_barang = $db->tampil_data();
$koneksi = mysqli_connect("localhost", "root", "", "belajar_oop");
?>

<!DOCTYPE html>
<html>
<head>
    <title></title>
    <style type="text/css">
        .formbackground_border {
            margin: 0px 300px;
            color: white;
        }
    </style>
</head>
<body>
    <form id="background_border" method="get">
        <input type="text" name="cari" placeholder="Cari Nama Barang">
        <input type="submit" value="Cari">
    </form>
    <a href="tambah_data.php"><button>Tambah Data</button></a>&nbsp;&nbsp;
    <a href="cetak.php" target="_BLANK"><button>Print Data Barang</button></a>

    <table border="1">
        <tr>
            <th>No</th>
            <th>Kode Barang</th>
            <th>Barang</th>
            <th>Stok</th>
            <th>Harga Beli</th>
            <th>Harga Jual</th>
            <th>Action</th>
        </tr>
        <?php
        $no = 1;
        foreach($data_barang as $row){
        ?>
        <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo $row['Kode Barang']; ?></td>
            <td><?php echo $row['nama_barang']; ?></td>
            <td><?php echo $row['stok']; ?></td>
            <td><?php echo $row['harga_beli']; ?></td>
            <td><?php echo $row['harga_jual']; ?></td>
            <td>
               <a href="edit_data.php?id_barang=<?php echo $row['id_barang']; ?>">Edit</a>
                <a href="proses_barang.php?id_barang=<?php echo $row['id_barang']; ?>">Hapus</a>
            </td>
        </tr>
        <?php
        }
        ?>
    </table>
</body>
</html>