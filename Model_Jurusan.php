<?php
class Model_Jurusan {
     // static : we can call it directly (with ::) without creating an object
    public static $jurusan_list = [
        1=>"IMT", 2=>"IBM-RC", 3=>"IBM-IC", 4=>"ISB", 5=>"FK",
        6=>"PSY", 7=>"CB", 8=>"FKG", 9=>"HTB", 10=>"ARS"
    ];

    // static : we can call it directly (with ::) without creating an object
    // get the $id parameter (example :7 )
    public static function getNamaJurusan($id) {
        return self::$jurusan_list[$id] ;
        // self(class, static) is just like $this(object)  :: calling $jurusan_list [7] return "CB"
    }
}
?>
