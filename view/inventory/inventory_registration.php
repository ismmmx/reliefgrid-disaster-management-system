<?php
$inventoryControllerPath = __DIR__ . "/../../control/inventory/inventory_registration_control.php";
if (file_exists($inventoryControllerPath)) {
    include_once $inventoryControllerPath;
}

$fullname = $fullname ?? "";
$email = $email ?? "";
$phone = $phone ?? "";
$nid = $nid ?? "";
$empid = $empid ?? "";
$warehouse = $warehouse ?? "";
$region = $region ?? "";
$dob = $dob ?? "";
$gender = $gender ?? "";
$religion = $religion ?? "";
$blood = $blood ?? "";

$nameError = $nameError ?? "";
$emailError = $emailError ?? "";
$passwordError = $passwordError ?? "";
$confirmPassError = $confirmPassError ?? "";
$phoneError = $phoneError ?? "";
$nidError = $nidError ?? "";
$empidError = $empidError ?? "";
$warehouseError = $warehouseError ?? "";
$regionError = $regionError ?? "";
$dobError = $dobError ?? "";
$genderError = $genderError ?? "";
$religionError = $religionError ?? "";
$bloodError = $bloodError ?? "";
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory Registration - ReliefGrid</title>
    <link rel="stylesheet" href="../../css/inventory/inventory_registration.css">
</head>

<body>

    <table border="1" width="100%" cellpadding="10">
        <tr>
            <td align="center">
                <h1>ReliefGrid</h1>
                <h3>Inventory Manager Account Registration</h3>
            </td>
        </tr>
    </table>

    <br>

    <table border="1" width="100%" cellpadding="8">
        <tr>
            <td align="center">
                <a href="../home.php"><button type="button">Go to Home Page</button></a> |
                <a href="../login.php"><button type="button">Go to Login Page</button></a>
            </td>
        </tr>
    </table>

    <br>

    <form action="" method="post" novalidate>

        <fieldset>
            <legend><b>1. Personal & Account Information</b></legend>
            <br>

            <table border="0" cellpadding="8" align="center" width="90%">
                <tr>
                    <td><label for="fullname">Full Name:</label></td>
                    <td>
                        <input type="text" id="fullname" name="fullname" placeholder="Enter full name" value="<?php echo htmlspecialchars($fullname); ?>">
                        <br><span><?php echo $nameError; ?></span>
                    </td>

                    <td><label for="email">Email Address:</label></td>
                    <td>
                        <input type="email" id="email" name="email" placeholder="example@domain.com" value="<?php echo htmlspecialchars($email); ?>">
                        <br><span><?php echo $emailError; ?></span>
                    </td>
                </tr>

                <tr>
                    <td><label for="password">Password:</label></td>
                    <td>
                        <input type="password" id="password" name="password" placeholder="Min 6 characters">
                        <br><span><?php echo $passwordError; ?></span>
                    </td>

                    <td><label for="confirm_password">Confirm Password:</label></td>
                    <td>
                        <input type="password" id="confirm_password" name="confirm_password" placeholder="Re-enter password">
                        <br><span><?php echo $confirmPassError; ?></span>
                    </td>
                </tr>

                <tr>
                    <td><label for="phone">Phone Number:</label></td>
                    <td>
                        <input type="tel" id="phone" name="phone" placeholder="017XXXXXXXX" value="<?php echo htmlspecialchars($phone); ?>">
                        <br><span><?php echo $phoneError; ?></span>
                    </td>

                    <td><label for="nid">NID Number:</label></td>
                    <td>
                        <input type="text" id="nid" name="nid" placeholder="10-digit NID" value="<?php echo htmlspecialchars($nid); ?>">
                        <br><span><?php echo $nidError; ?></span>
                    </td>
                </tr>
            </table>
        </fieldset>

        <br>

        <fieldset>
            <legend><b>2. Warehouse & Logistics Details</b></legend>
            <br>

            <table border="0" cellpadding="8" align="center" width="90%">
                <tr>
                    <td><label for="empid">Employee ID:</label></td>
                    <td>
                        <input type="text" id="empid" name="empid" placeholder="EMP-XXXX" value="<?php echo htmlspecialchars($empid); ?>">
                        <br><span><?php echo $empidError; ?></span>
                    </td>

                    <td><label for="warehouse">Assigned Warehouse:</label></td>
                    <td>
                        <input type="text" id="warehouse" name="warehouse" placeholder="Enter warehouse name" value="<?php echo htmlspecialchars($warehouse); ?>">
                        <br><span><?php echo $warehouseError; ?></span>
                    </td>
                </tr>

                <tr>
                    <td><label for="region">Assigned District / Region:</label></td>
                    <td colspan="3">
                        <input type="text" id="region" name="region" placeholder="e.g. Dhaka" value="<?php echo htmlspecialchars($region); ?>">
                        <br><span><?php echo $regionError; ?></span>
                    </td>
                </tr>
            </table>
        </fieldset>

        <br>

        <fieldset>
            <legend><b>3. Additional Personal Details</b></legend>
            <br>

            <table border="0" cellpadding="8" align="center" width="90%">
                <tr>
                    <td><label for="dob">Date of Birth:</label></td>
                    <td>
                        <input type="date" id="dob" name="dob" value="<?php echo htmlspecialchars($dob); ?>">
                        <br><span><?php echo $dobError; ?></span>
                    </td>

                    <td><label for="gender">Gender:</label></td>
                    <td>
                        <select id="gender" name="gender">
                            <option value="">-- Select Gender --</option>
                            <option value="male" <?php if ($gender == "male") echo "selected"; ?>>Male</option>
                            <option value="female" <?php if ($gender == "female") echo "selected"; ?>>Female</option>
                            <option value="other" <?php if ($gender == "other") echo "selected"; ?>>Other</option>
                        </select>
                        <br><span><?php echo $genderError; ?></span>
                    </td>
                </tr>

                <tr>
                    <td><label for="religion">Religion:</label></td>
                    <td>
                        <select id="religion" name="religion">
                            <option value="">-- Select Religion --</option>
                            <option value="islam" <?php if ($religion == "islam") echo "selected"; ?>>Islam</option>
                            <option value="hinduism" <?php if ($religion == "hinduism") echo "selected"; ?>>Hinduism</option>
                            <option value="christianity" <?php if ($religion == "christianity") echo "selected"; ?>>Christianity</option>
                            <option value="buddhism" <?php if ($religion == "buddhism") echo "selected"; ?>>Buddhism</option>
                            <option value="other" <?php if ($religion == "other") echo "selected"; ?>>Other</option>
                        </select>
                        <br><span><?php echo $religionError; ?></span>
                    </td>

                    <td><label for="blood">Blood Group:</label></td>
                    <td>
                        <select id="blood" name="blood">
                            <option value="">-- Select Blood Group --</option>
                            <option value="A+" <?php if ($blood == "A+") echo "selected"; ?>>A+</option>
                            <option value="A-" <?php if ($blood == "A-") echo "selected"; ?>>A-</option>
                            <option value="B+" <?php if ($blood == "B+") echo "selected"; ?>>B+</option>
                            <option value="B-" <?php if ($blood == "B-") echo "selected"; ?>>B-</option>
                            <option value="O+" <?php if ($blood == "O+") echo "selected"; ?>>O+</option>
                            <option value="O-" <?php if ($blood == "O-") echo "selected"; ?>>O-</option>
                            <option value="AB+" <?php if ($blood == "AB+") echo "selected"; ?>>AB+</option>
                            <option value="AB-" <?php if ($blood == "AB-") echo "selected"; ?>>AB-</option>
                        </select>
                        <br><span><?php echo $bloodError; ?></span>
                    </td>
                </tr>
            </table>
        </fieldset>

        <br>

        <fieldset>
            <legend><b>4. Account Registration</b></legend>
            <br>
            <table border="0" cellpadding="8" align="center" width="90%">
                <tr>
                    <td colspan="4" align="center">
                        <button type="submit" name="submit">Register Inventory Manager</button>
                        <a href="inventory_registration.php"><button type="button">Clear All Fields</button></a>
                    </td>
                </tr>

            </table>
            <br>
            <p>&copy; 2026 ReliefGrid Disaster Management System | Inventory Module</p>
        </fieldset>

    </form>

    <br>

</body>

</html>