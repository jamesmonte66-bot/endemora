
<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

admin_only();

$page_title = 'Regions';
$asset_prefix = '../';

$success = '';
$error = '';
$search = trim($_GET['q'] ?? '');
$edit_id = (int)($_GET['edit'] ?? 0);

/* =========================================
   HANDLE FORM SUBMISSIONS
========================================= */

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!verify_csrf($_POST['csrf'] ?? '')) {
        $error = 'Invalid request. Please refresh the page and try again.';
    } else {

        $action = $_POST['action'] ?? '';

        /* ADD REGION */
        if ($action === 'add') {

            $region_name = trim($_POST['region_name'] ?? '');

            if ($region_name === '') {
                $error = 'Please enter a region name.';
            } else {

                $stmt = $pdo->prepare("
                    SELECT COUNT(*)
                    FROM region
                    WHERE LOWER(region_name) = LOWER(?)
                ");
                $stmt->execute([$region_name]);

                if ((int)$stmt->fetchColumn() > 0) {
                    $error = 'This region already exists.';
                } else {
                    try {
                        $stmt = $pdo->prepare("
                            INSERT INTO region (region_name)
                            VALUES (?)
                        ");
                        $stmt->execute([$region_name]);

                        $success = 'Region added successfully.';

                    } catch (PDOException $e) {
                        $error = 'Unable to add region.';
                    }
                }
            }
        }

        /* UPDATE REGION */
        elseif ($action === 'update') {

            $id = (int)($_POST['id'] ?? 0);
            $region_name = trim($_POST['region_name'] ?? '');

            if ($id <= 0 || $region_name === '') {
                $error = 'Please enter a valid region name.';
            } else {

                $stmt = $pdo->prepare("
                    SELECT COUNT(*)
                    FROM region
                    WHERE LOWER(region_name) = LOWER(?)
                    AND id != ?
                ");
                $stmt->execute([$region_name, $id]);

                if ((int)$stmt->fetchColumn() > 0) {
                    $error = 'Another region already has this name.';
                    $edit_id = $id;
                } else {
                    try {
                        $stmt = $pdo->prepare("
                            UPDATE region
                            SET region_name = ?
                            WHERE id = ?
                        ");
                        $stmt->execute([$region_name, $id]);

                        $success = 'Region updated successfully.';
                        $edit_id = 0;

                    } catch (PDOException $e) {
                        $error = 'Unable to update region.';
                        $edit_id = $id;
                    }
                }
            }
        }

        /* DELETE REGION */
        elseif ($action === 'delete') {

            $id = (int)($_POST['id'] ?? 0);

            if ($id <= 0) {
                $error = 'Invalid region selected.';
            } else {

                $stmt = $pdo->prepare("
                    SELECT COUNT(*)
                    FROM species_region
                    WHERE region_id = ?
                ");
                $stmt->execute([$id]);

                $species_count = (int)$stmt->fetchColumn();

                if ($species_count > 0) {
                    $error = 'This region cannot be deleted because species are assigned to it.';
                } else {
                    try {
                        $stmt = $pdo->prepare("
                            DELETE FROM region
                            WHERE id = ?
                        ");
                        $stmt->execute([$id]);

                        $success = 'Region deleted successfully.';

                    } catch (PDOException $e) {
                        $error = 'Unable to delete this region.';
                    }
                }
            }
        }
    }
}

/* =========================================
   GET REGION FOR EDITING
========================================= */

$edit_region = null;

if ($edit_id > 0) {

    $stmt = $pdo->prepare("
        SELECT id, region_name
        FROM region
        WHERE id = ?
    ");

    $stmt->execute([$edit_id]);
    $edit_region = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$edit_region) {
        $edit_id = 0;
    }
}

/* =========================================
   STATISTICS
========================================= */

$total_regions = (int)$pdo->query("
    SELECT COUNT(*)
    FROM region
")->fetchColumn();

$total_species = (int)$pdo->query("
    SELECT COUNT(*)
    FROM species
")->fetchColumn();

/* =========================================
   REGION RECORDS
========================================= */

$sql = "
    SELECT
        r.id,
        r.region_name,
        COUNT(DISTINCT sr.species_id) AS species_count
    FROM region r
    LEFT JOIN species_region sr ON sr.region_id = r.id
";

$params = [];

if ($search !== '') {
    $sql .= " WHERE r.region_name LIKE ?";
    $params[] = "%{$search}%";
}

$sql .= "
    GROUP BY r.id, r.region_name
    ORDER BY r.region_name ASC
";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);

$regions = $stmt->fetchAll(PDO::FETCH_ASSOC);

require_once __DIR__ . '/../includes/header.php';
?>

<style>
/* =========================================
   GLOBAL BACKGROUND
========================================= */

body {
    background:
        linear-gradient(
            rgba(5, 18, 13, .92),
            rgba(5, 18, 13, .96)
        ),
        url('https://images.unsplash.com/photo-1448375240586-882707db888b?auto=format&fit=crop&w=2000&q=85')
        center center / cover fixed !important;

    color: #e8f1e9;
}

/* =========================================
   ADMIN LAYOUT
========================================= */

.admin-layout {
    display: grid;
    grid-template-columns: 255px minmax(0, 1fr);
    gap: 25px;
    align-items: start;

    width: calc(100% - 50px);
    max-width: 1600px;
    margin: 30px auto 50px;
}

.admin-main {
    min-width: 0;
}

/* =========================================
   PAGE HEADER
========================================= */

.page-heading {
    margin-bottom: 25px;
}

.page-eyebrow {
    color: #91c99c;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 2px;
    margin: 0 0 8px;
}

.page-heading h1 {
    color: #eff8ef;
    font-size: 30px;
    font-weight: 800;
    margin: 0 0 8px;
}

.page-heading p:last-child {
    color: #a9c0ad;
    font-size: 14px;
    margin: 0;
}

/* =========================================
   ALERTS
========================================= */

.alert {
    padding: 14px 17px;
    border-radius: 10px;
    margin-bottom: 20px;
    font-size: 14px;
}

.alert-success {
    background: rgba(46, 125, 50, .20);
    color: #c4efbb;
    border: 1px solid rgba(129, 199, 132, .30);
}

.alert-error {
    background: rgba(183, 54, 54, .18);
    color: #ffb5b5;
    border: 1px solid rgba(255, 120, 120, .30);
}

/* =========================================
   STATISTICS
========================================= */

.stats-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 18px;
    margin-bottom: 24px;
}

.stat-card {
    position: relative;
    overflow: hidden;
    background: linear-gradient(
        135deg,
        rgba(20, 65, 42, .95),
        rgba(8, 35, 23, .96)
    );
    border: 1px solid rgba(132, 184, 139, .20);
    border-radius: 15px;
    padding: 23px;
    box-shadow: 0 10px 25px rgba(0, 0, 0, .15);
}

.stat-card::after {
    content: "";
    position: absolute;
    width: 100px;
    height: 100px;
    right: -35px;
    top: -35px;
    border-radius: 50%;
    background: rgba(151, 207, 140, .08);
}

.stat-label {
    color: #b5cbb9;
    font-size: 13px;
    font-weight: 600;
}

.stat-value {
    color: #c3e9b7;
    font-size: 34px;
    font-weight: 800;
    margin: 9px 0 0;
}

/* =========================================
   CONTENT CARDS
========================================= */

.content-card {
    background: rgba(8, 27, 19, .94);
    border: 1px solid rgba(132, 184, 139, .17);
    border-radius: 15px;
    padding: 25px;
    margin-bottom: 23px;
    box-shadow: 0 12px 35px rgba(0, 0, 0, .18);
}

.card-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
    margin-bottom: 20px;
}

.card-heading h2 {
    color: #e8f5e9;
    font-size: 19px;
    font-weight: 750;
    margin: 0;
}

.card-description {
    color: #9fb6a4;
    font-size: 13px;
    margin: 6px 0 0;
}

/* =========================================
   FORMS
========================================= */

.form-group {
    margin-bottom: 18px;
}

.form-group label {
    display: block;
    color: #c2dfc0;
    font-size: 13px;
    font-weight: 650;
    margin-bottom: 9px;
}

.form-group input,
.search-form input {
    width: 100%;
    box-sizing: border-box;
    padding: 13px 15px;
    background: rgba(3, 17, 11, .85);
    border: 1px solid rgba(132, 184, 139, .28);
    border-radius: 9px;
    color: #fff;
    font-size: 14px;
    outline: none;
    transition: border .2s, box-shadow .2s;
}

.form-group input:focus,
.search-form input:focus {
    border-color: #8fbd85;
    box-shadow: 0 0 0 3px rgba(143, 189, 133, .10);
}

.form-group input::placeholder,
.search-form input::placeholder {
    color: #7e9885;
}

/* =========================================
   BUTTONS
========================================= */

.btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    min-height: 39px;
    padding: 9px 15px;
    box-sizing: border-box;
    border: none;
    border-radius: 8px;
    text-decoration: none;
    cursor: pointer;
    font-size: 13px;
    font-weight: 700;
    transition: .2s ease;
}

.btn:hover:not(:disabled) {
    filter: brightness(1.15);
    transform: translateY(-1px);
}

.btn-add,
.btn-search {
    background: #397a4b;
    color: #fff;
}

.btn-edit {
    background: #a67c32;
    color: #fff;
}

.btn-delete {
    background: #a83e3e;
    color: #fff;
}

.btn-cancel {
    background: #46564b;
    color: #fff;
}

.btn:disabled {
    opacity: .4;
    cursor: not-allowed;
    transform: none;
}

/* =========================================
   SEARCH
========================================= */

.search-form {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 20px;
}

.search-form input {
    flex: 1;
    min-width: 0;
}

.search-info {
    color: #91a995;
    font-size: 12px;
    margin-bottom: 14px;
}

/* =========================================
   TABLE
========================================= */

.table-wrapper {
    width: 100%;
    overflow-x: auto;
    border: 1px solid rgba(132, 184, 139, .14);
    border-radius: 10px;
}

table {
    width: 100%;
    min-width: 650px;
    border-collapse: collapse;
}

thead {
    background: rgba(39, 83, 51, .50);
}

th {
    color: #c3e9b7;
    font-size: 11px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 1px;
    white-space: nowrap;
}

th,
td {
    text-align: left;
    padding: 16px 14px;
    border-bottom: 1px solid rgba(132, 184, 139, .13);
}

td {
    color: #dce9de;
    font-size: 13px;
}

tbody tr {
    transition: background .2s;
}

tbody tr:hover {
    background: rgba(65, 115, 73, .12);
}

tbody tr:last-child td {
    border-bottom: none;
}

.number-cell {
    color: #8da995;
    width: 50px;
}

.region-name {
    color: #eff8ef;
    font-weight: 700;
}

.species-count {
    color: #b9e6ae;
    font-weight: 800;
}

.count-label {
    display: inline-block;
    min-width: 28px;
    text-align: center;
    padding: 5px 10px;
    background: rgba(75, 140, 82, .17);
    border: 1px solid rgba(132, 184, 139, .17);
    border-radius: 20px;
}

/* =========================================
   ACTIONS
========================================= */

.actions {
    display: flex;
    align-items: center;
    gap: 8px;
}

.actions form {
    margin: 0;
}

.empty-state {
    text-align: center;
    padding: 40px 15px;
    color: #9fb6a4;
}

/* =========================================
   EDIT FORM
========================================= */

.edit-form {
    background: rgba(15, 45, 29, .95);
    border: 1px solid rgba(166, 124, 50, .35);
}

.edit-tag {
    display: inline-block;
    background: rgba(166, 124, 50, .17);
    color: #e9c77d;
    padding: 5px 10px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1px;
    margin-bottom: 12px;
}

/* =========================================
   RESPONSIVE DESIGN
========================================= */

@media (max-width: 850px) {
    .admin-layout {
        grid-template-columns: 1fr;
        width: calc(100% - 30px);
        margin: 15px auto 35px;
    }
}

@media (max-width: 550px) {
    .stats-grid {
        grid-template-columns: 1fr;
    }

    .content-card {
        padding: 17px;
    }

    .page-heading h1 {
        font-size: 25px;
    }

    .search-form {
        flex-wrap: wrap;
    }

    .search-form input {
        flex-basis: 100%;
    }

    .search-form .btn {
        flex: 1;
    }

    .actions {
        flex-wrap: wrap;
    }
}
</style>

<div class="admin-layout">

    <!-- SHARED ADMIN SIDEBAR -->
    <?php require __DIR__ . '/../includes/admin_sidebar.php'; ?>

    <!-- MAIN CONTENT -->
    <main class="admin-main">

        <div class="page-heading">
            <p class="page-eyebrow">GEOGRAPHICAL CLASSIFICATION</p>
            <h1>Regions</h1>
            <p>Manage Philippine regions where mammal species are found.</p>
        </div>

        <!-- ALERTS -->
        <?php if ($success): ?>
            <div class="alert alert-success">
                <?= e($success) ?>
            </div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert alert-error">
                <?= e($error) ?>
            </div>
        <?php endif; ?>

        <!-- STATISTICS -->
        <div class="stats-grid">

            <div class="stat-card">
                <div class="stat-label">Total Regions</div>
                <h2 class="stat-value">
                    <?= number_format($total_regions) ?>
                </h2>
            </div>

            <div class="stat-card">
                <div class="stat-label">Total Species</div>
                <h2 class="stat-value">
                    <?= number_format($total_species) ?>
                </h2>
            </div>

        </div>

        <!-- ADD REGION -->
        <section class="content-card">

            <div class="card-heading">
                <div>
                    <h2>Add New Region</h2>
                    <p class="card-description">
                        Register a Philippine region in the database.
                    </p>
                </div>
            </div>

            <form method="POST">

                <input
                    type="hidden"
                    name="csrf"
                    value="<?= e(csrf_token()) ?>"
                >

                <input
                    type="hidden"
                    name="action"
                    value="add"
                >

                <div class="form-group">

                    <label for="region_name">Region Name</label>

                    <input
                        type="text"
                        id="region_name"
                        name="region_name"
                        placeholder="Enter region name (e.g. Region X - Northern Mindanao)"
                        maxlength="150"
                        required
                    >

                </div>

                <button type="submit" class="btn btn-add">
                    + Add Region
                </button>

            </form>

        </section>

        <!-- EDIT REGION -->
        <?php if ($edit_region): ?>

            <section class="content-card edit-form">

                <span class="edit-tag">EDIT MODE</span>

                <div class="card-heading">
                    <div>
                        <h2>Edit Region</h2>
                        <p class="card-description">
                            Update the selected region name.
                        </p>
                    </div>
                </div>

                <form method="POST">

                    <input
                        type="hidden"
                        name="csrf"
                        value="<?= e(csrf_token()) ?>"
                    >

                    <input
                        type="hidden"
                        name="action"
                        value="update"
                    >

                    <input
                        type="hidden"
                        name="id"
                        value="<?= (int)$edit_region['id'] ?>"
                    >

                    <div class="form-group">

                        <label for="edit_region_name">Region Name</label>

                        <input
                            type="text"
                            id="edit_region_name"
                            name="region_name"
                            value="<?= e($edit_region['region_name']) ?>"
                            maxlength="150"
                            required
                        >

                    </div>

                    <button type="submit" class="btn btn-edit">
                        Save Changes
                    </button>

                    <a href="regions.php" class="btn btn-cancel">
                        Cancel
                    </a>

                </form>

            </section>

        <?php endif; ?>

        <!-- REGION RECORDS -->
        <section class="content-card">

            <div class="card-heading">
                <div>
                    <h2>Region Records</h2>
                    <p class="card-description">
                        View, search, edit, and manage registered regions.
                    </p>
                </div>
            </div>

            <!-- SEARCH -->
            <form method="GET" class="search-form">

                <input
                    type="search"
                    name="q"
                    placeholder="Search region name..."
                    value="<?= e($search) ?>"
                >

                <button type="submit" class="btn btn-search">
                    Search
                </button>

                <?php if ($search !== ''): ?>
                    <a href="regions.php" class="btn btn-cancel">
                        Clear
                    </a>
                <?php endif; ?>

            </form>

            <div class="search-info">
                <?= count($regions) ?> region record(s) found
            </div>

            <!-- TABLE -->
            <div class="table-wrapper">

                <table>

                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Region Name</th>
                            <th>Species</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if ($regions): ?>

                            <?php foreach ($regions as $index => $region): ?>

                                <tr>

                                    <td class="number-cell">
                                        <?= $index + 1 ?>
                                    </td>

                                    <td class="region-name">
                                        <?= e($region['region_name']) ?>
                                    </td>

                                    <td class="species-count">
                                        <span class="count-label">
                                            <?= number_format((int)$region['species_count']) ?>
                                        </span>
                                    </td>

                                    <td>

                                        <div class="actions">

                                            <a
                                                href="regions.php?edit=<?= (int)$region['id'] ?>"
                                                class="btn btn-edit"
                                            >
                                                Edit
                                            </a>

                                            <form
                                                method="POST"
                                                onsubmit="return confirm('Are you sure you want to delete this region?');"
                                            >

                                                <input
                                                    type="hidden"
                                                    name="csrf"
                                                    value="<?= e(csrf_token()) ?>"
                                                >

                                                <input
                                                    type="hidden"
                                                    name="action"
                                                    value="delete"
                                                >

                                                <input
                                                    type="hidden"
                                                    name="id"
                                                    value="<?= (int)$region['id'] ?>"
                                                >

                                                <button
                                                    type="submit"
                                                    class="btn btn-delete"
                                                    <?= (int)$region['species_count'] > 0
                                                        ? 'disabled title="Region has assigned species"'
                                                        : '' ?>
                                                >
                                                    Delete
                                                </button>

                                            </form>

                                        </div>

                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="4" class="empty-state">
                                    No region records found.
                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </section>

    </main>

</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
