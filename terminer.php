<?php
// ============================================================
// RAPIDO - Terminer une course en cours
// ============================================================
require_once 'config.php';

$page_title = 'Terminer une course';
$erreurs    = [];

// ------ Traitement du formulaire ------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $course_id = intval($_POST['course_id'] ?? 0);

    if ($course_id <= 0) {
        $erreurs[] = 'Veuillez sélectionner une course valide.';
    } else {
        // Vérifier que la course est bien "en cours"
        $check = mysqli_query($conn, "SELECT id FROM courses WHERE id = {$course_id} AND statut = 'en cours'");

        if (mysqli_num_rows($check) === 0) {
            $erreurs[] = 'Cette course n\'est pas en cours ou n\'existe pas.';
        } else {
            $sql = "UPDATE courses SET statut = 'terminée' WHERE id = {$course_id} AND statut = 'en cours'";

            if (mysqli_query($conn, $sql) && mysqli_affected_rows($conn) > 0) {
                mysqli_close($conn);
                header("Location: index.php?msg=Course+%23{$course_id}+terminée+avec+succès+!&type=success");
                exit;
            } else {
                $erreurs[] = 'Erreur lors de la mise à jour. Veuillez réessayer.';
            }
        }
    }
}

// ------ Courses en cours (avec chauffeur) ------
$sql_courses = "SELECT c.id, c.depart, c.arrivee, c.date_heure,
                       ch.nom, ch.prenom, ch.vehicule
                FROM courses c
                LEFT JOIN chauffeurs ch ON c.chauffeur_id = ch.id
                WHERE c.statut = 'en cours'
                ORDER BY c.date_heure ASC";
$res_courses = mysqli_query($conn, $sql_courses);

// Pré-sélection depuis tableau de bord
$preselect = intval($_GET['preselect'] ?? 0);

include 'includes/header.php';
?>

<!-- ========== PAGE HEADER ========== -->
<div class="page-header">
    <div class="container">
        <h1><?php echo icon("flag-fill"); ?>Terminer une course</h1>
        <p class="mb-0 opacity-75">Marquer une course en cours comme terminée</p>
    </div>
</div>

<div class="container pb-5">

    <!-- Fil d'Ariane -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php">Tableau de bord</a></li>
            <li class="breadcrumb-item active">Terminer une course</li>
        </ol>
    </nav>

    <?php afficher_message(); ?>

    <!-- Erreurs -->
    <?php if (!empty($erreurs)): ?>
        <div class="alert alert-danger">
            <?php echo icon("exclamation-triangle"); ?><strong>Erreur :</strong>
            <ul class="mb-0 mt-2">
                <?php foreach ($erreurs as $err): ?>
                    <li><?php echo htmlspecialchars($err); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <?php if (mysqli_num_rows($res_courses) === 0): ?>
        <div class="alert alert-info text-center py-4">
            <?php echo icon("car-front"); ?>
            <strong>Aucune course en cours</strong><br>
            <small>Il n'y a pas de course active en ce moment.</small>
        </div>
    <?php else: ?>

        <!-- Tableau des courses en cours -->
        <div class="card mb-4">
            <div class="card-header bg-success text-white">
                <?php echo icon("car-front"); ?>
                <strong>Courses actuellement en cours</strong>
                <span class="badge bg-light text-dark ms-2"><?php echo mysqli_num_rows($res_courses); ?></span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>#ID</th>
                                <th>Départ → Arrivée</th>
                                <th>Date / Heure</th>
                                <th>Chauffeur</th>
                                <th class="text-center">Action rapide</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            // On va aussi peupler la liste déroulante
                            $courses_liste = [];
                            mysqli_data_seek($res_courses, 0);
                            while ($c = mysqli_fetch_assoc($res_courses)):
                                $courses_liste[] = $c;
                            ?>
                                <tr class="<?php echo ($preselect === (int)$c['id']) ? 'table-success' : ''; ?>">
                                    <td><span class="badge bg-light text-dark border">#<?php echo (int)$c['id']; ?></span></td>
                                    <td>
                                        <strong><?php echo htmlspecialchars($c['depart']); ?></strong>
                                        <?php echo icon("arrow-right"); ?>
                                        <?php echo htmlspecialchars($c['arrivee']); ?>
                                    </td>
                                    <td><small class="text-muted"><?php echo date('d/m/Y à H:i', strtotime($c['date_heure'])); ?></small></td>
                                    <td>
                                        <?php if ($c['nom']): ?>
                                            <?php echo icon("person-fill"); ?>
                                            <?php echo htmlspecialchars($c['prenom'] . ' ' . $c['nom']); ?>
                                        <?php else: ?>
                                            <span class="text-muted">—</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <!-- Bouton de terminaison rapide via formulaire POST -->
                                        <form method="POST" action="terminer.php" class="d-inline"
                                              onsubmit="return confirm('Confirmer la fin de la course #<?php echo (int)$c['id']; ?> ?')">
                                            <input type="hidden" name="course_id" value="<?php echo (int)$c['id']; ?>">
                                            <button type="submit" class="btn btn-secondary btn-sm">
                                                <?php echo icon("flag-fill"); ?>Terminer
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Formulaire de terminaison par liste déroulante -->
        <div class="row justify-content-center">
            <div class="col-md-7">
                <div class="card">
                    <div class="card-header bg-secondary text-white">
                        <?php echo icon("ui-checks"); ?><strong>Sélection via liste déroulante</strong>
                    </div>
                    <div class="card-body p-4">
                        <form method="POST" action="terminer.php"
                              onsubmit="return confirm('Confirmer la terminaison de cette course ?')">

                            <div class="mb-4">
                                <label for="course_id" class="form-label fw-semibold">
                                    <?php echo icon("car-front"); ?>
                                    Course en cours <span class="text-danger">*</span>
                                </label>
                                <select class="form-select" id="course_id" name="course_id" required>
                                    <option value="">-- Sélectionner une course --</option>
                                    <?php foreach ($courses_liste as $c):
                                        $sel = ($preselect === (int)$c['id'] || (isset($_POST['course_id']) && (int)$_POST['course_id'] === (int)$c['id'])) ? 'selected' : '';
                                    ?>
                                        <option value="<?php echo (int)$c['id']; ?>" <?php echo $sel; ?>>
                                            #<?php echo (int)$c['id']; ?> —
                                            <?php echo htmlspecialchars($c['depart']); ?> →
                                            <?php echo htmlspecialchars($c['arrivee']); ?>
                                            <?php if ($c['nom']): ?>
                                                (<?php echo htmlspecialchars($c['prenom'] . ' ' . $c['nom']); ?>)
                                            <?php endif; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <div class="form-text">Seules les courses au statut «&nbsp;En cours&nbsp;» sont listées.</div>
                            </div>

                            <div class="alert alert-warning py-2 small">
                                <?php echo icon("exclamation-triangle"); ?>
                                La course passera au statut <strong>«&nbsp;Terminée&nbsp;»</strong> et ne pourra plus être modifiée.
                            </div>

                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-secondary flex-fill">
                                    <?php echo icon("flag-fill"); ?>Terminer la course
                                </button>
                                <a href="index.php" class="btn btn-outline-secondary">
                                    <?php echo icon("arrow-left"); ?>Annuler
                                </a>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>

    <?php endif; ?>
</div>

<?php
mysqli_close($conn);
include 'includes/footer.php';
?>
