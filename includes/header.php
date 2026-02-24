<?php
// ============================================================
// RAPIDO - En-tête commun (navbar Bootstrap)
// ============================================================
// Paramètre $page_title attendu avant l'include
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? htmlspecialchars($page_title) . ' | ' . APP_NAME : APP_NAME; ?></title>

    <!-- Bootstrap 5 CSS (local) -->
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <style>
        /* ---- Variables couleur RAPIDO ---- */
        :root {
            --rapido-primary:   #f59e0b;
            --rapido-dark:      #1e293b;
            --rapido-secondary: #64748b;
        }

        body {
            background-color: #f8fafc;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        /* ---- Navbar ---- */
        .navbar-rapido {
            background: linear-gradient(135deg, var(--rapido-dark) 0%, #0f172a 100%);
            box-shadow: 0 2px 10px rgba(0,0,0,0.3);
        }
        .navbar-brand-rapido {
            font-size: 1.6rem;
            font-weight: 800;
            color: var(--rapido-primary) !important;
            letter-spacing: 2px;
        }
        .navbar-rapido .nav-link {
            color: #cbd5e1 !important;
            font-weight: 500;
            padding: 0.5rem 1rem;
            border-radius: 6px;
            transition: all 0.2s;
        }
        .navbar-rapido .nav-link:hover,
        .navbar-rapido .nav-link.active {
            background-color: var(--rapido-primary);
            color: var(--rapido-dark) !important;
        }
        .navbar-rapido .nav-link i { margin-right: 5px; }

        /* ---- Page title ---- */
        .page-header {
            background: linear-gradient(135deg, var(--rapido-dark), #334155);
            color: white;
            padding: 1.5rem 0;
            margin-bottom: 2rem;
        }
        .page-header h1 { font-weight: 700; font-size: 1.6rem; }

        /* ---- Cards ---- */
        .card { border: none; box-shadow: 0 2px 12px rgba(0,0,0,0.08); border-radius: 12px; }
        .card-header { border-radius: 12px 12px 0 0 !important; font-weight: 600; }

        /* ---- Table ---- */
        .table-hover tbody tr:hover { background-color: #fef3c7; }
        .table th { font-weight: 600; color: var(--rapido-secondary); font-size: 0.85rem; text-transform: uppercase; }

        /* ---- Boutons ---- */
        .btn-rapido {
            background-color: var(--rapido-primary);
            color: var(--rapido-dark);
            font-weight: 600;
            border: none;
        }
        .btn-rapido:hover { background-color: #d97706; color: #fff; }

        /* ---- Stats cards ---- */
        .stat-card { border-left: 4px solid; }
        .stat-card.attente { border-color: #f59e0b; }
        .stat-card.en-cours { border-color: #10b981; }
        .stat-card.terminee { border-color: #6b7280; }

        /* ---- Footer ---- */
        footer { color: var(--rapido-secondary); font-size: 0.85rem; }
    </style>
</head>
<body>

<!-- ========== NAVBAR ========== -->
<nav class="navbar navbar-expand-lg navbar-rapido">
    <div class="container">
        <a class="navbar-brand navbar-brand-rapido" href="index.php">
            <?php echo icon("taxi-front"); ?>RAPIDO
        </a>
        <button class="navbar-toggler border-warning" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMain">
            <ul class="navbar-nav ms-auto gap-1">
                <li class="nav-item">
                    <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) === 'index.php') ? 'active' : ''; ?>"
                       href="index.php">
                        <?php echo icon("list-ul"); ?>Tableau de bord
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) === 'ajouter.php') ? 'active' : ''; ?>"
                       href="ajouter.php">
                        <?php echo icon("plus-circle"); ?>Nouvelle course
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) === 'affecter.php') ? 'active' : ''; ?>"
                       href="affecter.php">
                        <?php echo icon("person-check"); ?>Affecter chauffeur
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) === 'terminer.php') ? 'active' : ''; ?>"
                       href="terminer.php">
                        <?php echo icon("flag-fill"); ?>Terminer course
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) === 'chauffeurs.php') ? 'active' : ''; ?>"
                       href="chauffeurs.php">
                        <?php echo icon("people"); ?>Chauffeurs
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>
