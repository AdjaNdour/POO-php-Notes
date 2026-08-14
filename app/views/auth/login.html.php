<?php $error = $viewData['error'] ?? null; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Connexion à DiangÉcole</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Manrope:wght@700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?php Helpers::asset("login.css"); ?>">
</head>
<body>

<div class="page">

  <!-- ================= LEFT PANEL ================= -->
  <section class="panel-left">
    <div>
      <div class="brand-card">
        <svg class="brand-logo" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M32 8L54 18L32 28L10 18L32 8Z" fill="#16324a"/>
          <path d="M18 24V38C18 38 24 44 32 44C40 44 46 38 46 38V24" stroke="#16324a" stroke-width="2.5" fill="none" stroke-linecap="round"/>
          <circle cx="32" cy="47" r="4" fill="#e0a83c"/>
          <path d="M12 44C16 40 20 38 24 40C22 44 18 47 12 44Z" fill="#3f8f5f"/>
          <path d="M52 44C48 40 44 38 40 40C42 44 46 47 52 44Z" fill="#2e6b8f"/>
          <rect x="20" y="46" width="24" height="10" rx="1.5" fill="#e0a83c" opacity="0.9"/>
          <rect x="20" y="46" width="24" height="3" fill="#16324a" opacity="0.8"/>
        </svg>
        <div class="brand-text">
          <div class="name">DiangÉcole</div>
          <div class="tagline">Gérer aujourd'hui, réussir demain.</div>
        </div>
      </div>

      <div class="hero-content">
        <span class="eyebrow-pill">ÉDUCATION · SÉNÉGAL</span>
        <h1 class="hero-title">
          <span class="light">Une école mieux</span><br>
          <span class="light">pilotée,</span><br>
          <span class="accent">une communauté</span><br>
          <span class="accent">rapprochée.</span>
        </h1>
        <p class="hero-desc">
          Administration, pédagogie et familles réunies dans un espace clair, fiable et profondément humain.
        </p>

        <div class="secure-box">
          <div class="secure-icon">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#a9e8c3" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M12 2L4 5v6c0 5.5 3.4 9.7 8 11 4.6-1.3 8-5.5 8-11V5l-8-3z"></path>
            </svg>
          </div>
          <div>
            <div class="title">Espace de démonstration sécurisé</div>
            <div class="sub">Aucune donnée réelle n'est utilisée.</div>
          </div>
        </div>
      </div>
    </div>

    <div class="panel-footer">Conçu pour les établissements sénégalais</div>
  </section>

  <!-- ================= RIGHT PANEL ================= -->
  <section class="panel-right">

    <a href="#" class="back-link">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <polyline points="15 18 9 12 15 6"></polyline>
      </svg>
      Retour au portail
    </a>

    <div class="eyebrow">RAVI DE VOUS REVOIR</div>
    <h1 class="title">Connexion à DiangÉcole</h1>
    <p class="subtitle">Choisissez un profil de démonstration ou saisissez vos identifiants.</p>

    <div class="profile-grid">
      <button class="profile-card" type="button">
        <div class="avatar c1">AN</div>
        <div>
          <div class="profile-role">Platform Admin</div>
          <div class="profile-sub">Pilotage de DiangÉcole</div>
        </div>
      </button>

      <button class="profile-card" type="button">
        <div class="avatar c2">MB</div>
        <div>
          <div class="profile-role">Group Admin</div>
          <div class="profile-sub">Groupe Scolaire Al Amal</div>
        </div>
      </button>

      <button class="profile-card" type="button">
        <div class="avatar c3">FS</div>
        <div>
          <div class="profile-role">Direction</div>
          <div class="profile-sub">CEM Al Amal</div>
        </div>
      </button>

      <button class="profile-card" type="button">
        <div class="avatar c4">ID</div>
        <div>
          <div class="profile-role">Enseignant</div>
          <div class="profile-sub">Mathématiques · CEM Al Amal</div>
        </div>
      </button>

      <button class="profile-card" type="button">
        <div class="avatar c5">MF</div>
        <div>
          <div class="profile-role">Comptable</div>
          <div class="profile-sub">Finance du groupe Al Amal</div>
        </div>
      </button>

      <button class="profile-card" type="button">
        <div class="avatar c6">OS</div>
        <div>
          <div class="profile-role">Vie scolaire</div>
          <div class="profile-sub">Assiduité · CEM Al Amal</div>
        </div>
      </button>

      <button class="profile-card" type="button">
        <div class="avatar c7">MF</div>
        <div>
          <div class="profile-role">Parent</div>
          <div class="profile-sub">Awa &amp; Moussa Fall</div>
        </div>
      </button>
    </div>

    <?php if ($error): ?>
      <div style="background-color: #fee2e2; border: 1px solid #f87171; color: #991b1b; padding: 12px; border-radius: 8px; margin-bottom: 16px; font-size: 14px;">
        <?= htmlspecialchars($error) ?>
      </div>
    <?php endif; ?>

    <form method="POST" action="<?php Helpers::pathUrl('login'); ?>">
      <label class="field-label" for="email">Adresse email</label>
      <div class="input-wrap">
        <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
          <circle cx="12" cy="7" r="4"></circle>
        </svg>
        <input name="email" type="email" id="email" placeholder="vous@etablissement.sn">
      </div>

      <div class="row-between">
        <label class="field-label" for="password" style="margin-bottom:0;">Mot de passe</label>
        <a href="#" class="forgot">Mot de passe oublié ?</a>
      </div>
      <div class="input-wrap">
        <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M12 2L4 5v6c0 5.5 3.4 9.7 8 11 4.6-1.3 8-5.5 8-11V5l-8-3z"></path>
        </svg>
        <input name="password" type="password" id="password" placeholder="Votre mot de passe">
        <svg class="icon eye" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
          <circle cx="12" cy="12" r="3"></circle>
        </svg>
      </div>

      <div class="remember-row">
        <input type="checkbox" id="remember" checked>
        <label for="remember">Rester connecté sur cet appareil</label>
      </div>

      <button class="btn-submit" type="submit">
        Se connecter
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
          <line x1="5" y1="12" x2="19" y2="12"></line>
          <polyline points="12 5 19 12 12 19"></polyline>
        </svg>
      </button>
    </form>

    <p class="demo-note"><span class="check">✓</span>Tous les comptes utilisent le mot de passe <strong>demo1234</strong></p>

  </section>

</div>

</body>
</html>