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
}
