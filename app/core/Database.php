<?php

class Database
{

    public static function connexionDB(): PDO
    {
        $user = "postgres";
        $password = "kiki";
        static $db = null;
        if ($db === null) {
            $db = new PDO("pgsql:host=localhost;dbname=eleve", $user, $password, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
            ]);
            if (!$db) {
                throw new Exception("Erreur de connexion à la base de données");
            }
        }

        return $db;
    }

    public static function query(PDO $pdo, string $sql, bool $single = true): array
    {
        $query = $pdo->query($sql);
        return $single ? $query->fetch() : $query->fetchAll();
    }

    public static function prepare(PDO $pdo, string $sql, array $datas): PDOStatement
    {
        $prepare = $pdo->prepare($sql);
        $prepare->execute($datas);
        return $prepare;
    }

    public static function executeQuery(PDO $pdo, string $sql, array $datas, bool $single = true): array
    {
        $statement = self::prepare($pdo, $sql, $datas);
        return $single ? $statement->fetch() : $statement->fetchAll();
    }

    public static function executeUpdate(PDO $pdo, string $sql, array $datas): int
    {
        $statement = self::prepare($pdo, $sql, $datas);
        return (str_starts_with(strtoupper($sql), 'INSERT')) ? (int)$pdo->lastInsertId() : $statement->rowCount();
    }

    public static function getAllTable(string $table): array
    {
        $pdo = self::connexionDB();
        $sql = "SELECT * FROM $table";
        return self::query($pdo, $sql, false);
    }
}