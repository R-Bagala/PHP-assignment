<?php
session_start();

//if not logged in, send back to login
if(!isset($_SESSION["spectator_id"]))
{
  header("Location: login.php");
  exit;
}

include "db.php";

$message = "";

//sql query for selecting matches with a capacity
$sql = "SELECT MatchID, Title, Capacity, Match_date, (Capacity -
(SELECT COUNT(*) FROM booking WHERE booking.MatchID = football_match.MatchID))
AS Spaces_Left FROM football_match HAVING Spaces_Left > 0";

$result = mysqli_query($d, $sql);

if (!$result)
{
  print("$sql produced an error: " . mysqli_error($d));
}

?>

<html>
<body>
<h1>Available Matches </h1>
<?php echo $message; ?>

<?php
if ($result) {
    $num_rows = mysqli_num_rows($result);
    if ($num_rows == 0) {
        echo "<p>No matches are currently available.</p>";
    } else {
        while ($row = mysqli_fetch_row($result)) {
            echo "<p>";
            echo $row[1] . " on " . $row[3];
            echo " (Spaces left: " . $row[4] . ") ";
            echo "<a href='book.php?match_id=" . $row[0] . "'>Book</a>";
            echo "</p>";
        }
    }
}
?>

<p><a href="mybookings.php">My Bookings</a></p>
<p><a href="logout.php">Log out</a></p>
</body>
</html>
