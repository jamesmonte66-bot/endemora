
<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

admin_only();

/* =========================================
   DASHBOARD STATISTICS
========================================= */

$total = (int)$pdo->query("
    SELECT COUNT(*) FROM species
")->fetchColumn();

$endemic = (int)$pdo->query("
    SELECT COUNT(*)
    FROM species
    WHERE is_endemic = 'Yes'
")->fetchColumn();

$families = (int)$pdo->query("
    SELECT COUNT(DISTINCT family_id)
    FROM species
    WHERE family_id IS NOT NULL
")->fetchColumn();

$regions = (int)$pdo->query("
    SELECT COUNT(*) FROM region
")->fetchColumn();

/* =========================================
   MISSING INFORMATION
========================================= */

$missing = (int)$pdo->query("
    SELECT COUNT(*)
    FROM species
    WHERE description IS NULL OR description = ''
       OR source IS NULL OR source = ''
       OR image_url IS NULL OR image_url = ''
       OR image_photographer IS NULL OR image_photographer = ''
       OR image_license IS NULL OR image_license = ''
       OR image_source_url IS NULL OR image_source_url = ''
")->fetchColumn();

/* =========================================
   CONSERVATION STATUS
========================================= */

$statusRows = $pdo->query("
    SELECT
        cs.status_name,
        cs.status_code,
        COUNT(s.id) AS total
    FROM conservation_status cs
    LEFT JOIN species s ON s.status_id = cs.id
    GROUP BY cs.id, cs.status_name, cs.status_code
    ORDER BY total DESC
")->fetchAll(PDO::FETCH_ASSOC);

/* =========================================
   ENDEMICITY
========================================= */

$endemicRows = $pdo->query("
    SELECT
        COALESCE(NULLIF(is_endemic, ''), 'Not specified') AS category,
        COUNT(*) AS total
    FROM species
    GROUP BY is_endemic
")->fetchAll(PDO::FETCH_ASSOC);

/* =========================================
   REGIONAL DISTRIBUTION
========================================= */

$regionRows = $pdo->query("
    SELECT
        r.region_name,
        COUNT(DISTINCT sr.species_id) AS total
    FROM region r
    LEFT JOIN species_region sr ON sr.region_id = r.id
    GROUP BY r.id, r.region_name
    ORDER BY total DESC, r.region_name ASC
    LIMIT 10
")->fetchAll(PDO::FETCH_ASSOC);

/* =========================================
   PREPARE CHART DATA
========================================= */

$statusLabels = [];
$statusValues = [];

foreach ($statusRows as $row) {
    $statusLabels[] = $row['status_code'] ?: $row['status_name'];
    $statusValues[] = (int)$row['total'];
}

$endemicLabels = [];
$endemicValues = [];

foreach ($endemicRows as $row) {
    $endemicLabels[] = $row['category'];
    $endemicValues[] = (int)$row['total'];
}

$regionLabels = [];
$regionValues = [];

foreach ($regionRows as $row) {
    $regionLabels[] = $row['region_name'];
    $regionValues[] = (int)$row['total'];
}

$page_title = 'Admin Dashboard';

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

        /* =====================================
           ADMIN LAYOUT
        ===================================== */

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

        /* =====================================
           PAGE HEADING
        ===================================== */

        .page-heading {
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

        .page-eyebrow {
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
            color: #c4d6c4;
            margin: 0;
            font-size: 13px;
            line-height: 1.8;
        }

        /* =====================================
           STATISTICS
        ===================================== */

        .admin-stat-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 15px;
            margin-bottom: 24px;
        }

        .admin-stat {
            padding: 22px;
            border-radius: 15px;

            background: rgba(10, 29, 21, .94);
            border: 1px solid rgba(145, 193, 151, .20);

            box-shadow: 0 10px 25px rgba(0,0,0,.2);
            backdrop-filter: blur(12px);

            transition: .25s;
        }

        .admin-stat:hover {
            transform: translateY(-4px);
            border-color: rgba(173, 218, 157, .5);
        }

        .stat-icon {
            font-size: 23px;
            margin-bottom: 13px;
        }

        .admin-stat strong {
            display: block;
            color: #eff7e9;
            font-size: 30px;
            font-weight: 700;
        }

        .admin-stat span {
            display: block;
            color: #a9c0aa;
            font-size: 12px;
            margin-top: 7px;
        }

        /* =====================================
           CHART GRID
        ===================================== */

        .admin-chart-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
            margin-bottom: 22px;
        }

        .admin-panel {
            min-width: 0;
            padding: 25px;
            border-radius: 16px;

            background: rgba(10, 29, 21, .94);
            border: 1px solid rgba(145, 193, 151, .20);

            box-shadow: 0 12px 30px rgba(0,0,0,.23);
            backdrop-filter: blur(12px);
        }

        .admin-panel-heading {
            margin-bottom: 22px;
        }

        .admin-panel-heading h2 {
            font-family: Georgia, serif;
            font-size: 21px;
            color: #edf5e9;
            margin: 0 0 7px;
        }

        .admin-panel-heading p {
            font-size: 12px;
            color: #9db59f;
            margin: 0;
            line-height: 1.6;
        }

        .chart-container {
            height: 290px;
            width: 100%;
            position: relative;
        }

        .region-chart-container {
            height: 350px;
        }

        .admin-full-panel {
            margin-bottom: 22px;
        }

        /* =====================================
           DATA COMPLETENESS NOTICE
        ===================================== */

        .admin-note {
            display: flex;
            align-items: flex-start;
            gap: 13px;

            padding: 18px 20px;

            background: rgba(47, 94, 58, .24);
            border: 1px solid rgba(150, 196, 139, .2);
            border-radius: 12px;

            color: #c6dac5;
            font-size: 13px;
            line-height: 1.7;
        }

        .admin-note strong {
            color: #d9ead7;
        }

        .admin-footer-note {
            text-align: center;
            color: #8da78e;
            font-size: 11px;
            padding: 22px;
        }

        /* =====================================
           RESPONSIVE
        ===================================== */

        @media (max-width: 1100px) {
            .admin-stat-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 850px) {
            .admin-layout {
                grid-template-columns: 1fr;
                width: calc(100% - 30px);
                margin: 15px auto 35px;
            }

            .admin-chart-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 550px) {
            .admin-stat-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 10px;
            }

            .admin-stat {
                padding: 15px;
            }

            .admin-stat strong {
                font-size: 25px;
            }

            .admin-stat span {
                font-size: 11px;
            }

            .page-heading {
                padding: 22px;
            }

            .admin-panel {
                padding: 17px;
            }
        }

    </style>

</head>

<body>

<div class="admin-layout">

    <!-- SHARED SIDEBAR -->
    <?php require __DIR__ . '/../includes/admin_sidebar.php'; ?>

    <!-- MAIN CONTENT -->
    <main class="admin-main">

        <!-- PAGE HEADING -->
        <section class="page-heading">

            <div class="page-eyebrow">
                PHILIPPINE BIODIVERSITY MANAGEMENT
            </div>

            <h1>Wildlife Dashboard</h1>

            <p>
                Monitor Philippine mammal biodiversity, explore conservation
                classifications, and manage important wildlife information
                through ENDEMORA.
            </p>

        </section>

        <!-- STATISTICS -->
        <section class="admin-stat-grid">

            <div class="admin-stat">
                <div class="stat-icon">🐾</div>
                <strong><?= number_format($total) ?></strong>
                <span>Total Mammal Species</span>
            </div>

            <div class="admin-stat">
                <div class="stat-icon">🌿</div>
                <strong><?= number_format($endemic) ?></strong>
                <span>Endemic Species</span>
            </div>

            <div class="admin-stat">
                <div class="stat-icon">🧬</div>
                <strong><?= number_format($families) ?></strong>
                <span>Species Families</span>
            </div>

            <div class="admin-stat">
                <div class="stat-icon">🌏</div>
                <strong><?= number_format($regions) ?></strong>
                <span>Geographic Regions</span>
            </div>

        </section>

        <!-- CONSERVATION AND ENDEMICITY -->
        <div class="admin-chart-grid">

            <section class="admin-panel">

                <div class="admin-panel-heading">
                    <h2>Conservation Status</h2>
                    <p>
                        Species distribution by conservation classification
                    </p>
                </div>

                <div class="chart-container">
                    <canvas id="conservationChart"></canvas>
                </div>

            </section>

            <section class="admin-panel">

                <div class="admin-panel-heading">
                    <h2>Endemicity Distribution</h2>
                    <p>
                        Comparison of endemicity classifications
                    </p>
                </div>

                <div class="chart-container">
                    <canvas id="endemicChart"></canvas>
                </div>

            </section>

        </div>

        <!-- REGIONAL DISTRIBUTION -->
        <section class="admin-panel admin-full-panel">

            <div class="admin-panel-heading">
                <h2>Geographic Distribution</h2>
                <p>
                    Number of recorded mammal species associated with each region
                </p>
            </div>

            <div class="chart-container region-chart-container">
                <canvas id="regionChart"></canvas>
            </div>

        </section>

        <!-- DATA COMPLETENESS -->
        <div class="admin-note">

            <span style="font-size:24px;">📚</span>

            <div>
                <strong>Research Data Completeness</strong><br>

                <?= number_format($missing) ?> species records currently have
                one or more missing descriptions, source details, or image
                attribution fields. Review these records to improve the
                quality of your collection.
            </div>

        </div>

        <div class="admin-footer-note">
            ENDEMORA · Philippine Endemic Mammals · Administration Dashboard
        </div>

    </main>

</div>

<!-- CHART.JS -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
if (typeof Chart !== 'undefined') {

    Chart.defaults.color = '#c7d8c5';
    Chart.defaults.font.family = 'Arial, sans-serif';

    const chartTextColor = '#c7d8c5';
    const chartGridColor = 'rgba(190, 215, 185, 0.10)';

    /* CONSERVATION STATUS */

    new Chart(document.getElementById('conservationChart'), {
        type: 'doughnut',

        data: {
            labels: <?= json_encode($statusLabels, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>,

            datasets: [{
                data: <?= json_encode($statusValues) ?>,

                backgroundColor: [
                    '#7eb56d',
                    '#d5a34d',
                    '#c56c5e',
                    '#7e9fc1',
                    '#9b86b8',
                    '#67aaa0',
                    '#a8b77a',
                    '#bd9271'
                ],

                borderColor: '#0a1d15',
                borderWidth: 4,
                hoverOffset: 12
            }]
        },

        options: {
            responsive: true,
            maintainAspectRatio: false,

            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        color: chartTextColor,
                        padding: 18,
                        usePointStyle: true
                    }
                }
            },

            cutout: '68%'
        }
    });

    /* ENDEMICITY */

    new Chart(document.getElementById('endemicChart'), {
        type: 'bar',

        data: {
            labels: <?= json_encode($endemicLabels, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>,

            datasets: [{
                label: 'Number of species',
                data: <?= json_encode($endemicValues) ?>,

                backgroundColor: [
                    '#7eb56d',
                    '#d5a34d',
                    '#7e9fc1'
                ],

                borderRadius: 8,
                maxBarThickness: 65
            }]
        },

        options: {
            responsive: true,
            maintainAspectRatio: false,

            plugins: {
                legend: {
                    display: false
                }
            },

            scales: {
                x: {
                    ticks: {
                        color: chartTextColor
                    },
                    grid: {
                        display: false
                    }
                },

                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0,
                        color: chartTextColor
                    },
                    grid: {
                        color: chartGridColor
                    }
                }
            }
        }
    });

    /* REGIONAL DISTRIBUTION */

    new Chart(document.getElementById('regionChart'), {
        type: 'bar',

        data: {
            labels: <?= json_encode($regionLabels, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>,

            datasets: [{
                label: 'Species count',
                data: <?= json_encode($regionValues) ?>,

                backgroundColor: 'rgba(126, 181, 109, .78)',
                borderColor: '#9bc78b',
                borderWidth: 1,
                borderRadius: 7,
                maxBarThickness: 45
            }]
        },

        options: {
            indexAxis: 'y',
            responsive: true,
            maintainAspectRatio: false,

            plugins: {
                legend: {
                    display: false
                }
            },

            scales: {
                x: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0,
                        color: chartTextColor
                    },
                    grid: {
                        color: chartGridColor
                    }
                },

                y: {
                    ticks: {
                        color: chartTextColor
                    },
                    grid: {
                        display: false
                    }
                }
            }
        }
    });

} else {
    console.error('Chart.js failed to load.');
}
</script>

</body>
</html>
