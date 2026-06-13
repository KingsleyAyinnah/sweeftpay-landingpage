<?php
/**
 * Simple Router for Sweeft
 */

$page = isset($_GET['page']) ? $_GET['page'] : 'home';
$allowed_pages = ['home', 'services', 'airtime', 'data', 'bills', 'exchange', 'virtual_card', 'accounts', 'security', 'about', 'terms', 'privacy', 'cookie_policy', 'contact_us'];

if (!in_array($page, $allowed_pages)) {
    $page = 'home';
}

$page_file = "pages/{$page}.php";

if (!file_exists($page_file)) {
    $page = 'home';
    $page_file = "pages/home.php";
}

// Meta information based on page
$page_titles = [
    'home' => 'Sweeft - Pay Fast and Smarter from Anywhere',
    'services' => 'Our Services - Sweeft',
    'airtime' => 'Buy Airtime - Sweeft',
    'data' => 'Buy Data - Sweeft',
    'bills' => 'Pay Bills - Sweeft',
    'exchange' => 'Currency Exchange - Sweeft',
    'virtual_card' => 'Virtual USD Card - Sweeft',
    'accounts' => 'Multi-Currency Accounts - Sweeft',
    'about' => 'About Us - Sweeft',
    'terms' => 'Terms of Use - Sweeft',
    'privacy' => 'Privacy Policy - Sweeft',
    'cookie_policy' => 'Cookie Policy - Sweeft',
    'contact_us' => 'Contact Us - Sweeft',
];

$title = isset($page_titles[$page]) ? $page_titles[$page] : 'Sweeft';

include 'includes/header.php';
include $page_file;
include 'includes/footer.php';
?>
