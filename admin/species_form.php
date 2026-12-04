
<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

admin_only();

$id = (int)($_GET['id'] ?? 0);

$s = [
    'common_name' => '',
    'scientific_name' => '',
    'description' => '',
    'is_endemic' => 'To verify',
    'family_id' => '',
    'status_id' => '',
    'image_url' => '',
    'image_photographer' => '',
    'image_license' => '',
    'image_source_url' => '',
    'source' => ''
];

$selectedRegions = [];
$localText = '';
$error = '';

/* =========================================
   LOAD EXISTING SPECIES
========================================= */

if ($id > 0) {
    $st = $pdo->prepare('SELECT * FROM species WHERE id = ?');
    $st->execute([$id]);

    $found = $st->fetch(PDO::FETCH_ASSOC);

    if (!$found) {
        exit('Species not found.');
    }

    $s = $found;

    $st = $pdo->prepare("
        SELECT region_id
        FROM species_region
        WHERE species_id = ?
    ");

    $st->execute([$id]);

    $selectedRegions = array_map(
        'intval',
        array_column($st->fetchAll(PDO::FETCH_ASSOC), 'region_id')
    );

    $st = $pdo->prepare("
        SELECT name, language
        FROM local_name
        WHERE species_id = ?
    ");

    $st->execute([$id]);

    $localText = implode("\n", array_map(
        fn($n) => $n['name'] . '|' . $n['language'],
        $st->fetchAll(PDO::FETCH_ASSOC)
    ));
}

/* =========================================
   LOAD DROPDOWN DATA
========================================= */

$families = $pdo->query("
    SELECT * FROM family
    ORDER BY family_name
")->fetchAll(PDO::FETCH_ASSOC);

$statuses = $pdo->query("
    SELECT * FROM conservation_status
    ORDER BY status_name
")->fetchAll(PDO::FETCH_ASSOC);

$regions = $pdo->query("
    SELECT * FROM region
    ORDER BY region_name
")->fetchAll(PDO::FETCH_ASSOC);

/* =========================================
   SAVE SPECIES
========================================= */

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    verify_csrf();

    $fields = [
        'common_name',
        'scientific_name',
        'description',
        'is_endemic',
        'family_id',
        'status_id',
        'image_url',
        'image_photographer',
        'image_license',
        'image_source_url',
        'source'
    ];

    foreach ($fields as $f) {
        $s[$f] = trim($_POST[$f] ?? '');
    }

    if (
        $s['common_name'] === '' ||
        $s['scientific_name'] === '' ||
        $s['family_id'] === ''
    ) {
        $error = 'Common name, scientific name and family are required.';
    } else {

        try {
            $pdo->beginTransaction();

            $status = $s['status_id'] !== ''
                ? (int)$s['status_id']
                : null;

            $data = [
                $s['common_name'],
                $s['scientific_name'],
                $s['description'] ?: null,
                $s['is_endemic'],
                (int)$s['family_id'],
                $status,
                $s['image_url'] ?: null,
                $s['image_photographer'] ?: null,
                $s['image_license'] ?: null,
                $s['image_source_url'] ?: null,
                $s['source'] ?: null
            ];

            if ($id > 0) {

                $data[] = $id;

                $pdo->prepare("
                    UPDATE species SET
                        common_name = ?,
                        scientific_name = ?,
                        description = ?,
                        is_endemic = ?,
                        family_id = ?,
                        status_id = ?,
                        image_url = ?,
                        image_photographer = ?,
                        image_license = ?,
                        image_source_url = ?,
                        source = ?
                    WHERE id = ?
                ")->execute($data);

                $speciesId = $id;

            } else {

                $pdo->prepare("
                    INSERT INTO species (
                        common_name,
                        scientific_name,
                        description,
                        is_endemic,
                        family_id,
                        status_id,
                        image_url,
                        image_photographer,
                        image_license,
                        image_source_url,
                        source
                    ) VALUES (?,?,?,?,?,?,?,?,?,?,?)
                ")->execute($data);

                $speciesId = (int)$pdo->lastInsertId();
            }

            /* SAVE REGIONS */

            $pdo->prepare("
                DELETE FROM species_region
                WHERE species_id = ?
            ")->execute([$speciesId]);

            $regionIds = $_POST['regions'] ?? [];

            if (!is_array($regionIds)) {
                $regionIds = [];
            }

            $ins = $pdo->prepare("
                INSERT IGNORE INTO species_region
                (species_id, region_id)
                VALUES (?, ?)
            ");

            foreach ($regionIds as $rid) {
                $ins->execute([$speciesId, (int)$rid]);
            }

            /* SAVE LOCAL NAMES */

            $pdo->prepare("
                DELETE FROM local_name
                WHERE species_id = ?
            ")->execute([$speciesId]);

            $insName = $pdo->prepare("
                INSERT INTO local_name
                (species_id, name, language)
                VALUES (?, ?, ?)
            ");

            $lines = preg_split(
                '/\r\n|\r|\n/',
                trim($_POST['local_names'] ?? '')
            );

            foreach ($lines as $line) {

                if (str_contains($line, '|')) {

                    [$nm, $lang] = array_map(
                        'trim',
                        explode('|', $line, 2)
                    );

                    if ($nm !== '' && $lang !== '') {
                        $insName->execute([
                            $speciesId,
                            $nm,
                            $lang
                        ]);
                    }
                }
            }

            $pdo->commit();

            header('Location: index.php?saved=1');
            exit;

        } catch (Throwable $e) {

            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            $error = 'Unable to save. Check that the scientific name is not duplicated.';
        }
    }

    $selectedRegions = array_map(
        'intval',
        is_array($_POST['regions'] ?? [])
            ? $_POST['regions']
            : []
    );

    $localText = $_POST['local_names'] ?? '';
}

/* =========================================
   PAGE SETTINGS
========================================= */

$page_title = $id > 0 ? 'Edit Species' : 'Add Species';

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
                    rgba(5, 18, 13, .91),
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

        .admin-content {
            min-width: 0;
        }

        /* PAGE HEADING */

        .page-heading {
            margin-bottom: 24px;
        }

        .page-heading .eyebrow {
            color: #91c99c;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 2px;
            margin-bottom: 10px;
        }

        .page-heading h1 {
            color: #f0f8f0;
            font-family: Georgia, serif;
            font-size: clamp(28px, 4vw, 36px);
            margin: 0 0 9px;
        }

        .page-heading p {
            color: #a9bdb0;
            margin: 0;
            font-size: 13px;
            line-height: 1.7;
        }

        /* FORM PANEL */

        .editor {
            background: rgba(10, 29, 21, .94);

            border: 1px solid rgba(145, 193, 151, .20);
            border-radius: 16px;

            padding: 28px;

            box-shadow: 0 15px 45px rgba(0,0,0,.25);
            backdrop-filter: blur(14px);
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 21px;
        }

        .form-grid > div {
            min-width: 0;
        }

        .form-grid .full {
            grid-column: 1 / -1;
        }

        /* LABELS */

        .editor label {
            display: block;
            color: #c8ddcd;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 9px;
        }

        /* INPUTS */

        .editor input:not([type="checkbox"]),
        .editor select,
        .editor textarea {
            display: block;
            width: 100%;

            box-sizing: border-box;

            background: rgba(4, 17, 12, .85);
            border: 1px solid rgba(142, 185, 149, .28);
            border-radius: 8px;

            padding: 13px;

            color: #edf6ef;
            font-family: inherit;
            font-size: 13px;

            outline: none;
            transition: .2s ease;
        }

        .editor input:focus,
        .editor select:focus,
        .editor textarea:focus {
            border-color: #79bd88;
            box-shadow: 0 0 0 3px rgba(90, 170, 105, .13);
        }

        .editor input::placeholder,
        .editor textarea::placeholder {
            color: #718879;
        }

        .editor select option {
            background: #10251a;
            color: #fff;
        }

        .editor textarea {
            resize: vertical;
            min-height: 95px;
        }

        /* FIELD HELP */

        .field-help {
            display: block;
            color: #8fa99a;
            font-size: 11px;
            line-height: 1.6;
            margin-top: 8px;
        }

        /* REGION CHECKBOXES */

        .check-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(155px, 1fr));
            gap: 10px;

            padding: 16px;

            background: rgba(3, 16, 11, .55);
            border: 1px solid rgba(142, 185, 149, .17);
            border-radius: 10px;
        }

        .editor .check {
            display: flex;
            align-items: center;
            gap: 9px;

            color: #c5d8ca;
            font-size: 12px;
            font-weight: 400;

            margin: 0;
            cursor: pointer;
        }

        .check input {
            accent-color: #66ad77;
            width: 16px;
            height: 16px;
            cursor: pointer;
        }

        /* BUTTONS */

        .form-actions {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 13px;

            margin-top: 28px;
            padding-top: 22px;

            border-top: 1px solid rgba(255,255,255,.10);
        }

        .btn-save {
            border: 0;

            background: linear-gradient(120deg, #347e4d, #205c38);
            color: white;

            padding: 13px 24px;
            border-radius: 8px;

            font-size: 13px;
            font-weight: 700;

            cursor: pointer;
            transition: .2s ease;
        }

        .btn-save:hover {
            background: linear-gradient(120deg, #42945e, #286f43);
            transform: translateY(-2px);
        }

        .btn-cancel {
            color: #b8cbbd;
            text-decoration: none;

            font-size: 13px;
            padding: 12px 18px;

            border: 1px solid rgba(255,255,255,.18);
            border-radius: 8px;
            transition: .2s;
        }

        .btn-cancel:hover {
            background: rgba(255,255,255,.08);
            color: white;
        }

        /* ERROR */

        .error {
            background: rgba(150, 40, 40, .18);
            color: #ffb5b5;

            border: 1px solid rgba(255, 100, 100, .3);
            padding: 14px 17px;

            border-radius: 9px;
            margin-bottom: 18px;

            font-size: 13px;
        }

        /* RESPONSIVE */

        @media(max-width: 850px) {

            .admin-layout {
                grid-template-columns: 1fr;
                width: calc(100% - 30px);
                margin: 15px auto 35px;
            }

        }

        @media(max-width: 550px) {

            .form-grid {
                grid-template-columns: 1fr;
            }

            .form-grid .full {
                grid-column: auto;
            }

            .editor {
                padding: 18px;
            }

            .form-actions {
                align-items: stretch;
                flex-direction: column;
            }

            .form-actions button,
            .form-actions a {
                text-align: center;
            }

        }

    </style>

</head>

<body>

<div class="admin-layout">

    <!-- SHARED SIDEBAR -->
    <?php require __DIR__ . '/../includes/admin_sidebar.php'; ?>

    <!-- MAIN CONTENT -->
    <main class="admin-content">

        <div class="page-heading">

            <div class="eyebrow">SPECIES MANAGEMENT</div>

            <h1>
                <?= $id > 0 ? 'Edit Species' : 'Add a Species' ?>
            </h1>

            <p>
                Enter verified information and provide image and source credits.
            </p>

        </div>

        <?php if ($error): ?>
            <div class="error">
                <?= e($error) ?>
            </div>
        <?php endif; ?>

        <form class="editor" method="POST">

            <input
                type="hidden"
                name="csrf"
                value="<?= e(csrf_token()) ?>"
            >

            <div class="form-grid">

                <!-- COMMON NAME -->
                <div>
                    <label for="common_name">Common Name *</label>

                    <input
                        type="text"
                        id="common_name"
                        name="common_name"
                        required
                        value="<?= e($s['common_name']) ?>"
                        placeholder="Enter common name"
                    >
                </div>

                <!-- SCIENTIFIC NAME -->
                <div>
                    <label for="scientific_name">Scientific Name *</label>

                    <input
                        type="text"
                        id="scientific_name"
                        name="scientific_name"
                        required
                        value="<?= e($s['scientific_name']) ?>"
                        placeholder="Enter scientific name"
                    >
                </div>

                <!-- FAMILY -->
                <div>
                    <label for="family_id">Family *</label>

                    <select name="family_id" id="family_id" required>

                        <option value="">Choose family</option>

                        <?php foreach ($families as $f): ?>
                            <option
                                value="<?= (int)$f['id'] ?>"
                                <?= (string)$s['family_id'] === (string)$f['id'] ? 'selected' : '' ?>
                            >
                                <?= e($f['family_name']) ?>
                            </option>
                        <?php endforeach; ?>

                    </select>
                </div>

                <!-- CONSERVATION STATUS -->
                <div>
                    <label for="status_id">Conservation Status</label>

                    <select name="status_id" id="status_id">

                        <option value="">Not entered</option>

                        <?php foreach ($statuses as $st): ?>
                            <option
                                value="<?= (int)$st['id'] ?>"
                                <?= (string)$s['status_id'] === (string)$st['id'] ? 'selected' : '' ?>
                            >
                                <?= e($st['status_name']) ?>
                                (<?= e($st['status_code']) ?>)
                            </option>
                        <?php endforeach; ?>

                    </select>
                </div>

                <!-- ENDEMICITY -->
                <div>
                    <label for="is_endemic">Endemicity</label>

                    <select name="is_endemic" id="is_endemic">

                        <?php foreach (['Yes', 'No', 'To verify'] as $v): ?>
                            <option
                                value="<?= e($v) ?>"
                                <?= $s['is_endemic'] === $v ? 'selected' : '' ?>
                            >
                                <?= e($v) ?>
                            </option>
                        <?php endforeach; ?>

                    </select>
                </div>

                <!-- DESCRIPTION -->
                <div class="full">
                    <label for="description">Description</label>

                    <textarea
                        name="description"
                        id="description"
                        rows="5"
                        placeholder="Write the species description..."
                    ><?= e($s['description']) ?></textarea>
                </div>

                <!-- LOCAL NAMES -->
                <div class="full">
                    <label for="local_names">Local Names</label>

                    <textarea
                        name="local_names"
                        id="local_names"
                        rows="3"
                        placeholder="Example|Filipino"
                    ><?= e($localText) ?></textarea>

                    <small class="field-help">
                        Enter one name per line using this format:
                        Name|Language
                    </small>
                </div>

                <!-- REGIONS -->
                <div class="full">

                    <label>Geographic Regions</label>

                    <div class="check-grid">

                        <?php foreach ($regions as $r): ?>

                            <label class="check">

                                <input
                                    type="checkbox"
                                    name="regions[]"
                                    value="<?= (int)$r['id'] ?>"
                                    <?= in_array(
                                        (int)$r['id'],
                                        $selectedRegions,
                                        true
                                    ) ? 'checked' : '' ?>
                                >

                                <?= e($r['region_name']) ?>

                            </label>

                        <?php endforeach; ?>

                        <?php if (!$regions): ?>
                            <span class="field-help">
                                No regions available. Add regions first.
                            </span>
                        <?php endif; ?>

                    </div>

                </div>

                <!-- IMAGE URL -->
                <div class="full">
                    <label for="image_url">Image URL</label>

                    <input
                        type="url"
                        name="image_url"
                        id="image_url"
                        value="<?= e($s['image_url']) ?>"
                        placeholder="https://example.com/image.jpg"
                    >
                </div>

                <!-- PHOTOGRAPHER -->
                <div>
                    <label for="image_photographer">Photographer</label>

                    <input
                        type="text"
                        name="image_photographer"
                        id="image_photographer"
                        value="<?= e($s['image_photographer']) ?>"
                        placeholder="Photographer name"
                    >
                </div>

                <!-- IMAGE LICENSE -->
                <div>
                    <label for="image_license">Image License</label>

                    <input
                        type="text"
                        name="image_license"
                        id="image_license"
                        value="<?= e($s['image_license']) ?>"
                        placeholder="CC BY 4.0, CC0, etc."
                    >
                </div>

                <!-- IMAGE SOURCE -->
                <div class="full">
                    <label for="image_source_url">Image Source URL</label>

                    <input
                        type="url"
                        name="image_source_url"
                        id="image_source_url"
                        value="<?= e($s['image_source_url']) ?>"
                        placeholder="https://source-website.com"
                    >
                </div>

                <!-- INFORMATION SOURCE -->
                <div class="full">
                    <label for="source">Species Information Source URL</label>

                    <input
                        type="url"
                        name="source"
                        id="source"
                        value="<?= e($s['source']) ?>"
                        placeholder="https://reference-website.com"
                    >
                </div>

            </div>

            <!-- FORM ACTIONS -->
            <div class="form-actions">

                <button type="submit" class="btn-save">
                    <?= $id > 0 ? 'Update Species' : 'Save Species' ?>
                </button>

                <a href="species.php" class="btn-cancel">
                    Cancel
                </a>

            </div>

        </form>

    </main>

</div>

</body>
</html>
