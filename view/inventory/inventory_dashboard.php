<?php
include "../../control/inventory/inventory_dashboard_control.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory Handler Dashboard - ReliefGrid</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #e0f2fe 0%, #f1f5f9 100%);
            color: #1e293b;
            min-height: 100vh;
            padding: 30px 15px;
        }
        .container {
            max-width: 1080px;
            margin: auto;
            background: #ffffff;
            padding: 30px 35px;
            border-radius: 14px;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.08);
        }
        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            border-bottom: 2px solid #e2e8f0;
            padding-bottom: 18px;
            margin-bottom: 25px;
        }
        .topbar h2 {
            color: #1e3a8a;
            font-size: 26px;
            margin-bottom: 5px;
        }
        .topbar p {
            color: #475569;
            font-size: 14px;
        }
        h3 {
            color: #0f172a;
            font-size: 19px;
            margin-bottom: 14px;
            border-left: 4px solid #2563eb;
            padding-left: 10px;
        }
        .btn {
            padding: 10px 18px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            transition: transform 0.15s ease, box-shadow 0.15s ease, opacity 0.15s ease;
            display: inline-block;
        }
        .btn:hover { transform: translateY(-1px); opacity: 0.95; }
        .btn-logout { background: #ef4444; color: #fff; box-shadow: 0 4px 10px rgba(239, 68, 68, 0.25); }
        .btn-update { background: #2563eb; color: #fff; box-shadow: 0 4px 10px rgba(37, 99, 235, 0.25); }
        .btn-delete { background: #dc2626; color: #fff; margin-left: 10px; box-shadow: 0 4px 10px rgba(220, 38, 38, 0.25); }

        .msg {
            background: #dcfce7;
            color: #166534;
            padding: 10px 14px;
            border-radius: 8px;
            border: 1px solid #86efac;
            margin-bottom: 18px;
            font-weight: 600;
        }
        .err {
            background: #fee2e2;
            color: #991b1b;
            padding: 10px 14px;
            border-radius: 8px;
            border: 1px solid #fca5a5;
            margin-bottom: 18px;
            font-weight: 600;
        }
        form {
            display: grid;
            grid-template-columns: 160px 1fr;
            gap: 14px 18px;
            align-items: center;
            background: #f8fafc;
            padding: 25px 30px;
            border-radius: 10px;
            border: 1px solid #e2e8f0;
        }
        form label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            color: #334155;
            margin-bottom: 0;
        }
        form input, form select {
            width: 100%;
            max-width: 450px;
            padding: 10px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 14px;
            background: #fff;
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        form input:focus, form select:focus, .search-box input:focus, .search-box select:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
        }
        form br { display: none; }
       .form-actions {
            grid-column: 1 / -1;
            display: flex;
            flex-direction: row;
            align-items: center;
            gap: 12px;
            margin-top: 12px;
            padding-left: 178px; /* Label (160px) + Gap (18px) */
        }
        .form-actions .btn,
        .form-actions .btn-update,
        .form-actions .btn-delete {
            margin: 0 !important;
            width: auto !important;
        }
        hr { border: none; border-top: 2px dashed #cbd5e1; margin: 32px 0; }

        .search-box {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 16px;
        }
        .search-box input {
            flex: 1;
            min-width: 240px;
            padding: 10px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 14px;
        }
        .search-box select {
            padding: 10px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 14px;
            background: #fff;
            cursor: pointer;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.05);
        }
        thead tr {
            background: #1e3a8a;
            color: #ffffff;
        }
        th, td {
            padding: 12px 14px;
            text-align: left;
            font-size: 14px;
            border-bottom: 1px solid #e2e8f0;
        }
        tbody tr:nth-child(even) { background: #f8fafc; }
        tbody tr:hover { background: #eff6ff; }
    </style>
</head>
<body>
<div class="container">
    <div class="topbar">
        <div>
            <h2>Inventory Handler Dashboard</h2>
            <p>Welcome, <strong><?php echo htmlspecialchars($_SESSION["inventory_name"] ?? ""); ?></strong> | Last Visit (Cookie): <?php echo htmlspecialchars($lastVisit); ?></p>
        </div>
        <div>
            <a href="../../control/logout_control.php" class="btn btn-logout">Logout</a>
        </div>
    </div>

    <?php if (!empty($message)): ?>
        <p class="msg"><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>
    <?php if (!empty($error)): ?>
        <p class="err"><?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>

    <h3>My Profile (Update / Delete)</h3>
    <?php if ($profile): ?>
    <form method="post" action="">
        <label>Full Name</label>
        <input type="text" name="fullname" value="<?php echo htmlspecialchars($profile["fullname"]); ?>">

        <label>Email</label>
        <input type="email" name="email" value="<?php echo htmlspecialchars($profile["email"]); ?>">

        <label>Phone</label>
        <input type="text" name="phone" value="<?php echo htmlspecialchars($profile["phone"]); ?>">

        <label>NID</label>
        <input type="text" name="nid" value="<?php echo htmlspecialchars($profile["nid"]); ?>">

        <label>Employee ID</label>
        <input type="text" name="empid" value="<?php echo htmlspecialchars($profile["empid"]); ?>">

        <label>Warehouse</label>
        <input type="text" name="warehouse" value="<?php echo htmlspecialchars($profile["warehouse"]); ?>">

        <label>Region</label>
        <input type="text" name="region" value="<?php echo htmlspecialchars($profile["region"]); ?>">

        <label>Date of Birth</label>
        <input type="date" name="dob" value="<?php echo htmlspecialchars($profile["dob"]); ?>">

        <label>Gender</label>
        <select name="gender">
            <option value="male" <?php if ($profile["gender"] === "male") echo "selected"; ?>>Male</option>
            <option value="female" <?php if ($profile["gender"] === "female") echo "selected"; ?>>Female</option>
            <option value="other" <?php if ($profile["gender"] === "other") echo "selected"; ?>>Other</option>
        </select>

        <label>Religion</label>
        <select name="religion">
            <option value="islam" <?php if ($profile["religion"] === "islam") echo "selected"; ?>>Islam</option>
            <option value="hinduism" <?php if ($profile["religion"] === "hinduism") echo "selected"; ?>>Hinduism</option>
            <option value="christianity" <?php if ($profile["religion"] === "christianity") echo "selected"; ?>>Christianity</option>
            <option value="buddhism" <?php if ($profile["religion"] === "buddhism") echo "selected"; ?>>Buddhism</option>
            <option value="other" <?php if ($profile["religion"] === "other") echo "selected"; ?>>Other</option>
        </select>

        <label>Blood Group</label>
        <select name="blood">
            <?php foreach (["A+", "A-", "B+", "B-", "O+", "O-", "AB+", "AB-"] as $bg): ?>
                <option value="<?php echo $bg; ?>" <?php if ($profile["blood"] === $bg) echo "selected"; ?>><?php echo $bg; ?></option>
            <?php endforeach; ?>
        </select>

        <br><br>
        <div class="form-actions">
        <button type="submit" name="update_profile" class="btn btn-update">Update Profile</button>
        <button type="submit" name="delete_account" class="btn btn-delete" onclick="return confirm('Are you sure you want to delete your account?');">Delete Account</button>
            </div>
    </form>
    <?php endif; ?>

    <hr style="margin: 30px 0;">

    <h3>Live Search Inventory Handlers (AJAX + JSON)</h3>
    <div class="search-box">
        <input type="text" id="searchKeyword" placeholder="Search by name, email, warehouse, region, empid...">
        <select id="searchField">
            <option value="all">All Fields</option>
            <option value="fullname">Full Name</option>
            <option value="email">Email</option>
            <option value="warehouse">Warehouse</option>
            <option value="region">Region</option>
            <option value="empid">Employee ID</option>
        </select>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Full Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Emp ID</th>
                <th>Warehouse</th>
                <th>Region</th>
                <th>Blood</th>
            </tr>
        </thead>
        <tbody id="inventoryTableBody">
            <?php foreach ($allRecords as $row): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row["id"]); ?></td>
                    <td><?php echo htmlspecialchars($row["fullname"]); ?></td>
                    <td><?php echo htmlspecialchars($row["email"]); ?></td>
                    <td><?php echo htmlspecialchars($row["phone"]); ?></td>
                    <td><?php echo htmlspecialchars($row["empid"]); ?></td>
                    <td><?php echo htmlspecialchars($row["warehouse"]); ?></td>
                    <td><?php echo htmlspecialchars($row["region"]); ?></td>
                    <td><?php echo htmlspecialchars($row["blood"]); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<script src="../../js/inventory/inventory_search.js"></script>
</body>
</html>