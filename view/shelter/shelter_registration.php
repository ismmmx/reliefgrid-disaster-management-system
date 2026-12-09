<?php include __DIR__ . "/../../control/shelter/shelter_registration_control.php"; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Shelter Registration Form</title>
    <link rel="stylesheet" href="../../css/shelter/shelter_registration.css">
</head>

<body>
    <h1>Shelter & Volunteer Registration Form</h1>
    <form action="" method="post" enctype="multipart/form-data" novalidate>
        <fieldset>
            <legend>Shelter Information</legend>
            <label for="shelter_name">Shelter Name:</label>
            <input type="text" id="shelter_name" name="shelter_name">
            <span><?php echo $shelterNameError; ?></span>
            <br><br>

            <label for="manager_name">Manager Name:</label>
            <input type="text" id="manager_name" name="manager_name">
            <span><?php echo $managerNameError; ?></span>
            <br><br>

            <label for="email">Email:</label>
            <input type="email" id="email" name="email">
            <span><?php echo $emailError; ?></span>
            <br><br>

            <label for="phone">Phone Number:</label>
            <input type="tel" id="phone" name="phone">
            <span><?php echo $phoneError; ?></span>
            <br><br>

            <label for="zone">Zone:</label>
            <select id="zone" name="zone">
                <option value="">Select Zone</option>
                <option value="Dhaka">Dhaka</option>
                <option value="Sylhet">Sylhet</option>
                <option value="Chattogram">Chattogram</option>
                <option value="Khulna">Khulna</option>
            </select>
            <span><?php echo $zoneError; ?></span>
            <br><br>

            <label for="shelter_doc">Upload Document / Photo:</label>
            <input type="file" id="shelter_doc" name="shelter_doc">
            <span><?php echo $fileError; ?></span>
            <br><br>

            <input type="submit" name="submit" value="Register">
            <input type="reset" value="Clear Form" onclick="window.location.href=window.location.pathname;">
        </fieldset>
    </form>
</body>

</html>