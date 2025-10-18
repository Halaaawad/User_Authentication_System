<?php
session_start();

// Initialize old_data and errorFields
$old_data = isset($_SESSION['old_data']) ? $_SESSION['old_data'] : [];
$errorFields = isset($_SESSION['errorFields']) ? $_SESSION['errorFields'] : [];

// --- Process form first, before any HTML ---
if (isset($_POST['submit'])) {
    $conn = mysqli_connect('localhost', 'root', '', 'registration');
    if (!$conn) die("Connection failed: " . mysqli_connect_error());

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $pwd = trim($_POST['pwd']);
    $cpwd = trim($_POST['cpwd']);

    $errors = [];
    $errorFields = [];

    // Validations
    if ($name === '') { $errors[] = "Name is required."; $errorFields[] = 'name'; }
    if ($email === '') { $errors[] = "Email is required."; $errorFields[] = 'email'; }
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) { $errors[] = "Invalid email format."; $errorFields[] = 'email'; }
    if ($pwd === '') { $errors[] = "Password is required."; $errorFields[] = 'pwd'; }
    if ($cpwd === '') { $errors[] = "Confirm Password is required."; $errorFields[] = 'cpwd'; }
    elseif ($pwd !== $cpwd) { $errors[] = "Passwords do not match."; $errorFields[] = 'pwd'; $errorFields[] = 'cpwd'; }

    // Check duplicate email
    if (empty($errors)) {
        $query = mysqli_query($conn, "SELECT * FROM user WHERE email='$email'");
        if (mysqli_num_rows($query) > 0) {
            $errors[] = "Email is already registered.";
            $errorFields[] = 'email';
        }
    }

    if (!empty($errors)) {
        $_SESSION['error'] = implode("<br>", $errors);
        $_SESSION['errorFields'] = $errorFields;
        $_SESSION['old_data'] = $_POST;
        mysqli_close($conn);
        header("Location: registration.php");
        exit();
    }

    // Save with MD5
    $hashedPwd = md5($pwd);
    $insert = mysqli_query($conn, "INSERT INTO user (name,email,password) VALUES ('$name','$email','$hashedPwd')");
    if ($insert) {
        $_SESSION['success'] = "Registration successful! You can now log in.";
        $_SESSION['name'] = $name;
        mysqli_close($conn);
        header("Location: welcome_page.php");
        exit();
    } else {
        $_SESSION['error'] = "Error during registration.";
        $_SESSION['old_data'] = $_POST;
        mysqli_close($conn);
        header("Location: registration.php");
        exit();
    }
}
?>

<html>
<head>
    <title>CHATAPP REGISTRATION</title>
    <style type="text/css">
        body {
            font-family: Arial, sans-serif;
            background-image: url('background.jpg');
            background-size: cover;      /* makes the image cover the entire page */
            background-repeat: no-repeat; /* prevents tiling */
            background-position: center; 
        }
        input {
            width: 300px;
            height: 45px;
            font-size: 18px;
            padding: 5px 10px;
            border-radius: 6px;
            border: 2px solid #1a73e8;
            box-sizing: border-box;
        }
        input[type="submit"] {
            width: 150px;
            background-color: #1a73e8;
            color: white;
            font-size: 18px;
            cursor: pointer;
        }
        td {
            font-size: 20px;
            padding: 8px;
        }
        h1 {
            margin-top: 20px;
            margin-bottom: 10px;
            color:#e75480;
            font-size:50px;
            text-align:center;
        }
        .error {
            border: 2px #bd0969f2 ;
            background-color: #f056a899;
        }
        .error-message {
            color: #1066b8ff;
            border-radius: 5px;          
            background-color: rgba(248, 226, 233, 0.86);
            text-align: center;
            font-weight: bold;
            margin-top: 10px;
        }
    </style>

    <script>
        function validateForm() {
            const nameField = document.forms["registerForm"]["name"];
            const emailField = document.forms["registerForm"]["email"];
            const pwdField = document.forms["registerForm"]["pwd"];
            const cpwdField = document.forms["registerForm"]["cpwd"];
            const errorText = document.getElementById("errorText");

            // Reset styles and message
            [nameField, emailField, pwdField, cpwdField].forEach(f => f.classList.remove("error"));
            errorText.textContent = "";

            let valid = true;

            if (nameField.value.trim() === "" ) {
                errors.push("Your name is required.");
                nameField.classList.add("error");
                valid = false;
            } 
            if (emailField.value.trim() === "")
            {
                errors.push("Your email is required.");
                emailField.classList.add("error");
                valid = false;
            }
            if (pwdField.value.trim() === "")
            {
                errors.push("Your password is required.");
                pwdField.classList.add("error");
                valid = false;
            }
            if (cpwdField.value.trim() === "")
            {
                errors.push("Please confirm your password.");
                cpwdField.classList.add("error");
                valid = false;
            }

            if (!emailField.value.includes("@")) {
                errors.push("Please enter a valid email address.");
                emailField.classList.add("error");
                valid = false;
            } 
            if (pwdField.value !== cpwdField.value) {
                errors.push("Passwords do not match.");
                pwdField.classList.add("error");
                cpwdField.classList.add("error");
                valid = false;
            }
      return valid; // Prevent form submission if not valid
    }
    errorText.innerHTML = errors.join("<br>");

  </script>
</head>

<body>
    <h1>REGISTER</h1>
    <!-- displays errors or success messages -->
    <div id="errorText" class="error-message">
        <?php
        if (isset($_SESSION['error'])) {
            echo $_SESSION['error'];
            unset($_SESSION['error']);
            unset($_SESSION['errorFields']);
        } 
  ?>
</div>

    <form name="registerForm" action="#" method="post" onsubmit="return validateForm()">
  <table cellspacing="5" align="center">

    <tr>
      <td>User name:</td>
      <td>
        <input type="text" name="name"
          class="<?php echo (isset($errorFields) && in_array('name', $errorFields)) ? 'error' : ''; ?>"
          value="<?php echo isset($old_data['name']) ? htmlspecialchars($old_data['name']) : ''; ?>">
      </td>
    </tr>

    <tr>
      <td>Email:</td>
      <td>
        <input type="email" name="email"
          class="<?php echo (isset($errorFields) && in_array('email', $errorFields)) ? 'error' : ''; ?>"
          value="<?php echo isset($old_data['email']) ? htmlspecialchars($old_data['email']) : ''; ?>">
      </td>
    </tr>

    <tr>
      <td>Password:</td>
      <td>
        <input type="password" name="pwd"
          class="<?php echo (isset($errorFields) && in_array('pwd', $errorFields)) ? 'error' : ''; ?>">
      </td>
    </tr>

    <tr>
      <td>Confirm Password:</td>
      <td>
        <input type="password" name="cpwd"
          class="<?php echo (isset($errorFields) && in_array('cpwd', $errorFields)) ? 'error' : ''; ?>">
      </td>
    </tr>

    <tr>
      <td></td>
      <td><input type="submit" name="submit" value="Submit"></td>
    </tr>

  </table>
</form>


</body>
</html>