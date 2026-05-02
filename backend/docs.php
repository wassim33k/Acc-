<?php
/**
 * Documentation API - Tournament Manager
 * Style: Dark & Minimal
 */
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>API Docs – Tournament Manager</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, sans-serif;
            background: #0d0d0d;
            color: #e0e0e0;
            line-height: 1.6;
        }

        a { color: #888; text-decoration: none; }
        a:hover { color: #fff; }

        code {
            font-family: 'SF Mono', 'Fira Code', 'Consolas', monospace;
            background: #1a1a1a;
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 0.9em;
            color: #aaa;
        }

        /* Header */
        header {
            border-bottom: 1px solid #222;
            padding: 40px 20px;
            text-align: center;
        }

        header h1 {
            font-size: 2rem;
            font-weight: 300;
            color: #fff;
            letter-spacing: -0.5px;
        }

        header p {
            color: #666;
            margin-top: 10px;
            font-size: 0.95rem;
        }

        /* Main */
        main {
            max-width: 900px;
            margin: 0 auto;
            padding: 40px 20px;
        }

        /* Section */
        section {
            margin-bottom: 50px;
        }

        section > h2 {
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: #555;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 1px solid #1a1a1a;
        }

        /* Auth Info Box */
        .info-box {
            background: #111;
            border: 1px solid #222;
            border-radius: 6px;
            padding: 20px;
            margin-bottom: 30px;
        }

        .info-box h3 {
            font-size: 0.9rem;
            color: #fff;
            margin-bottom: 12px;
            font-weight: 500;
        }

        .info-box p {
            color: #777;
            font-size: 0.85rem;
            margin-bottom: 15px;
        }

        .code-block {
            background: #0a0a0a;
            border: 1px solid #1a1a1a;
            border-radius: 4px;
            padding: 15px;
            font-family: 'SF Mono', 'Fira Code', monospace;
            font-size: 0.85rem;
            color: #888;
            overflow-x: auto;
        }

        /* Endpoints */
        .endpoint {
            background: #111;
            border: 1px solid #1a1a1a;
            border-radius: 6px;
            margin-bottom: 12px;
            overflow: hidden;
        }

        .endpoint-header {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 18px;
            cursor: pointer;
            transition: background 0.2s;
        }

        .endpoint-header:hover {
            background: #151515;
        }

        .method {
            font-family: 'SF Mono', monospace;
            font-size: 0.7rem;
            font-weight: 600;
            padding: 4px 8px;
            border-radius: 3px;
            min-width: 55px;
            text-align: center;
        }

        .method.get { background: #1a3a5c; color: #61affe; }
        .method.post { background: #1a3d2e; color: #49cc90; }
        .method.put { background: #3d2f1a; color: #fca130; }
        .method.delete { background: #3d1a1a; color: #f93e3e; }

        .endpoint-url {
            font-family: 'SF Mono', monospace;
            font-size: 0.85rem;
            color: #ccc;
            flex: 1;
        }

        .badge {
            font-size: 0.65rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 3px 8px;
            border-radius: 3px;
        }

        .badge.auth { background: #2a1a1a; color: #e57373; }
        .badge.public { background: #1a2a1a; color: #81c784; }

        .endpoint-body {
            padding: 0 18px 18px;
            border-top: 1px solid #1a1a1a;
            display: none;
        }

        .endpoint.open .endpoint-body {
            display: block;
        }

        .endpoint-desc {
            color: #666;
            font-size: 0.85rem;
            padding-top: 15px;
        }

        .endpoint-desc strong {
            color: #888;
            font-weight: 500;
        }

        /* Quick Start */
        .quick-start {
            background: #111;
            border: 1px solid #222;
            border-radius: 6px;
            padding: 25px;
            margin-bottom: 30px;
        }

        .quick-start h3 {
            font-size: 0.9rem;
            color: #fff;
            margin-bottom: 20px;
        }

        .step {
            margin-bottom: 20px;
            padding-left: 20px;
            border-left: 2px solid #333;
        }

        .step:last-child { margin-bottom: 0; }

        .step-title {
            font-size: 0.75rem;
            color: #666;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 8px;
        }

        .step .code-block {
            margin-top: 8px;
        }

        /* Table */
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.85rem;
        }

        th, td {
            padding: 10px 12px;
            text-align: left;
            border-bottom: 1px solid #1a1a1a;
        }

        th {
            color: #555;
            font-weight: 500;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        td { color: #888; }
        td code { background: #0a0a0a; }

        /* Footer */
        footer {
            text-align: center;
            padding: 40px 20px;
            color: #333;
            font-size: 0.8rem;
            border-top: 1px solid #1a1a1a;
        }
    </style>
</head>
<body>

<header>
    <h1>Tournament Manager API</h1>
    <p>Documentation v1.0</p>
</header>

<main>

    <!-- Auth Info -->
    <section>
        <h2>Authentification</h2>
        
        <div class="info-box">
            <h3>JWT Bearer Token</h3>
            <p>Toutes les routes protégées nécessitent un token JWT dans l'en-tête Authorization.</p>
            <div class="code-block">Authorization: Bearer &lt;token&gt;</div>
        </div>

        <div class="quick-start">
            <h3>Démarrage rapide</h3>
            
            <div class="step">
                <div class="step-title">1. Inscription</div>
                <code>POST /api/v1/auth/register</code>
                <div class="code-block">{ "email": "user@test.com", "password": "secret", "name": "User" }</div>
            </div>
            
            <div class="step">
                <div class="step-title">2. Connexion</div>
                <code>POST /api/v1/auth/login</code>
                <div class="code-block">{ "email": "user@test.com", "password": "secret" }</div>
                <p style="color: #666; font-size: 0.85rem; margin-top: 8px;">→ Retourne <code>access_token</code> (1h) + <code>refresh_token</code> (7 jours)</p>
            </div>
            
            <div class="step">
                <div class="step-title">3. Utiliser le token</div>
                <div class="code-block">Authorization: Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...</div>
            </div>

            <div class="step">
                <div class="step-title">4. Rafraîchir le token (quand access_token expire)</div>
                <code>POST /api/v1/auth/refresh</code>
                <div class="code-block">{ "refresh_token": "votre_refresh_token" }</div>
            </div>
        </div>
    </section>

    <!-- Auth Endpoints -->
    <section>
        <h2>Auth</h2>
        
        <div class="endpoint">
            <div class="endpoint-header" onclick="this.parentElement.classList.toggle('open')">
                <span class="method post">POST</span>
                <span class="endpoint-url">/api/v1/auth/register</span>
                <span class="badge public">public</span>
            </div>
            <div class="endpoint-body">
                <p class="endpoint-desc">Inscription d'un nouvel utilisateur.<br><strong>Body:</strong> <code>{ "email", "password", "name" }</code></p>
            </div>
        </div>

        <div class="endpoint">
            <div class="endpoint-header" onclick="this.parentElement.classList.toggle('open')">
                <span class="method post">POST</span>
                <span class="endpoint-url">/api/v1/auth/login</span>
                <span class="badge public">public</span>
            </div>
            <div class="endpoint-body">
                <p class="endpoint-desc">Connexion utilisateur.<br><strong>Body:</strong> <code>{ "email", "password" }</code></p>
            </div>
        </div>

        <div class="endpoint">
            <div class="endpoint-header" onclick="this.parentElement.classList.toggle('open')">
                <span class="method post">POST</span>
                <span class="endpoint-url">/api/v1/auth/token</span>
                <span class="badge public">public</span>
            </div>
            <div class="endpoint-body">
                <p class="endpoint-desc">Génération de token OAuth2.<br><strong>Body:</strong> <code>{ "username", "password" }</code></p>
            </div>
        </div>

        <div class="endpoint">
            <div class="endpoint-header" onclick="this.parentElement.classList.toggle('open')">
                <span class="method post">POST</span>
                <span class="endpoint-url">/api/v1/auth/refresh</span>
                <span class="badge public">public</span>
            </div>
            <div class="endpoint-body">
                <p class="endpoint-desc">Rafraîchir le token d'accès avec un refresh token.<br><strong>Body:</strong> <code>{ "refresh_token" }</code><br><strong>Retourne:</strong> Nouveau access_token (1h)</p>
            </div>
        </div>

        <div class="endpoint">
            <div class="endpoint-header" onclick="this.parentElement.classList.toggle('open')">
                <span class="method get">GET</span>
                <span class="endpoint-url">/api/v1/auth/me</span>
                <span class="badge auth">auth</span>
            </div>
            <div class="endpoint-body">
                <p class="endpoint-desc">Informations de l'utilisateur connecté.</p>
            </div>
        </div>
    </section>

    <!-- Users -->
    <section>
        <h2>Users</h2>
        
        <div class="endpoint">
            <div class="endpoint-header" onclick="this.parentElement.classList.toggle('open')">
                <span class="method get">GET</span>
                <span class="endpoint-url">/api/v1/user</span>
                <span class="badge auth">auth</span>
            </div>
            <div class="endpoint-body">
                <p class="endpoint-desc">Liste tous les utilisateurs.</p>
            </div>
        </div>

        <div class="endpoint">
            <div class="endpoint-header" onclick="this.parentElement.classList.toggle('open')">
                <span class="method get">GET</span>
                <span class="endpoint-url">/api/v1/user/{id}</span>
                <span class="badge auth">auth</span>
            </div>
            <div class="endpoint-body">
                <p class="endpoint-desc">Récupère un utilisateur par ID.</p>
            </div>
        </div>

        <div class="endpoint">
            <div class="endpoint-header" onclick="this.parentElement.classList.toggle('open')">
                <span class="method get">GET</span>
                <span class="endpoint-url">/api/v1/users/{userId}/password</span>
                <span class="badge auth">auth</span>
            </div>
            <div class="endpoint-body">
                <p class="endpoint-desc">Récupère le mot de passe d'un utilisateur.</p>
            </div>
        </div>

        <div class="endpoint">
            <div class="endpoint-header" onclick="this.parentElement.classList.toggle('open')">
                <span class="method post">POST</span>
                <span class="endpoint-url">/api/v1/user</span>
                <span class="badge auth">auth</span>
            </div>
            <div class="endpoint-body">
                <p class="endpoint-desc">Crée un utilisateur.<br><strong>Body:</strong> <code>{ "email", "username", "password" }</code></p>
            </div>
        </div>

        <div class="endpoint">
            <div class="endpoint-header" onclick="this.parentElement.classList.toggle('open')">
                <span class="method put">PUT</span>
                <span class="endpoint-url">/api/v1/user/{id}</span>
                <span class="badge auth">auth</span>
            </div>
            <div class="endpoint-body">
                <p class="endpoint-desc">Modifie un utilisateur.<br><strong>Body:</strong> <code>{ "email", "username", "password" }</code></p>
            </div>
        </div>

        <div class="endpoint">
            <div class="endpoint-header" onclick="this.parentElement.classList.toggle('open')">
                <span class="method delete">DELETE</span>
                <span class="endpoint-url">/api/v1/user/{id}</span>
                <span class="badge auth">auth</span>
            </div>
            <div class="endpoint-body">
                <p class="endpoint-desc">Supprime un utilisateur.</p>
            </div>
        </div>
    </section>

    <!-- Tournaments -->
    <section>
        <h2>Tournaments</h2>
        
        <div class="endpoint">
            <div class="endpoint-header" onclick="this.parentElement.classList.toggle('open')">
                <span class="method get">GET</span>
                <span class="endpoint-url">/api/v1/tournaments</span>
                <span class="badge auth">auth</span>
            </div>
            <div class="endpoint-body">
                <p class="endpoint-desc">Liste tous les tournois.</p>
            </div>
        </div>

        <div class="endpoint">
            <div class="endpoint-header" onclick="this.parentElement.classList.toggle('open')">
                <span class="method get">GET</span>
                <span class="endpoint-url">/api/v1/tournaments/{id}</span>
                <span class="badge auth">auth</span>
            </div>
            <div class="endpoint-body">
                <p class="endpoint-desc">Récupère un tournoi par ID.</p>
            </div>
        </div>

        <div class="endpoint">
            <div class="endpoint-header" onclick="this.parentElement.classList.toggle('open')">
                <span class="method post">POST</span>
                <span class="endpoint-url">/api/v1/tournaments</span>
                <span class="badge auth">auth</span>
            </div>
            <div class="endpoint-body">
                <p class="endpoint-desc">Crée un tournoi.<br><strong>Body:</strong> <code>{ "tournamentName", "game", "status", "idUser" }</code></p>
            </div>
        </div>

        <div class="endpoint">
            <div class="endpoint-header" onclick="this.parentElement.classList.toggle('open')">
                <span class="method put">PUT</span>
                <span class="endpoint-url">/api/v1/tournaments/{id}</span>
                <span class="badge auth">auth</span>
            </div>
            <div class="endpoint-body">
                <p class="endpoint-desc">Modifie un tournoi.</p>
            </div>
        </div>

        <div class="endpoint">
            <div class="endpoint-header" onclick="this.parentElement.classList.toggle('open')">
                <span class="method delete">DELETE</span>
                <span class="endpoint-url">/api/v1/tournaments/{id}</span>
                <span class="badge auth">auth</span>
            </div>
            <div class="endpoint-body">
                <p class="endpoint-desc">Supprime un tournoi.</p>
            </div>
        </div>

        <div class="endpoint">
            <div class="endpoint-header" onclick="this.parentElement.classList.toggle('open')">
                <span class="method get">GET</span>
                <span class="endpoint-url">/api/v1/tournaments/{id}/teams</span>
                <span class="badge auth">auth</span>
            </div>
            <div class="endpoint-body">
                <p class="endpoint-desc">Liste les équipes d'un tournoi.</p>
            </div>
        </div>

        <div class="endpoint">
            <div class="endpoint-header" onclick="this.parentElement.classList.toggle('open')">
                <span class="method get">GET</span>
                <span class="endpoint-url">/api/v1/tournaments/{id}/rounds</span>
                <span class="badge auth">auth</span>
            </div>
            <div class="endpoint-body">
                <p class="endpoint-desc">Liste les rounds d'un tournoi.</p>
            </div>
        </div>

        <div class="endpoint">
            <div class="endpoint-header" onclick="this.parentElement.classList.toggle('open')">
                <span class="method get">GET</span>
                <span class="endpoint-url">/api/v1/tournaments/{id}/matches</span>
                <span class="badge auth">auth</span>
            </div>
            <div class="endpoint-body">
                <p class="endpoint-desc">Liste les matchs d'un tournoi.</p>
            </div>
        </div>

        <div class="endpoint">
            <div class="endpoint-header" onclick="this.parentElement.classList.toggle('open')">
                <span class="method put">PUT</span>
                <span class="endpoint-url">/api/v1/tournaments/{id}/team/{teamId}</span>
                <span class="badge auth">auth</span>
            </div>
            <div class="endpoint-body">
                <p class="endpoint-desc">Modifie une équipe dans un tournoi.<br><strong>Body:</strong> <code>{ "nameTeam" }</code></p>
            </div>
        </div>

        <div class="endpoint">
            <div class="endpoint-header" onclick="this.parentElement.classList.toggle('open')">
                <span class="method delete">DELETE</span>
                <span class="endpoint-url">/api/v1/tournaments/{id}/team/{teamId}</span>
                <span class="badge auth">auth</span>
            </div>
            <div class="endpoint-body">
                <p class="endpoint-desc">Supprime une équipe d'un tournoi.</p>
            </div>
        </div>

        <div class="endpoint">
            <div class="endpoint-header" onclick="this.parentElement.classList.toggle('open')">
                <span class="method put">PUT</span>
                <span class="endpoint-url">/api/v1/tournaments/{id}/match/{matchId}/point</span>
                <span class="badge auth">auth</span>
            </div>
            <div class="endpoint-body">
                <p class="endpoint-desc">Modifie les points d'un match.<br><strong>Body:</strong> <code>{ "teamId", "teamPoint" }</code></p>
            </div>
        </div>
    </section>

    <!-- Teams -->
    <section>
        <h2>Teams</h2>
        
        <div class="endpoint">
            <div class="endpoint-header" onclick="this.parentElement.classList.toggle('open')">
                <span class="method get">GET</span>
                <span class="endpoint-url">/api/v1/teams</span>
                <span class="badge auth">auth</span>
            </div>
            <div class="endpoint-body">
                <p class="endpoint-desc">Liste toutes les équipes.</p>
            </div>
        </div>

        <div class="endpoint">
            <div class="endpoint-header" onclick="this.parentElement.classList.toggle('open')">
                <span class="method get">GET</span>
                <span class="endpoint-url">/api/v1/teams/{id}</span>
                <span class="badge auth">auth</span>
            </div>
            <div class="endpoint-body">
                <p class="endpoint-desc">Récupère une équipe par ID.</p>
            </div>
        </div>

        <div class="endpoint">
            <div class="endpoint-header" onclick="this.parentElement.classList.toggle('open')">
                <span class="method post">POST</span>
                <span class="endpoint-url">/api/v1/teams</span>
                <span class="badge auth">auth</span>
            </div>
            <div class="endpoint-body">
                <p class="endpoint-desc">Crée une équipe.<br><strong>Body:</strong> <code>{ "nameTeam", "points", "image", "idTournament" }</code></p>
            </div>
        </div>

        <div class="endpoint">
            <div class="endpoint-header" onclick="this.parentElement.classList.toggle('open')">
                <span class="method put">PUT</span>
                <span class="endpoint-url">/api/v1/teams/{id}</span>
                <span class="badge auth">auth</span>
            </div>
            <div class="endpoint-body">
                <p class="endpoint-desc">Modifie une équipe.</p>
            </div>
        </div>

        <div class="endpoint">
            <div class="endpoint-header" onclick="this.parentElement.classList.toggle('open')">
                <span class="method delete">DELETE</span>
                <span class="endpoint-url">/api/v1/teams/{id}</span>
                <span class="badge auth">auth</span>
            </div>
            <div class="endpoint-body">
                <p class="endpoint-desc">Supprime une équipe.</p>
            </div>
        </div>
    </section>

    <!-- Rounds -->
    <section>
        <h2>Rounds</h2>
        
        <div class="endpoint">
            <div class="endpoint-header" onclick="this.parentElement.classList.toggle('open')">
                <span class="method get">GET</span>
                <span class="endpoint-url">/api/v1/rounds</span>
                <span class="badge auth">auth</span>
            </div>
            <div class="endpoint-body">
                <p class="endpoint-desc">Liste tous les rounds.</p>
            </div>
        </div>

        <div class="endpoint">
            <div class="endpoint-header" onclick="this.parentElement.classList.toggle('open')">
                <span class="method get">GET</span>
                <span class="endpoint-url">/api/v1/rounds/{id}</span>
                <span class="badge auth">auth</span>
            </div>
            <div class="endpoint-body">
                <p class="endpoint-desc">Récupère un round par ID.</p>
            </div>
        </div>

        <div class="endpoint">
            <div class="endpoint-header" onclick="this.parentElement.classList.toggle('open')">
                <span class="method post">POST</span>
                <span class="endpoint-url">/api/v1/rounds</span>
                <span class="badge auth">auth</span>
            </div>
            <div class="endpoint-body">
                <p class="endpoint-desc">Crée un round.<br><strong>Body:</strong> <code>{ "nameRound", "idTournament" }</code></p>
            </div>
        </div>

        <div class="endpoint">
            <div class="endpoint-header" onclick="this.parentElement.classList.toggle('open')">
                <span class="method put">PUT</span>
                <span class="endpoint-url">/api/v1/rounds/{id}</span>
                <span class="badge auth">auth</span>
            </div>
            <div class="endpoint-body">
                <p class="endpoint-desc">Modifie un round.</p>
            </div>
        </div>

        <div class="endpoint">
            <div class="endpoint-header" onclick="this.parentElement.classList.toggle('open')">
                <span class="method delete">DELETE</span>
                <span class="endpoint-url">/api/v1/rounds/{id}</span>
                <span class="badge auth">auth</span>
            </div>
            <div class="endpoint-body">
                <p class="endpoint-desc">Supprime un round.</p>
            </div>
        </div>
    </section>

    <!-- Matches -->
    <section>
        <h2>Matches</h2>
        
        <div class="endpoint">
            <div class="endpoint-header" onclick="this.parentElement.classList.toggle('open')">
                <span class="method get">GET</span>
                <span class="endpoint-url">/api/v1/match</span>
                <span class="badge auth">auth</span>
            </div>
            <div class="endpoint-body">
                <p class="endpoint-desc">Liste tous les matchs.</p>
            </div>
        </div>

        <div class="endpoint">
            <div class="endpoint-header" onclick="this.parentElement.classList.toggle('open')">
                <span class="method get">GET</span>
                <span class="endpoint-url">/api/v1/match/{id}</span>
                <span class="badge auth">auth</span>
            </div>
            <div class="endpoint-body">
                <p class="endpoint-desc">Récupère un match par ID.</p>
            </div>
        </div>

        <div class="endpoint">
            <div class="endpoint-header" onclick="this.parentElement.classList.toggle('open')">
                <span class="method post">POST</span>
                <span class="endpoint-url">/api/v1/match</span>
                <span class="badge auth">auth</span>
            </div>
            <div class="endpoint-body">
                <p class="endpoint-desc">Crée un match.<br><strong>Body:</strong> <code>{ "idTeam1", "idTeam2", "pointsTeam1", "pointsTeam2", "idRound" }</code></p>
            </div>
        </div>

        <div class="endpoint">
            <div class="endpoint-header" onclick="this.parentElement.classList.toggle('open')">
                <span class="method put">PUT</span>
                <span class="endpoint-url">/api/v1/match/{id}</span>
                <span class="badge auth">auth</span>
            </div>
            <div class="endpoint-body">
                <p class="endpoint-desc">Modifie un match.</p>
            </div>
        </div>

        <div class="endpoint">
            <div class="endpoint-header" onclick="this.parentElement.classList.toggle('open')">
                <span class="method delete">DELETE</span>
                <span class="endpoint-url">/api/v1/match/{id}</span>
                <span class="badge auth">auth</span>
            </div>
            <div class="endpoint-body">
                <p class="endpoint-desc">Supprime un match.</p>
            </div>
        </div>
    </section>

    <!-- Schema -->
    <section>
        <h2>Schema Reference</h2>
        
        <div class="info-box">
            <h3>Database Fields</h3>
            <table>
                <thead>
                    <tr>
                        <th>Table</th>
                        <th>Field</th>
                        <th>Type</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>user</td><td><code>idUser</code></td><td>int</td></tr>
                    <tr><td>user</td><td><code>email</code></td><td>string</td></tr>
                    <tr><td>user</td><td><code>username</code></td><td>string</td></tr>
                    <tr><td>user</td><td><code>password</code></td><td>string</td></tr>
                    <tr><td>tournament</td><td><code>idTournament</code></td><td>int</td></tr>
                    <tr><td>tournament</td><td><code>tournamentName</code></td><td>string</td></tr>
                    <tr><td>tournament</td><td><code>game</code></td><td>string</td></tr>
                    <tr><td>tournament</td><td><code>status</code></td><td>enum</td></tr>
                    <tr><td>tournament</td><td><code>idUser</code></td><td>int (FK)</td></tr>
                    <tr><td>team</td><td><code>idTeam</code></td><td>int</td></tr>
                    <tr><td>team</td><td><code>nameTeam</code></td><td>string</td></tr>
                    <tr><td>team</td><td><code>points</code></td><td>int</td></tr>
                    <tr><td>team</td><td><code>idTournament</code></td><td>int (FK)</td></tr>
                    <tr><td>round</td><td><code>idRound</code></td><td>int</td></tr>
                    <tr><td>round</td><td><code>nameRound</code></td><td>string</td></tr>
                    <tr><td>round</td><td><code>idTournament</code></td><td>int (FK)</td></tr>
                    <tr><td>match</td><td><code>idMatch</code></td><td>int</td></tr>
                    <tr><td>match</td><td><code>idTeam1</code></td><td>int (FK)</td></tr>
                    <tr><td>match</td><td><code>idTeam2</code></td><td>int (FK)</td></tr>
                    <tr><td>match</td><td><code>pointsTeam1</code></td><td>int</td></tr>
                    <tr><td>match</td><td><code>pointsTeam2</code></td><td>int</td></tr>
                    <tr><td>match</td><td><code>idRound</code></td><td>int (FK)</td></tr>
                </tbody>
            </table>
        </div>
    </section>

</main>

<footer>
    Tournament Manager API &copy; 2026
</footer>

</body>
</html>
