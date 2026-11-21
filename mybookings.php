<?php
session_start();

// if not logged in, send back to login
if (!isset($_SESSION["spectator_id"])) {
    header("Location: login.php");
    exit;
}

include "db.php";

$spectator_id = $_SESSION["spectator_id"];
$message = "";

// get this spectator's bookings
$sql = "SELECT booking.MatchID, football_match.Title, football_match.Match_date
        FROM booking
        JOIN football_match ON booking.MatchID = football_match.MatchID
        WHERE booking.Spectator_ID = '$spectator_id'";

$result = mysqli_query($d, $sql);

if (!$result) {
    print("$sql produced an error: " . mysqli_error($d));
}
?>
<html>
<body>
<h1>My Bookings</h1>
<?php
if($result)
{
  while($row = mysqli_fetch_row($result))
  {
    echo "<p>";
    echo $row[1] . " on " . $row[2];
    echo " <a href='cancel.php?match_id=" . $row[0] . "'>Cancel</a>";
    echo "</p>";
  }
}
?>

<p><a href="matches.php">Back to matches</a></p>
<p><a href="logout.php">Log out</a></p>
</body>
</html>
