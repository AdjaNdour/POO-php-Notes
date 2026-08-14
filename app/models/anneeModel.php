
<?php 
require_once PATHBASE . "/app/core/Database.php";

class AnneeModel
{
    public function getAnneEnCours(): array
    {
        $pdo = Database::connexionDB();
        $sql = "SELECT * FROM anneeScolaires WHERE actif = 1";
        $result = Database::query($pdo, $sql);
        return $result ;
    }
}
