<?php
// ============================================================
// RAPIDO - Tableau de bord / Liste des courses
// ============================================================
require_once 'config.php';

$page_title = 'Tableau de bord';
include 'includes/header.php';

// ------ Statistiques ------
$sql_stats = "SELECT
    COUNT(*) AS total,
    SUM(statut = 'en attente') AS attente,
    SUM(statut = 'en cours')  AS en_cours,
    SUM(statut = 'terminée')  AS terminee
FROM courses";
$res_stats = mysqli_query($conn, $sql_stats);
$stats = mysqli_fetch_assoc($res_stats);

// ------ Filtrage par statut (optionnel) ------
$filtre = '';
$filtre_sql = '';
if (isset($_GET['filtre']) && in_array($_GET['filtre'], ['en attente', 'en cours', 'terminée'])) {
    $filtre = $_GET['filtre'];
    $filtre_sql = "WHERE c.statut = '" . mysqli_real_escape_string($conn, $filtre) . "'";
}

// ------ Liste des courses (LEFT JOIN pour inclure courses sans chauffeur) ------
$sql = "SELECT c.id, c.depart, c.arrivee, c.date_heure, c.statut,
               ch.nom, ch.prenom, ch.vehicule
        FROM courses c
        LEFT JOIN chauffeurs ch ON c.chauffeur_id = ch.id
        {$filtre_sql}
        ORDER BY
            CASE c.statut
                WHEN 'en cours'   THEN 1
                WHEN 'en attente' THEN 2
                WHEN 'terminée'   THEN 3
            END,
            c.date_heure ASC";

$result = mysqli_query($conn, $sql);
?>

<!-- ========== PAGE HEADER ========== -->
<div class="page-header">
    <div class="container d-flex justify-content-between align-items-center">
        <div>
            <h1><?php echo icon("speedometer2"); ?>Tableau de bord</h1>
            <p class="mb-0 opacity-75">Gestion complète des courses RAPIDO</p>
        </div>
        <a href="ajouter.php" class="btn btn-rapido btn-lg">
            <?php echo icon("plus-circle"); ?>Nouvelle course
        </a>
    </div>
</div>

<div class="container pb-5">

    <?php afficher_message(); ?>

    <!-- ========== STATISTIQUES ========== -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="card stat-card h-100 p-3 text-center" style="border-left-color:#6366f1">
                <div class="fs-1 fw-bold text-indigo" style="color:#6366f1"><?php echo (int)$stats['total']; ?></div>
                <div class="text-muted small">Total courses</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card stat-card attente h-100 p-3 text-center">
                <div class="fs-1 fw-bold text-warning"><?php echo (int)$stats['attente']; ?></div>
                <div class="text-muted small">En attente</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card stat-card en-cours h-100 p-3 text-center">
                <div class="fs-1 fw-bold text-success"><?php echo (int)$stats['en_cours']; ?></div>
                <div class="text-muted small">En cours</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card stat-card terminee h-100 p-3 text-center">
                <div class="fs-1 fw-bold text-secondary"><?php echo (int)$stats['terminee']; ?></div>
                <div class="text-muted small">Terminées</div>
            </div>
        </div>
    </div>

    <!-- ========== FILTRES ========== -->
    <div class="mb-3 d-flex gap-2 flex-wrap">
        <a href="index.php" class="btn btn-sm <?php echo $filtre === '' ? 'btn-dark' : 'btn-outline-dark'; ?>">
            Toutes
        </a>
        <a href="?filtre=en+attente" class="btn btn-sm <?php echo $filtre === 'en attente' ? 'btn-warning' : 'btn-outline-warning'; ?>">
            <?php echo icon("clock"); ?>En attente
        </a>
        <a href="?filtre=en+cours" class="btn btn-sm <?php echo $filtre === 'en cours' ? 'btn-success' : 'btn-outline-success'; ?>">
            <?php echo icon("car-front"); ?>En cours
        </a>
        <a href="?filtre=termin%C3%A9e" class="btn btn-sm <?php echo $filtre === 'terminée' ? 'btn-secondary' : 'btn-outline-secondary'; ?>">
            <?php echo icon("check-circle"); ?>Terminées
        </a>
    </div>

    <!-- ========== TABLEAU DES COURSES ========== -->
    <div class="card">
        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
            <span><?php echo icon("table"); ?>Liste des courses
                <?php if ($filtre): ?>
                    <span class="badge bg-warning text-dark ms-2"><?php echo htmlspecialchars($filtre); ?></span>
                <?php endif; ?>
            </span>
            <span class="badge bg-secondary"><?php echo mysqli_num_rows($result); ?> résultat(s)</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>#ID</th>
                            <th><?php echo icon("geo-alt"); ?>Départ</th>
                            <th><?php echo icon("geo"); ?>Arrivée</th>
                            <th><?php echo icon("calendar"); ?>Date / Heure</th>
                            <th><?php echo icon("person"); ?>Chauffeur</th>
                            <th>Statut</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($result) === 0): ?>
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    <?php echo icon("inbox"); ?>Aucune course trouvée.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                                <tr>
                                    <td><span class="badge bg-light text-dark border">#<?php echo (int)$row['id']; ?></span></td>
                                    <td><strong><?php echo htmlspecialchars($row['depart']); ?></strong></td>
                                    <td><?php echo htmlspecialchars($row['arrivee']); ?></td>
                                    <td>
                                        <span class="text-muted small">
                                            <?php echo date('d/m/Y à H:i', strtotime($row['date_heure'])); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php if ($row['nom']): ?>
                                            <span class="fw-semibold"><?php echo htmlspecialchars($row['prenom'] . ' ' . $row['nom']); ?></span>
                                            <?php if ($row['vehicule']): ?>
                                                <br><small class="text-muted"><?php echo htmlspecialchars($row['vehicule']); ?></small>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            <span class="text-muted fst-italic">Non affecté</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo get_badge_statut($row['statut']); ?></td>
                                    <td class="text-center">
                                        <div class="d-flex gap-1 justify-content-center flex-wrap">
                                            <?php if ($row['statut'] === 'en attente'): ?>
                                                <a href="affecter.php?preselect=<?php echo (int)$row['id']; ?>"
                                                   class="btn btn-success btn-sm" title="Affecter un chauffeur">
                                                    <?php echo icon("person-check"); ?>
                                                </a>
                                            <?php endif; ?>
                                            <?php if ($row['statut'] === 'en cours'): ?>
                                                <a href="terminer.php?preselect=<?php echo (int)$row['id']; ?>"
                                                   class="btn btn-secondary btn-sm" title="Terminer cette course">
                                                    <?php echo icon("flag-fill"); ?>
                                                </a>
                                            <?php endif; ?>
                                            <a href="supprimer.php?id=<?php echo (int)$row['id']; ?>"
                                               class="btn btn-danger btn-sm"
                                               title="Supprimer"
                                               onclick="return confirmerSuppression(<?php echo (int)$row['id']; ?>)">
                                                <?php echo icon("trash"); ?>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div><!-- /.container -->

<script>
function confirmerSuppression(id) {
    return confirm('⚠️ Confirmer la suppression de la course #' + id + ' ?\n\nCette action est irréversible.');
}
</script>

<?php
mysqli_close($conn);
include 'includes/footer.php';
?>
