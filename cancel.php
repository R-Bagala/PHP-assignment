<?php
session_start();

// if not logged in, send back to login
if (!isset($_SESSION["spectator_id"])) {
    header("Location: login.php");
    exit;
}

include "db.php";

$message = "";

if (isset($_GET["match_id"])) {
    $match_id = $_GET["match_id"];
    $spectator_id = $_SESSION["spectator_id"];

    // delete the booking for this spectator and match
    $sql = "DELETE FROM booking WHERE Spectator_ID='$spectator_id' AND MatchID='$match_id'";
    $result = mysqli_query($d, $sql);

    if ($result) {
        $message = "Booking cancelled.";
    } else {
        $message = "Cancel failed.";
    }
}
?>

<html>
<body>
<h1>Cancel Booking</h1>
<?php echo $message; ?>
<p><a href="mybookings.php"> back to my bookings</a></p>
<p><a href="matches.php">Back to matches</a></p>
</body>
</html>
