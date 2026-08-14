<?php
$classes = $viewData['classes'] ?? [];
$matieres = $viewData['matieres'] ?? [];
$periodes = $viewData['periodes'] ?? [];
$moyenneClasse = $viewData['moyenneClasse'] ?? 0;
$notesEleves = $viewData['notesEleves'] ?? [];
$anneEnCours = $viewData['anneEnCours'] ?? '';
$user = SessionManager::getData(KEY_USERCONNECT) ?? [];
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Saisie des notes — Groupe Scolaire Al Amal</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php Helpers::asset("notes.css"); ?>">

</head>

<body>

    <header class="topbar">
        <div class="brand">GROUPE SCOLAIRE AL AMAL</div>
        <div class="top-right">
            <div class="year-pill"><span class="dot"></span><?= $anneEnCours['nom'] ?></div>
            <button class="icon-btn" aria-label="Notifications">
                <span class="badge-dot"></span>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9" />
                    <path d="M13.73 21a2 2 0 0 1-3.46 0" />
                </svg>
            </button>
            <div class="user">
                <div class="avatar-user">FS</div>
                <div class="user-meta">
                    <div class="user-name"><?= $user['nom'] . " " . $user['prenom']  ?></div>
                    <div class="user-role"><?= $user['nomrole'] ?></div>
                </div>
                <svg class="chev" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="6 9 12 15 18 9" />
                </svg>
            </div>
            <a href="<?php Helpers::pathUrl('logout'); ?>" style="text-decoration: none; background-color:red;" class="btn btn-primary" type="submit" form="formNotes" name="btnAction" value="enregistrer">
                Deconnexion
            </a>
        </div>
    </header>

    <div class="page">

        <div class="hero">
            <div>
                <div class="eyebrow">PÉDAGOGIE</div>
                <h1 class="title">Saisie des notes</h1>
                <p class="subtitle">Une grille simple, rapide et contrôlée. Les moyennes sont recalculées instantanément.</p>
            </div>
            <div class="hero-actions">
                <button class="btn btn-ghost" id="importBtn">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                        <polyline points="7 10 12 15 17 10" />
                        <line x1="12" y1="15" x2="12" y2="3" />
                    </svg>
                    Importer
                </button>
                <button class="btn btn-primary" id="saveBtn">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="20 6 9 17 4 12" />
                    </svg>
                    Enregistrer
                </button>
            </div>
        </div>

        <form method="POST" action="<?php Helpers::pathUrl('notes'); ?>" class="filters-card" id="filtersCard">
            <div class="field">
                <label for="classe">Classe</label>
                <div class="select-wrap">
                    <select id="classe" name="classe_id">

                        <?php foreach ($classes as $classe): ?>
                            <option value="<?= $classe['id'] ?>"> <?= $classe['nomclasse'] ?> </option>
                        <?php endforeach; ?>
                    </select>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="6 9 12 15 18 9" />
                    </svg>
                </div>
            </div>

            <div class="field">
                <label for="matiere">Matière</label>
                <div class="select-wrap">
                    <select id="matiere" name="matiere_id">

                        <?php foreach ($matieres as $matiere): ?>
                            <option value="<?= $matiere['id'] ?>"> <?= $matiere['nommatiere'] ?> </option>
                        <?php endforeach; ?>
                    </select>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="6 9 12 15 18 9" />
                    </svg>
                </div>
            </div>

            <div class="field">
                <label for="periode">Période</label>
                <div class="select-wrap">
                    <select id="periode" name="periode_id">

                        <?php foreach ($periodes as $periode): ?>
                            <option value="<?= $periode['id'] ?>"> <?= $periode['nomperiode'] ?> </option>
                        <?php endforeach; ?>
                    </select>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="6 9 12 15 18 9" />
                    </svg>
                </div>
            </div>

            <div class="field validate-field">
                <label for="validateBtn">Filtrer</label>
                <button class="btn btn-validate" id="validateBtn" type="submit">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="20 6 9 17 4 12" />
                    </svg>
                    Filtrer
                </button>
            </div>

            <div class="divider"></div>

            <div class="stat">
                <div class="stat-label">Moyenne de classe</div>
                <div class="stat-value"><?= $moyenneClasse ?><span>/20</span></div>
            </div>
        </form>
        <div class="table-card">
            <table>
                <thead>
                    <tr>
                        <th class="num">Élève</th>
                        <th class="num">Devoir 1 /20</th>
                        <th class="num">Devoir 2 /20</th>
                        <th class="num">Composition /20</th>
                        <th class="num">Moyenne</th>
                        <th class="num">Appréciation</th>
                    </tr>
                </thead>
                <tbody id="tbody">
                    <?php foreach ($notesEleves as $index => $note): ?>
                        <tr>
                            <td>
                                <div class="eleve-cell">
                                    <div class="idx"><?= $note["id"]  ?></div>
                                    <div class="avatar"><?= $note["prenom"][0] ?></div>
                                    <div>
                                        <div class="eleve-name"><?= $note["nomcomplet"]  ?></div>
                                        <div class="eleve-id"><?= $note["matricule"]  ?></div>
                                    </div>
                                </div>
                            </td>
                            <td><input class="grade-input" type="number" min="0" max="20" step="0.5" value="<?= $note["devoir1"]  ?>" name="devoir1"></td>
                            <td><input class="grade-input" type="number" min="0" max="20" step="0.5" value="<?= $note["devoir2"]  ?>" name="devoir2"></td>
                            <td><input class="grade-input comp" type="number" min="0" max="20" step="0.5" value="<?= $note["composition"]  ?>" name="composition"></td>
                            <td><span class="moyenne-val"><?= $note["moyenne"]  ?></span></td>
                            <td><span class="pill"><span class="pdot"></span><?= $note["appreciation"]  ?></span></td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="6">Navigation clavier disponible · valeurs limitées de 0 à 20</td>
                    </tr>
                </tfoot>
            </table>
        </div>

    </div>

    <div class="toast" id="toast">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
            <polyline points="20 6 9 17 4 12" />
        </svg>
        <span id="toastText">Enregistré</span>
    </div>



</body>

</html>