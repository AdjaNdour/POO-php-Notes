<?php

require_once PATHBASE . "/app/core/Controller.php";
require_once PATHBASE . "/app/models/noteModel.php";
require_once PATHBASE . "/app/models/anneeModel.php";

class NoteController extends Controller
{
    private NoteModel $noteModel;
    private AnneeModel $anneeModel;

    public function __construct()
    {
        $this->noteModel = new NoteModel();
        $this->anneeModel = new AnneeModel();
    }

    public function acceuil(): void
    {
        $classes  = Database::getAllTable("classes");
        $matieres = Database::getAllTable("matieres");
        $periodes = Database::getAllTable("periodes");
        $anneEnCours = $this->anneeModel->getAnneEnCours();

        SessionManager::saveData("annee", $anneEnCours["id"] ?? null);

        $moyenneClasse = 0;
        $notesEleves = [];

        $anneeId = SessionManager::getData("annee");

        if ($_SERVER["REQUEST_METHOD"] == "POST") {

            $classeId  = (int) ($_POST["classe_id"] ?? 0);
            $matiereId = (int) ($_POST["matiere_id"] ?? 0);
            $periodeId = (int) ($_POST["periode_id"] ?? 0);

            if ($classeId > 0 && $matiereId > 0 && $periodeId > 0) {
                $moyenneClasse = (float) $this->noteModel->getMoyenneClasse($classeId, $matiereId, $periodeId, $anneeId);
                $notesEleves = $this->noteModel->getNotesByFilter($classeId, $matiereId, $periodeId, $anneeId);
            }
        }

        $this->renderView('notes/notes', [
           "classes" => $classes,
           "matieres" => $matieres,
           "periodes" => $periodes,
           "moyenneClasse" => $moyenneClasse,
           "notesEleves" => $notesEleves,
           "anneEnCours" => $anneEnCours,
        ]);
    }
}
