<!-- main.php -->
<html>
<head>
<?php
require_once 'statistics.php';
?>
</head>

<body>
<?php
// Retrieve username from cookie
$username = $_COOKIE['username'] ?? "Guest";
echo "<h2>Welcome, $username! Here are your E-Games statistics:</h2>";

// Create DB manager
$db = new DBManager();

// Error counter
$errorCount = isset($_POST['errorCount']) ? intval($_POST['errorCount']) : 0;
$message = "";

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $game = $_POST['game'] ?? '';
    $teamName = trim($_POST['teamName'] ?? '');
    $teamMembers = intval($_POST['teamMembers'] ?? 0);
    $score = intval($_POST['score'] ?? -1);
    $won = isset($_POST['won']) ? 1 : 0;
    $date = trim($_POST['date'] ?? '');

    $valid = true;
    $errors = [];

    // Validate inputs
    if ($game == '') { $valid = false; $errors[] = "Select a game."; }
    if ($teamName == '') { $valid = false; $errors[] = "Team name required."; }
    if ($teamMembers < 3 || $teamMembers > 5) { $valid = false; $errors[] = "Team members must be between 3 and 5."; }
    if ($score < 0) { $valid = false; $errors[] = "Score must be positive."; }
    if (!preg_match("/^\d{4}-\d{2}-\d{2}$/", $date)) { $valid = false; $errors[] = "Date must be YYYY-MM-DD format."; }

    if ($valid) {
        $stat = new Statistics($game, $teamName, $teamMembers, $score, $won, $date);
        $db->insertStatistics($stat);
        $message = "Statistic added!";
        $errorCount = 0; // reset error counter
    } else {
        $errorCount++;
        $message = "<p style='color:red;'>Form errors (" . implode(", ", $errors) . ")</p>";
        if ($errorCount >= 3) {
            $message .= "<p style='color:red; font-weight:bold;'>What are you doing?</p>";
            $errorCount = 0; // reset after warning
        }
    }
}

// Fetch all stats
$statsArray = $db->getStatistics();

// ---- Victory Percentage by Team ----
$teamData = [];
foreach ($statsArray as $s) {
    $team = $s->getTeamName();
    if (!isset($teamData[$team])) {
        $teamData[$team] = ['total' => 0, 'wins' => 0];
    }
    $teamData[$team]['total']++;
    if ($s->getWon()) $teamData[$team]['wins']++;
}

// ---- Average Score per Game ----
$gameData = [];
foreach ($statsArray as $s) {
    $game = $s->getGame();
    if (!isset($gameData[$game])) {
        $gameData[$game] = ['totalScore' => 0, 'count' => 0];
    }
    $gameData[$game]['totalScore'] += $s->getScore();
    $gameData[$game]['count']++;
}
?>

<!-- Statistic Entry Form -->
<h3>Add Game Statistic</h3>
<form method="post">
    <label>Game:</label>
    <select name="game" required>
        <option value="">--Select--</option>
        <option value="LoL">LoL</option>
        <option value="WoW">WoW</option>
        <option value="Valorant">Valorant</option>
        <option value="Fortnite">Fortnite</option>
        <option value="Minecraft">Minecraft</option>
    </select><br><br>

    <label>Team Name:</label>
    <input type="text" name="teamName" value="<?= htmlspecialchars($_POST['teamName'] ?? '') ?>"><br><br>

    <label>Team Members (3-5):</label>
    <input type="number" name="teamMembers" min="3" max="5" value="<?= htmlspecialchars($_POST['teamMembers'] ?? '') ?>"><br><br>

    <label>Score (positive):</label>
    <input type="number" name="score" min="0" value="<?= htmlspecialchars($_POST['score'] ?? '') ?>"><br><br>

    <label>Won:</label>
    <input type="checkbox" name="won" <?= isset($_POST['won']) ? 'checked' : '' ?>><br><br>

    <label>Date (YYYY-MM-DD):</label>
    <input type="date" name="date" value="<?= htmlspecialchars($_POST['date'] ?? '') ?>"><br><br>

    <!-- Hidden field for error counter -->
    <input type="hidden" name="errorCount" value="<?= $errorCount ?>">

    <input type="submit" value="Save">
</form>

<?= $message ?>

<hr>

<!-- Victory Percentage by Team -->
<h3>Victory Percentage by Team</h3>
<table border="1" cellpadding="5">
<tr><th>Team</th><th>Wins</th><th>Total Games</th><th>Victory %</th></tr>
<?php
foreach ($teamData as $team => $data) {
    $percent = ($data['total'] > 0) ? round(($data['wins'] / $data['total']) * 100, 2) : 0;
    echo "<tr><td>$team</td><td>{$data['wins']}</td><td>{$data['total']}</td><td>{$percent}%</td></tr>";
}
?>
</table>

<hr>

<!-- Average Score per Game -->
<h3>Average Score per Game</h3>
<table border="1" cellpadding="5">
<tr><th>Game</th><th>Average Score</th></tr>
<?php
foreach ($gameData as $game => $data) {
    $avg = round($data['totalScore'] / $data['count'], 2);
    echo "<tr><td>$game</td><td>$avg</td></tr>";
}
?>
</table>

</body>
</html>

