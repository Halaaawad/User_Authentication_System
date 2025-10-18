<?php
session_start();
// Load old data and error info if redirected after an error
$old_data = isset($_SESSION['old_data']) ? $_SESSION['old_data'] : [];
$errorFields = isset($_SESSION['errorFields']) ? $_SESSION['errorFields'] : [];
?>

<html>
<head>
  <title>CHATAPP LOGIN</title>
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
            border-width: 10px;
            text-align: center;
            font-weight: bold;
            margin-top: 10px;
        }
    </style>

    <script>
    function validateForm() {
      const emailField = document.forms["loginForm"]["email"];
      const pwdField = document.forms["loginForm"]["pwd"];
      const errorText = document.getElementById("errorText");

      // Reset old error states
      [emailField, pwdField].forEach(f => f.classList.remove("error"));
      errorText.textContent = "";

      let valid = true;

      if (emailField.value.trim() === "" && pwdField.value.trim() === "") {
        errorText.textContent = "Both email and password are required.";
        emailField.classList.add("error");
        pwdField.classList.add("error");
        valid = false;
      } else if (emailField.value.trim() === "") {
        errorText.textContent = "Your email is required.";
        emailField.classList.add("error");
        valid = false;
      } else if (!emailField.value.includes("@")) {
        errorText.textContent = "Please enter a valid email address.";
        emailField.classList.add("error");
        valid = false;
      } else if (pwdField.value.trim() === "") {
        errorText.textContent = "Your password is required.";
        pwdField.classList.add("error");
        valid = false;
      }

      return valid; // prevent submission if invalid
    }
  </script>
</head>


<body>
  <h1>LOGIN</h1>
   <div id="errorText" class="error-message">
      <?php
      if (isset($_SESSION['error'])) {
        echo $_SESSION['error'];
        unset($_SESSION['error']);
        unset($_SESSION['errorFields']);
      }
      ?>
    </div>

  <form name="loginForm" action="#" method="post" onsubmit="return validateForm();">
    <table cellspacing="5" align="center">
      <tr>
        <td>Email:</td>
        <td>
          <input type="email" name="email"
            class="<?php echo (in_array('email', $errorFields)) ? 'error' : ''; ?>"
            value="<?php echo isset($old_data['email']) ? htmlspecialchars($old_data['email']) : ''; ?>">
        </td>
      </tr>

      <tr>
        <td>Password:</td>
        <td>
          <input type="password" name="pwd"
            class="<?php echo (in_array('pwd', $errorFields)) ? 'error' : ''; ?>">
        </td>
      </tr>

      <tr>
        <td></td>
        <td><input type="submit" name="submit" value="Submit"></td>
      </tr>
    </table>

  </form>

  <?php
  if (isset($_POST['submit'])) {
    $conn = mysqli_connect('localhost', 'root', '', 'registration');
    if (!$conn) {
      die("Connection failed: " . mysqli_connect_error());
    }

    $email = trim($_POST['email']);
    $pwd = trim($_POST['pwd']);
    $hashedPwd = md5($pwd);
    $errors = [];
    $errorFields = [];

    // Server-side validation
    if (empty($email)) {
      $errors[] = "Email is required.";
      $errorFields[] = "email";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
      $errors[] = "Invalid email format.";
      $errorFields[] = "email";
    }

    if (empty($pwd)) {
      $errors[] = "Password is required.";
      $errorFields[] = "pwd";
    }

    // If errors exist, reload page with messages
    if (!empty($errors)) {
      $_SESSION['error'] = implode("<br>", $errors);
      $_SESSION['errorFields'] = $errorFields;
      $_SESSION['old_data'] = $_POST;
      header("Location: login.php");
      exit();
    }

    // Check credentials
    $query = mysqli_query($conn, "SELECT * FROM user WHERE email='$email' AND password='$hashedPwd'");

    if (!$query) {
      $_SESSION['error'] = "Database query failed.";
      header("Location: login.php");
      exit();
    }

    $res = mysqli_fetch_assoc($query);

    if ($res) {
      // Successful login
      $_SESSION['email'] = $res['email'];
      $_SESSION['name'] = $res['name'];
      header("Location: welcome_page.php");
      exit();
    } else {
      // Check if the email exists, to highlight the correct field
      $checkEmail = mysqli_query($conn, "SELECT * FROM user WHERE email='$email'");
      if (mysqli_num_rows($checkEmail) > 0) {
        // Email exists but password is wrong
        $_SESSION['error'] = "Incorrect password.";
        $_SESSION['errorFields'] = ['pwd'];
      } else {
        // Email doesn’t exist
        $_SESSION['error'] = "Email not found.";
        $_SESSION['errorFields'] = ['email'];
      }

  $_SESSION['old_data'] = $_POST;
  header("Location: login.php");
  exit();
}


    mysqli_close($conn);
  }

  unset($_SESSION['old_data']);
  ?>
</body>
</html>
