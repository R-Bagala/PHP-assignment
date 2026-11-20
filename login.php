<?php
session_start();

//connecting to the database and the code will be reused multiple times
include "db.php";

//will be used to print a message depending on the spectator's actions
$message = "";

if(isset($_POST["login"]))
{
  $username = $_POST["username"]; //takes values entered from html and stores them in variables
  $password = $_POST["password"];

// to check if the details are missing
  if ($username == "" || $password == "")
  {
    $message = "Please enter username and password.";
    else
    {
       //escape special characters to ensure the string is safe for use
      $username = mysqli_real_escape_string($d, $username);
      $password = mysqli_real_escape_string($d, $password);

      //removes html tags
      $username = strip_tags($username);
      $password = strip_tags($password);

      //mysqli commands
      $sql = "SELECT Spectator_ID FROM Spectator WHERE Username="$username" AND Password="$password"";
      $result = mysqli_query($d, sql);
      if(!$result)
      {
        print(“$sql produced an error: ” .mysql_error());
      }
      else
      {
        $row=mysqli_fetch_row($result);
        //sends the spectator with the correct details to the matches page
        if($row!==FALSE)
        {
          $_SESSION["spectator_id"]=$=row[0];
          header("Location: matches.php");
          exit;
        //
        else
        {
          $message = "Please enter username and password.";
        }
        }
      }
    }
  }
}
?>

//creating the form
<html>
<body>
<h1>Football Match Booking</h1>
<?php echo $message; ?>
<form action="login.php" method="post">
  //asking for spectator inputs
    <input type="text" name="username">
    <input type="text" name="password">
    <input type="submit" name="login" value="log in">
</form>
</body>
</html>
