<?php include "../control/login_control.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>ReliefGrid - System Login</title>
   <link rel="stylesheet" href="../css/login.css">
</head>
<body>
   <header class="navbar" id="login-navbar">
       <div class="logo-container">
           <h1 class="logo-title">ReliefGrid</h1>
           <span class="logo-sub">Disaster Management</span>
       </div>
       <nav class="nav-links">
           <a href="home.php">Home</a>
           <a href="login.php" class="active">Login</a>
           <a href="home.php#register-section" class="btn-nav">Register</a>
       </nav>
   </header>
   <main class="login-wrapper">
       <div class="login-card">
           <div class="login-header">
               <h2>User Account Login</h2>
               <p>Select your assigned role and enter credentials to access dashboard</p>
           </div>
           <form name="loginForm" id="loginForm" action="" method="post"
                 onsubmit="return validateLogin()" onreset="clearLoginErrors()" class="login-form" novalidate>
               <div class="form-group">
                   <label for="email">User Email Address</label>
                   <input type="email" id="email" name="email" placeholder="name@domain.com" value="<?php echo htmlspecialchars($email); ?>">
                   <span id="emailError" class="error-msg" style="color: red;"><?php echo $emailError; ?></span>
               </div>
               <div class="form-group">
                   <label for="password">Password</label>
                   <input type="password" id="password" name="password" placeholder="Enter password">
                   <span id="passwordError" class="error-msg" style="color: red;"><?php echo $passwordError; ?></span>
               </div>
               <div class="form-group">
                   <label for="role">System Access Role</label>
                   <select id="role" name="role">
                       <option value="">-- Select Your System Role --</option>
                       <option value="admin" <?php if ($role == "admin") echo "selected"; ?>>System Admin</option>
                       <option value="shelter" <?php if ($role == "shelter") echo "selected"; ?>>Shelter & Volunteer Manager</option>
                       <option value="inventory" <?php if ($role == "inventory") echo "selected"; ?>>Relief Inventory Handler</option>
                       <option value="emergency" <?php if ($role == "emergency") echo "selected"; ?>>Emergency Requester / Victim</option>
                   </select>
                   <span id="roleError" class="error-msg" style="color: red;"><?php echo $roleError; ?></span>
               </div>
               <div class="form-options">
                   <label class="checkbox-container" for="remember">
                       <input type="checkbox" id="remember" name="remember" value="yes">
                       <span>Remember Login Session</span>
                   </label>
               </div>
               <div class="button-group">
                   <button type="submit" name="submit" class="btn btn-primary">Login to Account</button>
                   <button type="reset" class="btn btn-outline">Clear</button>
               </div>
               <p id="loginSuccess" class="success-msg"></p>
           </form>
           <div class="login-footer">
               <p>Don't have an account yet?</p>
               <a href="home.php#register-section" class="register-link">Register New Department Account</a>
           </div>
       </div>
   </main>
   <footer class="footer">
       <p>© 2026 ReliefGrid Disaster Management System | Group 4 (CSC 3215)</p>
   </footer>
   <script src="../js/login.js"></script>
</body>
</html>