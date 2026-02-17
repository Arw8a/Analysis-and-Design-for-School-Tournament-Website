<?php
include './inc/header.php'
?>
<h3 class="text-white bg-primary p-3 rounded">Team Standings</h3>
<?php
$basic_page=$pdo->query('SELECT teams.id, teams.class_name,COUNT(matches.id) AS matches_played,matches.team1_goals AS Goals_Scored,matches.team2_goals AS Goals_againest,teams.points,(teams.goals_scored-teams.goals_against)AS Goals_Difference,
SUM(
teams.id=matches.team1_id AND matches.team1_goals>matches.team2_goals
OR
(teams.id=matches.team2_id AND matches.team2_goals>matches.team1_goals)
)AS wins,
SUM(
teams.id=matches.team1_id AND matches.team1_goals=matches.team2_goals
OR
(teams.id=matches.team2_id AND matches.team2_goals=matches.team1_goals)
)AS draws,
SUM(
teams.id=matches.team1_id AND matches.team1_goals<matches.team2_goals
OR
(teams.id=matches.team2_id AND matches.team2_goals<matches.team1_goals)
)AS losses
FROM teams LEFT JOIN matches ON (teams.id=matches.team1_id OR teams.id=matches.team2_id)
GROUP BY teams.class_name')

?>
<table class="table table-dark table-hover" >
    <thead>
        <tr>
            <td>#</td>
            <td>class_name</td>
            <td>matches_played</td>
            <td>Goals_Scored</td>
            <td>Goals_againest</td>
            <td>points</td>
            <td>Goals_Difference</td>
            <td>wins</td>
            <td>draws</td>
            <td>losses</td>
        </tr>
    </thead>
    <tbody>
        <?php
        foreach($basic_page as $item):?>

            <tr>
               <td><?= $item['id'] ?></td>
               <td><?= $item['class_name'] ?></td>
               <td><?= $item['matches_played'] ?></td>
               <td><?= $item['Goals_Scored'] ?></td>
               <td><?= $item['Goals_againest'] ?></td>
               <td><?= $item['points'] ?></td>
               <td><?= $item['Goals_Difference'] ?></td>
               <td><?= $item['wins'] ?></td>
               <td><?= $item['draws'] ?></td>
               <td><?= $item['losses'] ?></td>
           </tr>
       <?php endforeach ?>
        
    </tbody>
    
</table>
<?php
include './inc/footer.php'
?>