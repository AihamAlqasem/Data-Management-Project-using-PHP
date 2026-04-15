<html>
    <head>
        <link rel="stylesheet" href="style.css" class="from.box">
    </head> 
    <body>
        <h2>Absolute class regestraition</h2>
        <label for="name">name</label>
        <input type="text" name="name" required>
        <label for="email">E-mail</label>
        <input type="email" name="email" required>
        <label for="time">Time</label>
        <input type="time" name="time" required>
        <label for="classes">classes</label>
        <input type="textarea" name="classes" required>
        <label for="">gender</label>
        <div class="gender">mail
            <input type="radio" name="gender" value="mail">
            female
            <input type="radio" name="gender" value="female">
        </div>
        <select name="class">
            <option value="android">android</option>
            <option value="java">java</option>
            <option value="c#">c#</option>
            <option value="DB">DB</option>
        </select>
        <label for="">agree</label>
        <input type="submit" value="ok">
</from>
</body>
</html>
        






<!--  style.css-->
        
body 
{
Font-family: Arial; back ground-color: #F5F5F5; display: Flex,align -items: center;height : loo;}
.From -box {
border: 2px solid red; Padding: 20PX;back ground: #FFF;width:300px;box-shadow: raba <0;0;0;0.1);
}

Label
{
display:block; margin-top: lo px
}
input 
{type = "Submit"[:hover] background-color: dark red;
}





<!-- Absolut php. -->
<?php
if( $SERVER["REQUEST_METHOD"] == "Post")
{
$name = ($_POST["name"]); 
$email = ($_POST["email"]);
$time=($_POST["time"]);
$gender = ($_POST["gender"]); 
$class = ($_POST["classes"]);
$agree =if(isset($_post [ "agree"]))
{
echo "valid request";
else
    echo "invalid request"
}}

?>

<!-- login-html -->
<htaml>
<body>
<form method="post" action="login.php">
    <Label> Username </label> <br>
<input type="text" name="Username" > 
 <br>
<label>Password</label>" s
<input type="Password" name="Password">
<input type="checkbox" name="Rember">
Rember me <br>
<input type="Submit" Value="login">
</form>
<body> </html>
<!-- login.php -->
<?php
if($_SERVER["REQUEST_METHOD"]=="post")
{
$user=$_POST['username'];
$pass =$_POST["Password"];
}
?>


<!-- 5 register html-->
<html><body> <form method="post" action = "register.php ">
<label>username</label>
<input type="text" name="user name" >
<label> Password </label>
<input type="password" name = "Password">
<label> User Type <label>
<select name = "usertype" regured >
<option value=""> Select </option>
<option value = "admin"> Admin </option>
<option value="user">user </option> 
</select><br> <br>
<label> Email</label> <br>
<input type="email"name = "email"> <br>
<label> Gender </label><br>
<input type="radio" name="gender" value="female"><br>
<input type="radio" name="gender" value="male">
<input type="checkbox" name = "agree" > Iaccept Terms
<br><br>
<input type="submit"value="Register">
</form>
</body> 
</html>

  
        

<!-- 6 register.php  -->

 <?php
if($-SERVER["REQUEST METHOD"]=="POST")
{
$user=$_Post['username'];
$pass=$_post[ 'Password'];
$type=$_Post['usertype'];
$email=$_post["email"];
$gender = $_Post['gender'];
$agree=isset($_POST["agree"]){
if (empty($type))
{ 
    echo "User Type fielel is required"; }
elseif ($agree)
{ echo "You must agree to terms";}
else{echo"Registration successful";}

}
}
?>