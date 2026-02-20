<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link rel="stylesheet" href="visite.css">
     <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  </head>
  <body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
      <div class="container">
        <a class="navbar-brand" href="#">Navbar</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
          <ul class="navbar-nav me-auto mb-2 mb-lg-0">
            <li class="nav-item">
              <a class="nav-link active" aria-current="page" href="#">Home</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#">Link</a>
            </li>
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                Dropdown
              </a>
              <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                <li><a class="dropdown-item" href="connexion.php">connexion</a></li>
                <li><a class="dropdown-item" href="#">Another action</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item" href="#">Something else here</a></li>
              </ul>
            </li>
            <li class="nav-item">
              <a class="nav-link disabled">Disabled</a>
            </li>
          </ul>
          <form class="d-flex" role="search">
            <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search">
            <button class="btn btn-outline-success" type="submit">Search</button>
          </form>
        </div>
      </div>
    </nav>

<?php
  

  $servername = 'localhost';
    $username = 'sio';
    $password = 'sio';
    $dbname = "chambord";
            
     //On essaie de se connecter
      try{
          $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
          //On définit le mode d'erreur de PDO sur Exception
          $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
           
      }
            
        /*On capture les exceptions si une exception est lancée et on affiche
        *les informations relatives à celle-ci*/
        catch(PDOException $e){
            echo "Erreur : " . $e->getMessage();
        }
        $filtre = "id"; // valeur par défaut si rien n'est sélectionné
        if (isset($_POST['service']) && in_array($_POST['service'], ['service','salaire','date_naissance'])) {
            $filtre = $_POST['service'];
}

         try { 
            /*Sélectionne toutes les valeurs dans la table salaries*/
            $sql = "SELECT * FROM salaries ORDER BY $filtre";
            $stmt = $conn->prepare($sql);
            $stmt->execute();
    
            /*Retourne un tableau associatif pour chaque entrée de notre table
            *avec le nom des colonnes sélectionnées en clefs*/
            $lesSalaries = $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
                    
        catch(PDOException $e){
            echo "Erreur : " . $e->getMessage();
        }


?>
<?php
require_once("fonctions.php");

// Si le formulaire a été soumis, récupère le filtre choisi
$filtre = "*"; // valeur par défaut
if (isset($_POST['service'])) {
    $filtre = $_POST['service'];
}
?>
<form method="post">
    <div class="col-12">
        <div class="form-group">
            <label for="sel1">Trier par :</label>
            <select class="form-control" id="sel1" name="service" required>
                <option value="*">-- Filtre --</option>
                <option value="service" <?= $filtre == "service" ? "selected" : "" ?>>Services</option>
                <option value="salaire" <?= $filtre == "salaire" ? "selected" : "" ?>>Salaires</option>
                <option value="date_naissance" <?= $filtre == "date_naissance" ? "selected" : "" ?>>Âge</option>
            </select>
        </div>
        <br>
        <input type="submit" value="Appliquer">
    </div>
</form>

<div class="col-12">
    <table class="table table-hover">
        <tr>
            <th>nom</th>
            <th>prenom</th>
            <th>date-naissance</th>
            <th>date-embauche</th>
            <th>salaire</th>
            <th>service</th>
        </tr>
        <?php foreach ($lesSalaries as $leSalarie): ?>
        <tr>
            <td><?= htmlspecialchars($leSalarie['nom']); ?></td>
            <td><?= htmlspecialchars($leSalarie['prenom']); ?></td>
            <td><?= htmlspecialchars($leSalarie['date_naissance']); ?></td>
            <td><?= htmlspecialchars($leSalarie['date_embauche']); ?></td>
            <td><?= htmlspecialchars($leSalarie['salaire']); ?></td>
            <td><?= htmlspecialchars($leSalarie['service']); ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>
<?php
    // Nombre total de salariés
    $nbSalariesSql = "SELECT COUNT(*) AS NbSalaries FROM salaries";
    $stmtNb = $conn->prepare($nbSalariesSql);
    $stmtNb->execute();
    $nbSalaries = $stmtNb->fetch(PDO::FETCH_ASSOC)['NbSalaries'];

    // Nombre de salariés par service
    $persoServSql = "SELECT service, COUNT(*) AS PersonServ FROM salaries GROUP BY service";
    $stmtserv = $conn->prepare($persoServSql);
    $stmtserv->execute();
    $lesSalaries = $stmtserv->fetchAll(PDO::FETCH_ASSOC); // On récupère toutes les lignes

    // Salaire moyen
    $avgSalaireSql = "SELECT AVG(salaire) AS avgSalaire FROM salaries";
    $stmtavg = $conn->prepare($avgSalaireSql);
    $stmtavg->execute();
    $avgSalaire = $stmtavg->fetch(PDO::FETCH_ASSOC)['avgSalaire'];

    // Salaire minimum
    $minSalaireSql = "SELECT MIN(salaire) AS minSalaire FROM salaries";
    $stmtmin = $conn->prepare($minSalaireSql);
    $stmtmin->execute();
    $minSalaire = $stmtmin->fetch(PDO::FETCH_ASSOC)['minSalaire'];

    // Salaire maximum
    $maxSalaireSql = "SELECT MAX(salaire) AS maxSalaire FROM salaries";
    $stmtmax = $conn->prepare($maxSalaireSql);
    $stmtmax->execute();
    $maxSalaire = $stmtmax->fetch(PDO::FETCH_ASSOC)['maxSalaire'];
?>
<div>
    <br>
    <div class="col-12">
        <table class="table table-hover">
            <tr>
                <th>Services</th>
                <th>Nombre de Salariés</th>
            </tr>
            <?php foreach ($lesSalaries as $leSalarie): ?>
            <tr>
                <td><?= htmlspecialchars($leSalarie['service']); ?></td>
                <td><?= htmlspecialchars($leSalarie['PersonServ']); ?></td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>
    <p>Nombre de salariés : <?= htmlspecialchars($nbSalaries); ?></p>
    <p>Salaire Moyen : <?= htmlspecialchars($avgSalaire); ?></p>
    <p>Salaire Min : <?= htmlspecialchars($minSalaire); ?></p>
    <p>Salaire Max : <?= htmlspecialchars($maxSalaire); ?></p>
</div>


</div>
    <div class="container my-5">
      <p>Copyright &copy; Mon application 2026</p>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
    <script src="main.js"></script>
  </body>
</html>