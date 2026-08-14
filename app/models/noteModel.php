<?php
require_once PATHBASE . "/app/core/Database.php";

class NoteModel
{
    public function getMoyenneClasse(int $classeId, int $matiereId, int $periodeId, int $anneeId): float
    {
        $pdo = Database::connexionDB();
        $sql = "SELECT ROUND(COALESCE(AVG(moyenne_eleve), 0), 2) AS moyenne_general
                    FROM (SELECT ev.inscription_id,
                    ROUND(AVG((COALESCE(ev.devoir1, 0)+ COALESCE(ev.devoir2, 0)+ 2 * COALESCE(ev.composition, 0)) / 4),2) AS moyenne_eleve
                    FROM evaluations ev INNER JOIN inscriptions i ON i.id = ev.inscription_id
                    WHERE i.classe_id = :classeId
                    AND i.annee_id = :anneeId
                    AND ev.matiere_id = :matiereId
                    AND ev.periode_id = :periodeId
                    AND ((COALESCE(ev.devoir1, 0) !=0 OR COALESCE(ev.devoir2, 0) !=0 )OR COALESCE(ev.composition, 0) !=0)
                    GROUP BY ev.inscription_id)";

        $result = Database::executeQuery($pdo, $sql, [
            "classeId" => $classeId,
            "anneeId" => $anneeId,
            "matiereId" => $matiereId,
            "periodeId" => $periodeId,
        ]);
        return (float)($result["moyenne_general"] ?? 0);
    }

    public function getNotesByFilter(int $classeId, int $matiereId, int $periodeId, int $anneeId): array
    {
        $pdo = Database::connexionDB();

        $sql = "SELECT i.id AS inscription_id, e.nom, e.id , e.prenom||' '|| e.nom as nomComplet,
        COALESCE(ev.devoir1, 0) AS devoir1,
        COALESCE(ev.devoir2, 0) AS devoir2,
        COALESCE(ev.composition, 0) AS composition,
        ROUND( ( COALESCE(ev.devoir1, 0) + COALESCE(ev.devoir2, 0) + 2 * COALESCE(ev.composition, 0) ) / 4, 2 ) AS moyenne,
        CASE WHEN ROUND(( COALESCE(ev.devoir1, 0) + COALESCE(ev.devoir2, 0) + 2 * COALESCE(ev.composition, 0) ) / 4, 2 ) < 10 THEN 'Insuffisant'
            WHEN ROUND( ( COALESCE(ev.devoir1, 0) + COALESCE(ev.devoir2, 0) + 2 * COALESCE(ev.composition, 0) ) / 4, 2 ) BETWEEN 10 AND 12 THEN 'Passable'
            WHEN ROUND( ( COALESCE(ev.devoir1, 0) + COALESCE(ev.devoir2, 0) + 2 * COALESCE(ev.composition, 0) ) / 4, 2 ) > 12 AND ROUND( ( COALESCE(ev.devoir1, 0) + COALESCE(ev.devoir2, 0) + 2 * COALESCE(ev.composition, 0) ) / 4, 2 ) <= 14 THEN 'Assez bien'
            WHEN ROUND( ( COALESCE(ev.devoir1, 0) + COALESCE(ev.devoir2, 0) + 2 * COALESCE(ev.composition, 0) ) / 4, 2 ) > 14 AND ROUND( ( COALESCE(ev.devoir1, 0) + COALESCE(ev.devoir2, 0) + 2 * COALESCE(ev.composition, 0) ) / 4, 2 ) <= 16 THEN 'Bien'
            WHEN ROUND( ( COALESCE(ev.devoir1, 0) + COALESCE(ev.devoir2, 0) + 2 * COALESCE(ev.composition, 0) ) / 4, 2 ) > 16 THEN 'Très bien'
        END AS appreciation
        FROM inscriptions i
        INNER JOIN eleves e ON e.id = i.eleve_id
        LEFT JOIN evaluations ev ON ev.inscription_id = i.id AND ev.matiere_id = :matiereId AND ev.periode_id = :periodeId
        WHERE i.classe_id = :classeId AND i.annee_id = :anneeId
        ORDER BY e.nom, e.prenom";

        $results = Database::executeQuery($pdo, $sql, [
            'periodeId' => $periodeId,
            'matiereId' => $matiereId,
            'classeId' => $classeId,
            'anneeId' => $anneeId
        ], false);

        return $results ;
    }

// public function saveNotesEleves( int $classeId, int $matiereId, int $periodeId, array $notesData ): void { 
//      $pdo = Database::connexionDB();

//         $sql = "INSERT INTO evaluations (inscription_id,matiere_id,periode_id,devoir1,devoir2,composition)
//                 VALUES (:inscription_id,:matiere_id,:periode_id,:devoir1,:devoir2,:composition)
//                 ON CONFLICT (inscription_id, matiere_id, periode_id)
//                 DO UPDATE SET devoir1 = EXCLUDED.devoir1, devoir2 = EXCLUDED.devoir2, composition = EXCLUDED.composition";

//         $pdo->beginTransaction();

//         try {

//             foreach ($notesData as $inscriptionId => $notes) {

//                 $inscriptionId = (int) $inscriptionId;
//                 if (!is_array($notes)) {
//                     continue;
//                 }

//                 $devoir1 = $notes['Devoir1'] ?? null;
//                 $devoir2 = $notes['Devoir2'] ?? null;
//                 $composition = $notes['Composition'] ?? null;

//                 $devoir1 = ($devoir1 !== '' && $devoir1 !== null && is_numeric($devoir1))? (float) $devoir1: null;
//                 $devoir2 = ($devoir2 !== '' && $devoir2 !== null && is_numeric($devoir2))? (float) $devoir2: null;
//                 $composition = ($composition !== '' && $composition !== null && is_numeric($composition))? (float) $composition: null;

//                 // Vérification des notes
//                 if (
//                     ($devoir1 !== null && ($devoir1 < 0 || $devoir1 > 20)) ||
//                     ($devoir2 !== null && ($devoir2 < 0 || $devoir2 > 20)) ||
//                     ($composition !== null && ($composition < 0 || $composition > 20))
//                 ) {
//                     continue;
//                 }

//                 Database::executeUpdate($pdo, $sql, [
//                     'inscription_id' => $inscriptionId,
//                     'matiere_id' => $matiereId,
//                     'periode_id' => $periodeId,
//                     'devoir1' => $devoir1,
//                     'devoir2' => $devoir2,
//                     'composition' => $composition
//                 ]);
//             }

//             $pdo->commit();
//         } catch (Exception $e) {

//             $pdo->rollBack();
//             throw $e;
//         }
//     }
}
