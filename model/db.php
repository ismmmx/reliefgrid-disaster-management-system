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
    
    /* START: EMERGENCY MODULE */
    public function emergencyEmailExists($conn, $email)
    {
        $stmt = $conn->prepare("SELECT id FROM emergency_requests WHERE email = ? LIMIT 1");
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

    public function insertEmergencyRequest(
        $conn,
        $fullname,
        $phone,
        $email,
        $password,
        $location,
        $familysize,
        $urgency,
        $shelter_status,
        $emergency_aid,
        $notes
    ) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $familyInt = (int) $familysize;
        $stmt = $conn->prepare(
            "INSERT INTO emergency_requests (fullname, phone, email, password, location, familysize, urgency, shelter_status, emergency_aid, notes) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
        );
        if (!$stmt) {
            return false;
        }
        $stmt->bind_param(
            "sssssissss",
            $fullname,
            $phone,
            $email,
            $hashedPassword,
            $location,
            $familyInt,
            $urgency,
            $shelter_status,
            $emergency_aid,
            $notes
        );
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }

    public function checkEmergencyLogin($conn, $email, $password)
    {
        $stmt = $conn->prepare("SELECT id, fullname, email, password, location, urgency FROM emergency_requests WHERE email = ? LIMIT 1");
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

    public function getEmergencyByEmail($conn, $email)
    {
        $stmt = $conn->prepare("SELECT id, fullname, phone, email, location, familysize, urgency, shelter_status, emergency_aid, notes, created_at FROM emergency_requests WHERE email = ? LIMIT 1");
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

    public function getAllEmergencyRequests($conn)
    {
        $stmt = $conn->prepare("SELECT id, fullname, phone, email, location, familysize, urgency, shelter_status, emergency_aid, notes, created_at FROM emergency_requests ORDER BY id DESC");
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

    public function searchEmergencyByKeyword($conn, $keyword, $field = "all")
    {
        $like = "%" . $keyword . "%";
        $allowedSql = [
            "fullname" => "SELECT id, fullname, phone, email, location, familysize, urgency, shelter_status, emergency_aid, notes, created_at FROM emergency_requests WHERE fullname LIKE ? ORDER BY id DESC",
            "phone" => "SELECT id, fullname, phone, email, location, familysize, urgency, shelter_status, emergency_aid, notes, created_at FROM emergency_requests WHERE phone LIKE ? ORDER BY id DESC",
            "email" => "SELECT id, fullname, phone, email, location, familysize, urgency, shelter_status, emergency_aid, notes, created_at FROM emergency_requests WHERE email LIKE ? ORDER BY id DESC",
            "location" => "SELECT id, fullname, phone, email, location, familysize, urgency, shelter_status, emergency_aid, notes, created_at FROM emergency_requests WHERE location LIKE ? ORDER BY id DESC",
            "urgency" => "SELECT id, fullname, phone, email, location, familysize, urgency, shelter_status, emergency_aid, notes, created_at FROM emergency_requests WHERE urgency LIKE ? ORDER BY id DESC",
            "shelter_status" => "SELECT id, fullname, phone, email, location, familysize, urgency, shelter_status, emergency_aid, notes, created_at FROM emergency_requests WHERE shelter_status LIKE ? ORDER BY id DESC",
            "emergency_aid" => "SELECT id, fullname, phone, email, location, familysize, urgency, shelter_status, emergency_aid, notes, created_at FROM emergency_requests WHERE emergency_aid LIKE ? ORDER BY id DESC",
        ];

        if (isset($allowedSql[$field])) {
            $stmt = $conn->prepare($allowedSql[$field]);
            if (!$stmt) {
                return [];
            }
            $stmt->bind_param("s", $like);
        } else {
            $stmt = $conn->prepare("SELECT id, fullname, phone, email, location, familysize, urgency, shelter_status, emergency_aid, notes, created_at FROM emergency_requests WHERE fullname LIKE ? OR phone LIKE ? OR email LIKE ? OR location LIKE ? OR urgency LIKE ? OR shelter_status LIKE ? OR emergency_aid LIKE ? ORDER BY id DESC");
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

    public function updateEmergencyRequest(
        $conn,
        $currentEmail,
        $fullname,
        $phone,
        $email,
        $location,
        $familysize,
        $urgency,
        $shelter_status,
        $emergency_aid,
        $notes
    ) {
        $familyInt = (int) $familysize;
        $stmt = $conn->prepare(
            "UPDATE emergency_requests SET fullname = ?, phone = ?, email = ?, location = ?, familysize = ?, urgency = ?, shelter_status = ?, emergency_aid = ?, notes = ? WHERE email = ?"
        );
        if (!$stmt) {
            return false;
        }
        $stmt->bind_param(
            "ssssisssss",
            $fullname,
            $phone,
            $email,
            $location,
            $familyInt,
            $urgency,
            $shelter_status,
            $emergency_aid,
            $notes,
            $currentEmail
        );
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }

    public function deleteEmergencyRequest($conn, $email)
    {
        $stmt = $conn->prepare("DELETE FROM emergency_requests WHERE email = ?");
        if (!$stmt) {
            return false;
        }
        $stmt->bind_param("s", $email);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }
    /* END: EMERGENCY MODULE */

    public function closeConn($conn)
    {
        if ($conn instanceof mysqli) {
            $conn->close();
        }
    }
}
?>