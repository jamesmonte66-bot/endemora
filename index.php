
<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$page_title = 'Home';
$asset_prefix = '';

/*
|--------------------------------------------------------------------------
| HOMEPAGE STATISTICS
|--------------------------------------------------------------------------
*/

$total = (int) $pdo->query("
    SELECT COUNT(*) FROM species
")->fetchColumn();

$endemic = (int) $pdo->query("
    SELECT COUNT(*)
    FROM species
    WHERE is_endemic = 'Yes'
")->fetchColumn();

$families = (int) $pdo->query("
    SELECT COUNT(*) FROM family
")->fetchColumn();

/*
|--------------------------------------------------------------------------
| FEATURED SPECIES
|--------------------------------------------------------------------------
*/

$featured = $pdo->query("
    SELECT
        s.id,
        s.common_name,
        s.scientific_name,
        s.image_url,
        s.is_endemic,
        cs.status_name,
        cs.status_code
    FROM species s
    LEFT JOIN conservation_status cs
        ON cs.id = s.status_id
    ORDER BY s.common_name ASC
    LIMIT 6
")->fetchAll(PDO::FETCH_ASSOC);

/*
|--------------------------------------------------------------------------
| INCLUDE SHARED HEADER
|--------------------------------------------------------------------------
*/

require_once __DIR__ . '/includes/header.php';

?>

<style>

/* ==========================================
   ENDEMORA HOMEPAGE
   PROFESSIONAL WILDLIFE DESIGN
========================================== */

:root {
    --forest: #173d2b;
    --forest-dark: #102d20;
    --forest-light: #28583e;

    --sage: #78977d;
    --sage-light: #edf3ec;

    --gold: #c69b55;

    --cream: #f7f8f4;
    --white: #ffffff;

    --text: #24382b;
    --muted: #78847b;

    --border: #e5ebe4;

    --shadow: 0 10px 35px rgba(25,55,36,.07);
}

.home-page {
    background: var(--cream);
    color: var(--text);
    padding-bottom: 70px;
    overflow: hidden;
}

.home-container {
    width: min(1200px, calc(100% - 48px));
    margin: auto;
}

/* ==========================================
   HERO SECTION
========================================== */

.home-hero {
    position: relative;
    isolation: isolate;

    min-height: 570px;

    display: flex;
    align-items: center;

    overflow: hidden;

    background:
        linear-gradient(
            90deg,
            rgba(8,35,23,.97) 0%,
            rgba(15,53,35,.89) 50%,
            rgba(15,53,35,.30) 100%
        ),
        url('https://images.unsplash.com/photo-1448375240586-882707db888b?auto=format&fit=crop&w=2000&q=85')
        center / cover no-repeat;

    border-radius: 0 0 25px 25px;
}

.home-hero::before {
    content: "";

    position: absolute;
    z-index: -1;

    width: 500px;
    height: 500px;

    right: -150px;
    bottom: -270px;

    border: 1px solid rgba(255,255,255,.15);
    border-radius: 50%;

    box-shadow:
        0 0 0 40px rgba(255,255,255,.035),
        0 0 0 85px rgba(255,255,255,.025);
}

.hero-content {
    position: relative;
    z-index: 2;

    max-width: 780px;

    padding: 85px 8%;
}

.hero-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 12px;

    margin-bottom: 23px;

    color: #b8d9bd;

    font-size: 10px;
    font-weight: 800;

    letter-spacing: 3px;
    text-transform: uppercase;
}

.hero-eyebrow::before {
    content: "";

    width: 32px;
    height: 2px;

    background: var(--gold);
}

.hero-content h1 {
    margin: 0 0 23px;

    color: white;

    font-family: Georgia, serif;

    font-size: clamp(40px,5.5vw,67px);
    font-weight: 500;

    line-height: 1.13;
    letter-spacing: -1.5px;
}

.hero-content h1 em {
    color: #acd3ad;
    font-weight: 400;
}

.hero-description {
    max-width: 580px;

    margin-bottom: 33px;

    color: #d5e2d6;

    font-size: 14px;
    line-height: 1.95;
}

.hero-actions {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 16px;
}

.hero-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 12px;

    padding: 15px 26px;

    color: white;

    background: #729d75;

    border: 1px solid #729d75;
    border-radius: 7px;

    font-size: 12px;
    font-weight: 800;

    transition: .3s ease;
}

.hero-button:hover {
    color: white;

    background: #8ab18b;

    transform: translateY(-3px);

    box-shadow: 0 10px 25px rgba(0,0,0,.2);
}

.hero-secondary {
    padding: 12px 5px;

    color: white;

    font-size: 12px;
    font-weight: 700;

    transition: .3s;
}

.hero-secondary:hover {
    color: #b8d9bd;
}

.hero-badge {
    position: absolute;

    right: 10%;
    top: 50%;

    transform: translateY(-50%);

    width: 180px;
    height: 180px;

    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;

    color: white;

    background: rgba(255,255,255,.09);

    border: 1px solid rgba(255,255,255,.4);
    border-radius: 50%;

    backdrop-filter: blur(10px);
}

.hero-badge strong {
    font-family: Georgia, serif;

    font-size: 62px;
    font-weight: 400;

    line-height: 1;
}

.hero-badge span {
    margin-top: 12px;

    color: #c6dfca;

    font-size: 9px;
    font-weight: 800;

    letter-spacing: 2px;
    text-transform: uppercase;
}

/* ==========================================
   STATISTICS
========================================== */

.stats-section {
    position: relative;
    z-index: 5;

    margin-top: -65px;
    padding-bottom: 85px;
}

.stats-grid {
    display: grid;

    grid-template-columns: repeat(3,1fr);

    gap: 20px;
}

.stat-card {
    display: flex;
    align-items: center;
    gap: 20px;

    min-height: 125px;

    padding: 25px;

    background: white;

    border: 1px solid var(--border);
    border-radius: 14px;

    box-shadow: var(--shadow);

    transition: .3s ease;
}

.stat-card:hover {
    transform: translateY(-5px);

    box-shadow: 0 14px 35px rgba(25,55,36,.12);

    border-color: #c7d8c8;
}

.stat-icon {
    flex-shrink: 0;

    width: 56px;
    height: 56px;

    display: flex;
    align-items: center;
    justify-content: center;

    color: var(--forest-light);

    background: var(--sage-light);

    border-radius: 12px;

    font-size: 23px;
}

.stat-information strong {
    display: block;

    color: var(--forest);

    font-family: Georgia, serif;

    font-size: 36px;
    font-weight: 600;

    line-height: 1.2;
}

.stat-information span {
    display: block;

    margin-top: 6px;

    color: var(--muted);

    font-size: 11px;
    font-weight: 600;
}

/* ==========================================
   SECTION HEADINGS
========================================== */

.section-top {
    display: flex;
    align-items: end;
    justify-content: space-between;

    gap: 20px;

    margin-bottom: 30px;
}

.section-eyebrow {
    margin-bottom: 10px;

    color: #64886b;

    font-size: 10px;
    font-weight: 800;

    letter-spacing: 3px;
}

.section-top h2 {
    margin: 0;

    color: var(--forest);

    font-family: Georgia, serif;

    font-size: clamp(29px,4vw,39px);
    font-weight: 500;
}

.section-description {
    margin-top: 10px;

    color: var(--muted);

    font-size: 12px;
    line-height: 1.8;
}

.view-all {
    display: inline-flex;
    align-items: center;
    gap: 9px;

    padding-bottom: 5px;

    color: #39764c;

    font-size: 12px;
    font-weight: 800;

    white-space: nowrap;

    transition: .3s;
}

.view-all:hover {
    color: var(--forest-dark);
    transform: translateX(4px);
}

/* ==========================================
   SPECIES COLLECTION
========================================== */

.collection-section {
    padding-top: 5px;
}

.species-grid {
    display: grid;

    grid-template-columns: repeat(3,minmax(0,1fr));

    gap: 23px;
}

.species-card {
    display: block;

    overflow: hidden;

    color: inherit;

    background: white;

    border: 1px solid var(--border);
    border-radius: 13px;

    transition: .35s ease;
}

.species-card:hover {
    transform: translateY(-7px);

    border-color: #b8d1bd;

    box-shadow: 0 16px 35px rgba(25,55,36,.12);
}

.species-image {
    position: relative;

    height: 235px;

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
    flex-direction: column;
    align-items: center;
    justify-content: center;

    gap: 12px;

    color: #52745a;

    background: linear-gradient(135deg,#e7efe6,#cbdcc9);

    font-family: Georgia,serif;
    font-size: 17px;

    letter-spacing: 3px;
}

.species-placeholder i {
    font-size: 32px;
}

.species-image-label {
    position: absolute;

    top: 13px;
    left: 13px;

    padding: 7px 11px;

    color: white;

    background: rgba(15,47,30,.86);

    border-radius: 30px;

    font-size: 9px;
    font-weight: 800;

    backdrop-filter: blur(8px);
}

.species-card-body {
    padding: 22px;
}

.species-label {
    display: inline-block;

    margin-bottom: 11px;

    color: #588365;

    font-size: 9px;
    font-weight: 800;

    letter-spacing: 2px;
    text-transform: uppercase;
}

.species-card h3 {
    margin: 0 0 8px;

    color: #234631;

    font-family: Georgia,serif;

    font-size: 20px;
    font-weight: 600;

    line-height: 1.4;
}

.species-card .scientific-name {
    display: block;

    min-height: 20px;

    color: #849087;

    font-size: 12px;
    font-style: italic;
}

.species-card-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;

    margin-top: 18px;
    padding-top: 15px;

    border-top: 1px solid #edf0eb;
}

.species-card-footer span:first-child {
    color: #829087;
    font-size: 10px;
}

.species-arrow {
    color: #397b4e;

    font-size: 20px;

    transition: .3s;
}

.species-card:hover .species-arrow {
    transform: translateX(5px);
}

/* ==========================================
   EMPTY STATE
========================================== */

.empty-species {
    grid-column: 1/-1;

    padding: 55px 20px;

    text-align: center;

    background: white;

    border: 1px dashed #cbd9ca;
    border-radius: 12px;
}

.empty-species h3 {
    margin: 0 0 10px;

    color: var(--forest);

    font-family: Georgia,serif;
}

.empty-species p {
    margin: 0;

    color: var(--muted);

    font-size: 12px;
}

/* ==========================================
   ABOUT ENDEMORA
========================================== */

.about-section {
    display: grid;

    grid-template-columns: 1fr 1fr;

    align-items: center;

    gap: 55px;

    margin-top: 100px;
}

.about-image {
    position: relative;

    min-height: 360px;

    overflow: hidden;

    border-radius: 15px;

    background:
        linear-gradient(rgba(15,45,28,.08),rgba(15,45,28,.15)),
        url('https://images.unsplash.com/photo-1441974231531-c6227db76b6e?auto=format&fit=crop&w=1100&q=85')
        center/cover no-repeat;
}

.about-image::after {
    content: "";

    position: absolute;
    inset: 15px;

    border: 1px solid rgba(255,255,255,.55);

    border-radius: 9px;
}

.about-content .section-eyebrow {
    margin-bottom: 13px;
}

.about-content h2 {
    margin: 0 0 18px;

    color: var(--forest);

    font-family: Georgia,serif;

    font-size: clamp(30px,4vw,40px);
    font-weight: 500;

    line-height: 1.25;
}

.about-content p {
    color: var(--muted);

    font-size: 13px;
    line-height: 1.95;
}

.about-link {
    display: inline-flex;
    align-items: center;
    gap: 10px;

    margin-top: 15px;

    padding: 13px 19px;

    color: white;

    background: var(--forest);

    border-radius: 7px;

    font-size: 11px;
    font-weight: 800;

    transition: .3s;
}

.about-link:hover {
    color: white;
    background: var(--forest-light);
    transform: translateY(-2px);
}

/* ==========================================
   CONSERVATION MESSAGE
========================================== */

.conservation-banner {
    position: relative;

    display: flex;
    align-items: center;
    justify-content: space-between;

    gap: 25px;

    margin-top: 90px;

    padding: 38px 40px;

    overflow: hidden;

    color: white;

    background: var(--forest-dark);

    border-radius: 14px;
}

.conservation-banner::after {
    content: "";

    position: absolute;

    width: 250px;
    height: 250px;

    right: -80px;
    top: -130px;

    border: 1px solid rgba(255,255,255,.14);

    border-radius: 50%;
}

.conservation-content {
    position: relative;
    z-index: 1;

    max-width: 650px;
}

.conservation-content span {
    display: block;

    margin-bottom: 10px;

    color: #b9d2b9;

    font-size: 9px;
    font-weight: 800;

    letter-spacing: 3px;
}

.conservation-content h2 {
    margin: 0 0 10px;

    font-family: Georgia,serif;

    font-size: clamp(25px,3vw,34px);
    font-weight: 500;
}

.conservation-content p {
    margin: 0;

    color: #d1dfd3;

    font-size: 12px;
    line-height: 1.8;
}

.conservation-icon {
    position: relative;
    z-index: 1;

    flex-shrink: 0;

    color: #9bbb9c;

    font-size: 65px;
}

/* ==========================================
   RESPONSIVE DESIGN
========================================== */

@media(max-width:1000px) {

    .hero-badge {
        right: 5%;

        width: 145px;
        height: 145px;
    }

    .hero-badge strong {
        font-size: 48px;
    }

    .species-grid {
        grid-template-columns: repeat(2,minmax(0,1fr));
    }

    .about-section {
        gap: 30px;
    }

}

@media(max-width:750px) {

    .hero-badge {
        display: none;
    }

    .stats-grid {
        gap: 12px;
    }

    .stat-card {
        padding: 18px;
    }

    .stat-information strong {
        font-size: 29px;
    }

    .about-section {
        grid-template-columns: 1fr;
    }

    .about-image {
        min-height: 300px;
    }

}

@media(max-width:650px) {

    .home-container {
        width: calc(100% - 30px);
    }

    .home-hero {
        min-height: 480px;
        border-radius: 0 0 16px 16px;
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

    .stats-section {
        margin-top: -35px;
        padding-bottom: 60px;
    }

    .stats-grid {
        grid-template-columns: 1fr;
    }

    .stat-card {
        min-height: 90px;
        padding: 17px;
    }

    .section-top {
        align-items: flex-start;
        flex-direction: column;
    }

    .species-grid {
        grid-template-columns: 1fr;
        gap: 18px;
    }

    .species-image {
        height: 240px;
    }

    .conservation-banner {
        align-items: flex-start;
        flex-direction: column;

        padding: 28px 24px;
    }

    .conservation-icon {
        font-size: 42px;
    }

}

@media(prefers-reduced-motion:reduce) {

    *,
    *::before,
    *::after {
        transition-duration: .01ms !important;
    }

}

</style>


<!-- ==========================================
     HOMEPAGE CONTENT
========================================== -->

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
                Explore the remarkable diversity of Philippine mammals.
                Discover their scientific information, physical characteristics,
                conservation classifications, local names, and geographic
                distributions in one digital biodiversity database.
            </p>

            <div class="hero-actions">

                <a href="species.php" class="hero-button">

                    Explore Species

                    <i class="fa-solid fa-arrow-right"></i>

                </a>

                <a href="#collection" class="hero-secondary">

                    Discover the collection
                    <i class="fa-solid fa-chevron-down"></i>

                </a>

            </div>

        </div>


        <div class="hero-badge">

            <strong><?= number_format($total) ?></strong>

            <span>Species Records</span>

        </div>

    </section>


    <div class="home-container">


        <!-- STATISTICS -->

        <section class="stats-section">

            <div class="stats-grid">


                <div class="stat-card">

                    <div class="stat-icon">
                        <i class="fa-solid fa-paw"></i>
                    </div>

                    <div class="stat-information">

                        <strong>
                            <?= number_format($total) ?>
                        </strong>

                        <span>Total Species Records</span>

                    </div>

                </div>


                <div class="stat-card">

                    <div class="stat-icon">
                        <i class="fa-solid fa-leaf"></i>
                    </div>

                    <div class="stat-information">

                        <strong>
                            <?= number_format($endemic) ?>
                        </strong>

                        <span>Species Marked Endemic</span>

                    </div>

                </div>


                <div class="stat-card">

                    <div class="stat-icon">
                        <i class="fa-solid fa-dna"></i>
                    </div>

                    <div class="stat-information">

                        <strong>
                            <?= number_format($families) ?>
                        </strong>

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
                        Discover the mammals that contribute to
                        the Philippines' unique biodiversity.
                    </p>

                </div>


                <a href="species.php" class="view-all">

                    View All Species

                    <i class="fa-solid fa-arrow-right"></i>

                </a>

            </div>


            <div class="species-grid">

                <?php if (!empty($featured)): ?>

                    <?php foreach ($featured as $s): ?>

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
                                        onerror="this.style.display='none';this.nextElementSibling.style.display='flex';"
                                    >

                                    <div class="species-placeholder" style="display:none;">

                                        <i class="fa-solid fa-leaf"></i>

                                        ENDEMORA

                                    </div>

                                <?php else: ?>

                                    <div class="species-placeholder">

                                        <i class="fa-solid fa-leaf"></i>

                                        ENDEMORA

                                    </div>

                                <?php endif; ?>


                                <?php if ($s['is_endemic'] === 'Yes'): ?>

                                    <span class="species-image-label">

                                        <i class="fa-solid fa-leaf"></i>

                                        Philippine Endemic

                                    </span>

                                <?php endif; ?>

                            </div>


                            <div class="species-card-body">

                                <span class="species-label">
                                    Species Profile
                                </span>

                                <h3>
                                    <?= e($s['common_name']) ?>
                                </h3>

                                <span class="scientific-name">
                                    <?= e($s['scientific_name']) ?>
                                </span>


                                <div class="species-card-footer">

                                    <span>
                                        View species information
                                    </span>

                                    <span class="species-arrow">

                                        <i class="fa-solid fa-arrow-right"></i>

                                    </span>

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


        <!-- ABOUT ENDEMORA -->

        <section class="about-section">

            <div class="about-image"></div>


            <div class="about-content">

                <p class="section-eyebrow">
                    ABOUT ENDEMORA
                </p>

                <h2>
                    Understanding and protecting Philippine wildlife.
                </h2>

                <p>
                    ENDEMORA is a digital biodiversity information
                    system designed to organize and present information
                    about Philippine mammal species.
                </p>

                <p>
                    Through organized species profiles, scientific
                    classification, conservation information, and
                    geographic distribution records, the platform
                    provides an accessible way to explore Philippine
                    mammal biodiversity.
                </p>

                <a href="about.php" class="about-link">

                    Learn More About Us

                    <i class="fa-solid fa-arrow-right"></i>

                </a>

            </div>

        </section>


        <!-- CONSERVATION BANNER -->

        <section class="conservation-banner">

            <div class="conservation-content">

                <span>
                    PHILIPPINE BIODIVERSITY
                </span>

                <h2>
                    Every species matters.
                </h2>

                <p>
                    Understanding wildlife is an important step
                    toward recognizing the value of biodiversity
                    and supporting conservation awareness.
                </p>

            </div>


            <div class="conservation-icon">

                <i class="fa-solid fa-seedling"></i>

            </div>

        </section>


    </div>

</div>


<!-- SHARED FOOTER -->

<?php require_once __DIR__ . '/includes/footer.php'; ?>
