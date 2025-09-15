<?php
require_once "controller.php";

// retrieves the value passed in the URL from (nim=070...47).
$nim = $_GET['nim'];
// (READ) go to class controller function getMahasiswaByNim
// $controller : activate mysqli database
$mhs = $controller->getMahasiswaByNim($nim);
// $mhs variable : brings the infos of the selected student who will be updated
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Update Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <h2>Update Mahasiswa</h2>
    <form method="POST" action="controller.php">
    <!-- Tell the browser to send the data via POST to class controller (when submit button bellow clicked)-->
        
        <!-- THERE'S 4 INFOS THAT WILL BE SENT ON CONTROLLER PHP -->
        <!-- 1. action = update-->
        <input type="hidden" name="action" value="update">
        <!-- hidden : makes the input type (value) hidden, LOOK at input type text bellow the VALUE is seen and print(nim)-->
        <!-- the name (variable of the act) : action carries value : update, action = update    -->

        <!-- 2. nim = 070...47-->
        <div class="mb-3"> <!-- as a container -->
            <!-- bootstrap! margin-bottom spacing 3 -->
            <label class="form-label">NIM</label> <!-- bootstrap ! form-label : spacing,size, alignment for the NIM and the box -->
            <input type="text" name="nim" value="<?= $mhs['nim'] ?>" class="form-control" readonly>
            <!-- input type : text (making the value printable and visible )-->
            <!-- < ? ?> == < ? echo ?> : printing the nim || $mhs stores the infos of the mahasiswa(nim,nama,id_jurusan) so it called the mahasiswa nim-->
            <!-- bootstrap ! form control : width(fill container), padding, borders(rounder corner), font(consistent font size)-->
            <!-- readonly : because nim is primary key (unique, cannot be changed) -->
        </div>

        <!-- 3. nama = sharon -->
        <div class="mb-3">
            <label class="form-label">Nama</label>
            <input type="text" name="nama" value="<?= $mhs['nama'] ?>" class="form-control" required>
            <!-- required : to label that the user MUST inpu the name -->
        </div>

        <!-- 4. id_jurusan = 1-->
        <div class="mb-3">
            <label class="form-label">Jurusan</label>
            <select name="id_jurusan" class="form-control" required>
                <?php 
                foreach(Model_Jurusan::$jurusan_list as $id=>$nama){
                    // accessses static array $jurusan_list from model_jurusan class
                    // loop through each key-value (1=>"IMT", 2=>"IBM-RC", etc)
                    $selected = $id == $mhs['id_jurusan'] ? "selected" : "";
                // $selected : variable holds if the current iteration is selected (true) or "" (false)
                // iteration   $id==$mhs(id_jurusan)   $selected   output 
                //     1        1 == 2 (false)             ""       <option value='1'>Teknik Informatika</option> 
                // will be shown at the option only
                //     2        2 == 2 (true)          "selected"   <option value='2' selected>Sistem Informasi</option>
                // will be shown as the selected option
                    echo "<option value='$id' $selected>$nama</option>"; // print the selected option
                }
                ?>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <!-- submit using POST method to the controller class, primary : blue-colour -->
        <a href="view_mahasiswa.php" class="btn btn-secondary">Kembali</a>
        <!-- go back to class view_mahasiswa without submitting the form, secondary : grey -->
    </form>
</body>
</html>
