<?php

// On charge une fois la configuration, les données et les fonctions du projet.
require_once __DIR__.'/config.php';
include_once PROJECT_ROOT.'/donnees.php';
include_once PROJECT_ROOT.'/fonctions.php';

// Le filtre jour vient de l'URL, par exemple index.php?jour=2.
$jour = $_GET['jour'] ?? '';
$ateliersFiltres = [];
$messageFiltre = '';

// Seuls le programme complet et les jours 1 ou 2 sont acceptés.
if ($jour === '' || $jour === '1' || $jour === '2') {
    // On copie dans un nouveau tableau seulement les ateliers qui correspondent.
    foreach ($ateliers as $atelier) {
        if ($jour == '' || $jour == $atelier['jour']) {
            $ateliersFiltres[] = $atelier;
        }
    }
} else {
    $messageFiltre = 'Ce jour n’existe pas dans les filtres.';
}

if (count($ateliersFiltres) === 0 && $messageFiltre === '') {
    $messageFiltre = 'Il n’y a aucun atelier pour ce filtre.';
}

// On additionne les places restantes des ateliers qui seront affichés.
$totalPlaces = 0;
foreach ($ateliersFiltres as $atelier) {
    $totalPlaces = $totalPlaces + placesRestantes($atelier['capacite'], $atelier['inscrits']);
}

$resume = count($ateliersFiltres) . ' ateliers · ' . $totalPlaces . ' places restantes';

// On s'arrête dès qu'on trouve le premier atelier disponible.
$atelierAdecouvrir = null;
$indexAtelier = 0;
while ($indexAtelier < count($ateliersFiltres) && $atelierAdecouvrir === null) {
    $atelier = $ateliersFiltres[$indexAtelier];
    $places = placesRestantes($atelier['capacite'], $atelier['inscrits']);

    if ($places > 0) {
        $atelierAdecouvrir = $atelier;
    }

    $indexAtelier++;
}

$pageTitle = 'Le programme';
// Le header ouvre le HTML commun aux différentes pages.
include_once PROJECT_ROOT.'/fragments/header.php';
?>
<p>Deux journées · quatre ateliers</p>
<h1>Le programme des ateliers</h1>
<p><?php echo htmlspecialchars($resume, ENT_QUOTES, 'UTF-8'); ?></p>

<nav>
    <a href="<?php echo BASE_URL; ?>/index.php">Tous les jours</a>
    <?php for ($numeroJour = 1; $numeroJour <= 2; $numeroJour++) { ?>
        <a href="<?php echo BASE_URL; ?>/index.php?jour=<?php echo $numeroJour; ?>">Jour <?php echo $numeroJour; ?></a>
    <?php } ?>
</nav>

<?php
// On affiche soit le message de filtre, soit le premier atelier disponible.
if ($messageFiltre !== '') {
    echo '<p>'.htmlspecialchars($messageFiltre, ENT_QUOTES, 'UTF-8').'</p>';
} elseif ($atelierAdecouvrir !== null) {
    echo '<p>Atelier à découvrir : <a href="'.BASE_URL.'/ateliers/detail.php?id='.urlencode($atelierAdecouvrir['id']).'">';
    echo htmlspecialchars($atelierAdecouvrir['titre'], ENT_QUOTES, 'UTF-8');
    echo '</a></p>';
} else {
    echo '<p>Aucun atelier disponible.</p>';
}
?>

<h2>Ateliers</h2>
<!-- foreach crée une section HTML pour chaque atelier filtré. -->
<?php foreach ($ateliersFiltres as $atelier) { ?>
    <?php
    $places = placesRestantes($atelier['capacite'], $atelier['inscrits']);
    $statut = statutAtelier($places);
    ?>
    <section>
        <h3><?php echo htmlspecialchars($atelier['titre'], ENT_QUOTES, 'UTF-8'); ?></h3>
        <p>Jour <?php echo $atelier['jour']; ?> · <?php echo $places; ?> place(s) restante(s) · <?php echo htmlspecialchars($statut, ENT_QUOTES, 'UTF-8'); ?></p>
        <a href="<?php echo BASE_URL; ?>/ateliers/detail.php?id=<?php echo urlencode($atelier['id']); ?>">Voir la fiche</a>
    </section>
<?php } ?>

<?php require_once PROJECT_ROOT.'/fragments/footer.php'; ?>
