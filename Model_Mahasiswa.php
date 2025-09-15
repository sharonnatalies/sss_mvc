<?php
class Model_Mahasiswa {
    private $db; // private : so that no one can directly touch database from php (can touch just whithin the boundaries (create,update,delete))
    public $nim;
    public $nama;
    public $id_jurusan;

    public function __construct($db) {
        $this->db = $db;
    }

    // CREATE
    public function save() {
        $stmt = $this->db->prepare("INSERT INTO mahasiswa (nim, nama, id_jurusan) VALUES (?, ?, ?)");
        $stmt->bind_param("ssi", $this->nim, $this->nama, $this->id_jurusan);
        $stmt->execute();
        $stmt->close();
    }

    // UPDATE
    public function update() {
        $stmt = $this->db->prepare("UPDATE mahasiswa SET nama=?, id_jurusan=? WHERE nim=?");
        $stmt->bind_param("sis", $this->nama, $this->id_jurusan, $this->nim);
        $stmt->execute();
        $stmt->close();
    }

    // DELETE
    public function delete() {
        $stmt = $this->db->prepare("DELETE FROM mahasiswa WHERE nim=?");
        $stmt->bind_param("s", $this->nim);
        $stmt->execute();
        $stmt->close();
    }

    // READ ALL
    public function getAll() {
        return $this->db->query("SELECT * FROM mahasiswa");
        // return the infos of all data 
    }

    // READ ONE
    public function getByNim($nim) {
        $nim_safe = $this->db->real_escape_string($nim);
        // mysqli method that escapes special characters in a string so it can safely go into an SQL query.
        $result = $this->db->query("SELECT * FROM mahasiswa WHERE nim='$nim_safe'");
        // get from database the infos of a certain mahasiswa where nim is example : 070...47
        $mhs = $result->fetch_assoc();
        // Fetch the single row as associative array (key) not by index
        return $mhs; 
        // return the infos of a certain mahasiswa based on nim (key)
    }

}
?>
