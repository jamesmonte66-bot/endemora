<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

/* =========================================
   GET SPECIES ID
========================================= */
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$id = ($id && $id > 0) ? $id : 0;

if ($id === 0) {
    http_response_code(404);
    exit('Species not found.');
}

/* =========================================
   FETCH SPECIES INFORMATION
========================================= */
$stmt = $pdo->prepare("
    SELECT
        s.*,
        f.family_name,
        cs.status_name,
        cs.status_code
    FROM species s
    INNER JOIN family f ON f.id = s.family_id
    LEFT JOIN conservation_status cs ON cs.id = s.status_id
    WHERE s.id = ?
    LIMIT 1
");
$stmt->execute([$id]);
$s = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$s) {
    http_response_code(404);
    exit('Species not found.');
}

/* =========================================
   FETCH LOCAL NAMES
========================================= */
$stmt = $pdo->prepare("
    SELECT name, language
    FROM local_name
    WHERE species_id = ?
    ORDER BY language, name
");
$stmt->execute([$id]);
$names = $stmt->fetchAll(PDO::FETCH_ASSOC);

/* =========================================
   FETCH GEOGRAPHIC DISTRIBUTION
========================================= */
$stmt = $pdo->prepare("
    SELECT r.region_name
    FROM region r
    INNER JOIN species_region sr ON sr.region_id = r.id
    WHERE sr.species_id = ?
    ORDER BY r.region_name
");
$stmt->execute([$id]);
$regions = $stmt->fetchAll(PDO::FETCH_COLUMN);

/* =========================================
   DISPLAY HELPERS
========================================= */
$statusCode = strtoupper(trim((string)($s['status_code'] ?? '')));
$validStatusCodes = ['EX', 'EW', 'CR', 'EN', 'VU', 'NT', 'LC', 'DD', 'NE'];
$statusClass = in_array($statusCode, $validStatusCodes, true)
    ? 'status-' . $statusCode
    : 'status-unknown';

$endemicValue = trim((string)($s['is_endemic'] ?? ''));
$endemicLabel = $endemicValue === 'Yes'
    ? 'Endemic to the Philippines'
    : ($endemicValue === 'No' ? 'Non-endemic' : 'Endemicity to be verified');

$page_title = $s['common_name'];
require __DIR__ . '/includes/header.php';
?>

<style>
/* =========================================
   ENDEMORA SPECIES DETAIL PAGE
========================================= */
:root {
    --sd-forest: #173d2b;
    --sd-forest-dark: #102d20;
    --sd-green: #477451;
    --sd-sage: #edf4ed;
    --sd-cream: #f6f8f4;
    --sd-ink: #26382d;
    --sd-muted: #718076;
    --sd-line: #e3eae2;
    --sd-white: #ffffff;
}

.species-detail-page {
    width: min(1200px, calc(100% - 40px));
    margin: 34px auto 75px;
    color: var(--sd-ink);
}

.sd-back-link {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    margin-bottom: 22px;
    color: var(--sd-green);
    font-size: 12px;
    font-weight: 800;
    text-decoration: none;
    transition: .2s ease;
}

.sd-back-link:hover {
    color: var(--sd-forest-dark);
    transform: translateX(-3px);
}

/* HERO */
.sd-hero {
    display: grid;
    grid-template-columns: minmax(0, 1.05fr) minmax(0, .95fr);
    min-height: 390px;
    overflow: hidden;
    background: var(--sd-white);
    border: 1px solid var(--sd-line);
    border-radius: 17px;
    box-shadow: 0 12px 34px rgba(25, 55, 35, .07);
}

.sd-hero-image {
    position: relative;
    min-height: 390px;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    background: linear-gradient(135deg, #eaf1e9, #dce8dc);
}

.sd-hero-image img {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.sd-image-fallback {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 12px;
    padding: 25px;
    color: #78917d;
    text-align: center;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: .08em;
}

.sd-image-fallback i { font-size: 38px; }

.sd-hero-content {
    display: flex;
    flex-direction: column;
    justify-content: center;
    padding: clamp(25px, 4vw, 45px);
}

.sd-eyebrow {
    margin: 0 0 12px;
    color: #78977d;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: .19em;
    text-transform: uppercase;
}

.sd-hero-content h1 {
    margin: 0 0 9px;
    color: var(--sd-forest);
    font-family: 'Manrope', 'DM Sans', sans-serif;
    font-size: clamp(27px, 4vw, 41px);
    font-weight: 800;
    line-height: 1.2;
    letter-spacing: -.035em;
}

.sd-scientific-name {
    margin: 0 0 23px;
    color: #7b897f;
    font-size: 15px;
    font-style: italic;
}

.sd-badges {
    display: flex;
    flex-wrap: wrap;
    gap: 9px;
    margin-bottom: 20px;
}

.sd-badge {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 8px 12px;
    color: #315a3c;
    background: #edf5ed;
    border: 1px solid #dce9dc;
    border-radius: 30px;
    font-size: 10px;
    font-weight: 800;
}

.sd-badge-endemic {
    color: #89672f;
    background: #fbf5e9;
    border-color: #efe3c9;
}

.sd-hero-note {
    margin: 0;
    color: var(--sd-muted);
    font-size: 12px;
    line-height: 1.85;
}

/* PAGE GRID */
.sd-layout {
    display: grid;
    grid-template-columns: minmax(0, 1fr) 290px;
    align-items: start;
    gap: 23px;
    margin-top: 24px;
}

.sd-main-column,
.sd-sidebar {
    display: grid;
    gap: 17px;
    min-width: 0;
}

.sd-section,
.sd-sidebar-card {
    min-width: 0;
    padding: 24px;
    background: var(--sd-white);
    border: 1px solid var(--sd-line);
    border-radius: 13px;
    box-shadow: 0 5px 18px rgba(25, 55, 35, .035);
}

.sd-section-heading {
    display: flex;
    align-items: center;
    gap: 11px;
    margin-bottom: 16px;
}

.sd-section-icon {
    flex: 0 0 37px;
    width: 37px;
    height: 37px;
    display: grid;
    place-items: center;
    color: var(--sd-green);
    background: var(--sd-sage);
    border-radius: 10px;
    font-size: 14px;
}

.sd-section-heading h2 {
    margin: 0;
    color: #234832;
    font-family: 'Manrope', 'DM Sans', sans-serif;
    font-size: 15px;
    font-weight: 800;
}

.sd-section-text {
    margin: 0;
    color: #617268;
    font-size: 13px;
    line-height: 1.95;
    overflow-wrap: anywhere;
}

.sd-empty {
    color: #98a49b !important;
    font-style: italic;
}

/* PHYSICAL CHARACTERISTICS */
.sd-characteristics {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 13px;
}

.sd-characteristic {
    min-width: 0;
    padding: 17px;
    background: #f6f8f5;
    border: 1px solid #e7eee5;
    border-radius: 10px;
}

.sd-characteristic h3 {
    display: flex;
    align-items: center;
    gap: 8px;
    margin: 0 0 9px;
    color: #365e40;
    font-size: 12px;
    font-weight: 800;
}

.sd-characteristic h3 i { color: #78977d; }

.sd-characteristic p {
    margin: 0;
    color: #66766b;
    font-size: 12px;
    line-height: 1.85;
    overflow-wrap: anywhere;
}

/* LOCAL NAMES */
.sd-local-list {
    display: grid;
    gap: 9px;
}

.sd-local-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
    padding: 12px 14px;
    background: #f7f9f6;
    border: 1px solid #e8eee6;
    border-radius: 9px;
}

.sd-local-item strong {
    color: #31563a;
    font-size: 12px;
}

.sd-local-item span {
    color: #829087;
    font-size: 10px;
    text-align: right;
}

/* GEOGRAPHIC DISTRIBUTION */
.sd-region-list {
    display: flex;
    flex-wrap: wrap;
    gap: 9px;
}

.sd-region-tag {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 9px 12px;
    color: #42664b;
    background: #edf4ed;
    border: 1px solid #dce9dc;
    border-radius: 30px;
    font-size: 10px;
    font-weight: 800;
}

/* SIDEBAR */
.sd-sidebar-card h3 {
    display: flex;
    align-items: center;
    gap: 9px;
    margin: 0 0 14px;
    color: #234832;
    font-family: 'Manrope', 'DM Sans', sans-serif;
    font-size: 13px;
    font-weight: 800;
}

.sd-sidebar-card h3 i { color: #78977d; }

.sd-detail-row {
    padding: 11px 0;
    border-bottom: 1px solid #edf0ec;
}

.sd-detail-row:last-child { border-bottom: 0; padding-bottom: 0; }

.sd-detail-row > span {
    display: block;
    margin-bottom: 5px;
    color: #94a097;
    font-size: 9px;
    font-weight: 800;
    letter-spacing: .06em;
    text-transform: uppercase;
}

.sd-detail-row strong {
    display: block;
    color: #425d49;
    font-size: 11px;
    font-weight: 700;
    line-height: 1.65;
    overflow-wrap: anywhere;
}

.sd-detail-row a {
    color: #477451;
    text-decoration: none;
}

.sd-detail-row a:hover { text-decoration: underline; }

/* IUCN STATUS COLORS */
.sd-iucn {
    display: inline-flex !important;
    width: fit-content;
    padding: 7px 10px;
    border-radius: 7px;
    font-size: 10px !important;
    font-weight: 800 !important;
}

.status-CR { color: #a82e35 !important; background: #fbe8e8; }
.status-EN { color: #b24d26 !important; background: #fff0e6; }
.status-VU { color: #946817 !important; background: #fff5dc; }
.status-NT { color: #537c39 !important; background: #edf5e7; }
.status-LC { color: #34735a !important; background: #e8f4ed; }
.status-DD { color: #626d82 !important; background: #edf0f7; }
.status-NE { color: #69736c !important; background: #eef0ee; }
.status-EX, .status-EW { color: #fff !important; background: #4c3434; }
.status-unknown { color: #68746b !important; background: #eef0ee; }

.sd-source-link {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    color: #477451;
    font-size: 11px;
    font-weight: 800;
    text-decoration: none;
    overflow-wrap: anywhere;
}

.sd-source-link:hover { text-decoration: underline; }

/* RESPONSIVE */
@media (max-width: 900px) {
    .sd-layout { grid-template-columns: 1fr; }
    .sd-sidebar { grid-template-columns: repeat(2, minmax(0, 1fr)); }
}

@media (max-width: 650px) {
    .species-detail-page { width: calc(100% - 28px); margin-top: 24px; }
    .sd-hero { grid-template-columns: 1fr; }
    .sd-hero-image { min-height: 270px; }
    .sd-hero-content { padding: 25px; }
    .sd-sidebar { grid-template-columns: 1fr; }
    .sd-section, .sd-sidebar-card { padding: 19px; }
    .sd-characteristics { grid-template-columns: 1fr; }
    .sd-local-item { align-items: flex-start; flex-direction: column; gap: 5px; }
    .sd-local-item span { text-align: left; }
}
</style>

<main class="species-detail-page">

    <a href="species.php" class="sd-back-link">
        <i class="fa-solid fa-arrow-left"></i>
        Back to Species Collection
    </a>

    <!-- SPECIES HERO -->
    <section class="sd-hero">
        <div class="sd-hero-image">
            <?php if (!empty($s['image_url'])): ?>
                <img
                    src="<?= e($s['image_url']) ?>"
                    alt="<?= e($s['common_name']) ?>"
                    onerror="this.style.display='none'; this.nextElementSibling.hidden=false;"
                >
                <div class="sd-image-fallback" hidden>
                    <i class="fa-regular fa-image"></i>
                    Species photograph unavailable
                </div>
            <?php else: ?>
                <div class="sd-image-fallback">
                    <i class="fa-regular fa-image"></i>
                    Species photograph not yet available
                </div>
            <?php endif; ?>
        </div>

        <div class="sd-hero-content">
            <p class="sd-eyebrow">ENDEMORA / SPECIES PROFILE</p>
            <h1><?= e($s['common_name']) ?></h1>
            <p class="sd-scientific-name"><i><?= e($s['scientific_name']) ?></i></p>

            <div class="sd-badges">
                <span class="sd-badge <?= e($statusClass) ?>">
                    <i class="fa-solid fa-shield-heart"></i>
                    <?= e($s['status_name'] ?? 'Status not entered') ?>
                    <?= $statusCode !== '' ? '(' . e($statusCode) . ')' : '' ?>
                </span>
                <span class="sd-badge sd-badge-endemic">
                    <i class="fa-solid fa-leaf"></i>
                    <?= e($endemicLabel) ?>
                </span>
            </div>

            <p class="sd-hero-note">
                Explore the species' description, physical characteristics,
                local names, geographic distribution, and conservation information.
            </p>
        </div>
    </section>

    <div class="sd-layout">
        <div class="sd-main-column">

            <!-- DESCRIPTION -->
            <section class="sd-section">
                <div class="sd-section-heading">
                    <span class="sd-section-icon"><i class="fa-solid fa-book-open"></i></span>
                    <h2>Species Description</h2>
                </div>
                <?php if (!empty($s['description'])): ?>
                    <p class="sd-section-text"><?= nl2br(e($s['description'])) ?></p>
                <?php else: ?>
                    <p class="sd-section-text sd-empty">Species description has not yet been documented.</p>
                <?php endif; ?>
            </section>

            <!-- PHYSICAL SIZE AND COLORATION -->
            <section class="sd-section">
                <div class="sd-section-heading">
                    <span class="sd-section-icon"><i class="fa-solid fa-dna"></i></span>
                    <h2>Physical Characteristics</h2>
                </div>

                <div class="sd-characteristics">
                    <div class="sd-characteristic">
                        <h3><i class="fa-solid fa-ruler-combined"></i> Physical Size</h3>
                        <?php if (!empty($s['physical_size'])): ?>
                            <p><?= nl2br(e($s['physical_size'])) ?></p>
                        <?php else: ?>
                            <p class="sd-empty">Physical size information is not yet documented.</p>
                        <?php endif; ?>
                    </div>

                    <div class="sd-characteristic">
                        <h3><i class="fa-solid fa-palette"></i> Coloration</h3>
                        <?php if (!empty($s['coloration'])): ?>
                            <p><?= nl2br(e($s['coloration'])) ?></p>
                        <?php else: ?>
                            <p class="sd-empty">Coloration information is not yet documented.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </section>

            <!-- LOCAL NAMES -->
            <section class="sd-section">
                <div class="sd-section-heading">
                    <span class="sd-section-icon"><i class="fa-solid fa-language"></i></span>
                    <h2>Local and Regional Names</h2>
                </div>

                <?php if (!empty($names)): ?>
                    <div class="sd-local-list">
                        <?php foreach ($names as $n): ?>
                            <div class="sd-local-item">
                                <strong><?= e($n['name']) ?></strong>
                                <span><?= e($n['language']) ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p class="sd-section-text sd-empty">Local or regional names have not yet been documented.</p>
                <?php endif; ?>
            </section>

            <!-- GEOGRAPHIC DISTRIBUTION -->
            <section class="sd-section">
                <div class="sd-section-heading">
                    <span class="sd-section-icon"><i class="fa-solid fa-map-location-dot"></i></span>
                    <h2>Geographic Distribution</h2>
                </div>

                <?php if (!empty($regions)): ?>
                    <div class="sd-region-list">
                        <?php foreach ($regions as $regionName): ?>
                            <span class="sd-region-tag">
                                <i class="fa-solid fa-location-dot"></i>
                                <?= e($regionName) ?>
                            </span>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p class="sd-section-text sd-empty">Geographic distribution has not yet been documented.</p>
                <?php endif; ?>
            </section>

        </div>

        <!-- SIDEBAR -->
        <aside class="sd-sidebar">

            <section class="sd-sidebar-card">
                <h3><i class="fa-solid fa-list"></i> Taxonomic Classification</h3>

                <div class="sd-detail-row">
                    <span>Common Name</span>
                    <strong><?= e($s['common_name']) ?></strong>
                </div>
                <div class="sd-detail-row">
                    <span>Scientific Name</span>
                    <strong><i><?= e($s['scientific_name']) ?></i></strong>
                </div>
                <div class="sd-detail-row">
                    <span>Family</span>
                    <strong><?= e($s['family_name']) ?></strong>
                </div>
                <div class="sd-detail-row">
                    <span>Endemicity</span>
                    <strong><?= e($endemicLabel) ?></strong>
                </div>
                <div class="sd-detail-row">
                    <span>IUCN Conservation Status</span>
                    <strong>
                        <span class="sd-iucn <?= e($statusClass) ?>">
                            <?= e($s['status_name'] ?? 'Not entered') ?>
                            <?= $statusCode !== '' ? '(' . e($statusCode) . ')' : '' ?>
                        </span>
                    </strong>
                </div>
            </section>

            <!-- IMAGE CREDITS -->
            <section class="sd-sidebar-card">
                <h3><i class="fa-solid fa-camera"></i> Image Credits</h3>

                <div class="sd-detail-row">
                    <span>Photographer / Creator</span>
                    <strong><?= e($s['image_photographer'] ?: 'Not yet entered') ?></strong>
                </div>
                <div class="sd-detail-row">
                    <span>Image License</span>
                    <strong><?= e($s['image_license'] ?: 'Not yet entered') ?></strong>
                </div>
                <div class="sd-detail-row">
                    <span>Original Image Source</span>
                    <strong>
                        <?php if (!empty($s['image_source_url'])): ?>
                            <a href="<?= e($s['image_source_url']) ?>" target="_blank" rel="noopener noreferrer">
                                View Original Image Source
                                <i class="fa-solid fa-arrow-up-right-from-square"></i>
                            </a>
                        <?php else: ?>
                            Not yet entered
                        <?php endif; ?>
                    </strong>
                </div>
            </section>

            <!-- RESEARCH REFERENCE -->
            <section class="sd-sidebar-card">
                <h3><i class="fa-solid fa-book"></i> Research Reference</h3>
                <?php if (!empty($s['source'])): ?>
                    <a class="sd-source-link" href="<?= e($s['source']) ?>" target="_blank" rel="noopener noreferrer">
                        <i class="fa-solid fa-arrow-up-right-from-square"></i>
                        View Scientific Reference
                    </a>
                <?php else: ?>
                    <p class="sd-section-text sd-empty">Research reference is not yet available.</p>
                <?php endif; ?>
            </section>

        </aside>
    </div>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>
