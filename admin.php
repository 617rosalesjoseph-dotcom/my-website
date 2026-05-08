<?php
echo "<h2>Login History</h2>";
echo "<table border='1'>";
echo "<tr><th>Status</th><th>Username</th><th>Password</th><th>Date & Time</th><th>IP Address</th></tr>";

$logs = file("log.txt", FILE_IGNORE_NEW_LINES);
foreach($logs as $line) {
    list($status, $user, $pass, $time, $ip) = explode(" | ", $line);
    echo "<tr>";
    echo "<td>$status</td>";
    echo "<td>$user</td>";
    echo "<td>$pass</td>";
    echo "<td>$time</td>";
    echo "<td>$ip</td>";
    echo "</tr>";
}
echo "</table>";
echo '<br><a href="index.html">Back to Login</a>';
?>