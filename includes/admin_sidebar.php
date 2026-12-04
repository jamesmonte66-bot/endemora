
<?php
$current_page = basename($_SERVER['PHP_SELF']);

$menu_items = [
    [
        'label' => 'Dashboard',
        'file' => 'index.php',
        'icon' => '▦'
    ],
    [
        'label' => 'Add Species',
        'file' => 'species_form.php',
        'icon' => '+'
    ],
    [
        'label' => 'Species Records',
        'file' => 'species.php',
        'icon' => '◇'
    ],
    [
        'label' => 'Families',
        'file' => 'families.php',
        'icon' => '♧'
    ],
    [
        'label' => 'Regions',
        'file' => 'regions.php',
        'icon' => '✧'
    ],
    [
        'label' => 'Conservation Status',
        'file' => 'statuses.php',
        'icon' => '◎'
    ]
];
?>

<style>
.admin-sidebar {
    width: 255px;
    min-width: 255px;
    box-sizing: border-box;
    padding: 27px 16px;
    background: rgba(5, 25, 18, 0.96);
    border: 1px solid rgba(133, 183, 145, 0.17);
    border-radius: 15px;

    /* Sidebar stays in normal document flow */
    position: static !important;
    height: auto !important;
    max-height: none !important;
    overflow: visible !important;
    align-self: start;
}

.sidebar-brand {
    padding: 2px 12px 22px;
    border-bottom: 1px solid rgba(151, 190, 159, 0.16);
    margin-bottom: 22px;
}

.sidebar-brand h2 {
    color: #e4eee5;
    font-family: Arial, sans-serif;
    font-size: 23px;
    font-weight: 800;
    letter-spacing: 1px;
    margin: 0 0 6px;
}

.sidebar-brand p {
    color: #86a893;
    font-size: 9px;
    font-weight: 700;
    letter-spacing: 2px;
    margin: 0;
}

.sidebar-section-label {
    color: #789a85;
    font-size: 9px;
    font-weight: 800;
    letter-spacing: 2px;
    padding: 0 12px;
    margin: 0 0 12px;
}

.sidebar-menu {
    display: flex;
    flex-direction: column;
    gap: 5px;
}

.sidebar-menu a {
    display: flex;
    align-items: center;
    gap: 14px;
    min-height: 46px;
    padding: 0 15px;
    box-sizing: border-box;

    color: #d0dfd3;
    text-decoration: none;
    font-size: 13px;
    font-weight: 500;

    border-radius: 9px;
    transition: background .2s ease, color .2s ease;
}

.sidebar-menu a:hover {
    background: rgba(43, 103, 70, 0.35);
    color: #ffffff;
}

.sidebar-menu a.active {
    background: #1d6040;
    color: #ffffff;
    font-weight: 700;
}

.sidebar-icon {
    width: 16px;
    min-width: 16px;
    display: inline-flex;
    justify-content: center;
    align-items: center;
    color: #a8c9ad;
    font-size: 15px;
}

.sidebar-menu a.active .sidebar-icon {
    color: #ffffff;
}

.sidebar-other {
    margin-top: 28px;
}

.sidebar-menu a.logout {
    color: #e59b9b;
}

.sidebar-menu a.logout:hover {
    background: rgba(150, 48, 48, .18);
}

@media (max-width: 850px) {
    .admin-sidebar {
        width: 100%;
        min-width: 0;
    }
}
</style>

<aside class="admin-sidebar">

    <div class="sidebar-brand">
        <h2>ENDEMORA</h2>
        <p>WILDLIFE MANAGEMENT</p>
    </div>

    <div class="sidebar-section-label">MAIN MENU</div>

    <nav class="sidebar-menu">

        <?php foreach ($menu_items as $item): ?>
            <a href="<?= e($item['file']) ?>"
               class="<?= $current_page === $item['file'] ? 'active' : '' ?>">

                <span class="sidebar-icon">
                    <?= e($item['icon']) ?>
                </span>

                <span><?= e($item['label']) ?></span>
            </a>
        <?php endforeach; ?>

    </nav>

    <div class="sidebar-other">
        <div class="sidebar-section-label">OTHER</div>

        <nav class="sidebar-menu">
            <a href="../index.php">
                <span class="sidebar-icon">↗</span>
                <span>View Website</span>
            </a>

            <a href="../logout.php" class="logout">
                <span class="sidebar-icon">⇥</span>
                <span>Logout</span>
            </a>
        </nav>
    </div>

</aside>
