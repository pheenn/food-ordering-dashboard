<?php
// Turn on error reporting strictly for this test
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

echo "<h1>Session Diagnostic</h1>";
echo "<p><strong>Session ID:</strong> " . session_id() . "</p>";
echo "<p><strong>Save Path:</strong> " . session_save_path() . "</p>";
echo "<p><strong>Writable?</strong> " . (is_writable(session_save_path()) ? '<span style="color:green">YES</span>' : '<span style="color:red">NO</span>') . "</p>";

// Try to set a variable
if (!isset($_SESSION['test_count'])) {
    $_SESSION['test_count'] = 0;
    echo "<p>Session variable set for the first time.</p>";
} else {
    $_SESSION['test_count']++;
    echo "<p>Session variable exists! Count: " . $_SESSION['test_count'] . "</p>";
}

echo "<p><a href='check_session.php'>Click here to reload</a> (Count should increase)</p>";
?>