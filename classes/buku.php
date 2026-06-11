<?php

require_once "config/Database.php";

class Buku extends Database
{

    public function tampil()
    {

        $data = [];

        $result = mysqli_query(
            $this->conn,
            "SELECT * FROM buku ORDER BY id DESC"
        );

        while($row = mysqli_fetch_assoc($result)){

            $data[] = $row;

        }

        return $data;
    }

    public function upload()
    {

        $namaFile =
        $_FILES['cover']['name'];

        $tmpName =
        $_FILES['cover']['tmp_name'];

        if($namaFile == ''){

            return "default.png";

        }

        move_uploaded_file(
            $tmpName,
            "img/".$namaFile
        );

        return $namaFile;
    }

    public function tambah($data)
    {

        $judul =
        htmlspecialchars(
            $data['judul']
        );

        $penulis =
        htmlspecialchars(
            $data['penulis']
        );

        $kategori =
        htmlspecialchars(
            $data['kategori']
        );

        $stok =
        (int)$data['stok'];

        $cover =
        $this->upload();

        mysqli_query(
            $this->conn,
            "INSERT INTO buku
            (
                judul,
                penulis,
                kategori,
                cover,
                stok
            )
            VALUES
            (
                '$judul',
                '$penulis',
                '$kategori',
                '$cover',
                '$stok'
            )"
        );

        return mysqli_affected_rows(
            $this->conn
        );
    }

    public function hapus($id)
    {

        mysqli_query(
            $this->conn,
            "DELETE FROM buku
            WHERE id='$id'"
        );

        return mysqli_affected_rows(
            $this->conn
        );
    }

    public function ubah($data)
    {

        $id =
        $data['id'];

        $judul =
        htmlspecialchars(
            $data['judul']
        );

        $penulis =
        htmlspecialchars(
            $data['penulis']
        );

        $kategori =
        htmlspecialchars(
            $data['kategori']
        );

        $stok =
        (int)$data['stok'];

        $coverLama =
        $data['coverLama'];

        if(
            $_FILES['cover']['error']
            === 4
        ){

            $cover =
            $coverLama;

        }else{

            $cover =
            $this->upload();

        }

        mysqli_query(
            $this->conn,
            "UPDATE buku SET

            judul='$judul',
            penulis='$penulis',
            kategori='$kategori',
            cover='$cover',
            stok='$stok'

            WHERE id='$id'"
        );

        return mysqli_affected_rows(
            $this->conn
        );
    }

}