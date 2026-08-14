<?php
require_once PATHBASE . "/app/core/Database.php";

class UserModel
{
    public function findUserByEmail(string $email): array
    {
        $pdo = Database::connexionDB();

        $sql = "SELECT u.*, r.nomRole FROM utilisateurs u
                INNER JOIN roles r ON u.role_id = r.id
                WHERE u.email = :email";

        $result = Database::executeQuery($pdo, $sql, [
            'email' => $email
        ]);

        return $result ;
    }

}
