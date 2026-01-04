<?php

// Make sure user is logged in
if (!isset($_SESSION['user_id'])) {
    header("location: ../login");
    exit;
}

// List of pages that only admin can access
$admin_pages = [
    'subscribers',
    'newsletter',
    'new-banner',
    'manage-banners',
    'blog-settings',
    'scripts',
    'some-other-admin-page' // add more admin-only pages here
];

// Get the current page name
$current_page = basename($_SERVER['PHP_SELF'], ".php");

// If user is editor and is trying to access admin-only page
if ($_SESSION['role'] === 'editor' && in_array($current_page, $admin_pages)) {
    // Stop execution immediately
    header("HTTP/1.1 403 Forbidden");
    echo "<h2>Access Denied!</h2>";
    echo "<p>Only admins can access this section.</p>";
    echo '<p><a href="articles">Go back to Content section</a></p>';
    exit; // important: stop execution so nothing loads or can be edited
}
?>
