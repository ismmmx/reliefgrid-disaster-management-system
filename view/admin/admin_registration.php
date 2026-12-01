<?php include "../../control/admin/admin_registration_control.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>ReliefGrid - System Admin Registration</title>
   <link rel="stylesheet" href="../../css/admin/admin_registration.css">
</head>
<body>
   <header class="navbar" id="admin-navbar">
       <div class="logo-container">
           <h1 class="logo-title">ReliefGrid</h1>
           <span class="logo-sub">Admin Registration Portal</span>
       </div>
       <nav class="nav-links">
           <a href="../home.php" class="btn-nav-outline">Go to Home Page</a>
           <a href="../login.php" class="btn-nav">Go to Login Page</a>
       </nav>
   </header>
   <main class="container">
       <div class="registration-card">
           <div class="card-title-bar">
               <h2>System Administrator Account Registration</h2>
               <p>Authorized access portal for disaster response management personnel</p>
           </div>
           <form name="adminForm" id="adminForm" action="" method="post" enctype="multipart/form-data"
                 onreset="clearAdminErrors()" class="admin-form" novalidate>
               <fieldset class="form-fieldset">
                   <legend>1. Personal & Account Credentials</legend>
                   <div class="form-grid">
                       <div class="form-group">
                           <label for="fullname">Full Name *</label>
                           <input type="text" id="fullname" name="fullname" placeholder="e.g. Ishmam Mubtasim" value="<?php echo htmlspecialchars($fullname); ?>" onkeyup="fullnamefunc()">
                           <span id="nameError" class="error-msg" style="color: #ff6b6b;"><?php echo $nameError; ?></span>
                       </div>
                       <div class="form-group">
                           <label for="email">Official Email Address *</label>
                           <input type="email" id="email" name="email" placeholder="admin@reliefgrid.org" value="<?php echo htmlspecialchars($email); ?>" onkeyup="emailfunc()">
                           <span id="emailError" class="error-msg" style="color: #ff6b6b;"><?php echo $emailError; ?></span>
                       </div>
                       <div class="form-group">
                           <label for="phone">Contact Phone Number *</label>
                           <input type="tel" id="phone" name="phone" placeholder="017XXXXXXXX" value="<?php echo htmlspecialchars($phone); ?>" onkeyup="phonefunc()">
                           <span id="phoneError" class="error-msg" style="color: #ff6b6b;"><?php echo $phoneError; ?></span>
                       </div>
                       <div class="form-group">
                           <label for="dob">Date of Birth (Min 18 Years) *</label>
                           <input type="date" id="dob" name="dob" value="<?php echo htmlspecialchars($dob); ?>" onchange="dobfunc()">
                           <span id="dobError" class="error-msg" style="color: #ff6b6b;"><?php echo $dobError; ?></span>
                       </div>
                       <div class="form-group">
                           <label for="password">Password *</label>
                           <input type="password" id="password" name="password" placeholder="Min 6 chars" onkeyup="passcheckfunc()">
                           <span id="passwordError" class="error-msg" style="color: #ff6b6b;"><?php echo $passwordError; ?></span>
                       </div>
                       <div class="form-group">
                           <label for="confirm_password">Confirm Password *</label>
                           <input type="password" id="confirm_password" name="confirm_password" placeholder="Re-enter password" onkeyup="confirmpassfunc()">
                           <span id="confirmPasswordError" class="error-msg" style="color: #ff6b6b;"><?php echo $confirmPasswordError; ?></span>
                       </div>
                   </div>
               </fieldset>
               <fieldset class="form-fieldset">
                   <legend>2. Administrative Authorization & Jurisdiction</legend>
                   <div class="form-grid">
                       <div class="form-group">
                           <label for="region">Assigned Region / District *</label>
                           <input type="text" id="region" name="region" placeholder="e.g. Feni, Sylhet" value="<?php echo htmlspecialchars($region); ?>" onkeyup="regionfunc()">
                           <span id="regionError" class="error-msg" style="color: #ff6b6b;"><?php echo $regionError; ?></span>
                       </div>
                       <div class="form-group">
                           <label>Gender *</label>
                           <div class="radio-group">
                               <label><input type="radio" name="gender" value="Male" <?php if ($gender == "" || $gender == "Male") echo "checked"; ?>> Male</label>
                               <label><input type="radio" name="gender" value="Female" <?php if ($gender == "Female") echo "checked"; ?>> Female</label>
                               <label><input type="radio" name="gender" value="Other" <?php if ($gender == "Other") echo "checked"; ?>> Other</label>
                           </div>
                           <span id="genderError" class="error-msg" style="color: #ff6b6b;"><?php echo $genderError; ?></span>
                       </div>
                       <div class="form-group">
                           <label for="secret_key">Authorization Token (Start with ADMIN) *</label>
                           <input type="password" id="secret_key" name="secret_key" placeholder="e.g. ADMIN123" onkeyup="secretkeyfunc()">
                           <span id="secretKeyError" class="error-msg" style="color: #ff6b6b;"><?php echo $secretKeyError; ?></span>
                       </div>
                       <div class="form-group">
                           <label for="id_proof">Identity Proof Document (PDF/JPG/PNG) *</label>
                           <input type="file" id="id_proof" name="id_proof" class="file-input" onchange="idprooffunc()">
                           <span id="fileError" class="error-msg" style="color: #ff6b6b;"><?php echo $fileError; ?></span>
                       </div>
                   </div>
                   <div class="form-group full-width">
                       <label for="address">Administrative Office Address & Notes *</label>
                       <textarea id="address" name="address" rows="3" style="resize:none" placeholder="Enter full office address..." onkeyup="addressfunc()"><?php echo htmlspecialchars($address); ?></textarea>
                       <span id="addressError" class="error-msg" style="color: #ff6b6b;"><?php echo $addressError; ?></span>
                   </div>
               </fieldset>
               <div class="form-actions">
                   <button type="submit" name="submit" class="btn btn-primary">Register Administrator</button>
                   <button type="reset" class="btn btn-secondary">Reset Form</button>
               </div>
               <br>
               <p id="regSuccess" class="success-msg" style="text-align: center; font-weight: bold; font-size: 18px;"></p>
           </form>
       </div>
   </main>
   <footer class="footer">
       <p>&copy; 2026 ReliefGrid Administrator Module</p>
   </footer>
   <script src="../../js/admin/admin_registration.js"></script>
</body>
</html>