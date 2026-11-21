<?php
session_start();

//if not logged in sends them back to login
if (!isset($_SESSION["spectator_id"]))
{
  header("Location: login.php");
  exit;
}

include "db.php";

$message = "";

//conditional which happens once they try book
if(isset($_GET["match_id"]))
{
  $match_id = $_GET["match_id"];
  $spectator_id = $_SESSION["spectator_id"];


  //check if the match has been booked
  $sql = "SELECT * FROM booking WHERE
  Spectator_ID='$spectator_id' AND MatchID='$match_id'";
  $result = mysqli_query($d, $sql);
  $row = mysqli_fetch_row($result);
  if($row)
  {
    $message = "You have already booked this match.";
  }
  else
  {

    // get the capacity of the match
    $sql = "SELECT Capacity FROM football_match WHERE MatchID='$match_id'";
    $result = mysqli_query($d, $sql);
    $row = mysqli_fetch_row($result);
    $capacity = $row[0];

    //check if the match is full and then send a message
    $sql = "SELECT COUNT(*) FROM booking WHERE MatchID='$match_id'";
    $result = mysqli_query($d, $sql);
    $row = mysqli_fetch_row($result);
    $booked = $row[0];

      if($booked >= $capacity)
      {
        $message = "This match is full.";
      }
      else
      {
        //insert the booking
        $sql = "INSERT INTO booking (Spectator_ID, MatchID) VALUES ('$spectator_id', '$match_id')";
        $result = mysqli_query($d, $sql);

        if ($result)
        {
          $message = "Booking successful";
        }

        else
        {
          $message = "Booking failed.";
        }
  }
  }
}
?>

<html>
<body>
<h1>Book Match</h1>
<?php echo $message; ?>
<p><a href="matches.php">Back to matches</a></p>
<p><a href="mybookings.php">My Bookings</a></p>
</body>
</html>
