
<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

/*
|--------------------------------------------------------------------------
| PAGE SETTINGS
|--------------------------------------------------------------------------
*/

$page_title = 'About Us';
$asset_prefix = '';

/*
|--------------------------------------------------------------------------
| HEADER
|--------------------------------------------------------------------------
*/

require_once __DIR__ . '/includes/header.php';
?>

<style>

/* ========================================
   ABOUT HERO
======================================== */

.about-hero {
    min-height: 380px;

    display: flex;
    align-items: center;
    justify-content: center;

    text-align: center;
    padding: 70px 20px;

    color: white;

    background:
        linear-gradient(
            rgba(12, 35, 24, .78),
            rgba(12, 35, 24, .78)
        ),
        url('https://images.unsplash.com/photo-1448375240586-882707db888b?auto=format&fit=crop&w=1800&q=85')
        center/cover no-repeat;
}

.about-hero h1 {
    font-family: Georgia, serif;
    font-size: clamp(38px, 6vw, 60px);
    margin-bottom: 15px;
}

.about-hero p {
    max-width: 700px;
    margin: auto;

    font-size: 17px;
    line-height: 1.8;

    color: #e8f1e9;
}

/* ========================================
   ABOUT CONTAINER
======================================== */

.about-container {
    max-width: 1150px;
    margin: auto;
    padding: 70px 25px;
}

.about-section {
    margin-bottom: 65px;
}

.about-section h2 {
    font-family: Georgia, serif;
    color: #244c36;
    font-size: 32px;
    margin-bottom: 18px;
}

.about-section p {
    color: #5d665f;
    font-size: 16px;
    line-height: 1.9;
}

/* ========================================
   ABOUT CARDS
======================================== */

.about-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
    gap: 22px;
    margin-top: 30px;
}

.about-card {
    background: #ffffff;

    border: 1px solid #e5eae5;
    border-radius: 16px;

    padding: 28px;

    box-shadow: 0 5px 20px rgba(0, 0, 0, .05);

    transition: transform .3s, box-shadow .3s;
}

.about-card:hover {
    transform: translateY(-7px);
    box-shadow: 0 12px 28px rgba(0, 0, 0, .10);
}

.about-card .about-icon {
    font-size: 32px;
    margin-bottom: 15px;
}

.about-card h3 {
    color: #244c36;
    margin-bottom: 12px;
    font-family: Georgia, serif;
}

.about-card p {
    font-size: 14px;
    margin: 0;
}

/* ========================================
   MISSION HIGHLIGHT
======================================== */

.about-highlight {
    background: #f0f5ef;
    border-radius: 18px;
    padding: 35px;
}

/* ========================================
   RESPONSIVE
======================================== */

@media (max-width: 600px) {

    .about-hero {
        min-height: 300px;
        padding: 50px 18px;
    }

    .about-hero p {
        font-size: 15px;
    }

    .about-container {
        padding: 45px 18px;
    }

    .about-section h2 {
        font-size: 27px;
    }

    .about-highlight {
        padding: 25px;
    }

}

</style>

<!-- ========================================
     ABOUT HERO
======================================== -->

<section class="about-hero">

    <div>

        <h1>About ENDEMORA</h1>

        <p>
            Discover, learn, and appreciate the unique mammal species
            found in the Philippines. Explore our country's biodiversity
            and understand the importance of protecting its wildlife.
        </p>

    </div>

</section>

<!-- ========================================
     MAIN CONTENT
======================================== -->

<main class="about-container">

    <!-- WHO WE ARE -->

    <section class="about-section">

        <h2>Who We Are</h2>

        <p>
            ENDEMORA is a Philippine mammal biodiversity information
            platform designed to provide accessible information about
            mammal species found in the Philippines. It presents species
            information, conservation status, distribution, and other
            relevant details to help users explore and understand
            Philippine wildlife.
        </p>

    </section>

    <!-- OUR MISSION -->

    <section class="about-section">

        <h2>Our Mission</h2>

        <div class="about-highlight">

            <p>
                Our mission is to promote awareness and appreciation
                of Philippine mammal biodiversity by providing organized
                and accessible species information. We aim to encourage
                learning and support the importance of wildlife
                conservation.
            </p>

        </div>

    </section>

    <!-- WHAT YOU CAN EXPLORE -->

    <section class="about-section">

        <h2>What You Can Explore</h2>

        <div class="about-grid">

            <div class="about-card">

                <div class="about-icon">🐾</div>

                <h3>Species Information</h3>

                <p>
                    Explore Philippine mammals and learn about their
                    scientific names, common names, descriptions,
                    and characteristics.
                </p>

            </div>

            <div class="about-card">

                <div class="about-icon">🌿</div>

                <h3>Endemic Species</h3>

                <p>
                    Discover mammals that are native to the Philippines
                    and understand their importance to our natural heritage.
                </p>

            </div>

            <div class="about-card">

                <div class="about-icon">🌏</div>

                <h3>Geographic Distribution</h3>

                <p>
                    Learn about the regions and locations where
                    Philippine mammal species can be found.
                </p>

            </div>

            <div class="about-card">

                <div class="about-icon">🛡️</div>

                <h3>Conservation Status</h3>

                <p>
                    Understand the conservation classifications of
                    species and the importance of protecting wildlife.
                </p>

            </div>

        </div>

    </section>

    <!-- WHY MAMMALS MATTER -->

    <section class="about-section">

        <h2>Why Philippine Mammals Matter</h2>

        <p>
            Philippine mammals play important roles in maintaining
            ecological balance. They contribute to seed dispersal,
            forest regeneration, and the stability of natural ecosystems.
            Learning about these animals helps increase awareness of
            biodiversity and the need to conserve their habitats.
        </p>

    </section>

</main>

<!-- ========================================
     FOOTER
======================================== -->

<?php require_once __DIR__ . '/includes/footer.php'; ?>
