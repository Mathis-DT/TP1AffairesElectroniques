<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulaire modifier caserne</title>

    <style>
        /* === Thème Caserne de Pompier === */

        body {
            margin: 0;
            padding: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: linear-gradient(135deg, #7a0000, #b30000);
            color: white;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        form {
            background-color: #111;
            padding: 30px;
            border-radius: 12px;
            border: 3px solid #ff1a1a;
            width: 420px;
            animation: urgence 2.5s infinite;
        }

        table {
            width: 100%;
        }

        td {
            padding: 8px;
        }

        label {
            font-weight: bold;
            color: #ffcccc;
        }

        input, select {
            width: 100%;
            padding: 8px;
            border-radius: 6px;
            border: 2px solid #990000;
            background-color: #1a1a1a;
            color: white;
            transition: 0.3s;
        }

        input:focus, select:focus {
            outline: none;
            border-color: #ff3333;
            box-shadow: 0 0 8px #ff1a1a;
        }

        button[type="submit"] {
            width: 100%;
            padding: 10px;
            border: none;
            border-radius: 8px;
            background-color: #cc0000;
            color: white;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
            text-transform: uppercase;
        }

        button[type="submit"]:hover {
            background-color: #ff1a1a;
            transform: scale(1.05);
        }

        button:not([type="submit"]) {
            margin-top: 15px;
            padding: 10px 20px;
            border: 2px solid white;
            background: transparent;
            color: white;
            border-radius: 8px;
            cursor: pointer;
            transition: 0.3s;
        }

        button:not([type="submit"]):hover {
            background-color: white;
            color: #7a0000;
        }

        @keyframes urgence {
            0% { box-shadow: 0 0 5px #ff0000; }
            50% { box-shadow: 0 0 20px #ff3333; }
            100% { box-shadow: 0 0 5px #ff0000; }
        }
    </style>
</head>
<body>
    <?php
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'];
            $nom = $_POST['nom'];
            $adresse = $_POST['adresse'];
            $ville = $_POST['ville'];
            $province = $_POST['province'];
            $codePostal = $_POST['codePostal'];
            $telephone = $_POST['telephone'];
        }

        $provinces = [
            "Québec",
            "Colombie-Britannique",
            "Ontario",
            "Alberta",
            "Saskatchewan",
            "Manitoba",
            "Terre-Neuve-et-Labrador",
            "Nouveau-Brunswick",
            "Ile-du-Prince-Édouard",
            "Nouvelle-Écosse"
        ];
    
        echo "<form action='modifierCaserne.php' method='POST'>
            <input type='hidden' name='id' value='$id'>
            <table>
                <tr>
                    <td><label>Nom</label></td>
                    <td><input type='text' name='nom' value='$nom' required></td>
                </tr>
                <tr>
                    <td><label>Adresse</label></td>
                    <td><input type='text' name='adresse' value='$adresse' required></td>
                </tr>
                <tr>
                    <td><label>Ville</label></td>
                    <td><input type='text' name='ville' value='$ville' required></td>
                </tr>
                <tr>
                    <td><label>Province</label></td>
                    <td><select name='province' required>";

                    //Afficher les provinces dans le select
                    $selected = "";
                    foreach ($provinces as $value) {
                        if($value == $province)
                            $selected = "selected";
                        echo "<option $selected value=\"" . $value . "\">" . $value . "</option>";
                        $selected = "";
                    }
                    echo "</select></td>
                </tr>
                <tr>
                    <td><label>Code Postal</label></td>
                    <td><input type='text' name='codePostal' value='$codePostal' required></td>
                </tr>
                <tr>
                    <td><label>Telephone</label></td>
                    <td><input type='text' name='telephone' value='$telephone' required></td>
                </tr>
                <tr>
                    <td><button type='submit'>Modifier</button></td>
                </tr>
            </table>
        </form>
        <button onclick=\"window.location.href='../index.php';\">Annuler</button>";
    ?>
</body>
</html>