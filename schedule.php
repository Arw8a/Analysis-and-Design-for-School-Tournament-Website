<?php  
$pageTitle = "Match Schedule";
include './inc/header.php';
$upcomingMatches = $pdo->query("
    SELECT 
        m.id,
        m.team1_goals,
        m.team2_goals,
        m.match_date,
        t1.class_name AS team1_name,
        t2.class_name AS team2_name
    FROM matches m
    JOIN teams t1 ON m.team1_id = t1.id
    JOIN teams t2 ON m.team2_id = t2.id
    WHERE m.match_date > NOW()
    ORDER BY m.match_date ASC
")->fetchAll();
$pastMatches = $pdo->query("
    SELECT 
        m.id,
        m.team1_goals,
        m.team2_goals,
        m.match_date,
        t1.class_name AS team1_name,
        t2.class_name AS team2_name
    FROM matches m
    JOIN teams t1 ON m.team1_id = t1.id
    JOIN teams t2 ON m.team2_id = t2.id
    WHERE m.match_date <= NOW()
    ORDER BY m.match_date DESC
")->fetchAll();
?>

<div class="card mb-4">
    <div class="card-header bg-primary text-white">
        <h2>Match Schedule</h2>
    </div>

    <div class="card-body">

        <h4 class="text-success mb-3">Upcoming Matches</h4>

        <?php if(count($upcomingMatches) > 0): ?>
            <div class="list-group mb-4">
                <?php foreach($upcomingMatches as $match): ?>
                    <div class="list-group-item">
                        <div class="d-flex justify-content-between">
                            <strong>
                                <?= htmlspecialchars($match['team1_name']) ?> 
                                vs 
                                <?= htmlspecialchars($match['team2_name']) ?>
                            </strong>
                            <span class="badge bg-info">
                                <?= date('d/m/Y', strtotime($match['match_date'])) ?>
                            </span>
                        </div>
                        <small class="text-muted">
                            <?= date('h:i A', strtotime($match['match_date'])) ?>
                        </small>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="alert alert-info">No upcoming matches</div>
        <?php endif; ?>

        <h4 class="text-danger mb-3">Recent Results</h4>

        <?php if(count($pastMatches) > 0): ?>
            <div class="list-group">
                <?php foreach($pastMatches as $match): ?>

                    <?php
                    $team1Class = "";
                    $team2Class = "";

                    if ($match['team1_goals'] > $match['team2_goals']) {
                        $team1Class = " fw-bold";
                        $team2Class = "fw-bold";
                    } 
                    elseif ($match['team2_goals'] > $match['team1_goals']) {
                        $team2Class = "fw-bold";
                        $team1Class = "fw-bold";
                    } 
                    else {
                        $team1Class = "fw-bold";
                        $team2Class = "fw-bold";
                    }
                    ?>

                    <div class="list-group-item">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <span class="<?= $team1Class ?>">
                                    <?= htmlspecialchars($match['team1_name']) ?>
                                </span>

                                <span class="badge bg-primary">
                                    <?= $match['team1_goals'] ?>
                                </span>

                                -

                                <span class="badge bg-primary">
                                    <?= $match['team2_goals'] ?>
                                </span>

                                <span class="<?= $team2Class ?>">
                                    <?= htmlspecialchars($match['team2_name']) ?>
                                </span>
                            </div>

                            <small class="text-muted">
                                <?= date('d/m/Y', strtotime($match['match_date'])) ?>
                            </small>
                        </div>
                    </div>

                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="alert alert-info">No results yet</div>
        <?php endif; ?>

    </div>
</div>

<?php include './inc/footer.php'; ?>
