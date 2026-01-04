<?php
session_start();
require_once("../db/config.php");
require_once("../const/uniques.php");
require_once("../const/web-info.php");

// Make sure form is submitted
if (!isset($_POST['submit'])) {
    header("location:../");
    exit;
}

$email  = $_POST['email'];
$password = $_POST['password'];
$cookie_length = !empty($_POST['remember']) ? 20160 : 1440;

try {
    // Connect to database
    $conn = new PDO(
        'mysql:host=' . DBHost . ';dbname=' . DBName . ';charset=' . DBCharset,
        DBUser,
        DBPass,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );

    // Fetch user by email
    $stmt = $conn->prepare("SELECT * FROM tbl_admin WHERE email = ?");
    $stmt->execute([$email]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$row) {
        $_SESSION['reply'] = [[ "danger", "Invalid login details" ]];
        header("location:../login");
        exit;
    }

    // Optional: account status check (if you have a 'status' column)
    if (isset($row['status']) && $row['status'] == "0") {
        $_SESSION['reply'] = [[ "warning", "Your access has been revoked" ]];
        header("location:../login");
        exit;
    }

    // Verify password (bcrypt stored in 'secret')
    if (!password_verify($password, $row['secret'])) {
        $_SESSION['reply'] = [[ "danger", "Invalid login details" ]];
        header("location:../login");
        exit;
    }

    // ✅ Login successful
    $account_id = $row['id'];
    $session_id = md5(get_rand_numbers(12));
    $ip = $_SERVER['REMOTE_ADDR'];

    // Delete old login sessions
    $stmt = $conn->prepare("DELETE FROM tbl_login_sessions WHERE account_id = ?");
    $stmt->execute([$account_id]);

    // Insert new session
    $stmt = $conn->prepare(
        "INSERT INTO tbl_login_sessions (sessi_id, ip_address, account_id) VALUES (?, ?, ?)"
    );
    $stmt->execute([$session_id, $ip, $account_id]);

    // ✅ Set session variables
    $_SESSION['user_id'] = $row['id'];
    $_SESSION['email']   = $row['email'];
    $_SESSION['role']    = $row['role'];  // admin | editor
    $_SESSION['name']    = $row['first_name'] . ' ' . $row['last_name'];

    // ✅ Set cookies
    setcookie("__news247__logged", "1", time() + (60 * $cookie_length), "/");
    setcookie("__news247__key", $session_id, time() + (60 * $cookie_length), "/");

    // Redirect to admin dashboard
    header("location:../admin");
    exit;

} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}
?>
