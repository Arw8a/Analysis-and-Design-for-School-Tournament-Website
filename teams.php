<?php
include './inc/header.php'
?>
<h3 class="text-white bg-primary p-3 rounded">Team Management</h3>
<?php 
if($_SERVER['REQUEST_METHOD']=="POST"){
    $class_name=$_POST["class_name"];
    // echo $class_name;
    $stmt=$pdo->prepare("INSERT INTO `teams`(`class_name`) VALUES (?)");
    $stmt->execute([$class_name]);
    header("location:teams.php");

}
?>
<form method="post">
<div class="row">
    <div class="col-md-6">
        <input type="text" class="form-control" name="class_name">
    </div>
    <div class="col-md-2">
        <button class="btn btn-success mb-3" type="submit"> Add Team</button>
    </div>
</div>
</form>
<table class="table table-dark table-hover" >
    <thead>
        <tr>
            <td>Class Name</td>
            <td>Points</td>
            <td>Goals For</td>
            <td>Goals Againest</td>
            <td>Actions</td>
        </tr>
    </thead>
    <tbody>
        <?php
        $teams=$pdo->query('SELECT * from teams');
        foreach($teams as $team):?>

            <tr>
               <td><?= $team['class_name'] ?></td>
               <td><?= $team['points'] ?></td>
               <td><?= $team['goals_scored'] ?></td>
               <td><?= $team['goals_against'] ?></td>
               <td>
                <a class="btn btn-primary" href="">Edit</a>
                <a class="btn btn-danger" href="">Delete</a>
               </td>
           </tr>
       <?php endforeach ?>
        
    </tbody>
    
</table>
<?php
include './inc/footer.php'
?>