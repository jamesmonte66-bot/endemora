
<?php
require_once __DIR__ . '/functions.php';

$asset_prefix = $asset_prefix ?? '';

/* Detect admin pages using the actual URL */
$current_script = str_replace(
    '\\',
    '/',
    $_SERVER['SCRIPT_NAME'] ?? ''
);

$is_admin_page = strpos($current_script, '/admin/') !== false;

$page_title = $page_title ?? 'ENDEMORA';
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= e($page_title) ?> | ENDEMORA</title>

    <link rel="stylesheet" href="<?= e($asset_prefix) ?>assets/style.css">

    <style>

        
* {
    box-sizing: border-box;
}

body {
    margin: 0;
}

/* PUBLIC NAVIGATION BAR */
.topbar {
    position: relative;
    z-index: 1000;

    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 20px;

    padding: 16px 5%;

    /* Solid background - no blur */
    background: #092719 !important;
    background-color: #092719 !important;
    opacity: 1 !important;

    border-bottom: 2px solid #286b43;

    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.35);

    backdrop-filter: none !important;
    -webkit-backdrop-filter: none !important;
}

/* BRAND */
.topbar .brand {
    color: #d5f5dc;
    text-decoration: none;

    font-size: 23px;
    font-weight: 900;
    letter-spacing: 2px;
}

.topbar .brand span {
    display: block;
    margin-top: 5px;

    color: #a8c9b0;

    font-size: 10px;
    font-weight: 500;
    letter-spacing: 1px;
}

/* NAVIGATION LINKS */
.topbar nav {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 7px;
}

.topbar nav a {
    color: #e0eee3;
    text-decoration: none;

    font-size: 13px;
    font-weight: 600;

    padding: 11px 15px;
    border-radius: 8px;

    transition: background 0.2s ease, color 0.2s ease;
}

.topbar nav a:hover {
    color: #ffffff;
    background: #1d5032;
}

/* ADMIN LINK */
.topbar nav a.admin-link {
    color: #c8f2d0;
    background: #17472c;
    border: 1px solid #397c50;
}

.topbar nav a.admin-link:hover {
    background: #24643c;
}

/* LOGOUT LINK */
.topbar nav a.logout-link {
    color: #ffc2c2;
    border: 1px solid #8d4141;
}

.topbar nav a.logout-link:hover {
    background: #632d2d;
    color: #ffffff;
}

/* RESPONSIVE */
@media (max-width: 700px) {
    .topbar {
        flex-direction: column;
        align-items: flex-start;
    }

    .topbar nav {
        width: 100%;
        gap: 5px;
    }

    .topbar nav a {
        padding: 10px 11px;
        font-size: 12px;
    }
}


    </style>

</head>

<body>

<?php if (!$is_admin_page): ?>

    <!-- PUBLIC WEBSITE NAVIGATION -->

    <header class="topbar">

        <a class="brand" href="<?= e($asset_prefix) ?>index.php">
            ENDEMORA
            <span>Philippine Endemic Mammals</span>
        </a>

        <nav>

            <a href="<?= e($asset_prefix) ?>index.php">
                Home
            </a>

            <a href="<?= e($asset_prefix) ?>species.php">
                Species
            </a>

            <a href="<?= e($asset_prefix) ?>about.php">
                About
            </a>

            <a href="<?= e($asset_prefix) ?>contact.php">
                Contact
            </a>

            <?php if (!empty($_SESSION['admin_id'])): ?>

                <a
                    class="admin-link"
                    href="<?= e($asset_prefix) ?>admin/index.php"
                >
                    Admin
                </a>

                <a
                    class="logout-link"
                    href="<?= e($asset_prefix) ?>logout.php"
                >
                    Logout
                </a>

            <?php else: ?>

                <a href="<?= e($asset_prefix) ?>login.php">
                    Admin Login
                </a>

            <?php endif; ?>

        </nav>

    </header>

<?php endif; ?>

<!-- PAGE CONTENT -->

<main class="container">
