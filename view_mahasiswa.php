<?php
require_once "controller.php"; // require because controller is important (will stop right away without it)

// (READ & GET ALL)ke class controller ke function getAllMahasiswa 
// $ : showing it is a variable 
// $controller : get all the mysqli
// $result : saving all the database infos from class model_mahasiswa 
$result = $controller->getAllMahasiswa();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Daftar Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <!-- bootstrap (m : margin, t : top , 5 : size)--> 
    <h2>Daftar Mahasiswa</h2>
    <a href="view_create.php" class="btn btn-success mb-3">Tambah Mahasiswa</a>
    <!-- go to class view_create.php-->
    <!-- btn-success : bright-green, m(argin)b(ottom)-3 : text spacing (margin) -->
    <!-- margin, border, padding, content--> 

    <table class="table table-bordered"> <!-- Bootstrap (table borders)--> 
        <thead> <!-- table head : bagian judul (bold) -->
            <tr>  <!-- tr : kolom, Bootstrap (table)--> 
                <th>NIM</th> <!-- Baris -->
                <th>Nama</th>
                <th>Jurusan</th>
                <th>Aksi</th></tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()) { ?>
                <!-- fetching : actually taking the infos from variable $result that kept the databse infos --> 
                <!-- $row : takes one row from the query as an (fetch_assoc) associative array (fetch something by their name (key) not position/index)-->
                <tr>
                    <td><?= $row['nim'] ?></td>
                    <td><?= $row['nama'] ?></td>
                    <td><?= Model_Jurusan::getNamaJurusan($row['id_jurusan']) ?></td>
                    <!-- id_jurusan : konsep foreign key -->
                    <!-- "< ? = ?>" = "< ? echo ?>" means print whatever produced inside the tags-->
                    <!-- go to function getNamaJurusan from Model_Jurusan class with id_jurusan (example : 7 ) as a parameter -->

                    <td>
                        <a href="view_update.php?nim=<?= $row['nim'] ?>" class="btn btn-warning btn-sm">Update</a>
                        <!-- bootstrap (variants), warning : yellow, sm : margin left -->
                        <!-- <a> html link : pergi ke class view_update --> 
                        <!-- "$row['nim]" sama spt "< ?php echo $row['nim']; ? >" means print nim and send the URL along with the nim (view_update.php?nim=070..47) -->
                        <a href="controller.php?delete=<?= $row['nim'] ?>" class="btn btn-danger btn-sm">Delete</a>
                        <!-- bootstrap (variants), danger : red, sm : margin left -->
                        <!-- <a> html link : pergi ke class controller --> 
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</body>
</html>
