
<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

admin_only();

$page_title = 'Conservation Status';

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

        /* ADD STATUS */
        if ($action === 'add') {

            $status_name = trim($_POST['status_name'] ?? '');
            $status_code = trim($_POST['status_code'] ?? '');

            if ($status_name === '' || $status_code === '') {
                $error = 'Please complete the status name and status code.';
            } else {

                $stmt = $pdo->prepare("
                    SELECT COUNT(*)
                    FROM conservation_status
                    WHERE LOWER(status_name) = LOWER(?)
                    OR LOWER(status_code) = LOWER(?)
                ");

                $stmt->execute([$status_name, $status_code]);

                if ((int)$stmt->fetchColumn() > 0) {
                    $error = 'This status name or code already exists.';
                } else {

                    try {
                        $stmt = $pdo->prepare("
                            INSERT INTO conservation_status
                            (status_name, status_code)
                            VALUES (?, ?)
                        ");

                        $stmt->execute([$status_name, $status_code]);

                        $success = 'Conservation status added successfully.';

                    } catch (PDOException $e) {
                        $error = 'Unable to add conservation status.';
                    }
                }
            }
        }

        /* UPDATE STATUS */
        elseif ($action === 'update') {

            $id = (int)($_POST['id'] ?? 0);
            $status_name = trim($_POST['status_name'] ?? '');
            $status_code = trim($_POST['status_code'] ?? '');

            if ($id <= 0 || $status_name === '' || $status_code === '') {
                $error = 'Please complete all status fields.';
                $edit_id = $id;
            } else {

                $stmt = $pdo->prepare("
                    SELECT COUNT(*)
                    FROM conservation_status
                    WHERE (
                        LOWER(status_name) = LOWER(?)
                        OR LOWER(status_code) = LOWER(?)
                    )
                    AND id != ?
                ");

                $stmt->execute([$status_name, $status_code, $id]);

                if ((int)$stmt->fetchColumn() > 0) {
                    $error = 'Another status already uses this name or code.';
                    $edit_id = $id;
                } else {

                    try {
                        $stmt = $pdo->prepare("
                            UPDATE conservation_status
                            SET status_name = ?, status_code = ?
                            WHERE id = ?
                        ");

                        $stmt->execute([$status_name, $status_code, $id]);

                        $success = 'Conservation status updated successfully.';
                        $edit_id = 0;

                    } catch (PDOException $e) {
                        $error = 'Unable to update conservation status.';
                        $edit_id = $id;
                    }
                }
            }
        }

        /* DELETE STATUS */
        elseif ($action === 'delete') {

            $id = (int)($_POST['id'] ?? 0);

            if ($id <= 0) {
                $error = 'Invalid status selected.';
            } else {

                $stmt = $pdo->prepare("
                    SELECT COUNT(*)
                    FROM species
                    WHERE status_id = ?
                ");

                $stmt->execute([$id]);
                $species_count = (int)$stmt->fetchColumn();

                if ($species_count > 0) {
                    $error = 'This status cannot be deleted because species are assigned to it.';
                } else {

                    try {
                        $stmt = $pdo->prepare("
                            DELETE FROM conservation_status
                            WHERE id = ?
                        ");

                        $stmt->execute([$id]);

                        $success = 'Conservation status deleted successfully.';

                    } catch (PDOException $e) {
                        $error = 'Unable to delete this status.';
                    }
                }
            }
        }
    }
}

/* =========================================
   GET STATUS FOR EDITING
========================================= */

$edit_status = null;

if ($edit_id > 0) {

    $stmt = $pdo->prepare("
        SELECT id, status_name, status_code
        FROM conservation_status
        WHERE id = ?
    ");

    $stmt->execute([$edit_id]);
    $edit_status = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$edit_status) {
        $edit_id = 0;
    }
}

/* =========================================
   STATISTICS
========================================= */

$total_statuses = (int)$pdo->query("
    SELECT COUNT(*)
    FROM conservation_status
")->fetchColumn();

$total_species = (int)$pdo->query("
    SELECT COUNT(*)
    FROM species
")->fetchColumn();

/* =========================================
   STATUS RECORDS
========================================= */

$sql = "
    SELECT
        cs.id,
        cs.status_name,
        cs.status_code,
        COUNT(s.id) AS species_count
    FROM conservation_status cs
    LEFT JOIN species s ON s.status_id = cs.id
";

$params = [];

if ($search !== '') {
    $sql .= "
        WHERE cs.status_name LIKE ?
        OR cs.status_code LIKE ?
    ";

    $params[] = "%{$search}%";
    $params[] = "%{$search}%";
}

$sql .= "
    GROUP BY cs.id, cs.status_name, cs.status_code
    ORDER BY cs.status_name ASC
";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);

$statuses = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= e($page_title) ?> | ENDEMORA</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: Arial, Helvetica, sans-serif;
            color: #e8f1e9;

            background:
                linear-gradient(
                    rgba(5, 18, 13, .92),
                    rgba(5, 18, 13, .96)
                ),
                url('https://images.unsplash.com/photo-1448375240586-882707db888b?auto=format&fit=crop&w=2000&q=85')
                center center / cover fixed;
        }

        /* ADMIN LAYOUT */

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

        /* PAGE HEADING */

        .page-heading {
            margin-bottom: 24px;
        }

        .page-eyebrow {
            color: #8fc99a;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 10px;
        }

        .page-heading h1 {
            color: #edf5ed;
            font-family: Georgia, serif;
            font-size: 36px;
            margin: 0 0 8px;
        }

        .page-heading p {
            color: #a9bdb0;
            font-size: 13px;
            line-height: 1.6;
            margin: 0;
        }

        /* STATISTICS */

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 22px;
        }

        .stat-card {
            padding: 23px;
            background: rgba(12, 39, 27, .91);
            border: 1px solid rgba(132, 184, 139, .18);
            border-radius: 14px;
        }

        .stat-card span {
            display: block;
            color: #a9c0ad;
            font-size: 12px;
            margin-bottom: 9px;
        }

        .stat-card h2 {
            color: #b9e6ae;
            font-size: 30px;
            margin: 0;
        }

        /* CONTENT CARDS */

        .content-card {
            background: rgba(8, 27, 19, .94);
            border: 1px solid rgba(132, 184, 139, .18);
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 22px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, .18);
        }

        .content-card h2 {
            color: #e8f5e9;
            font-size: 19px;
            margin: 0 0 20px;
        }

        /* ALERTS */

        .alert {
            padding: 14px 17px;
            border-radius: 9px;
            margin-bottom: 18px;
            font-size: 13px;
        }

        .alert-success {
            background: rgba(46, 125, 50, .2);
            color: #b9e6ae;
            border: 1px solid rgba(129, 199, 132, .3);
        }

        .alert-error {
            background: rgba(183, 54, 54, .18);
            color: #ffb5b5;
            border: 1px solid rgba(255, 120, 120, .3);
        }

        /* FORMS */

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .form-group {
            margin-bottom: 17px;
        }

        .form-group label {
            display: block;
            color: #c5d9ca;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 9px;
        }

        .form-group input {
            width: 100%;
            padding: 13px;
            border-radius: 9px;
            border: 1px solid rgba(132, 184, 139, .3);
            background: rgba(3, 17, 11, .85);
            color: #fff;
            outline: none;
            font-size: 13px;
            transition: .2s;
        }

        .form-group input:focus,
        .search-form input:focus {
            border-color: #8fbd85;
            box-shadow: 0 0 0 3px rgba(143, 189, 133, .09);
        }

        .form-group input::placeholder,
        .search-form input::placeholder {
            color: #718578;
        }

        /* BUTTONS */

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 11px 16px;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            cursor: pointer;
            font-size: 12px;
            font-weight: 700;
            transition: .2s;
        }

        .btn:hover {
            filter: brightness(1.15);
            transform: translateY(-1px);
        }

        .btn-add,
        .btn-search {
            background: #1d6040;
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

        .btn-delete:disabled {
            opacity: .4;
            cursor: not-allowed;
            transform: none;
        }

        /* SEARCH */

        .search-form {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }

        .search-form input {
            flex: 1;
            min-width: 0;
            padding: 12px 14px;
            border-radius: 9px;
            border: 1px solid rgba(132, 184, 139, .3);
            background: rgba(3, 17, 11, .85);
            color: #fff;
            outline: none;
            font-size: 13px;
        }

        /* TABLE */

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
        }

        thead {
            background: rgba(39, 83, 51, .45);
        }

        th,
        td {
            text-align: left;
            padding: 15px 13px;
            border-bottom: 1px solid rgba(132, 184, 139, .13);
        }

        th {
            color: #b9e6ae;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        td {
            color: #dce9de;
            font-size: 13px;
        }

        tbody tr:hover {
            background: rgba(57, 100, 67, .10);
        }

        .status-name {
            color: #e8f5e9;
            font-weight: 700;
        }

        .status-code {
            color: #b9e6ae;
            font-weight: 700;
        }

        .species-count {
            color: #b9e6ae;
            font-weight: 700;
        }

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
            padding: 35px 15px;
            color: #a9c0ad;
        }

        /* RESPONSIVE */

        @media (max-width: 850px) {
            .admin-layout {
                grid-template-columns: 1fr;
                width: calc(100% - 30px);
                margin: 15px auto 35px;
            }

            .stats-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 550px) {
            .stats-grid,
            .form-grid {
                grid-template-columns: 1fr;
            }

            .content-card {
                padding: 17px;
            }

            .page-heading h1 {
                font-size: 29px;
            }

            .search-form {
                flex-wrap: wrap;
            }

            .search-form input {
                flex-basis: 100%;
            }
        }
    </style>
</head>

<body>

<div class="admin-layout">

    <!-- SHARED ADMIN SIDEBAR -->
    <?php require __DIR__ . '/../includes/admin_sidebar.php'; ?>

    <!-- MAIN CONTENT -->
    <main class="admin-main">

        <div class="page-heading">
            <div class="page-eyebrow">WILDLIFE CLASSIFICATION</div>
            <h1>Conservation Status</h1>
            <p>Manage the conservation classifications of Philippine mammal species.</p>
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
                <span>Total Conservation Statuses</span>
                <h2><?= number_format($total_statuses) ?></h2>
            </div>

            <div class="stat-card">
                <span>Total Species</span>
                <h2><?= number_format($total_species) ?></h2>
            </div>

        </div>

        <!-- ADD STATUS -->
        <section class="content-card">

            <h2>Add New Conservation Status</h2>

            <form method="POST">

                <input
                    type="hidden"
                    name="csrf"
                    value="<?= e(csrf_token()) ?>"
                >

                <input type="hidden" name="action" value="add">

                <div class="form-grid">

                    <div class="form-group">
                        <label for="status_name">Status Name *</label>

                        <input
                            type="text"
                            id="status_name"
                            name="status_name"
                            placeholder="e.g. Critically Endangered"
                            maxlength="150"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="status_code">Status Code *</label>

                        <input
                            type="text"
                            id="status_code"
                            name="status_code"
                            placeholder="e.g. CR"
                            maxlength="50"
                            required
                        >
                    </div>

                </div>

                <button type="submit" class="btn btn-add">
                    + Add Status
                </button>

            </form>

        </section>

        <!-- EDIT STATUS -->
        <?php if ($edit_status): ?>

            <section class="content-card">

                <h2>Edit Conservation Status</h2>

                <form method="POST">

                    <input
                        type="hidden"
                        name="csrf"
                        value="<?= e(csrf_token()) ?>"
                    >

                    <input type="hidden" name="action" value="update">

                    <input
                        type="hidden"
                        name="id"
                        value="<?= (int)$edit_status['id'] ?>"
                    >

                    <div class="form-grid">

                        <div class="form-group">
                            <label for="edit_status_name">Status Name *</label>

                            <input
                                type="text"
                                id="edit_status_name"
                                name="status_name"
                                value="<?= e($edit_status['status_name']) ?>"
                                maxlength="150"
                                required
                            >
                        </div>

                        <div class="form-group">
                            <label for="edit_status_code">Status Code *</label>

                            <input
                                type="text"
                                id="edit_status_code"
                                name="status_code"
                                value="<?= e($edit_status['status_code']) ?>"
                                maxlength="50"
                                required
                            >
                        </div>

                    </div>

                    <button type="submit" class="btn btn-edit">
                        Save Changes
                    </button>

                    <a href="statuses.php" class="btn btn-cancel">
                        Cancel
                    </a>

                </form>

            </section>

        <?php endif; ?>

        <!-- STATUS RECORDS -->
        <section class="content-card">

            <h2>Conservation Status Records</h2>

            <form method="GET" class="search-form">

                <input
                    type="search"
                    name="q"
                    placeholder="Search status name or code..."
                    value="<?= e($search) ?>"
                >

                <button type="submit" class="btn btn-search">
                    Search
                </button>

                <?php if ($search !== ''): ?>
                    <a href="statuses.php" class="btn btn-cancel">
                        Clear
                    </a>
                <?php endif; ?>

            </form>

            <div class="table-wrapper">

                <table>

                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Status Name</th>
                            <th>Status Code</th>
                            <th>Species</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if ($statuses): ?>

                            <?php foreach ($statuses as $index => $status): ?>

                                <tr>

                                    <td><?= $index + 1 ?></td>

                                    <td class="status-name">
                                        <?= e($status['status_name']) ?>
                                    </td>

                                    <td class="status-code">
                                        <?= e($status['status_code']) ?>
                                    </td>

                                    <td class="species-count">
                                        <?= number_format((int)$status['species_count']) ?>
                                    </td>

                                    <td>
                                        <div class="actions">

                                            <a
                                                href="statuses.php?edit=<?= (int)$status['id'] ?>"
                                                class="btn btn-edit"
                                            >
                                                Edit
                                            </a>

                                            <form
                                                method="POST"
                                                onsubmit="return confirm('Are you sure you want to delete this conservation status?');"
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
                                                    value="<?= (int)$status['id'] ?>"
                                                >

                                                <button
                                                    type="submit"
                                                    class="btn btn-delete"
                                                    <?= (int)$status['species_count'] > 0 ? 'disabled title="Status has assigned species"' : '' ?>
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
                                <td colspan="5" class="empty-state">
                                    No conservation status records found.
                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </section>

    </main>

</div>

</body>
</html>
