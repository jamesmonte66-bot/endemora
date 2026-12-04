
<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$page_title = 'Home';
$asset_prefix = '';

// =========================================
// HOMEPAGE STATISTICS
// =========================================

$total = (int) $pdo->query("
    SELECT COUNT(*) FROM species
")->fetchColumn();

$endemic = (int) $pdo->query("
    SELECT COUNT(*) FROM species
    WHERE is_endemic = 'Yes'
")->fetchColumn();

$families = (int) $pdo->query("
    SELECT COUNT(*) FROM family
")->fetchColumn();

// =========================================
// RECENT SPECIES
// =========================================

$recent = $pdo->query("
    SELECT id, common_name, scientific_name, image_url
    FROM species
    ORDER BY common_name ASC
    LIMIT 6
")->fetchAll(PDO::FETCH_ASSOC);

// Include public header ONLY ONCE
require_once __DIR__ . '/includes/header.php';
?>

<style>
/* =========================================
   ENDEMORA HOMEPAGE
========================================= */

.home-page {
    background: #f7f8f4;
    color: #1c3428;
    padding-bottom: 70px;
}

.home-container {
    width: min(1200px, calc(100% - 48px));
    margin: auto;
}

/* =========================================
   HERO SECTION
========================================= */

.home-hero {
    position: relative;
    min-height: 490px;
    margin-bottom: 65px;
    display: flex;
    align-items: center;
    overflow: hidden;
    background:
        linear-gradient(
            90deg,
            rgba(8, 35, 24, .96) 0%,
            rgba(12, 49, 33, .88) 48%,
            rgba(12, 49, 33, .35) 100%
        ),
        url('https://images.unsplash.com/photo-1448375240586-882707db888b?auto=format&fit=crop&w=2000&q=85')
        center 45% / cover no-repeat;
    border-radius: 0 0 22px 22px;
}

.home-hero::before,
.home-hero::after {
    content: "";
    position: absolute;
    border: 1px solid rgba(255,255,255,.15);
    border-radius: 50%;
}

.home-hero::before {
    width: 450px;
    height: 450px;
    right: -100px;
    bottom: -230px;
}

.home-hero::after {
    width: 340px;
    height: 340px;
    right: -45px;
    bottom: -175px;
    border-color: rgba(255,255,255,.12);
}

.hero-content {
    position: relative;
    z-index: 2;
    max-width: 720px;
    padding: 70px 8%;
}

.hero-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    color: #b8d9bd;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 3px;
    text-transform: uppercase;
    margin-bottom: 22px;
}

.hero-eyebrow::before {
    content: "";
    width: 30px;
    height: 2px;
    background: #9ac69e;
}

.hero-content h1 {
    color: #fff;
    font-family: Georgia, serif;
    font-size: clamp(38px, 5vw, 62px);
    font-weight: 500;
    line-height: 1.12;
    letter-spacing: -1.5px;
    margin: 0 0 22px;
}

.hero-content h1 em {
    color: #a9d5ae;
    font-weight: 400;
}

.hero-description {
    max-width: 570px;
    color: #d4e2d7;
    font-size: 15px;
    line-height: 1.9;
    margin-bottom: 30px;
}

.hero-actions {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 15px;
}

.hero-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    padding: 14px 25px;
    background: #76a77d;
    color: #fff;
    border: 1px solid #76a77d;
    border-radius: 7px;
    text-decoration: none;
    font-size: 13px;
    font-weight: 700;
    transition: .3s ease;
}

.hero-button:hover {
    background: #8abb91;
    border-color: #8abb91;
    color: #fff;
    transform: translateY(-3px);
    box-shadow: 0 8px 22px rgba(0,0,0,.2);
}

.hero-secondary {
    color: #fff;
    font-size: 13px;
    font-weight: 600;
    text-decoration: none;
    padding: 12px 5px;
    transition: .3s;
}

.hero-secondary:hover {
    color: #b8d9bd;
}

/* Hero badge */

.hero-badge {
    position: absolute;
    right: 9%;
    top: 50%;
    transform: translateY(-50%);
    width: 170px;
    height: 170px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    border: 1px solid rgba(255,255,255,.45);
    border-radius: 50%;
    background: rgba(255,255,255,.08);
    backdrop-filter: blur(8px);
    color: #fff;
    z-index: 2;
}

.hero-badge strong {
    font-family: Georgia, serif;
    font-size: 60px;
    font-weight: 400;
    line-height: 1;
}

.hero-badge span {
    margin-top: 10px;
    color: #c6dfca;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 2px;
    text-transform: uppercase;
}

/* =========================================
   STATISTICS
========================================= */

.stats-section {
    margin-top: -105px;
    position: relative;
    z-index: 5;
    padding-bottom: 75px;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 18px;
}

.stat-card {
    min-height: 115px;
    display: flex;
    align-items: center;
    gap: 20px;
    padding: 25px;
    background: #fff;
    border: 1px solid #e5ebe4;
    border-radius: 12px;
    box-shadow: 0 8px 28px rgba(25,55,36,.06);
    transition: .3s ease;
}

.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 13px 32px rgba(25,55,36,.11);
}

.stat-icon {
    width: 52px;
    height: 52px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #edf4ed;
    border-radius: 10px;
    color: #34734b;
    font-size: 24px;
}

.stat-information strong {
    display: block;
    color: #214d34;
    font-family: Georgia, serif;
    font-size: 34px;
    font-weight: 600;
    line-height: 1.2;
}

.stat-information span {
    display: block;
    color: #78847b;
    font-size: 12px;
    margin-top: 5px;
}

/* =========================================
   COLLECTION SECTION
========================================= */

.collection-section {
    padding-top: 10px;
}

.section-top {
    display: flex;
    justify-content: space-between;
    align-items: end;
    gap: 20px;
    margin-bottom: 28px;
}

.section-eyebrow {
    color: #588264;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 3px;
    margin-bottom: 10px;
}

.section-top h2 {
    color: #1d3c2b;
    font-family: Georgia, serif;
    font-size: 36px;
    font-weight: 500;
    margin: 0;
}

.section-description {
    color: #7b887e;
    font-size: 13px;
    margin-top: 10px;
    line-height: 1.7;
}

.view-all {
    color: #36734a;
    text-decoration: none;
    font-size: 13px;
    font-weight: 700;
    padding-bottom: 5px;
    white-space: nowrap;
    transition: .3s;
}

.view-all:hover {
    color: #1b422c;
    transform: translateX(4px);
}

/* =========================================
   SPECIES CARDS
========================================= */

.species-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 25px;
}

.species-card {
    display: block;
    overflow: hidden;
    background: #fff;
    border: 1px solid #e5ebe4;
    border-radius: 12px;
    text-decoration: none;
    color: inherit;
    transition: .35s ease;
}

.species-card:hover {
    transform: translateY(-7px);
    border-color: #b8d1bd;
    box-shadow: 0 15px 35px rgba(25,55,36,.11);
}

.species-image {
    position: relative;
    height: 225px;
    overflow: hidden;
    background: #e8eee7;
}

.species-image img {
    display: block;
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform .6s ease;
}

.species-card:hover .species-image img {
    transform: scale(1.07);
}

.species-placeholder {
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg,#e7efe6,#cbdcc9);
    color: #52745a;
    font-family: Georgia,serif;
    font-size: 22px;
    letter-spacing: 4px;
}

.species-card-body {
    padding: 22px;
}

.species-label {
    display: inline-block;
    color: #578364;
    font-size: 9px;
    font-weight: 800;
    letter-spacing: 2px;
    text-transform: uppercase;
    margin-bottom: 10px;
}

.species-card h3 {
    color: #234631;
    font-family: Georgia,serif;
    font-size: 21px;
    font-weight: 600;
    line-height: 1.35;
    margin: 0 0 8px;
}

.species-card i {
    display: block;
    color: #849087;
    font-size: 13px;
    line-height: 1.5;
}

.species-card-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 20px;
    padding-top: 15px;
    border-top: 1px solid #edf0eb;
}

.species-card-footer span {
    color: #829087;
    font-size: 11px;
}

.species-arrow {
    color: #397b4e;
    font-size: 19px;
    transition: .3s;
}

.species-card:hover .species-arrow {
    transform: translateX(5px);
}

/* =========================================
   EMPTY STATE
========================================= */

.empty-species {
    grid-column: 1 / -1;
    padding: 55px 20px;
    text-align: center;
    background: #fff;
    border: 1px dashed #cbd9ca;
    border-radius: 12px;
}

.empty-species h3 {
    color: #234631;
    font-family: Georgia, serif;
    margin: 0 0 10px;
}

.empty-species p {
    color: #7b887e;
    font-size: 13px;
    margin: 0;
}

/* =========================================
   RESEARCH NOTICE
========================================= */

.home-notice {
    display: flex;
    gap: 14px;
    align-items: flex-start;
    margin-top: 40px;
    padding: 20px 23px;
    background: #f0f4ed;
    border: 1px solid #dce8d9;
    border-left: 4px solid #67916b;
    border-radius: 8px;
}

.notice-icon {
    color: #57805d;
    font-size: 20px;
}

.home-notice p {
    color: #6e7c70;
    font-size: 12px;
    line-height: 1.8;
    margin: 0;
}

.home-notice strong {
    color: #365d40;
}

/* =========================================
   RESPONSIVE DESIGN
========================================= */

@media (max-width: 900px) {
    .hero-badge {
        right: 5%;
        width: 125px;
        height: 125px;
    }

    .hero-badge strong {
        font-size: 45px;
    }

    .species-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 650px) {
    .home-container {
        width: min(100% - 30px, 1200px);
    }

    .home-hero {
        min-height: 470px;
        border-radius: 0 0 14px 14px;
    }

    .hero-content {
        padding: 55px 25px;
    }

    .hero-content h1 {
        font-size: 39px;
    }

    .hero-description {
        font-size: 13px;
    }

    .hero-badge {
        display: none;
    }

    .stats-section {
        margin-top: -35px;
        padding-bottom: 55px;
    }

    .stats-grid {
        grid-template-columns: 1fr;
        gap: 12px;
    }

    .stat-card {
        min-height: 85px;
        padding: 17px;
    }

    .stat-information strong {
        font-size: 28px;
    }

    .section-top {
        align-items: flex-start;
        flex-direction: column;
    }

    .section-top h2 {
        font-size: 30px;
    }

    .species-grid {
        grid-template-columns: 1fr;
        gap: 18px;
    }

    .species-image {
        height: 230px;
    }
}
</style>

<div class="home-page">

    <!-- HERO SECTION -->
    <section class="home-hero">

        <div class="hero-content">

            <p class="hero-eyebrow">
                Philippine Biodiversity Database
            </p>

            <h1>
                Discover the mammals
                <br>
                <em>unique to the Philippines.</em>
            </h1>

            <p class="hero-description">
                Explore the remarkable diversity of Philippine endemic
                mammals. Discover their scientific information,
                conservation categories, local names, and geographic
                distributions in one digital database.
            </p>

            <div class="hero-actions">

                <a href="species.php" class="hero-button">
                    Explore Species
                    <span>→</span>
                </a>

                <a href="#collection" class="hero-secondary">
                    Discover the collection ↓
                </a>

            </div>

        </div>

        <!-- DYNAMIC SPECIES COUNT -->
        <div class="hero-badge">
            <strong><?= number_format($total) ?></strong>
            <span>Species Collection</span>
        </div>

    </section>

    <div class="home-container">

        <!-- STATISTICS -->
        <section class="stats-section">

            <div class="stats-grid">

                <div class="stat-card">

                    <div class="stat-icon">◈</div>

                    <div class="stat-information">
                        <strong><?= number_format($total) ?></strong>
                        <span>Total Species Records</span>
                    </div>

                </div>

                <div class="stat-card">

                    <div class="stat-icon">♧</div>

                    <div class="stat-information">
                        <strong><?= number_format($endemic) ?></strong>
                        <span>Marked Endemic Species*</span>
                    </div>

                </div>

                <div class="stat-card">

                    <div class="stat-icon">⌘</div>

                    <div class="stat-information">
                        <strong><?= number_format($families) ?></strong>
                        <span>Recorded Families</span>
                    </div>

                </div>

            </div>

        </section>

        <!-- SPECIES COLLECTION -->
        <section class="collection-section" id="collection">

            <div class="section-top">

                <div>

                    <p class="section-eyebrow">
                        THE COLLECTION
                    </p>

                    <h2>Explore the Species</h2>

                    <p class="section-description">
                        Get to know the mammals that contribute to
                        the Philippines' unique biodiversity.
                    </p>

                </div>

                <a href="species.php" class="view-all">
                    View All Species →
                </a>

            </div>

            <div class="species-grid">

                <?php if (!empty($recent)): ?>

                    <?php foreach ($recent as $s): ?>

                        <a
                            class="species-card"
                            href="species_detail.php?id=<?= (int)$s['id'] ?>"
                        >

                            <div class="species-image">

                                <?php if (!empty($s['image_url'])): ?>

                                    <img
                                        src="<?= e($s['image_url']) ?>"
                                        alt="<?= e($s['common_name']) ?>"
                                        loading="lazy"
                                    >

                                <?php else: ?>

                                    <div class="species-placeholder">
                                        ENDEMORA
                                    </div>

                                <?php endif; ?>

                            </div>

                            <div class="species-card-body">

                                <span class="species-label">
                                    Species Profile
                                </span>

                                <h3>
                                    <?= e($s['common_name']) ?>
                                </h3>

                                <i>
                                    <?= e($s['scientific_name']) ?>
                                </i>

                                <div class="species-card-footer">

                                    <span>
                                        View species information
                                    </span>

                                    <span class="species-arrow">→</span>

                                </div>

                            </div>

                        </a>

                    <?php endforeach; ?>

                <?php else: ?>

                    <div class="empty-species">
                        <h3>No Species Available Yet</h3>
                        <p>
                            Species records will appear here once they
                            have been added to the ENDEMORA database.
                        </p>
                    </div>

                <?php endif; ?>

            </div>

        </section>

        <!-- RESEARCH NOTICE -->
        <div class="home-notice">

            <span class="notice-icon">ⓘ</span>

            <p>
                <strong>Research and data notice:</strong>
                Endemicity and conservation values are transcribed
                from the project's working draft and require source
                verification before final submission.
            </p>

        </div>

    </div>

</div>

<!-- Include public footer ONLY ONCE, at the bottom -->
<?php require_once __DIR__ . '/includes/footer.php'; ?>
