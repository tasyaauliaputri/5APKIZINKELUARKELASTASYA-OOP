
<?php

class Koneksi
{
   private $host = "localhost";
private $username = "root";
private $password = "";
private $database = "izinkeluarkelasoop";

    protected $koneksi;

    public function __construct()
    {
        $this->koneksi = new mysqli(
            $this->host,
            $this->username,
            $this->password,
            $this->database
        );

        if ($this->koneksi->connect_error) {
            die("Koneksi database gagal: " . $this->koneksi->connect_error);
        }

        $this->koneksi->set_charset("utf8mb4");
    }

    public function getKoneksi()
    {
        return $this->koneksi;
    }
}
