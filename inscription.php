<!DOCTYPE html>
<html>
<head>
<style>
body{
background-color:#f0d3e9;
font-size:15px;
}
h1{
color:#74429f;
font-family:freestyle script;
text-align:center;
font-size:90px;}
td{text-align:center;}
table{background-color:#e5a8c5;
border-radius:90px;
margin:auto;}
</style>
<title>
Sign up
</title>
</head>
<body>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
$link = mysqli_connect('localhost','root','','website_db');
$F_name=$_POST["Fname"];
$L_name=$_POST["Lname"];
$Age=$_POST["age"];
$phone_number=$_POST["Phonenum"];
$gender=$_POST["gender"];
$wilaya=$_POST["wilaya"];
$homeAddress=$_POST["address"];
$Email=$_POST["email"];
$UName=$_POST["uname"];
$pswd=$_POST["password"];
$query=mysqli_query ($link, "INSERT into customer_info (Fname,Lname,age,phonenum,gender,wilaya,homeAddress,email,username,password) VALUES ('$F_name','$L_name','$Age','$phone_number','$gender','$wilaya','$homeAddress','$Email','$UName','$pswd')");

 if($query) {
   echo"Registration successfull <br>";
   echo "<a href='index.html'>go back to the main page </a>";
 }else{
   echo "Registration failed  ";
 }
 }
?>
  <h1>Create an account</h1>
<form action="inscription.php" method="POST" onsubmit="return Validation_infos();">
<table width="800">
<tr>
<td>First name</td>
<td><input type="text" name="Fname" id="Fname" size="20"></td>
</tr>
<tr>
<td>Last name</td>
<td><input type="text" name="Lname" id="Lname"></td>
</tr>
<tr>
<td>age</td>
<td><input type="number" name="age" id="age"></td>
</tr>
<tr>
<td>Select gender</td>  
<td>
<input type="radio" name="gender" value="male" class="gender">male
<input type="radio" name="gender" value="female" class="gender">female
</td>
</tr>
<tr>
<td>select your wilaya</td>
<td>
<select id="wilaya" name="wilaya">
<option value="select">not selected</option>
<option value="setif">Setif</option>
<option value="annaba">Annaba</option>
<option value="tlemcen">Tlemcen</option>
<option value="batna">Batna</option>
<option value="alger">Alger</option>
<option value="oran">Oran</option>
<option value="mostaghanem">Mostaghanem</option>
<option value="costantine">Costantine</option>
<option value="BBA">bourdj bouariridj</option>
<option value="soukahras">Soukahras</option>
<option value="tipaza">Tipaza</option>
<option value="ghardaia">Ghardaia</option>
</select>
</td>
</tr>
<tr>
<td>phone number</td>
<td><input type="number" name="Phonenum" id="Phonenum"></td>
</tr>
<tr>
<td>Address</td>
<td><input type="text" name="address"id="address"></td>
</tr>
<td>E-mail</td>
<td><input type="text" name="email" id="email"></td>
</tr>
<td>Username</td>
<td><input type="text" name="uname" id="uname"></td>
</tr>
<tr>
<td>Password</td>
<td><input type="password" name="password" id="password"></td>
</tr>
<tr>
<td>Confirm Password</td>
<td><input type="password" name="confpasswors" id="confpassword"></td>
</tr>
<tr>
<th colspan="2">
<input type="submit" value="Create my account">
<input type="reset" value="Reset">
</th>
</table>
</form>
<script>
    function Validation_infos() {
     
      var firstName = document.getElementById("Fname").value;
      var lastName  = document.getElementById("Lname").value;
      var email     = document.getElementById("email").value;
      var userName  = document.getElementById("uname").value;
      var address   = document.getElementById("address").value;
      var age       = document.getElementById("age").value;
      var phone     = document.getElementById("Phonenum").value;
      var password  = document.getElementById("password").value;
      var confirmPass   = document.getElementById("confpassword").value;
      var wilaya    = document.getElementById("wilaya").value;
      var genderInputs  = document.getElementsByName("gender");
      var gender = "";
      if (genderInputs[0].checked) {
         gender = "male";
      } else if (genderInputs[1].checked) {
         gender = "female"; }

      if (firstName == "") {
    alert("Error: First Name field is empty.");
    return false;
}
else if (lastName == "") {
    alert("Error: Last Name field is empty.");
    return false;
}
else if (age < 17 || age > 100) {
    alert("Error: Age must be between 17 and 100.");
    return false;
}
else if (phone == "") {
    alert("Error: Phone number is empty.");
    return false;
}
else if (phone.length != 10) {
    alert("Error: Phone number must be 10 digits.");
    return false;
}
else if (address == "") {
    alert("Error: Address field is empty.");
    return false;
}
else if (email == "") {
    alert("Error: Email field is empty.");
    return false;
}
else if (email.length < 14) {
    alert("Enter a valid email.");
    return false;
}
else if (userName == "") {
    alert("Error: Username field is empty.");
    return false;
}
else if (password == "") {
    alert("Error: Password field is empty.");
    return false;
}
else if (confirmPass == "") {
    alert("Error: Confirm Password field is empty.");
    return false;
}
else if (password != confirmPass) {
    alert("Error: Passwords do not match.");
    return false;
}
else if (gender == "") {
    alert("Please select a gender.");
    return false;
}
else if (wilaya == "select") {
    alert("Please select a wilaya.");
    return false;
}
else if (confirm("Confirm your gender choice: " + gender) == false) {
    return false;
}
else if (confirm("Confirm your wilaya choice: " + wilaya) == false) {
    return false;
}
else {
    alert(
        "Registration successful!\n" +
        "Name: " + firstName + " " + lastName + "\n" +
        "Email: " + email + "\n" +
        "Wilaya selected: " + wilaya + "\n" +
        "Gender selected: " + gender
    );
    return true;
}}
  </script>
</body>
</html>
