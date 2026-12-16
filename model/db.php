<?php

class mydb
{
    public function openConn()
    {
        $conn = new mysqli("localhost", "root", "", "reliefgrid_db");
        if ($conn->connect_error) {
            die("Database connection failed: " . $conn->connect_error);
        }
        $conn->set_charset("utf8mb4");
        return $conn;
    }

    public function emailExists($conn, $email)
    {
        $stmt = $conn->prepare("SELECT id FROM admins WHERE email = ? LIMIT 1");
        if (!$stmt) {
            return false;
        }
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();
        $exists = $stmt->num_rows > 0;
        $stmt->close();
        return $exists;
    }

    public function insertAdmin(
        $conn,
        $fullname,
        $email,
        $phone,
        $dob,
        $password,
        $region,
        $gender,
        $secret_key,
        $id_proof,
        $address
    ) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare(
            "INSERT INTO admins (fullname, email, phone, dob, password, region, gender, secret_key, id_proof, address) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
        );
        if (!$stmt) {
            return false;
        }
        $stmt->bind_param(
            "ssssssssss",
            $fullname,
            $email,
            $phone,
            $dob,
            $hashedPassword,
            $region,
            $gender,
            $secret_key,
            $id_proof,
            $address
        );
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }

    public function checkAdminLogin($conn, $email, $password)
    {
        $stmt = $conn->prepare("SELECT id, fullname, email, password, region FROM admins WHERE email = ? LIMIT 1");
        if (!$stmt) {
            return false;
        }
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows === 1) {
            $row = $result->fetch_assoc();
            $stmt->close();
            if (password_verify($password, $row["password"])) {
                return $row;
            }
            return false;
        }

        $stmt->close();
        return false;
    }

    public function getAdminByEmail($conn, $email)
    {
        $stmt = $conn->prepare("SELECT id, fullname, email, phone, dob, region, gender, secret_key, id_proof, address, created_at FROM admins WHERE email = ? LIMIT 1");
        if (!$stmt) {
            return false;
        }
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = ($result && $result->num_rows === 1) ? $result->fetch_assoc() : false;
        $stmt->close();
        return $row;
    }

    public function updateAdminByEmail(
        $conn,
        $currentEmail,
        $fullname,
        $email,
        $phone,
        $dob,
        $region,
        $gender,
        $secret_key,
        $id_proof,
        $address
    ) {
        $stmt = $conn->prepare(
            "UPDATE admins SET fullname = ?, email = ?, phone = ?, dob = ?, region = ?, gender = ?, secret_key = ?, id_proof = ?, address = ? WHERE email = ?"
        );
        if (!$stmt) {
            return false;
        }
        $stmt->bind_param(
            "ssssssssss",
            $fullname,
            $email,
            $phone,
            $dob,
            $region,
            $gender,
            $secret_key,
            $id_proof,
            $address,
            $currentEmail
        );
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }

    public function closeConn($conn)
    {
        if ($conn instanceof mysqli) {
            $conn->close();
        }
    }
}
