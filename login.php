<!DOCTYPE html>
<html>

<head>

  <title>
    Log in
  </title>

  <style>
    td {
      text-align: center;
    }

    body {
      background-color: #f0d3e9;
    }

    h2 {
      color: #74429f;
      font-family: freestyle script;
      text-align: center;
      font-size: 90px;
    }

    table {
      background-color: #e5a8c5;
      border-radius: 90px;
      margin: auto;
    }

  #Line {
    
    text-align: center ;
    color:#990000;
  }
  </style>
</head>
<body>

  <?php

session_start();
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
$cxn = mysqli_connect("localhost", "root", "", "website_db");

$email    = $_POST['email'];
$password = $_POST['password'];

$query  = "SELECT * FROM customer_info WHERE email = '$email' AND password = '$password'";

$result = mysqli_query($cxn, $query);

$n = mysqli_num_rows($result);

if ($n > 0) {
    $ligne = mysqli_fetch_array($result);
    $_SESSION['email']     = $ligne['email'];
    $_SESSION['password'] = $ligne['password'];
    $_SESSION['username'] = $ligne['username'];
    echo "welcome! You are now logged in " ; 
    echo ("<a href='index.html'> go back to the main page </a>");

} else {
    echo "incorrect email or password.";
}}
?>

  <h2>Log In </h2>
  <table height="40" width="800">
    <tr height="40">
      <form action="login.php" method ="POST">
      <td>Enter your E-mail</td>
      <td><input type="text" name="email" id="email"></td>
    </tr>
    <tr height="40">
      <td>Enter your password</td>
      <td><input type="password" name="password" id="password"></td>
    </tr>

    <tr>
      <td colspan='2' id="Line"></td>
    </tr>

    <th colspan="2">
      
        <input type="submit" onclick="return Validation_login()" value="login">
      </form>
      dont have an account? <a href="inscription.php">Sign up</a>
    </th>
  </table>


  <script>
    function Validation_login() {
      var emailField = document.getElementById("email");
      var printError = document.getElementById("Line");
      var passField = document.getElementById("password");
      var emailVal = emailField.value;
      var passwordVal = passField.value;
      if (emailVal == "" && passwordVal == "") {
        //alert("Error: Email and Password fields are empty.");

        printError.innerHTML ="ENTER YOUR DATA";
        return false;
      }

      else if (emailVal == "") {
        //alert("Error: Email field is empty.");
        printError.innerHTML ="ENTER YOUR EMAIL";
        return false;
      }

      else if (passwordVal == "") {
        //alert("Error: Password field is empty.");
        printError.innerHTML ="ENTER YOUR PASSWORD";
        return false;
      }

      /*else {
        alert("Nice to see you again,");
        return true;
      }*/

    }

  </script>
</body>
</html>




