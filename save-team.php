<?php
// Étape 7 : POST save-team.php (le formulaire « Enregistrer l'équipe ») enregistre l'équipe, puis redirige.
// Niveaux : ★ facile, ★★ moyen. Fais les TODO dans l'ordre de leurs numéros (les TODO 3 et 4 sont dans my-teams.php).

require __DIR__ . '/src/db.php';
require __DIR__ . '/src/team.php';

session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.html');
    exit;
}

$team = getTeam();

$name = isset($_POST['name']) && is_string($_POST['name']) ? trim($_POST['name']) : '';
if ($name === '' || mb_strlen($name, 'UTF-8') > 40 || count($team) === 0) {
    header('Location: my-teams.php?error=1');
    exit;
}

$db = getDb();
$db->beginTransaction();
try {
    $statement = $db->prepare('INSERT INTO team (name) VALUES (:name)');
    $statement->execute(['name' => $name]);
    $teamId = (int) $db->lastInsertId();

    $statement = $db->prepare('INSERT INTO team_member (team_id, pokemon_id, position) VALUES (:team_id, :pokemon_id, :position)');
    foreach ($team as $index => $pokemonId) {
        $statement->execute([
            'team_id' => $teamId,
            'pokemon_id' => $pokemonId,
            'position' => $index + 1,
        ]);
    }
    $db->commit();
} catch (Throwable $error) {
    $db->rollBack();
    throw $error;
}

header('Location: my-teams.php?saved=' . $teamId);
exit;
