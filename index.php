<?php include("logic/Logic.php")  ?>

<?php 
$data = [];
$numbers = "";
$columnsMax = "";

if (isset($_POST['button'])) {
    $logic = new Logic();
    $numbers =  trim($_POST['numbers'],"\n");
    $columnsMax = trim($_POST['columnsMax']);
    $data = $logic->process($numbers, $columnsMax);
}

?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
    <link rel="manifest" href="/manifest.json">
    <script type="text/javascript" src="sw.js"></script>
    <title>Planillas</title>
</head>
<body>
    <div class="container">
        <div class="row">
            <div class="col-12"><h1>Planillas</h1></div>
            <?php 
                include("form.php");

                if (count($data) > 0) {
                    foreach ($data as $key => $values) {
                        include("table.php");                    
                    }
                }       
            ?>                
        </div>
    </div>
</body>
</html>
