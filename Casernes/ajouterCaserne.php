<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter Caserne</title>
</head>
<body>
    <?php
        try {
            $pdo = new PDO("mysql:host=localhost;dbname=tp1","root","");
        } catch (PDOException $e) {
            echo $e->getMessage();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nom = $_POST['nom'];
            $adresse = $_POST['adresse'];
            $ville = $_POST['ville'];
            $province = $_POST['province'];
            $codePostal = $_POST['codePostal'];
            $telephone = $_POST['telephone'];

            $ins = $pdo->prepare("insert into Casernes (Nom,Adresse,Ville,Province,CodePostal,Telephone) values(?,?,?,?,?,?)");
            $ins->execute(array(
                $nom,
                $adresse,
                $ville,
                $province,
                $codePostal,
                $telephone
            ));
        }
        header("Location: ../index.php");
        exit;
    ?>
</body>
</html>