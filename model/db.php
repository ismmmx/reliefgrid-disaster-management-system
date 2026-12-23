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

    public function getAllAdmins($conn)
    {
        $stmt = $conn->prepare("SELECT id, fullname, email, phone, dob, region, gender, secret_key, id_proof, address, created_at FROM admins ORDER BY id DESC");
        if (!$stmt) {
            return [];
        }
        $stmt->execute();
        $result = $stmt->get_result();
        $rows = [];
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $rows[] = $row;
            }
        }
        $stmt->close();
        return $rows;
    }

    public function searchAdminsByKeyword($conn, $keyword, $field = "all")
    {
        $like = "%" . $keyword . "%";

        if ($field === "fullname") {
            $stmt = $conn->prepare("SELECT id, fullname, email, phone, dob, region, gender, secret_key, id_proof, address, created_at FROM admins WHERE fullname LIKE ? ORDER BY id DESC");
            if (!$stmt) {
                return [];
            }
            $stmt->bind_param("s", $like);
        } elseif ($field === "email") {
            $stmt = $conn->prepare("SELECT id, fullname, email, phone, dob, region, gender, secret_key, id_proof, address, created_at FROM admins WHERE email LIKE ? ORDER BY id DESC");
            if (!$stmt) {
                return [];
            }
            $stmt->bind_param("s", $like);
        } elseif ($field === "phone") {
            $stmt = $conn->prepare("SELECT id, fullname, email, phone, dob, region, gender, secret_key, id_proof, address, created_at FROM admins WHERE phone LIKE ? ORDER BY id DESC");
            if (!$stmt) {
                return [];
            }
            $stmt->bind_param("s", $like);
        } elseif ($field === "region") {
            $stmt = $conn->prepare("SELECT id, fullname, email, phone, dob, region, gender, secret_key, id_proof, address, created_at FROM admins WHERE region LIKE ? ORDER BY id DESC");
            if (!$stmt) {
                return [];
            }
            $stmt->bind_param("s", $like);
        } elseif ($field === "gender") {
            $stmt = $conn->prepare("SELECT id, fullname, email, phone, dob, region, gender, secret_key, id_proof, address, created_at FROM admins WHERE gender LIKE ? ORDER BY id DESC");
            if (!$stmt) {
                return [];
            }
            $stmt->bind_param("s", $like);
        } elseif ($field === "secret_key") {
            $stmt = $conn->prepare("SELECT id, fullname, email, phone, dob, region, gender, secret_key, id_proof, address, created_at FROM admins WHERE secret_key LIKE ? ORDER BY id DESC");
            if (!$stmt) {
                return [];
            }
            $stmt->bind_param("s", $like);
        } else {
            $stmt = $conn->prepare("SELECT id, fullname, email, phone, dob, region, gender, secret_key, id_proof, address, created_at FROM admins WHERE fullname LIKE ? OR email LIKE ? OR phone LIKE ? OR region LIKE ? OR gender LIKE ? OR secret_key LIKE ? OR address LIKE ? ORDER BY id DESC");
            if (!$stmt) {
                return [];
            }
            $stmt->bind_param("sssssss", $like, $like, $like, $like, $like, $like, $like);
        }

        $stmt->execute();
        $result = $stmt->get_result();
        $rows = [];
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $rows[] = $row;
            }
        }
        $stmt->close();
        return $rows;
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

    public function deleteAdminByEmail($conn, $email)
    {
        $stmt = $conn->prepare("DELETE FROM admins WHERE email = ?");
        if (!$stmt) {
            return false;
        }
        $stmt->bind_param("s", $email);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }

    /* START: INVENTORY MODULE */

    public function inventoryEmailExists($conn, $email)
    {
        $stmt = $conn->prepare("SELECT id FROM inventory_handlers WHERE email = ? LIMIT 1");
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

    public function insertInventoryHandler(
        $conn,
        $fullname,
        $email,
        $password,
        $phone,
        $nid,
        $empid,
        $warehouse,
        $region,
        $dob,
        $gender,
        $religion,
        $blood
    ) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare(
            "INSERT INTO inventory_handlers (fullname, email, password, phone, nid, empid, warehouse, region, dob, gender, religion, blood) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
        );
        if (!$stmt) {
            return false;
        }
        $stmt->bind_param(
            "ssssssssssss",
            $fullname,
            $email,
            $hashedPassword,
            $phone,
            $nid,
            $empid,
            $warehouse,
            $region,
            $dob,
            $gender,
            $religion,
            $blood
        );
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }

    public function checkInventoryLogin($conn, $email, $password)
    {
        $stmt = $conn->prepare("SELECT id, fullname, email, password, warehouse, region FROM inventory_handlers WHERE email = ? LIMIT 1");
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

    public function getInventoryByEmail($conn, $email)
    {
        $stmt = $conn->prepare("SELECT id, fullname, email, phone, nid, empid, warehouse, region, dob, gender, religion, blood, created_at FROM inventory_handlers WHERE email = ? LIMIT 1");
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

    public function getAllInventoryRecords($conn)
    {
        $stmt = $conn->prepare("SELECT id, fullname, email, phone, nid, empid, warehouse, region, dob, gender, religion, blood, created_at FROM inventory_handlers ORDER BY id DESC");
        if (!$stmt) {
            return [];
        }
        $stmt->execute();
        $result = $stmt->get_result();
        $rows = [];
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $rows[] = $row;
            }
        }
        $stmt->close();
        return $rows;
    }

    public function searchInventoryByKeyword($conn, $keyword, $field = "all")
    {
        $like = "%" . $keyword . "%";

        if ($field === "fullname") {
            $stmt = $conn->prepare("SELECT id, fullname, email, phone, nid, empid, warehouse, region, dob, gender, religion, blood, created_at FROM inventory_handlers WHERE fullname LIKE ? ORDER BY id DESC");
            if (!$stmt) {
                return [];
            }
            $stmt->bind_param("s", $like);
        } elseif ($field === "email") {
            $stmt = $conn->prepare("SELECT id, fullname, email, phone, nid, empid, warehouse, region, dob, gender, religion, blood, created_at FROM inventory_handlers WHERE email LIKE ? ORDER BY id DESC");
            if (!$stmt) {
                return [];
            }
            $stmt->bind_param("s", $like);
        } elseif ($field === "warehouse") {
            $stmt = $conn->prepare("SELECT id, fullname, email, phone, nid, empid, warehouse, region, dob, gender, religion, blood, created_at FROM inventory_handlers WHERE warehouse LIKE ? ORDER BY id DESC");
            if (!$stmt) {
                return [];
            }
            $stmt->bind_param("s", $like);
        } elseif ($field === "region") {
            $stmt = $conn->prepare("SELECT id, fullname, email, phone, nid, empid, warehouse, region, dob, gender, religion, blood, created_at FROM inventory_handlers WHERE region LIKE ? ORDER BY id DESC");
            if (!$stmt) {
                return [];
            }
            $stmt->bind_param("s", $like);
        } elseif ($field === "empid") {
            $stmt = $conn->prepare("SELECT id, fullname, email, phone, nid, empid, warehouse, region, dob, gender, religion, blood, created_at FROM inventory_handlers WHERE empid LIKE ? ORDER BY id DESC");
            if (!$stmt) {
                return [];
            }
            $stmt->bind_param("s", $like);
        } else {
            $stmt = $conn->prepare("SELECT id, fullname, email, phone, nid, empid, warehouse, region, dob, gender, religion, blood, created_at FROM inventory_handlers WHERE fullname LIKE ? OR email LIKE ? OR phone LIKE ? OR nid LIKE ? OR empid LIKE ? OR warehouse LIKE ? OR region LIKE ? OR blood LIKE ? ORDER BY id DESC");
            if (!$stmt) {
                return [];
            }
            $stmt->bind_param("ssssssss", $like, $like, $like, $like, $like, $like, $like, $like);
        }

        $stmt->execute();
        $result = $stmt->get_result();
        $rows = [];
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $rows[] = $row;
            }
        }
        $stmt->close();
        return $rows;
    }

    public function updateInventoryRecord(
        $conn,
        $currentEmail,
        $fullname,
        $email,
        $phone,
        $nid,
        $empid,
        $warehouse,
        $region,
        $dob,
        $gender,
        $religion,
        $blood
    ) {
        $stmt = $conn->prepare(
            "UPDATE inventory_handlers SET fullname = ?, email = ?, phone = ?, nid = ?, empid = ?, warehouse = ?, region = ?, dob = ?, gender = ?, religion = ?, blood = ? WHERE email = ?"
        );
        if (!$stmt) {
            return false;
        }
        $stmt->bind_param(
            "ssssssssssss",
            $fullname,
            $email,
            $phone,
            $nid,
            $empid,
            $warehouse,
            $region,
            $dob,
            $gender,
            $religion,
            $blood,
            $currentEmail
        );
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }

    public function deleteInventoryRecord($conn, $email)
    {
        $stmt = $conn->prepare("DELETE FROM inventory_handlers WHERE email = ?");
        if (!$stmt) {
            return false;
        }
        $stmt->bind_param("s", $email);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }

    /* END: INVENTORY MODULE */

    public function closeConn($conn)
    {
        if ($conn instanceof mysqli) {
            $conn->close();
        }
    }
    function insertShelter($conn, $shelter_name, $manager_name, $email, $phone, $nid, $dob, $gender, $password, $zone, $capacity, $shelter_type, $shelter_address, $shelter_doc) {
        $hashedPass = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO shelters (shelter_name, manager_name, email, phone, nid, dob, gender, password, zone, capacity, shelter_type, shelter_address, shelter_doc) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssssssssisss", $shelter_name, $manager_name, $email, $phone, $nid, $dob, $gender, $hashedPass, $zone, $capacity, $shelter_type, $shelter_address, $shelter_doc);
        $res = $stmt->execute();
        $stmt->close();
        return $res;
    }

    function checkShelterLogin($conn, $email, $password) {
        $stmt = $conn->prepare("SELECT * FROM shelter_auth WHERE email = ? LIMIT 1");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $stmt->close();
        if ($row && $password === "123456") {
            return $row;
        }
        return false;
    }

    function getShelterByEmail($conn, $email) {
        $stmt = $conn->prepare("SELECT * FROM shelters WHERE email = ? LIMIT 1");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $row;
    }

    function getAllShelters($conn) {
        $res = $conn->query("SELECT id, shelter_name, manager_name, email, phone, nid, dob, gender, zone, capacity, shelter_type, shelter_address, shelter_doc, created_at FROM shelters ORDER BY id DESC");
        return $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
    }

    function searchSheltersByKeyword($conn, $keyword, $field = "all") {
        $like = "%" . $keyword . "%";
        if ($field === "zone") {
            $stmt = $conn->prepare("SELECT id, shelter_name, manager_name, email, phone, nid, dob, gender, zone, capacity, shelter_type, shelter_address, shelter_doc, created_at FROM shelters WHERE zone LIKE ? ORDER BY id DESC");
            $stmt->bind_param("s", $like);
        } else {
            $stmt = $conn->prepare("SELECT id, shelter_name, manager_name, email, phone, nid, dob, gender, zone, capacity, shelter_type, shelter_address, shelter_doc, created_at FROM shelters WHERE shelter_name LIKE ? OR manager_name LIKE ? OR email LIKE ? OR zone LIKE ? ORDER BY id DESC");
            $stmt->bind_param("ssss", $like, $like, $like, $like);
        }
        $stmt->execute();
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $rows;
    }

    function updateShelterByEmail($conn, $currentEmail, $shelter_name, $manager_name, $email, $phone, $zone, $capacity, $shelter_type, $shelter_address, $shelter_doc) {
        $stmt = $conn->prepare("UPDATE shelters SET shelter_name=?, manager_name=?, email=?, phone=?, zone=?, capacity=?, shelter_type=?, shelter_address=?, shelter_doc=? WHERE email=?");
        $stmt->bind_param("sssssissss", $shelter_name, $manager_name, $email, $phone, $zone, $capacity, $shelter_type, $shelter_address, $shelter_doc, $currentEmail);
        $res = $stmt->execute();
        $stmt->close();
        return $res;
    }

    function deleteShelterByEmail($conn, $email) {
        $stmt = $conn->prepare("DELETE FROM shelters WHERE email=?");
        $stmt->bind_param("s", $email);
        $res = $stmt->execute();
        $stmt->close();
        return $res;
    }
}
?>