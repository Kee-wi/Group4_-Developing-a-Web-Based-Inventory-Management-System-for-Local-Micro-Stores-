
<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Registration</title>
   <link rel="stylesheet" href="styles.css">
</head>
<body class="login-body">
    <div class="login-container">
       <h1 class="login-title">Registration</h1>
       <form id="registrationForm" action="db_register.php" method="post">
          <div class="form-group">
             <input type="text" class="form-input" placeholder="Full Name:" name="fullName" id="fullName" required>
          </div>
          <div class="form-group">
             <input type="email" class="form-input" placeholder="Email:" name="email" id="email" required>
          </div>
          <div class="form-group">
             <input type="password" class="form-input" placeholder="Password:" name="password" id="password" required>
          </div>
          <div class="form-group">
             <input type="password" class="form-input" placeholder="Confirm Password:" name="confirmPassword" id="confirmPassword" required>
          </div>

          <!-- Gender Selection -->
          <div class="form-group">
             <select class="form-input" id="gender" name="gender" required>
                <option value="">Select Gender</option>
                <option value="Male">Male</option>
                <option value="Female">Female</option>
                <option value="Other">Other</option>
                <option value="Prefer Not to Say">Prefer Not to Say</option>
             </select>
          </div>

          <!-- Submit Button -->
          <button type="submit" class="login-btn">Register</button>

          <p>Already have an account? <a href='index.php'>Login</a></p>
      </form>
   </div>

   <!--JS -->
   <script>
    // Registration Form
    const registrationForm = document.getElementById('registrationForm');
    if (registrationForm) {
        registrationForm.addEventListener('submit', (event) => {
            event.preventDefault();

            const fullName = document.getElementById('fullName').value;
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirmPassword').value;
            const gender = document.getElementById('gender').value;

            // Remove old message before showing new
            let oldMessage = registrationForm.querySelector('.form-message');
            if (oldMessage) oldMessage.remove();

            const message = document.createElement('p');
            message.classList.add('form-message');

            if (password !== confirmPassword) {
                message.textContent = " Passwords do not match!";
                message.style.color = "red";
                console.log(" Registration failed: Passwords do not match");
            } else {
                message.textContent = " Registration Successful!";
                message.style.color = "green";
                console.log(" Registration successful");
                console.log("User Info:", { fullName, email, gender });
                registrationForm.submit();
            }

            registrationForm.appendChild(message);
        });
    }
   </script>
</body>
</html>
