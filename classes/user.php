<?php

require_once __DIR__ . "/../config/database.php";

class User extends Database
{
    public function register($nama, $username, $email, $password, $konfirmasi)
    {
        $nama = htmlspecialchars($nama);
        $username = htmlspecialchars($username);
        $email = htmlspecialchars($email);

        if ($password != $konfirmasi) {
            return false;
        }

        $password_hash = password_hash($password, PASSWORD_DEFAULT);

        $query = "INSERT INTO users (nama, username, email, password)
                  VALUES ('$nama', '$username', '$email', '$password_hash')";

        return mysqli_query($this->conn, $query);
    }

    public function login($username, $password)
    {
        $result = mysqli_query(
            $this->conn,
            "SELECT * FROM users WHERE username='$username'"
        );

        if (mysqli_num_rows($result) == 1) {

            $row = mysqli_fetch_assoc($result);

            if (password_verify($password, $row['password'])) {
                return $row;
            }
        }

        return false;
    }
}