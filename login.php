<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$user = $_POST['username'];
$pass = $_POST['password'];
$users = file("users.txt", FILE_IGNORE_NEW_LINES);
$valid = false;

foreach($users as $line) {
    list($u, $p) = explode(":", trim($line));
    if($user == $u && $pass == $p) {
        $valid = true;
        break;
    }
}

$time = date("Y-m-d H:i:s");
$ip = $_SERVER['REMOTE_ADDR'];

if($valid) {
    // SUCCESS: username|password|time|ip|SUCCESS
    $log = "SUCCESS | $user | $pass | $time | $ip\n"; 
    file_put_contents("log.txt", $log, FILE_APPEND);
    echo "<h2>Welcome $user!</h2>";
} else {
    // FAILED: username|password|time|ip|FAILED
    $failed_log = "FAILED | $user | $pass | $time | $ip\n";
    file_put_contents("log.txt", $failed_log, FILE_APPEND);
    echo "<h2>Login Failed</h2>";
    echo "Wrong username or password!";
    echo '<br><a href="index.html">Try Again</a>';
}
?>
