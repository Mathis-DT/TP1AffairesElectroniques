<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des casernes</title>

    <style>

/* ===== Thème Caserne de Pompier ===== */

body {
    margin: 0;
    padding: 20px;
    font-family: Arial, Helvetica, sans-serif;
    background: linear-gradient(135deg, #7a0000, #b30000);
    color: white;
}

/* ===== Tableau ===== */

table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 40px;
    background-color: #111;
    border: 3px solid #ff1a1a;
    box-shadow: 0 0 20px rgba(0,0,0,0.7);
}

th {
    background-color: #990000;
    padding: 12px;
    text-transform: uppercase;
    letter-spacing: 1px;
}

td {
    padding: 10px;
    text-align: center;
    border-bottom: 1px solid #333;
}

tr:hover {
    background-color: #1a1a1a;
}

/* ===== Boutons ===== */

button {
    padding: 6px 12px;
    border-radius: 6px;
    border: none;
    cursor: pointer;
    font-weight: bold;
    transition: 0.3s;
}

/* Bouton nom (ouvrir interventions) */
td form button {
    background-color: #cc0000;
    color: white;
}

td form button:hover {
    background-color: #ff1a1a;
    transform: scale(1.05);
}

/* Bouton supprimer */
form[action*="supprimer"] button {
    background-color: #222;
    color: white;
    border: 1px solid #ff1a1a;
}

form[action*="supprimer"] button:hover {
    background-color: #ff1a1a;
}

/* Bouton vider la liste */
form[action*="vider"] button {
    background-color: black;
    color: white;
    border: 2px solid #ff1a1a;
}

form[action*="vider"] button:hover {
    background-color: #ff1a1a;
}

/* ===== Formulaire Ajouter ===== */

form[action*="ajouter"] {
    background-color: #111;
    padding: 25px;
    border-radius: 12px;
    width: 500px;
    border: 3px solid #ff1a1a;
    animation: urgence 2.5s infinite;
}

label {
    font-weight: bold;
    color: #ffcccc;
}

input, select {
    width: 100%;
    padding: 6px;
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

/* Animation effet gyrophare subtil */
@keyframes urgence {
    0% { box-shadow: 0 0 5px #ff0000; }
    50% { box-shadow: 0 0 20px #ff3333; }
    100% { box-shadow: 0 0 5px #ff0000; }
}

    </style>
</head>
<body>
    <?php
        try {
            $pdo = new PDO("mysql:host=localhost;dbname=tp1","root","");
        } catch (PDOException $e) {
            echo $e->getMessage();
        }

        $ins = $pdo->prepare("select * from Casernes order by IdCaserne");
        $ins->setFetchMode(PDO::FETCH_ASSOC);
        $ins->execute();
        $tab = $ins->fetchAll();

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

        echo "<table>
                <tr>
                    <th>Nom</th>
                    <th>Adresse</th>
                    <th>Ville</th>
                    <th>Province</th>
                    <th>Code Postal</th>
                    <th>Téléphone</th>";

                    if(!empty($tab)){
                        echo "<th><form action='Casernes/viderListeCasernes.php' method='POST'><button type='submit' onclick='return confirm(\"Êtes-vous sûr de vouloir supprimer la liste de casernes ?\");'>Vider la liste</button></form></th>";
                    }
                echo "</tr>";

        foreach ($tab as $value) {

            //Afficher la caserne
            echo "<tr>
                    <td>
                    <form action='Interventions/indexIntervention.php' method='GET'>
                        <input type='hidden' name='id' value='" . $value['IdCaserne'] . "'>
                        <button type='submit'>" . $value['Nom'] . "</button>
                    </form>
                    </td>
                    <td>".$value['Adresse']."</td>
                    <td>".$value['Ville']."</td>
                    <td>".$value['Province']."</td>
                    <td>".$value['CodePostal']."</td>
                    <td>".$value['Telephone']."</td>";

            //Bouton modifier la caserne
            echo "<td><form action='Casernes/formModifierCaserne.php' method='POST'>
                    <input type='hidden' name='id' value='".htmlspecialchars($value['IdCaserne'])."' />
                    <input type='hidden' name='nom' value='".htmlspecialchars($value['Nom'])."'>
                    <input type='hidden' name='adresse' value='".htmlspecialchars($value['Adresse'])."' />
                    <input type='hidden' name='ville' value='".htmlspecialchars($value['Ville'])."' />
                    <input type='hidden' name='province' value='".htmlspecialchars($value['Province'])."' />
                    <input type='hidden' name='codePostal' value='".htmlspecialchars($value['CodePostal'])."' />
                    <input type='hidden' name='telephone' value='".htmlspecialchars($value['Telephone'])."' />
                    <button type='submit' method='POST'>Modifier</button>
                </form></td>";

            //Bouton supprimer la caserne
            echo "<td><form action='Casernes/supprimerCaserne.php' method='POST'>
                    <input type='hidden' name='id' value='".htmlspecialchars($value['IdCaserne'])."'>
                    <button type='submit' onclick='return confirm(\"Êtes-vous sûr de vouloir supprimer cette caserne ?\");'>Supprimer</button>
                </form></td>";
            "</tr>";
        }
        echo "</table>";

        //Ajouter une caserne
        echo "<form action='Casernes/ajouterCaserne.php' method='POST'>
                <table>
                <tr>
                    <td><label>Nom</label></td>
                    <td><input type='text' name='nom' required></td>
                </tr>
                <tr>
                    <td><label>Adresse</label></td>
                    <td><input type='text' name='adresse' required></td>
                </tr>
                <tr>
                    <td><label>Ville</label></td>
                    <td><input type='text' name='ville' required></td>
                </tr>
                <tr>
                    <td><label>Province</label></td>
                    <td><select name='province' required>";

                    //Afficher les provinces dans le select
                    foreach ($provinces as $value) {
                        echo "<option value=\"" . $value . "\">" . $value . "</option>";
                    }
                    echo "</select></td>
                </tr>
                <tr>
                    <td><label>Code Postal</label></td>
                    <td><input type='text' name='codePostal' required></td>
                </tr>
                <tr>
                    <td><label>Telephone</label></td>
                    <td><input type='text' name='telephone' required></td>
                </tr>
                <tr>
                    <td><button type='submit'>Créer</button></td>
                </tr>
            </table>
        </form>";
    ?>
</body>
</html>