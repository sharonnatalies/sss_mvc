<?php
// ===== Enable error reporting (for development) =====
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// ===== Start session =====
session_start();

//-> used to access properties or method of the selected object
// Connection to database
$mysqli = new mysqli("localhost", "root", "", "sss_mvc");
if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

// Require models 
// require because the object of create is mahasiswa(new mahasiswa) so if there's error it will stop the program
require_once "model_mahasiswa.php"; 
require_once "model_jurusan.php"; 

// go to class controller and spesific func through ($controller -> getAllMahasiswa) 
// When you instantiate Controller, you are giving it the $mysqli object
$controller = new Controller($mysqli);

// CONTROLLER 
class Controller {
    private $db; 
    // private : so that action can only be accessed from the funcs (create,update,delete) bellow whithin boundaries
    // so that no one can just access the database from php (example mess with delete all etc).

    // all funcs inside the controller have constructor (inside the {}).
    // $db : variable holds $myslqli parameter 
    public function __construct($db) { 
        $this->db = $db; 
        // runs automatically when you do new Controller($mysqli)
        // this->db : variable db in THIS class stores $db which is the mysqli 
        // without db just mysqli will make a repetition of putting mysqli in every function inside
    }

    // CREATE mahasiswa
    public function createMahasiswa($nim, $nama, $id_jurusan) {
        $mhs = new Model_Mahasiswa($this->db);
        $mhs->nim = $nim;
        $mhs->nama = $nama;
        $mhs->id_jurusan = $id_jurusan;
        $mhs->save();
    }

    // UPDATE mahasiswa
    public function updateMahasiswa($nim, $nama, $id_jurusan) {
        $mhs = new Model_Mahasiswa($this->db);
        $mhs->nim = $nim;
        $mhs->nama = $nama;
        $mhs->id_jurusan = $id_jurusan;
        $mhs->update();
    }

    // DELETE mahasiswa
    public function deleteMahasiswa($nim) {
        $mhs = new Model_Mahasiswa($this->db);
        $mhs->nim = $nim;
        $mhs->delete();
    }

    // GET ALL 
    public function getAllMahasiswa() {
        $mhs = new Model_Mahasiswa($this->db);
        // $mhs : storing a new Model_mahasiswa path
        // $this->db : allowing Model_Mahasiswa to touch the sqli database sending the parameter to the constructor
        return $mhs->getAll(); // go to Model_mahasiswa and will return to view_mahasiswa what is inside the Model_Mahasiswa func getALL()
    }

    // GET ONE
    public function getMahasiswaByNim($nim) {
        $mhs = new Model_Mahasiswa($this->db);
        // $mhs : storing a new Model_mahasiswa is created and passing the database connection 
        return $mhs->getByNim($nim);  // go to Model_mahasiswa and will return to view_mahasiswa what is inside the Model_Mahasiswa func getONE()
    }
}

// REQUEST
// POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === "create") {
        $controller->createMahasiswa($_POST['nim'], $_POST['nama'], $_POST['id_jurusan']);
        header("Location: view_mahasiswa.php"); exit;
    }
    //  
    if ($_POST['action'] === "update") {
        $controller->updateMahasiswa($_POST['nim'], $_POST['nama'], $_POST['id_jurusan']);
        header("Location: view_mahasiswa.php"); exit;
    }
}
// GET
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['delete'])) {
    $controller->deleteMahasiswa($_GET['delete']);
    header("Location: view_mahasiswa.php"); exit;
}
?>
