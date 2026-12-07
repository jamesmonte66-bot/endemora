
<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

admin_only();

/*
|--------------------------------------------------------------------------
| INITIALIZATION
|--------------------------------------------------------------------------
*/

$id = (int)($_GET['id'] ?? 0);

$s = [
    'common_name' => '',
    'scientific_name' => '',
    'description' => '',
    'physical_size' => '',
    'coloration' => '',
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

/*
|--------------------------------------------------------------------------
| LOAD EXISTING SPECIES
|--------------------------------------------------------------------------
*/

if ($id > 0) {

    $stmt = $pdo->prepare("
        SELECT *
        FROM species
        WHERE id = ?
        LIMIT 1
    ");

    $stmt->execute([$id]);
    $found = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$found) {
        http_response_code(404);
        exit('Species not found.');
    }

    $s = array_merge($s, $found);

    // Load geographic distribution
    $stmt = $pdo->prepare("
        SELECT region_id
        FROM species_region
        WHERE species_id = ?
    ");

    $stmt->execute([$id]);

    $selectedRegions = array_map(
        'intval',
        $stmt->fetchAll(PDO::FETCH_COLUMN)
    );

    // Load local names
    $stmt = $pdo->prepare("
        SELECT name, language
        FROM local_name
        WHERE species_id = ?
        ORDER BY language, name
    ");

    $stmt->execute([$id]);

    $localText = implode("\n", array_map(
        fn($n) => $n['name'] . '|' . $n['language'],
        $stmt->fetchAll(PDO::FETCH_ASSOC)
    ));
}

/*
|--------------------------------------------------------------------------
| LOAD DROPDOWN OPTIONS
|--------------------------------------------------------------------------
*/

$families = $pdo->query("
    SELECT id, family_name
    FROM family
    ORDER BY family_name
")->fetchAll(PDO::FETCH_ASSOC);

$statuses = $pdo->query("
    SELECT id, status_name, status_code
    FROM conservation_status
    ORDER BY status_name
")->fetchAll(PDO::FETCH_ASSOC);

$regions = $pdo->query("
    SELECT id, region_name
    FROM region
    ORDER BY region_name
")->fetchAll(PDO::FETCH_ASSOC);

/*
|--------------------------------------------------------------------------
| SAVE SPECIES
|--------------------------------------------------------------------------
*/

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    verify_csrf();

    $fields = [
        'common_name',
        'scientific_name',
        'description',
        'physical_size',
        'coloration',
        'is_endemic',
        'family_id',
        'status_id',
        'image_url',
        'image_photographer',
        'image_license',
        'image_source_url',
        'source'
    ];

    foreach ($fields as $field) {

        $value = $_POST[$field] ?? '';

        $s[$field] = is_string($value)
            ? trim($value)
            : '';
    }

    $localText = is_string($_POST['local_names'] ?? null)
        ? $_POST['local_names']
        : '';

    $submittedRegions = $_POST['regions'] ?? [];

    if (!is_array($submittedRegions)) {
        $submittedRegions = [];
    }

    $selectedRegions = array_values(array_unique(array_filter(
        array_map('intval', $submittedRegions),
        fn($value) => $value > 0
    )));

    /*
    |--------------------------------------------------------------------------
    | VALIDATION
    |--------------------------------------------------------------------------
    */

    if (
        $s['common_name'] === '' ||
        $s['scientific_name'] === '' ||
        $s['family_id'] === ''
    ) {

        $error = 'Common name, scientific name, and family are required.';

    } elseif (
        !in_array($s['is_endemic'], ['Yes', 'No', 'To verify'], true)
    ) {

        $error = 'Please select a valid endemicity value.';

    } elseif (
        !filter_var($s['family_id'], FILTER_VALIDATE_INT) ||
        (int)$s['family_id'] < 1
    ) {

        $error = 'Please select a valid family.';

    } elseif (
        $s['status_id'] !== '' &&
        (
            !filter_var($s['status_id'], FILTER_VALIDATE_INT) ||
            (int)$s['status_id'] < 1
        )
    ) {

        $error = 'Please select a valid conservation status.';

    } else {

        // Validate family
        $stmt = $pdo->prepare("
            SELECT COUNT(*)
            FROM family
            WHERE id = ?
        ");

        $stmt->execute([(int)$s['family_id']]);

        if (!$stmt->fetchColumn()) {
            $error = 'The selected family does not exist.';
        }

        // Validate conservation status
        if ($error === '' && $s['status_id'] !== '') {

            $stmt = $pdo->prepare("
                SELECT COUNT(*)
                FROM conservation_status
                WHERE id = ?
            ");

            $stmt->execute([(int)$s['status_id']]);

            if (!$stmt->fetchColumn()) {
                $error = 'The selected conservation status does not exist.';
            }
        }

        // Validate URLs
        $urlFields = [
            'image_url' => 'Species image URL',
            'image_source_url' => 'Image source URL',
            'source' => 'Information source URL'
        ];

        foreach ($urlFields as $field => $label) {

            if ($s[$field] !== '') {

                $scheme = strtolower(
                    (string)parse_url($s[$field], PHP_URL_SCHEME)
                );

                if (
                    !filter_var($s[$field], FILTER_VALIDATE_URL) ||
                    !in_array($scheme, ['http', 'https'], true)
                ) {
                    $error = $label . ' must be a valid HTTP or HTTPS URL.';
                    break;
                }
            }
        }

        // Validate geographic regions
        if ($error === '' && !empty($selectedRegions)) {

            $placeholders = implode(
                ',',
                array_fill(0, count($selectedRegions), '?')
            );

            $stmt = $pdo->prepare("
                SELECT COUNT(*)
                FROM region
                WHERE id IN ($placeholders)
            ");

            $stmt->execute($selectedRegions);

            if ((int)$stmt->fetchColumn() !== count($selectedRegions)) {
                $error = 'One or more selected regions are invalid.';
            }
        }
    }

    /*
    |--------------------------------------------------------------------------
    | DATABASE TRANSACTION
    |--------------------------------------------------------------------------
    */

    if ($error === '') {

        try {

            $pdo->beginTransaction();

            $statusId = $s['status_id'] !== ''
                ? (int)$s['status_id']
                : null;

            $data = [
                $s['common_name'],
                $s['scientific_name'],
                $s['description'] ?: null,
                $s['physical_size'] ?: null,
                $s['coloration'] ?: null,
                $s['is_endemic'],
                (int)$s['family_id'],
                $statusId,
                $s['image_url'] ?: null,
                $s['image_photographer'] ?: null,
                $s['image_license'] ?: null,
                $s['image_source_url'] ?: null,
                $s['source'] ?: null
            ];

            /*
            | UPDATE EXISTING SPECIES
            */

            if ($id > 0) {

                $data[] = $id;

                $stmt = $pdo->prepare("
                    UPDATE species SET
                        common_name = ?,
                        scientific_name = ?,
                        description = ?,
                        physical_size = ?,
                        coloration = ?,
                        is_endemic = ?,
                        family_id = ?,
                        status_id = ?,
                        image_url = ?,
                        image_photographer = ?,
                        image_license = ?,
                        image_source_url = ?,
                        source = ?
                    WHERE id = ?
                ");

                $stmt->execute($data);

                $speciesId = $id;

            }

            /*
            | INSERT NEW SPECIES
            */

            else {

                $stmt = $pdo->prepare("
                    INSERT INTO species (
                        common_name,
                        scientific_name,
                        description,
                        physical_size,
                        coloration,
                        is_endemic,
                        family_id,
                        status_id,
                        image_url,
                        image_photographer,
                        image_license,
                        image_source_url,
                        source
                    )
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                ");

                $stmt->execute($data);

                $speciesId = (int)$pdo->lastInsertId();
            }

            /*
            |--------------------------------------------------------------------------
            | SAVE GEOGRAPHIC DISTRIBUTION
            |--------------------------------------------------------------------------
            */

            $stmt = $pdo->prepare("
                DELETE FROM species_region
                WHERE species_id = ?
            ");

            $stmt->execute([$speciesId]);

            $insertRegion = $pdo->prepare("
                INSERT INTO species_region (
                    species_id,
                    region_id
                )
                VALUES (?, ?)
            ");

            foreach ($selectedRegions as $regionId) {

                $insertRegion->execute([
                    $speciesId,
                    $regionId
                ]);
            }

            /*
            |--------------------------------------------------------------------------
            | SAVE LOCAL NAMES
            |--------------------------------------------------------------------------
            */

            $stmt = $pdo->prepare("
                DELETE FROM local_name
                WHERE species_id = ?
            ");

            $stmt->execute([$speciesId]);

            $insertName = $pdo->prepare("
                INSERT INTO local_name (
                    species_id,
                    name,
                    language
                )
                VALUES (?, ?, ?)
            ");

            $lines = preg_split(
                '/\r\n|\r|\n/',
                trim($localText)
            );

            foreach ($lines as $line) {

                if (strpos($line, '|') === false) {
                    continue;
                }

                [$name, $language] = array_map(
                    'trim',
                    explode('|', $line, 2)
                );

                if ($name !== '' && $language !== '') {

                    $insertName->execute([
                        $speciesId,
                        $name,
                        $language
                    ]);
                }
            }

            /*
            |--------------------------------------------------------------------------
            | COMMIT TRANSACTION
            |--------------------------------------------------------------------------
            */

            $pdo->commit();

            header('Location: index.php?saved=1');
            exit;

        } catch (Throwable $e) {

            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            error_log(
                'ENDEMORA species save error: ' . $e->getMessage()
            );

            $error = 'Unable to save species. Please check your database structure and entered information.';
        }
    }
}

$page_title = $id > 0 ? 'Edit Species' : 'Add Species';

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="theme-color" content="#102d20">

<title><?= e($page_title) ?> | ENDEMORA</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>

:root {
    --forest: #173d2b;
    --forest-dark: #102d20;
    --forest-light: #28583e;
    --sage: #78977d;
    --gold: #c69b55;
}

* {
    box-sizing: border-box;
}

body {
    margin: 0;
    min-height: 100vh;
    color: #e8f1e9;
    font-family: 'DM Sans', sans-serif;

    background:
        linear-gradient(
            rgba(5,18,13,.93),
            rgba(5,18,13,.97)
        ),
        url('https://images.unsplash.com/photo-1448375240586-882707db888b?auto=format&fit=crop&w=2000&q=85')
        center / cover fixed;
}

/* ADMIN LAYOUT */

.admin-layout {
    display: grid;
    grid-template-columns: 255px minmax(0,1fr);
    gap: 25px;
    align-items: start;

    width: calc(100% - 50px);
    max-width: 1600px;
    margin: 30px auto 50px;
}

.admin-content {
    min-width: 0;
}

/* PAGE HEADER */

.page-heading {
    margin-bottom: 24px;
}

.eyebrow {
    margin-bottom: 10px;
    color: #91c99c;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 2px;
}

.page-heading h1 {
    margin: 0 0 9px;
    color: #f0f8f0;
    font-family: 'Manrope', sans-serif;
    font-size: clamp(27px,4vw,36px);
    font-weight: 800;
}

.page-heading p {
    margin: 0;
    color: #a9bdb0;
    font-size: 13px;
    line-height: 1.7;
}

/* FORM */

.editor {
    padding: 28px;
    background: rgba(10,29,21,.96);
    border: 1px solid rgba(145,193,151,.20);
    border-radius: 16px;
    box-shadow: 0 15px 45px rgba(0,0,0,.25);
    backdrop-filter: blur(14px);
}

.form-section {
    margin-bottom: 32px;
}

.section-heading {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 20px;
    padding-bottom: 14px;
    border-bottom: 1px solid rgba(255,255,255,.10);
}

.section-icon {
    width: 38px;
    height: 38px;
    display: grid;
    place-items: center;
    color: #b8d8bd;
    background: rgba(104,165,114,.15);
    border: 1px solid rgba(145,193,151,.18);
    border-radius: 10px;
}

.section-heading h2 {
    margin: 0;
    color: #e8f3e9;
    font-family: 'Manrope', sans-serif;
    font-size: 14px;
    font-weight: 800;
}

.section-heading p {
    margin: 3px 0 0;
    color: #91a99a;
    font-size: 10px;
}

.form-grid {
    display: grid;
    grid-template-columns: repeat(2,minmax(0,1fr));
    gap: 20px;
}

.form-grid > div {
    min-width: 0;
}

.full {
    grid-column: 1 / -1;
}

/* INPUTS */

.editor label {
    display: block;
    margin-bottom: 9px;
    color: #c8ddcd;
    font-size: 12px;
    font-weight: 700;
}

.required {
    color: #e9b36e;
}

.editor input:not([type="checkbox"]),
.editor select,
.editor textarea {
    display: block;
    width: 100%;
    padding: 13px;
    color: #edf6ef;
    background: rgba(4,17,12,.85);
    border: 1px solid rgba(142,185,149,.28);
    border-radius: 8px;
    font-family: inherit;
    font-size: 12px;
    outline: none;
    transition: .2s ease;
}

.editor input:focus,
.editor select:focus,
.editor textarea:focus {
    border-color: #79bd88;
    box-shadow: 0 0 0 3px rgba(90,170,105,.13);
}

.editor input::placeholder,
.editor textarea::placeholder {
    color: #718879;
}

.editor select option {
    color: #fff;
    background: #10251a;
}

.editor textarea {
    min-height: 100px;
    resize: vertical;
    line-height: 1.7;
}

.field-help {
    display: block;
    margin-top: 8px;
    color: #91a99a;
    font-size: 10px;
    line-height: 1.7;
}

/* INFORMATION GUIDE */

.format-example {
    margin-top: 10px;
    padding: 13px 15px;
    color: #a9c4ae;
    background: rgba(3,16,11,.65);
    border: 1px solid rgba(142,185,149,.15);
    border-radius: 8px;
    font-size: 10px;
    line-height: 1.9;
}

.format-example code {
    color: #e3c58b;
}

/* =====================================
   GEOGRAPHIC DISTRIBUTION DROPDOWN
===================================== */

.region-dropdown {
    position: relative;
    width: 100%;
}

.region-dropdown-button {
    width: 100%;
    min-height: 48px;
    padding: 13px 16px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    color: #edf6ef;
    background: rgba(4,17,12,.85);
    border: 1px solid rgba(142,185,149,.28);
    border-radius: 8px;
    font-family: inherit;
    font-size: 12px;
    text-align: left;
    cursor: pointer;
    transition: .2s ease;
}

.region-button-label {
    display: flex;
    align-items: center;
    gap: 11px;
    min-width: 0;
}

.region-button-label > i {
    color: #91c99c;
}

.region-dropdown-button:hover,
.region-dropdown.open .region-dropdown-button {
    border-color: #79bd88;
    box-shadow: 0 0 0 3px rgba(90,170,105,.10);
}

.dropdown-arrow {
    flex-shrink: 0;
    color: #91c99c;
    transition: transform .2s ease;
}

.region-dropdown.open .dropdown-arrow {
    transform: rotate(180deg);
}

.region-dropdown-panel {
    position: absolute;
    top: calc(100% + 9px);
    left: 0;
    z-index: 100;
    width: 100%;
    padding: 12px;
    background: #10251a;
    border: 1px solid rgba(145,193,151,.30);
    border-radius: 10px;
    box-shadow: 0 15px 35px rgba(0,0,0,.40);
}

.region-dropdown-panel[hidden] {
    display: none !important;
}

.region-search {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 0 12px;
    margin-bottom: 10px;
    background: rgba(255,255,255,.05);
    border: 1px solid rgba(145,193,151,.20);
    border-radius: 7px;
}

.region-search > i {
    color: #91c99c;
}

.region-search input {
    flex: 1;
    min-width: 0;
    padding: 12px 0 !important;
    color: #fff !important;
    background: transparent !important;
    border: 0 !important;
    outline: none;
}

.region-search input:focus {
    box-shadow: none !important;
}

.region-options {
    max-height: 220px;
    overflow-y: auto;
}

.region-option {
    display: flex !important;
    align-items: center;
    gap: 12px;
    padding: 11px 10px;
    margin: 2px 0;
    color: #dcebe0 !important;
    border-radius: 7px;
    cursor: pointer;
    transition: background .15s ease;
}

.region-option:hover {
    background: rgba(120,180,130,.12);
}

.region-option input {
    position: absolute;
    width: 1px !important;
    height: 1px;
    opacity: 0;
    pointer-events: none;
}

.region-check {
    width: 18px;
    height: 18px;
    flex-shrink: 0;
    display: grid;
    place-items: center;
    color: transparent;
    background: rgba(255,255,255,.04);
    border: 1px solid rgba(160,195,166,.45);
    border-radius: 4px;
    font-size: 10px;
}

.region-option input:checked + .region-check {
    color: #fff;
    background: #347e4d;
    border-color: #65a979;
}

.region-option input:focus-visible + .region-check {
    outline: 2px solid #91c99c;
    outline-offset: 3px;
}

.region-name {
    font-size: 12px;
    font-weight: 500;
}

.region-empty {
    padding: 15px 8px;
    color: #a9bdb0;
    font-size: 11px;
    text-align: center;
}

.region-panel-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    margin-top: 10px;
    padding-top: 11px;
    border-top: 1px solid rgba(255,255,255,.10);
    color: #a9bdb0;
    font-size: 10px;
}

.region-panel-footer button {
    padding: 6px 9px;
    color: #b9d9bf;
    background: transparent;
    border: 1px solid rgba(145,193,151,.25);
    border-radius: 5px;
    font: inherit;
    cursor: pointer;
}

.region-panel-footer button:hover {
    color: #fff;
    background: rgba(120,180,130,.12);
}

.selected-region-tags {
    display: flex;
    flex-wrap: wrap;
    gap: 7px;
    margin-top: 11px;
}

.selected-region-tag {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 6px 9px;
    color: #dcebe0;
    background: rgba(104,165,114,.13);
    border: 1px solid rgba(145,193,151,.24);
    border-radius: 20px;
    font-size: 10px;
}

.selected-region-tag i {
    color: #91c99c;
}

@media(max-width:550px) {
    .region-dropdown-panel {
        max-height: 300px;
    }

    .region-options {
        max-height: 175px;
    }
}

/* LOCAL NAMES */

.local-name-example {
    margin-top: 10px;
    padding: 13px;
    background: rgba(3,16,11,.65);
    border: 1px solid rgba(142,185,149,.15);
    border-radius: 8px;
    color: #a9c4ae;
    font-size: 10px;
    line-height: 1.9;
}

.local-name-example code {
    color: #e3c58b;
}

/* IMAGE PREVIEW */

.image-preview-box {
    display: none;
    margin-top: 14px;
    padding: 12px;
    background: rgba(3,16,11,.55);
    border: 1px solid rgba(142,185,149,.20);
    border-radius: 10px;
}

.image-preview-box.show {
    display: block;
}

.image-preview-box img {
    display: block;
    width: 100%;
    max-height: 270px;
    object-fit: contain;
    background: #e8eee6;
    border-radius: 7px;
}

.preview-caption {
    margin-top: 9px;
    color: #a9c4ae;
    font-size: 10px;
}

/* ERROR MESSAGE */

.error {
    margin-bottom: 18px;
    padding: 14px 17px;
    color: #ffb5b5;
    background: rgba(150,40,40,.18);
    border: 1px solid rgba(255,100,100,.3);
    border-radius: 9px;
    font-size: 12px;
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
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    padding: 13px 24px;
    color: white;
    background: linear-gradient(120deg,#347e4d,#205c38);
    border: 0;
    border-radius: 8px;
    font-size: 12px;
    font-weight: 800;
    cursor: pointer;
    transition: .2s ease;
}

.btn-save:hover {
    background: linear-gradient(120deg,#42945e,#286f43);
    transform: translateY(-2px);
}

.btn-cancel {
    padding: 12px 18px;
    color: #b8cbbd;
    border: 1px solid rgba(255,255,255,.18);
    border-radius: 8px;
    font-size: 12px;
    text-decoration: none;
    transition: .2s;
}

.btn-cancel:hover {
    background: rgba(255,255,255,.08);
    color: white;
}

/* RESPONSIVE */

@media(max-width:850px) {
    .admin-layout {
        grid-template-columns: 1fr;
        width: calc(100% - 30px);
        margin: 15px auto 35px;
    }
}

@media(max-width:550px) {
    .form-grid {
        grid-template-columns: 1fr;
    }

    .full {
        grid-column: auto;
    }

    .editor {
        padding: 18px;
    }

    .form-actions {
        flex-direction: column;
        align-items: stretch;
    }

    .form-actions button,
    .form-actions a {
        width: 100%;
        text-align: center;
    }
}

</style>

</head>

<body>

<div class="admin-layout">

    <?php require __DIR__ . '/../includes/admin_sidebar.php'; ?>

    <main class="admin-content">

        <!-- PAGE HEADER -->

        <header class="page-heading">

            <div class="eyebrow">
                ENDEMORA / SPECIES MANAGEMENT
            </div>

            <h1>
                <?= $id > 0 ? 'Edit Species' : 'Add Species' ?>
            </h1>

            <p>
                Manage species identification, physical characteristics,
                conservation information, geographic distribution,
                and photographic documentation.
            </p>

        </header>


        <?php if ($error): ?>

            <div class="error">
                <i class="fa-solid fa-circle-exclamation"></i>
                <?= e($error) ?>
            </div>

        <?php endif; ?>


        <form class="editor" method="POST">

            <input
                type="hidden"
                name="csrf"
                value="<?= e(csrf_token()) ?>"
            >


            <!-- 1. BASIC INFORMATION -->

            <section class="form-section">

                <div class="section-heading">

                    <div class="section-icon">
                        <i class="fa-solid fa-paw"></i>
                    </div>

                    <div>
                        <h2>Basic Species Information</h2>
                        <p>Scientific identification and classification</p>
                    </div>

                </div>

                <div class="form-grid">

                    <div>
                        <label for="common_name">
                            Common Name <span class="required">*</span>
                        </label>

                        <input
                            type="text"
                            id="common_name"
                            name="common_name"
                            required
                            value="<?= e($s['common_name']) ?>"
                            placeholder="Example: Philippine Tarsier"
                        >
                    </div>

                    <div>
                        <label for="scientific_name">
                            Scientific Name <span class="required">*</span>
                        </label>

                        <input
                            type="text"
                            id="scientific_name"
                            name="scientific_name"
                            required
                            value="<?= e($s['scientific_name']) ?>"
                            placeholder="Example: Carlito syrichta"
                        >

                        <small class="field-help">
                            Enter the accepted scientific name.
                        </small>
                    </div>

                    <div>
                        <label for="family_id">
                            Family <span class="required">*</span>
                        </label>

                        <select name="family_id" id="family_id" required>

                            <option value="">Choose Family</option>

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

                    <div>
                        <label for="is_endemic">
                            Philippine Endemicity
                        </label>

                        <select name="is_endemic" id="is_endemic">

                            <?php foreach (['Yes','No','To verify'] as $v): ?>

                                <option
                                    value="<?= e($v) ?>"
                                    <?= $s['is_endemic'] === $v ? 'selected' : '' ?>
                                >
                                    <?= e($v) ?>
                                </option>

                            <?php endforeach; ?>

                        </select>
                    </div>

                </div>

            </section>


            <!-- 2. GENERAL DESCRIPTION -->

            <section class="form-section">

                <div class="section-heading">

                    <div class="section-icon">
                        <i class="fa-solid fa-book-open"></i>
                    </div>

                    <div>
                        <h2>General Description</h2>
                        <p>General overview and identifying characteristics</p>
                    </div>

                </div>

                <div class="form-grid">

                    <div class="full">

                        <label for="description">
                            Species Description
                        </label>

                        <textarea
                            name="description"
                            id="description"
                            rows="5"
                            placeholder="Write the general description of the species..."
                        ><?= e($s['description']) ?></textarea>

                        <small class="field-help">
                            Include general characteristics, behavior,
                            habitat-related features, and other relevant
                            identifying information.
                        </small>

                    </div>

                </div>

            </section>


            <!-- 3. PHYSICAL SIZE -->

            <section class="form-section">

                <div class="section-heading">

                    <div class="section-icon">
                        <i class="fa-solid fa-ruler-combined"></i>
                    </div>

                    <div>
                        <h2>Physical Size</h2>
                        <p>Measurements and body dimensions</p>
                    </div>

                </div>

                <div class="form-grid">

                    <div class="full">

                        <label for="physical_size">
                            Size and Measurements
                        </label>

                        <textarea
                            name="physical_size"
                            id="physical_size"
                            rows="3"
                            placeholder="Example: Body length, tail length, height, and weight..."
                        ><?= e($s['physical_size'] ?? '') ?></textarea>

                        <div class="format-example">
                            <strong>Include when available:</strong><br>
                            • Body length<br>
                            • Tail length<br>
                            • Height<br>
                            • Weight<br><br>

                            Use standard units such as centimeters (cm),
                            meters (m), and kilograms (kg).
                        </div>

                    </div>

                </div>

            </section>


            <!-- 4. COLORATION -->

            <section class="form-section">

                <div class="section-heading">

                    <div class="section-icon">
                        <i class="fa-solid fa-palette"></i>
                    </div>

                    <div>
                        <h2>Coloration</h2>
                        <p>Body color, fur, markings, and patterns</p>
                    </div>

                </div>

                <div class="form-grid">

                    <div class="full">

                        <label for="coloration">
                            Physical Color Description
                        </label>

                        <textarea
                            name="coloration"
                            id="coloration"
                            rows="3"
                            placeholder="Describe the animal's body color, fur, skin, markings, and patterns..."
                        ><?= e($s['coloration'] ?? '') ?></textarea>

                        <small class="field-help">
                            Describe the dominant body color, underside,
                            fur or skin coloration, distinctive markings,
                            and other visible patterns.
                        </small>

                    </div>

                </div>

            </section>


            <!-- 5. CONSERVATION STATUS -->

            <section class="form-section">

                <div class="section-heading">

                    <div class="section-icon">
                        <i class="fa-solid fa-shield-heart"></i>
                    </div>

                    <div>
                        <h2>IUCN Conservation Status</h2>
                        <p>Documented conservation classification</p>
                    </div>

                </div>

                <div class="form-grid">

                    <div class="full">

                        <label for="status_id">
                            IUCN Red List Category
                        </label>

                        <select name="status_id" id="status_id">

                            <option value="">
                                Select Conservation Status
                            </option>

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

                        <small class="field-help">
                            Use the official global IUCN assessment.
                            Do not confuse it with the Philippine national
                            threatened-species classification.
                        </small>

                    </div>

                </div>

            </section>


            <!-- 6. LOCAL NAMES -->

            <section class="form-section">

                <div class="section-heading">

                    <div class="section-icon">
                        <i class="fa-solid fa-language"></i>
                    </div>

                    <div>
                        <h2>Local and Regional Names</h2>
                        <p>Document local names and corresponding languages</p>
                    </div>

                </div>

                <div class="form-grid">

                    <div class="full">

                        <label for="local_names">
                            Local Names and Languages
                        </label>

                        <textarea
                            name="local_names"
                            id="local_names"
                            rows="5"
                            placeholder="Pilandok|Filipino&#10;Example Name|Cebuano"
                        ><?= e($localText) ?></textarea>

                        <div class="local-name-example">
                            <strong>Required format:</strong><br>
                            <code>Local Name|Language</code><br>
                            <code>Pilandok|Filipino</code><br>
                            <code>Example Name|Cebuano</code><br><br>
                            Enter one name per line. Use verified local names
                            and their correct languages.
                        </div>

                    </div>

                </div>

            </section>


            <!-- 7. GEOGRAPHIC DISTRIBUTION -->

<section class="form-section">

    <div class="section-heading">
        <div class="section-icon">
            <i class="fa-solid fa-map-location-dot"></i>
        </div>

        <div>
            <h2>Geographic Distribution</h2>
            <p>Select all documented regions where the species occurs</p>
        </div>
    </div>

    <div class="form-grid">
        <div class="full">

            <label for="regionDropdownButton">Geographic Regions</label>

            <div class="region-dropdown" id="regionDropdown">

                <button
                    type="button"
                    class="region-dropdown-button"
                    id="regionDropdownButton"
                    aria-expanded="false"
                    aria-controls="regionDropdownPanel"
                >
                    <span class="region-button-label">
                        <i class="fa-solid fa-location-dot"></i>
                        <span id="regionDropdownLabel">Select geographic regions</span>
                    </span>

                    <i class="fa-solid fa-chevron-down dropdown-arrow"></i>
                </button>

                <div
                    class="region-dropdown-panel"
                    id="regionDropdownPanel"
                    hidden
                >

                    <div class="region-search">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <input
                            type="search"
                            id="regionSearch"
                            placeholder="Search regions..."
                            autocomplete="off"
                        >
                    </div>

                    <div class="region-options" id="regionOptions">

                        <?php foreach ($regions as $r): ?>
                            <label
                                class="region-option"
                                data-region="<?= e(strtolower($r['region_name'])) ?>"
                            >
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

                                <span class="region-check">
                                    <i class="fa-solid fa-check"></i>
                                </span>

                                <span class="region-name">
                                    <?= e($r['region_name']) ?>
                                </span>
                            </label>
                        <?php endforeach; ?>

                        <?php if (!$regions): ?>
                            <p class="region-empty">
                                No geographic regions have been added to the database.
                            </p>
                        <?php endif; ?>

                    </div>

                    <div class="region-panel-footer">
                        <span id="regionSelectionCount">0 regions selected</span>

                        <button type="button" id="clearRegions">
                            Clear selection
                        </button>
                    </div>

                </div>
            </div>

            <small class="field-help">
                Click the dropdown button to open the region list. You can select multiple regions.
            </small>

            <div
                class="selected-region-tags"
                id="selectedRegionTags"
                aria-live="polite"
            ></div>

        </div>
    </div>

</section>


<!-- 8. SPECIES PHOTOGRAPH -->

            <section class="form-section">

                <div class="section-heading">

                    <div class="section-icon">
                        <i class="fa-solid fa-camera"></i>
                    </div>

                    <div>
                        <h2>Species Photograph</h2>
                        <p>Image source, photographer, and license information</p>
                    </div>

                </div>

                <div class="form-grid">

                    <div class="full">

                        <label for="image_url">
                            Species Image URL
                        </label>

                        <input
                            type="url"
                            name="image_url"
                            id="image_url"
                            value="<?= e($s['image_url']) ?>"
                            placeholder="https://example.com/species-image.jpg"
                        >

                        <small class="field-help">
                            Enter a direct image URL. Verify that the
                            photograph represents the correct species.
                        </small>

                        <div
                            class="image-preview-box"
                            id="imagePreviewBox"
                        >

                            <img
                                id="imagePreview"
                                src=""
                                alt="Species image preview"
                            >

                            <div class="preview-caption">
                                <i class="fa-solid fa-eye"></i>
                                Live species image preview
                            </div>

                        </div>

                    </div>


                    <div>

                        <label for="image_photographer">
                            Photographer / Creator
                        </label>

                        <input
                            type="text"
                            name="image_photographer"
                            id="image_photographer"
                            value="<?= e($s['image_photographer']) ?>"
                            placeholder="Photographer name"
                        >

                    </div>


                    <div>

                        <label for="image_license">
                            Image License
                        </label>

                        <input
                            type="text"
                            name="image_license"
                            id="image_license"
                            value="<?= e($s['image_license']) ?>"
                            placeholder="Example: CC BY 4.0"
                        >

                    </div>


                    <div class="full">

                        <label for="image_source_url">
                            Original Image Source URL
                        </label>

                        <input
                            type="url"
                            name="image_source_url"
                            id="image_source_url"
                            value="<?= e($s['image_source_url']) ?>"
                            placeholder="https://commons.wikimedia.org/..."
                        >

                    </div>

                </div>

            </section>


            <!-- 9. RESEARCH REFERENCES -->

            <section class="form-section">

                <div class="section-heading">

                    <div class="section-icon">
                        <i class="fa-solid fa-book-open"></i>
                    </div>

                    <div>
                        <h2>Research References</h2>
                        <p>Scientific and conservation information sources</p>
                    </div>

                </div>

                <div class="form-grid">

                    <div class="full">

                        <label for="source">
                            Species Information Source URL
                        </label>

                        <input
                            type="url"
                            name="source"
                            id="source"
                            value="<?= e($s['source']) ?>"
                            placeholder="https://www.iucnredlist.org/..."
                        >

                        <small class="field-help">
                            Enter a reliable reference supporting the
                            species description, measurements, coloration,
                            or conservation classification.
                        </small>

                    </div>

                </div>

            </section>


            <!-- FORM ACTIONS -->

            <div class="form-actions">

                <button type="submit" class="btn-save">

                    <i class="fa-solid fa-floppy-disk"></i>

                    <?= $id > 0 ? 'Update Species' : 'Save Species' ?>

                </button>

                <a href="index.php" class="btn-cancel">

                    <i class="fa-solid fa-arrow-left"></i>

                    Cancel

                </a>

            </div>

        </form>

    </main>

</div>


<!-- IMAGE PREVIEW SCRIPT -->

<script>

document.addEventListener('DOMContentLoaded', function () {

    const imageInput = document.getElementById('image_url');
    const previewBox = document.getElementById('imagePreviewBox');
    const previewImage = document.getElementById('imagePreview');

    function updateImagePreview() {

        const url = imageInput.value.trim();

        if (!url) {

            previewBox.classList.remove('show');
            previewImage.removeAttribute('src');

            return;
        }

        try {

            const parsedUrl = new URL(url);

            if (!['http:', 'https:'].includes(parsedUrl.protocol)) {
                throw new Error('Invalid image URL');
            }

            previewImage.src = parsedUrl.href;

        } catch (error) {

            previewBox.classList.remove('show');

        }
    }

    previewImage.addEventListener('load', function () {
        previewBox.classList.add('show');
    });

    previewImage.addEventListener('error', function () {
        previewBox.classList.remove('show');
    });

    imageInput.addEventListener('input', updateImagePreview);

    updateImagePreview();

});

</script>


<!-- GEOGRAPHIC DISTRIBUTION DROPDOWN SCRIPT -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    const dropdown = document.getElementById('regionDropdown');
    const toggle = document.getElementById('regionDropdownButton');
    const panel = document.getElementById('regionDropdownPanel');
    const search = document.getElementById('regionSearch');
    const options = document.querySelectorAll('.region-option');
    const label = document.getElementById('regionDropdownLabel');
    const count = document.getElementById('regionSelectionCount');
    const tags = document.getElementById('selectedRegionTags');
    const clearButton = document.getElementById('clearRegions');

    if (!dropdown || !toggle || !panel) return;

    function openDropdown() {
        panel.hidden = false;
        dropdown.classList.add('open');
        toggle.setAttribute('aria-expanded', 'true');
        if (search) search.focus();
    }

    function closeDropdown() {
        panel.hidden = true;
        dropdown.classList.remove('open');
        toggle.setAttribute('aria-expanded', 'false');
    }

    function updateSelection() {
        const selected = Array.from(
            dropdown.querySelectorAll('input[name="regions[]"]:checked')
        );

        const total = selected.length;

        label.textContent = total
            ? total + (total === 1 ? ' region selected' : ' regions selected')
            : 'Select geographic regions';

        count.textContent = total +
            (total === 1 ? ' region selected' : ' regions selected');

        tags.innerHTML = '';

        selected.forEach(function (checkbox) {
            const option = checkbox.closest('.region-option');
            const regionName = option.querySelector('.region-name').textContent.trim();

            const tag = document.createElement('span');
            tag.className = 'selected-region-tag';

            const icon = document.createElement('i');
            icon.className = 'fa-solid fa-location-dot';

            const text = document.createElement('span');
            text.textContent = regionName;

            tag.appendChild(icon);
            tag.appendChild(text);
            tags.appendChild(tag);
        });
    }

    toggle.addEventListener('click', function () {
        if (panel.hidden) {
            openDropdown();
        } else {
            closeDropdown();
        }
    });

    options.forEach(function (option) {
        const checkbox = option.querySelector('input[type="checkbox"]');

        checkbox.addEventListener('change', updateSelection);
    });

    if (search) {
        search.addEventListener('input', function () {
            const query = search.value.trim().toLowerCase();

            options.forEach(function (option) {
                const region = option.dataset.region || '';
                option.style.display = region.includes(query) ? 'flex' : 'none';
            });
        });
    }

    if (clearButton) {
        clearButton.addEventListener('click', function () {
            dropdown.querySelectorAll('input[name="regions[]"]').forEach(function (checkbox) {
                checkbox.checked = false;
            });

            updateSelection();
        });
    }

    document.addEventListener('click', function (event) {
        if (!dropdown.contains(event.target)) {
            closeDropdown();
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && !panel.hidden) {
            closeDropdown();
            toggle.focus();
        }
    });

    updateSelection();
});
</script>


</body>
</html>
