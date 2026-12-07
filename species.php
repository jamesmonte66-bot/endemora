
<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

/*
|--------------------------------------------------------------------------
| SEARCH AND FILTER VALUES
|--------------------------------------------------------------------------
*/

$q = trim((string)($_GET['q'] ?? ''));

$region = filter_input(INPUT_GET, 'region', FILTER_VALIDATE_INT);
$region = ($region !== false && $region !== null && $region > 0)
    ? $region
    : 0;

$status = filter_input(INPUT_GET, 'status', FILTER_VALIDATE_INT);
$status = ($status !== false && $status !== null && $status > 0)
    ? $status
    : 0;

$endemic = $_GET['endemic'] ?? '';

if (
    !is_string($endemic) ||
    !in_array($endemic, ['', 'Yes', 'No', 'To verify'], true)
) {
    $endemic = '';
}

/*
|--------------------------------------------------------------------------
| LOAD REGIONS
|--------------------------------------------------------------------------
*/

$regions = $pdo->query("
    SELECT id, region_name
    FROM region
    ORDER BY region_name ASC
")->fetchAll(PDO::FETCH_ASSOC);

/*
|--------------------------------------------------------------------------
| LOAD CONSERVATION STATUSES
|--------------------------------------------------------------------------
*/

$statuses = $pdo->query("
    SELECT id, status_name
    FROM conservation_status
    ORDER BY status_name ASC
")->fetchAll(PDO::FETCH_ASSOC);

/*
|--------------------------------------------------------------------------
| SPECIES QUERY
|--------------------------------------------------------------------------
*/

$sql = "
    SELECT
        s.id,
        s.common_name,
        s.scientific_name,
        s.description,
        s.image_url,
        s.is_endemic,
        f.family_name,
        cs.status_name,
        cs.status_code,

        (
            SELECT GROUP_CONCAT(
                DISTINCT r.region_name
                ORDER BY r.region_name
                SEPARATOR ', '
            )
            FROM species_region sr
            INNER JOIN region r
                ON r.id = sr.region_id
            WHERE sr.species_id = s.id
        ) AS regions

    FROM species s

    LEFT JOIN family f
        ON f.id = s.family_id

    LEFT JOIN conservation_status cs
        ON cs.id = s.status_id

    WHERE 1 = 1
";

$params = [];

/*
|--------------------------------------------------------------------------
| SEARCH FILTER
|--------------------------------------------------------------------------
*/

if ($q !== '') {

    $sql .= "
        AND (
            s.common_name LIKE :q_common
            OR s.scientific_name LIKE :q_scientific
            OR EXISTS (
                SELECT 1
                FROM local_name ln
                WHERE ln.species_id = s.id
                AND ln.name LIKE :q_local
            )
        )
    ";

    $searchTerm = '%' . $q . '%';

    $params[':q_common'] = $searchTerm;
    $params[':q_scientific'] = $searchTerm;
    $params[':q_local'] = $searchTerm;
}

/*
|--------------------------------------------------------------------------
| REGION FILTER
|--------------------------------------------------------------------------
*/

if ($region > 0) {

    $sql .= "
        AND EXISTS (
            SELECT 1
            FROM species_region sr
            WHERE sr.species_id = s.id
            AND sr.region_id = :region
        )
    ";

    $params[':region'] = $region;
}

/*
|--------------------------------------------------------------------------
| ENDEMIC FILTER
|--------------------------------------------------------------------------
*/

if ($endemic !== '') {

    $sql .= "
        AND s.is_endemic = :endemic
    ";

    $params[':endemic'] = $endemic;
}

/*
|--------------------------------------------------------------------------
| CONSERVATION STATUS FILTER
|--------------------------------------------------------------------------
*/

if ($status > 0) {

    $sql .= "
        AND s.status_id = :status
    ";

    $params[':status'] = $status;
}

/*
|--------------------------------------------------------------------------
| EXECUTE SPECIES QUERY
|--------------------------------------------------------------------------
*/

$sql .= " ORDER BY s.common_name ASC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);

$species = $stmt->fetchAll(PDO::FETCH_ASSOC);

$totalSpecies = count($species);
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Philippine Mammals | ENDEMORA</title>

    <style>

        /* ========================================
           GLOBAL STYLES
        ======================================== */

        :root {
            --primary: #174c38;
            --primary-dark: #092719;
            --accent: #d6a84f;
            --background: #f5f7f3;
            --text: #26352d;
            --muted: #738078;
            --white: #ffffff;
            --border: #e2e8e3;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: var(--background);
            color: var(--text);
            line-height: 1.6;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        /* ========================================
           TOP NAVIGATION - ENDEMORA BRAND STYLE
        ======================================== */

        .navbar {
            position: sticky;
            top: 0;
            z-index: 9999;
            width: 100%;
            background: #092719;
            border: 0;
            border-bottom: 3px solid #397b4d;
            box-shadow: 0 4px 12px rgba(0, 0, 0, .20);
        }

        .nav-container {
            width: min(1220px, calc(100% - 48px));
            min-height: 72px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 28px;
        }

        .nav-logo {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            justify-content: center;
            flex-shrink: 0;
            color: #e4f1e6;
            text-decoration: none;
            line-height: 1.15;
        }

        .nav-logo strong {
            font-size: 21px;
            font-weight: 800;
            letter-spacing: 2px;
        }

        .nav-logo span {
            margin-top: 5px;
            color: #b9cdbd;
            font-size: 9px;
            font-weight: 600;
            letter-spacing: 1px;
        }

        .nav-links {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 14px;
            margin-left: auto;
        }

        .nav-links a {
            min-width: 69px;
            min-height: 42px;
            padding: 0 15px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #e0eee3;
            background: transparent;
            border: 1px solid #b6c9bd;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            white-space: nowrap;
            transition: background .2s ease, color .2s ease, border-color .2s ease, transform .2s ease;
        }

        .nav-links a:hover,
        .nav-links a.active {
            color: #ffffff;
            background: rgba(255, 255, 255, .10);
            border-color: #d5e7d9;
            transform: translateY(-1px);
        }

        .nav-links a.admin-link {
            color: #e4f3e6;
            background: #174c32;
            border-color: #387b51;
        }

        .nav-links a.admin-link:hover {
            color: #ffffff;
            background: #246b43;
            border-color: #73a982;
        }

        .nav-links a.logout-link {
            color: #f2b9bd;
            background: transparent;
            border-color: #98545a;
        }

        .nav-links a.logout-link:hover {
            color: #ffffff;
            background: #79383e;
            border-color: #bd7379;
        }

        .menu-toggle {
            display: none;
            width: 42px;
            height: 42px;
            color: #ffffff;
            background: transparent;
            border: 1px solid #b6c9bd;
            border-radius: 9px;
            font-size: 23px;
            cursor: pointer;
        }

        /* ========================================
           HERO SECTION
        ======================================== */

        .hero {
            position: relative;
            min-height: 290px;

            display: flex;
            align-items: center;
            justify-content: center;

            text-align: center;
            padding: 55px 20px;

            overflow: hidden;
            color: white;

            background:
                linear-gradient(
                    rgba(10, 39, 29, 0.82),
                    rgba(10, 39, 29, 0.88)
                ),
                url('public/images/1.jpg') center/cover no-repeat;
        }

        .hero-content {
            max-width: 850px;
            position: relative;
            z-index: 1;
        }

        .hero-label {
            color: var(--accent);

            font-size: 12px;
            font-weight: bold;
            letter-spacing: 4px;
            text-transform: uppercase;

            margin-bottom: 12px;
        }

        .hero h1 {
            font-size: clamp(32px, 5vw, 48px);
            margin-bottom: 12px;
            line-height: 1.2;
        }

        .hero p {
            color: #e0e9e3;
            font-size: 16px;
        }

        /* ========================================
           MAIN CONTAINER
        ======================================== */

        .container {
            width: min(1200px, 92%);
            margin: 40px auto 70px;
        }

        .section-heading {
            margin-bottom: 25px;
        }

        .section-heading h2 {
            color: var(--primary);
            font-size: 27px;
            margin-bottom: 5px;
        }

        .section-heading p {
            color: var(--muted);
            font-size: 14px;
        }

        /* ========================================
           FILTER PANEL
        ======================================== */

        .filter-panel {
            background: var(--white);
            padding: 22px;

            border: 1px solid var(--border);
            border-radius: 14px;

            margin-bottom: 28px;

            box-shadow: 0 5px 20px rgba(20, 50, 35, 0.04);
        }

        .filter-form {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr auto;
            gap: 12px;
            align-items: end;
        }

        .form-group label {
            display: block;

            font-size: 12px;
            font-weight: bold;
            color: var(--muted);

            margin-bottom: 7px;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            height: 44px;

            border: 1px solid var(--border);
            border-radius: 8px;

            padding: 0 12px;

            font-size: 14px;

            background: white;
            color: var(--text);

            outline: none;
        }

        .form-group input:focus,
        .form-group select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(23, 76, 56, 0.08);
        }

        .filter-buttons {
            display: flex;
            gap: 8px;
        }

        .btn {
            height: 44px;
            padding: 0 18px;

            border: none;
            border-radius: 8px;

            font-size: 13px;
            font-weight: bold;

            cursor: pointer;

            display: inline-flex;
            align-items: center;
            justify-content: center;

            transition: 0.2s ease;
        }

        .btn-primary {
            background: var(--primary);
            color: white;
        }

        .btn-primary:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
        }

        .btn-reset {
            background: #edf1ed;
            color: var(--text);
        }

        .btn-reset:hover {
            background: #dfe7e0;
        }

        /* ========================================
           RESULTS HEADER
        ======================================== */

        .results-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 20px;
        }

        .results-header h3 {
            color: var(--primary);
            font-size: 18px;
        }

        .result-count {
            font-size: 13px;
            color: var(--muted);

            background: white;
            border: 1px solid var(--border);
            border-radius: 30px;

            padding: 7px 14px;
        }

        /* ========================================
           SPECIES CARDS
        ======================================== */

        .species-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 23px;
        }

        .species-card {
            background: white;

            border: 1px solid var(--border);
            border-radius: 13px;

            overflow: hidden;

            transition:
                transform 0.25s ease,
                box-shadow 0.25s ease;
        }

        .species-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 28px rgba(20, 50, 35, 0.10);
        }

        .species-image {
            height: 220px;
            background: #e8eee8;
            overflow: hidden;
            position: relative;
        }

        .species-image img {
            width: 100%;
            height: 100%;

            object-fit: cover;
            display: block;

            transition: transform 0.4s ease;
        }

        .species-card:hover .species-image img {
            transform: scale(1.05);
        }

        .image-pending {
            height: 100%;

            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;

            color: #849188;
            font-size: 13px;
            gap: 8px;
        }

        .image-pending span {
            font-size: 30px;
        }

        .species-content {
            padding: 19px;
        }

        .species-content h3 {
            color: var(--primary);
            font-size: 19px;
            line-height: 1.3;
            margin-bottom: 5px;
        }

        .scientific-name {
            color: var(--muted);
            font-size: 13px;
            font-style: italic;
            margin-bottom: 14px;
        }

        .species-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 7px;
            margin-bottom: 13px;
        }

        .tag {
            font-size: 11px;
            font-weight: bold;

            padding: 5px 9px;
            border-radius: 20px;

            background: #edf3ee;
            color: var(--primary);
        }

        .tag-endemic {
            background: #fff3d9;
            color: #8b641d;
        }

        .tag-status {
            background: #f0f1f0;
            color: #59655d;
        }

        .species-family,
        .species-region {
            font-size: 12px;
            color: var(--muted);
            margin-top: 5px;
        }

        .view-details {
            display: inline-block;
            margin-top: 17px;

            color: var(--primary);
            font-weight: bold;
            font-size: 13px;
        }

        .view-details:hover {
            color: #b17d24;
        }

        /* ========================================
           EMPTY STATE
        ======================================== */

        .empty-state {
            grid-column: 1 / -1;

            background: white;
            border: 1px solid var(--border);
            border-radius: 14px;

            padding: 55px 20px;
            text-align: center;
        }

        .empty-state .empty-icon {
            font-size: 42px;
            margin-bottom: 12px;
        }

        .empty-state h3 {
            color: var(--primary);
            margin-bottom: 7px;
        }

        .empty-state p {
            color: var(--muted);
            font-size: 14px;
        }

        /* ========================================
           FOOTER
        ======================================== */

        footer {
            text-align: center;
            padding: 25px 15px;

            background: var(--primary-dark);
            color: #dce8df;

            font-size: 13px;
        }

        /* ========================================
           RESPONSIVE DESIGN
        ======================================== */

        @media (max-width: 950px) {

            .filter-form {
                grid-template-columns: repeat(2, 1fr);
            }

            .species-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

        }

        @media (max-width: 900px) {
            .nav-container {
                min-height: 68px;
                width: calc(100% - 32px);
            }

            .menu-toggle {
                display: grid;
                place-items: center;
                flex-shrink: 0;
            }

            .nav-links {
                display: none;
                position: absolute;
                top: 71px;
                left: 0;
                width: 100%;
                padding: 15px 4% 18px;
                background: #092719;
                flex-direction: column;
                align-items: stretch;
                gap: 10px;
                border: 0;
                box-shadow: 0 8px 15px rgba(0, 0, 0, .3);
            }

            .nav-links.show {
                display: flex;
            }

            .nav-links a {
                width: 100%;
                min-height: 44px;
                justify-content: center;
            }
        }

        @media (max-width: 600px) {

            .filter-form {
                grid-template-columns: 1fr;
            }

            .filter-buttons {
                width: 100%;
            }

            .filter-buttons .btn {
                flex: 1;
            }

            .species-grid {
                grid-template-columns: 1fr;
            }

            .results-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .species-image {
                height: 230px;
            }

        }

    </style>

</head>

<body>

<!-- ========================================
     TOP NAVIGATION
======================================== -->

<nav class="navbar">
    <div class="nav-container">

        <a href="index.php" class="nav-logo" aria-label="ENDEMORA Home">
            <strong>ENDEMORA</strong>
            <span>Philippine Endemic Mammals</span>
        </a>

        <button
            class="menu-toggle"
            id="menuToggle"
            type="button"
            aria-label="Toggle navigation"
            aria-expanded="false"
            aria-controls="navLinks"
        >☰</button>

        <div class="nav-links" id="navLinks">
            <a href="index.php">Home</a>
            <a href="species.php" class="active" aria-current="page">Species</a>
            <a href="about.php">About</a>
            <a href="contact.php">Contact</a>
            <a href="admin/index.php" class="admin-link">Admin</a>
            <a href="admin/logout.php" class="logout-link">Logout</a>
        </div>

    </div>
</nav>

<!-- ========================================
     HERO SECTION
======================================== -->

<section class="hero">

    <div class="hero-content">

        <div class="hero-label">
            ENDEMORA • Philippine Biodiversity
        </div>

        <h1>Philippine Mammals</h1>

        <p>
            Explore the diverse mammals of the Philippines,
            including endemic species and their habitats
            across the archipelago.
        </p>

    </div>

</section>

<!-- ========================================
     MAIN CONTENT
======================================== -->

<main class="container">

    <div class="section-heading">

        <h2>Explore Species</h2>

        <p>
            Discover and learn about Philippine mammal species.
        </p>

    </div>

    <!-- SEARCH AND FILTER -->

    <section class="filter-panel">

        <form method="GET" action="species.php" class="filter-form">

            <div class="form-group">

                <label for="q">Search species</label>

                <input
                    type="search"
                    id="q"
                    name="q"
                    placeholder="Common name, scientific name..."
                    value="<?= e($q) ?>"
                >

            </div>

            <div class="form-group">

                <label for="region">Region</label>

                <select name="region" id="region">

                    <option value="0">All Regions</option>

                    <?php foreach ($regions as $r): ?>

                        <option
                            value="<?= (int)$r['id'] ?>"
                            <?= $region === (int)$r['id'] ? 'selected' : '' ?>
                        >
                            <?= e($r['region_name']) ?>
                        </option>

                    <?php endforeach; ?>

                </select>

            </div>

            <div class="form-group">

                <label for="endemic">Endemism</label>

                <select name="endemic" id="endemic">

                    <option value="">All Species</option>

                    <option value="Yes" <?= $endemic === 'Yes' ? 'selected' : '' ?>>
                        Endemic
                    </option>

                    <option value="No" <?= $endemic === 'No' ? 'selected' : '' ?>>
                        Non-Endemic
                    </option>

                    <option value="To verify" <?= $endemic === 'To verify' ? 'selected' : '' ?>>
                        To Verify
                    </option>

                </select>

            </div>

            <div class="form-group">

                <label for="status">Conservation Status</label>

                <select name="status" id="status">

                    <option value="0">All Statuses</option>

                    <?php foreach ($statuses as $s): ?>

                        <option
                            value="<?= (int)$s['id'] ?>"
                            <?= $status === (int)$s['id'] ? 'selected' : '' ?>
                        >
                            <?= e($s['status_name']) ?>
                        </option>

                    <?php endforeach; ?>

                </select>

            </div>

            <div class="filter-buttons">

                <button type="submit" class="btn btn-primary">
                    Search
                </button>

                <a href="species.php" class="btn btn-reset">
                    Reset
                </a>

            </div>

        </form>

    </section>

    <!-- RESULTS HEADER -->

    <div class="results-header">

        <h3>Species Directory</h3>

        <div class="result-count">
            <?= number_format($totalSpecies) ?> species found
        </div>

    </div>

    <!-- SPECIES GRID -->

    <section class="species-grid">

        <?php if ($totalSpecies > 0): ?>

            <?php foreach ($species as $sp): ?>

                <article class="species-card">

                    <div class="species-image">

                        <?php if (!empty($sp['image_url'])): ?>

                            <img
                                src="<?= e($sp['image_url']) ?>"
                                alt="<?= e($sp['common_name']) ?>"
                                loading="lazy"
                                onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                            >

                            <div class="image-pending" style="display:none;">
                                <span>📷</span>
                                IMAGE UNAVAILABLE
                            </div>

                        <?php else: ?>

                            <div class="image-pending">
                                <span>📷</span>
                                IMAGE PENDING
                            </div>

                        <?php endif; ?>

                    </div>

                    <div class="species-content">

                        <h3><?= e($sp['common_name']) ?></h3>

                        <div class="scientific-name">
                            <?= e($sp['scientific_name']) ?>
                        </div>

                        <div class="species-meta">

                            <?php if ($sp['is_endemic'] === 'Yes'): ?>

                                <span class="tag tag-endemic">
                                    Endemic
                                </span>

                            <?php elseif ($sp['is_endemic'] === 'No'): ?>

                                <span class="tag">
                                    Non-Endemic
                                </span>

                            <?php else: ?>

                                <span class="tag tag-status">
                                    To Verify
                                </span>

                            <?php endif; ?>

                            <?php if (!empty($sp['status_name'])): ?>

                                <span class="tag tag-status">
                                    <?= e($sp['status_name']) ?>
                                </span>

                            <?php endif; ?>

                        </div>

                        <div class="species-family">
                            <strong>Family:</strong>
                            <?= e($sp['family_name'] ?? 'Not specified') ?>
                        </div>

                        <div class="species-region">
                            <strong>Region:</strong>
                            <?= e($sp['regions'] ?? 'Not specified') ?>
                        </div>

                        <a
                            href="species_detail.php?id=<?= (int)$sp['id'] ?>"
                            class="view-details"
                        >
                            View Species Details →
                        </a>

                    </div>

                </article>

            <?php endforeach; ?>

        <?php else: ?>

            <div class="empty-state">

                <div class="empty-icon">🔎</div>

                <h3>No Species Found</h3>

                <p>
                    No species matched your search or selected filters.
                    Try changing your search criteria.
                </p>

            </div>

        <?php endif; ?>

    </section>

</main>

<!-- ========================================
     FOOTER
======================================== -->

<footer>
    ENDEMORA — Philippine Mammal Biodiversity Information System
</footer>

<!-- ========================================
     MOBILE NAVIGATION SCRIPT
======================================== -->

<script>
(() => {
    const menuToggle = document.getElementById('menuToggle');
    const navLinks = document.getElementById('navLinks');

    if (!menuToggle || !navLinks) return;

    menuToggle.addEventListener('click', () => {
        const isOpen = navLinks.classList.toggle('show');
        menuToggle.setAttribute('aria-expanded', String(isOpen));
        menuToggle.textContent = isOpen ? '✕' : '☰';
    });

    navLinks.querySelectorAll('a').forEach(link => {
        link.addEventListener('click', () => {
            navLinks.classList.remove('show');
            menuToggle.setAttribute('aria-expanded', 'false');
            menuToggle.textContent = '☰';
        });
    });
})();
</script>

</body>
</html>
