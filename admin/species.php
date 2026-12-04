
<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

admin_only();

$page_title = 'Species Records';
$asset_prefix = '../';

$error = '';
$success = '';

/* =========================================
   DELETE SPECIES
========================================= */

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_species'])) {

    verify_csrf();

    $deleteId = (int)($_POST['species_id'] ?? 0);

    if ($deleteId > 0) {
        try {
            $pdo->beginTransaction();

            $pdo->prepare(
                'DELETE FROM species_region WHERE species_id = ?'
            )->execute([$deleteId]);

            $pdo->prepare(
                'DELETE FROM local_name WHERE species_id = ?'
            )->execute([$deleteId]);

            $delete = $pdo->prepare(
                'DELETE FROM species WHERE id = ?'
            );

            $delete->execute([$deleteId]);

            if ($delete->rowCount() > 0) {
                $pdo->commit();

                header('Location: species.php?deleted=1');
                exit;
            }

            $pdo->rollBack();
            $error = 'The selected species record was not found.';

        } catch (Throwable $e) {

            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            $error = 'Unable to delete species. Check related records before trying again.';
        }
    } else {
        $error = 'Invalid species record.';
    }
}

/* =========================================
   NOTIFICATIONS
========================================= */

if (isset($_GET['deleted'])) {
    $success = 'Species successfully deleted.';
}

/* =========================================
   SEARCH
========================================= */

$search = trim($_GET['q'] ?? '');

$sql = "
    SELECT
        s.id,
        s.common_name,
        s.scientific_name,
        s.is_endemic,
        s.image_url,
        f.family_name,
        cs.status_name,
        cs.status_code
    FROM species s
    LEFT JOIN family f ON f.id = s.family_id
    LEFT JOIN conservation_status cs ON cs.id = s.status_id
";

$params = [];

if ($search !== '') {
    $sql .= "
        WHERE (
            s.common_name LIKE :common
            OR s.scientific_name LIKE :scientific
            OR f.family_name LIKE :family
        )
    ";

    $keyword = '%' . $search . '%';

    $params = [
        ':common' => $keyword,
        ':scientific' => $keyword,
        ':family' => $keyword
    ];
}

$sql .= " ORDER BY s.common_name ASC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);

$species = $stmt->fetchAll(PDO::FETCH_ASSOC);

/* =========================================
   STATISTICS
========================================= */

$totalSpecies = (int)$pdo->query(
    'SELECT COUNT(*) FROM species'
)->fetchColumn();

$displayedSpecies = count($species);

$endemicSpecies = (int)$pdo->query(
    "SELECT COUNT(*) FROM species WHERE is_endemic = 'Yes'"
)->fetchColumn();

require __DIR__ . '/../includes/header.php';
?>

<style>
/* =========================================
   PAGE BACKGROUND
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

/* Remove public container restrictions on admin pages */

body > main.container,
main.container {
    width: 100%;
    max-width: none;
    margin: 0;
    padding: 0;
    box-sizing: border-box;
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

.admin-content {
    min-width: 0;
}

/* =========================================
   SHARED SIDEBAR POSITION
========================================= */

.admin-sidebar {
    position: static !important;
    top: auto !important;
    left: auto !important;

    width: 255px;
    min-width: 0;

    height: auto !important;
    max-height: none !important;
    min-height: 650px;

    overflow: visible !important;
    align-self: start;

    box-sizing: border-box;
}

/* =========================================
   PAGE HEADING
========================================= */

.page-heading {
    position: relative;
    overflow: hidden;

    margin-bottom: 24px;
    padding: 30px;

    border-radius: 16px;

    background:
        linear-gradient(
            100deg,
            rgba(8, 35, 22, .96),
            rgba(18, 65, 40, .78)
        ),
        url('https://images.unsplash.com/photo-1511497584788-876760111969?auto=format&fit=crop&w=1400&q=85')
        center 45% / cover;

    border: 1px solid rgba(145, 193, 151, .20);
    box-shadow: 0 15px 40px rgba(0,0,0,.25);
}

.page-heading .eyebrow {
    color: #91c99c;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 2px;
    margin: 0 0 9px;
}

.page-heading h1 {
    color: #f0f8f0;
    font-family: Georgia, serif;
    font-size: clamp(27px, 4vw, 36px);
    margin: 0 0 9px;
}

.page-heading p:last-child {
    color: #c4d6c4;
    margin: 0;
    font-size: 14px;
    line-height: 1.8;
}

/* =========================================
   STATISTICS
========================================= */

.stats-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 15px;
    margin-bottom: 24px;
}

.stats-card {
    position: relative;
    overflow: hidden;

    padding: 22px;

    background: rgba(10, 29, 21, .91);
    border: 1px solid rgba(145, 193, 151, .20);
    border-radius: 15px;

    box-shadow: 0 10px 25px rgba(0,0,0,.2);
    backdrop-filter: blur(12px);

    transition: .25s ease;
}

.stats-card:hover {
    transform: translateY(-4px);
    border-color: rgba(173, 218, 157, .45);
}

.stats-card .stat-label {
    display: block;
    color: #a9c0aa;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 1px;
    text-transform: uppercase;
}

.stats-card h2 {
    color: #e5f2e7;
    font-size: 32px;
    margin: 10px 0 0;
}

/* =========================================
   RECORDS PANEL
========================================= */

.records-panel {
    min-width: 0;

    padding: 25px;

    background: rgba(10, 29, 21, .93);
    border: 1px solid rgba(145, 193, 151, .20);
    border-radius: 16px;

    box-shadow: 0 15px 40px rgba(0,0,0,.23);
    backdrop-filter: blur(12px);
}

.records-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 15px;

    margin-bottom: 20px;
}

.records-heading h2 {
    color: #edf5e9;
    font-family: Georgia, serif;
    font-size: 21px;
    margin: 0 0 6px;
}

.records-heading p {
    color: #9db59f;
    font-size: 12px;
    margin: 0;
}

/* =========================================
   SEARCH FORM
========================================= */

.search-form {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
}

.search-form input {
    width: 260px;
    max-width: 100%;
    box-sizing: border-box;

    background: rgba(4, 17, 12, .85);
    border: 1px solid rgba(142, 185, 149, .28);
    border-radius: 8px;

    color: #ffffff;
    padding: 11px 13px;

    font-size: 13px;
    outline: none;
    transition: .2s;
}

.search-form input::placeholder {
    color: #718879;
}

.search-form input:focus {
    border-color: #79bd88;
    box-shadow: 0 0 0 3px rgba(90, 170, 105, .12);
}

.search-form button {
    background: linear-gradient(120deg, #347e4d, #205c38);
    color: #ffffff;

    border: none;
    border-radius: 8px;

    padding: 11px 18px;
    font-size: 12px;
    font-weight: 700;

    cursor: pointer;
    transition: .2s;
}

.search-form button:hover {
    background: linear-gradient(120deg, #42945e, #286f43);
}

/* =========================================
   TABLE
========================================= */

.table-wrapper {
    width: 100%;
    overflow-x: auto;
    border: 1px solid rgba(145, 193, 151, .14);
    border-radius: 10px;
}

.records-table {
    width: 100%;
    min-width: 900px;
    border-collapse: collapse;
}

.records-table th {
    background: rgba(38, 83, 53, .35);

    color: #91c99c;
    text-align: left;

    font-size: 11px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 1px;

    padding: 16px 13px;
    white-space: nowrap;
}

.records-table td {
    color: #d0dfd3;

    padding: 14px 13px;

    border-bottom: 1px solid rgba(255,255,255,.08);

    font-size: 12px;
    vertical-align: middle;
}

.records-table tbody tr:last-child td {
    border-bottom: none;
}

.records-table tbody tr:hover td {
    background: rgba(105, 164, 116, .07);
}

/* =========================================
   SPECIES IMAGE
========================================= */

.species-image {
    display: block;

    width: 62px;
    height: 52px;

    object-fit: cover;

    background: #173525;
    border: 1px solid rgba(145, 193, 151, .18);
    border-radius: 8px;
}

.no-image {
    display: flex;
    align-items: center;
    justify-content: center;

    width: 62px;
    height: 52px;

    background: rgba(23, 53, 37, .8);
    border: 1px solid rgba(145, 193, 151, .18);
    border-radius: 8px;

    color: #819b87;
    font-size: 10px;
}

/* =========================================
   SPECIES NAME
========================================= */

.species-name {
    color: #e5f2e7;
    font-weight: 700;
    font-size: 13px;
}

.scientific-name {
    color: #9bb9a2;
    font-style: italic;
    margin-top: 5px;
    font-size: 11px;
}

/* =========================================
   STATUS BADGES
========================================= */

.status {
    display: inline-block;

    padding: 6px 10px;

    border-radius: 20px;

    font-size: 10px;
    font-weight: 700;

    background: rgba(92, 151, 103, .15);
    color: #bce5c2;

    border: 1px solid rgba(92, 151, 103, .25);
}

.status.no {
    background: rgba(180, 145, 60, .12);
    color: #e5c77d;
    border-color: rgba(180, 145, 60, .25);
}

.status.verify {
    background: rgba(126, 159, 193, .12);
    color: #b8d1ed;
    border-color: rgba(126, 159, 193, .25);
}

/* =========================================
   ACTION BUTTONS
========================================= */

.action-links {
    display: flex;
    align-items: center;
    gap: 7px;
    white-space: nowrap;
}

.action-links form {
    margin: 0;
}

.edit-btn,
.delete-btn {
    display: inline-block;

    padding: 8px 12px;

    border-radius: 7px;
    font-size: 11px;
    font-weight: 700;

    cursor: pointer;
    text-decoration: none;

    transition: .2s;
}

.edit-btn {
    background: rgba(52, 126, 77, .2);
    color: #aee0b6;
    border: 1px solid rgba(92, 151, 103, .3);
}

.edit-btn:hover {
    background: rgba(52, 126, 77, .4);
    color: #ffffff;
}

.delete-btn {
    background: rgba(160, 45, 45, .15);
    color: #ffaaaa;
    border: 1px solid rgba(255, 100, 100, .25);
}

.delete-btn:hover {
    background: rgba(160, 45, 45, .35);
    color: #ffffff;
}

/* =========================================
   ALERTS
========================================= */

.alert {
    padding: 14px 17px;
    border-radius: 9px;
    margin-bottom: 18px;
    font-size: 13px;
}

.alert.success {
    background: rgba(45, 130, 70, .18);
    border: 1px solid rgba(100, 190, 120, .3);
    color: #b9e9c0;
}

.alert.error {
    background: rgba(150, 40, 40, .18);
    border: 1px solid rgba(255, 100, 100, .3);
    color: #ffb5b5;
}

/* =========================================
   EMPTY STATE
========================================= */

.empty-state {
    text-align: center;
    color: #91aa98 !important;
    padding: 45px 15px !important;
}

/* =========================================
   RESPONSIVE
========================================= */

@media(max-width: 1100px) {
    .admin-layout {
        grid-template-columns: 235px minmax(0, 1fr);
    }

    .admin-sidebar {
        width: 235px;
    }

    .stats-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media(max-width: 850px) {
    .admin-layout {
        grid-template-columns: 1fr;
        width: calc(100% - 30px);
        margin: 15px auto 35px;
    }

    .admin-sidebar {
        width: 100%;
        min-height: auto;
    }

    .records-top {
        align-items: flex-start;
    }

    .search-form {
        width: 100%;
    }

    .search-form input {
        flex: 1;
        width: auto;
    }
}

@media(max-width: 550px) {
    .stats-grid {
        grid-template-columns: 1fr 1fr;
        gap: 10px;
    }

    .stats-card {
        padding: 16px;
    }

    .stats-card h2 {
        font-size: 26px;
    }

    .records-panel {
        padding: 15px;
    }

    .page-heading {
        padding: 22px;
    }

    .search-form {
        flex-direction: column;
        align-items: stretch;
    }

    .search-form input,
    .search-form button {
        width: 100%;
        box-sizing: border-box;
    }
}
</style>

<div class="admin-layout">

    <!-- SHARED ADMIN SIDEBAR -->
    <?php require __DIR__ . '/../includes/admin_sidebar.php'; ?>

    <!-- MAIN CONTENT -->
    <main class="admin-content">

        <section class="page-heading">
            <p class="eyebrow">PHILIPPINE BIODIVERSITY MANAGEMENT</p>

            <h1>Species Records</h1>

            <p>
                View, search, edit, and manage registered Philippine mammal
                species and their classification information.
            </p>
        </section>

        <!-- NOTIFICATIONS -->

        <?php if ($success): ?>
            <div class="alert success">
                <?= e($success) ?>
            </div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert error">
                <?= e($error) ?>
            </div>
        <?php endif; ?>

        <!-- STATISTICS -->

        <section class="stats-grid">

            <div class="stats-card">
                <span class="stat-label">Total Registered Species</span>
                <h2><?= number_format($totalSpecies) ?></h2>
            </div>

            <div class="stats-card">
                <span class="stat-label">Endemic Species</span>
                <h2><?= number_format($endemicSpecies) ?></h2>
            </div>

            <div class="stats-card">
                <span class="stat-label">Displayed Records</span>
                <h2><?= number_format($displayedSpecies) ?></h2>
            </div>

        </section>

        <!-- SPECIES RECORDS -->

        <section class="records-panel">

            <div class="records-top">

                <div class="records-heading">
                    <h2>All Species</h2>

                    <p>
                        Manage the species information stored in ENDEMORA.
                    </p>
                </div>

                <form method="get" class="search-form">

                    <input
                        type="search"
                        name="q"
                        placeholder="Search species or family..."
                        value="<?= e($search) ?>"
                    >

                    <button type="submit">Search</button>

                </form>

            </div>

            <div class="table-wrapper">

                <table class="records-table">

                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Species Name</th>
                            <th>Family</th>
                            <th>Endemicity</th>
                            <th>Conservation Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if (!$species): ?>

                        <tr>
                            <td colspan="6" class="empty-state">
                                <?php if ($search !== ''): ?>
                                    No species found matching
                                    "<?= e($search) ?>".
                                <?php else: ?>
                                    No species records available yet.
                                <?php endif; ?>
                            </td>
                        </tr>

                    <?php else: ?>

                        <?php foreach ($species as $sp): ?>

                            <tr>

                                <!-- IMAGE -->

                                <td>
                                    <?php if (!empty($sp['image_url'])): ?>

                                        <img
                                            class="species-image"
                                            src="<?= e($sp['image_url']) ?>"
                                            alt="<?= e($sp['common_name']) ?>"
                                            loading="lazy"
                                        >

                                    <?php else: ?>

                                        <div class="no-image">
                                            No image
                                        </div>

                                    <?php endif; ?>
                                </td>

                                <!-- SPECIES NAME -->

                                <td>
                                    <div class="species-name">
                                        <?= e($sp['common_name']) ?>
                                    </div>

                                    <div class="scientific-name">
                                        <?= e($sp['scientific_name']) ?>
                                    </div>
                                </td>

                                <!-- FAMILY -->

                                <td>
                                    <?= e($sp['family_name'] ?? 'Not assigned') ?>
                                </td>

                                <!-- ENDEMICITY -->

                                <td>
                                    <?php
                                    $endemicValue = $sp['is_endemic'] ?? 'To verify';

                                    $endemicClass = 'status';

                                    if ($endemicValue === 'No') {
                                        $endemicClass .= ' no';
                                    } elseif ($endemicValue !== 'Yes') {
                                        $endemicClass .= ' verify';
                                    }
                                    ?>

                                    <span class="<?= e($endemicClass) ?>">
                                        <?= e($endemicValue) ?>
                                    </span>
                                </td>

                                <!-- CONSERVATION STATUS -->

                                <td>
                                    <?php if (!empty($sp['status_name'])): ?>

                                        <?= e($sp['status_name']) ?>

                                        <?php if (!empty($sp['status_code'])): ?>
                                            (<?= e($sp['status_code']) ?>)
                                        <?php endif; ?>

                                    <?php else: ?>

                                        <span style="color:#8fa99a;">
                                            Not entered
                                        </span>

                                    <?php endif; ?>
                                </td>

                                <!-- ACTIONS -->

                                <td>
                                    <div class="action-links">

                                        <a
                                            class="edit-btn"
                                            href="species_form.php?id=<?= (int)$sp['id'] ?>"
                                        >
                                            Edit
                                        </a>

                                        <form
                                            method="post"
                                            onsubmit="return confirm('Are you sure you want to delete this species? This action cannot be undone.');"
                                        >

                                            <input
                                                type="hidden"
                                                name="csrf"
                                                value="<?= e(csrf_token()) ?>"
                                            >

                                            <input
                                                type="hidden"
                                                name="species_id"
                                                value="<?= (int)$sp['id'] ?>"
                                            >

                                            <button
                                                type="submit"
                                                name="delete_species"
                                                class="delete-btn"
                                            >
                                                Delete
                                            </button>

                                        </form>

                                    </div>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </section>

        <div style="
            text-align:center;
            color:#8da78e;
            font-size:11px;
            padding:20px;
        ">
            ENDEMORA · Philippine Endemic Mammals · Species Management
        </div>

    </main>

</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
