<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier Client</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f0f2f5;
            color: #333;
        }

        header {
            background: linear-gradient(135deg, #1a252f, #2c3e50);
            color: white;
            padding: 18px 32px;
            display: flex;
            align-items: center;
            gap: 16px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.2);
        }

        .logo {
            width: 46px;
            height: 46px;
            background: #f39c12;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            flex-shrink: 0;
            box-shadow: 0 2px 6px rgba(243,156,18,0.5);
        }

        .header-text h1 {
            font-size: 1.2rem;
            font-weight: 700;
            letter-spacing: 0.5px;
        }

        .header-text span {
            font-size: 0.78rem;
            color: #95a5a6;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .container {
            max-width: 600px;
            margin: 40px auto;
            padding: 0 16px;
        }

        .card {
            background: white;
            border-radius: 10px;
            padding: 28px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        }

        .card h2 {
            margin-bottom: 22px;
            font-size: 1.1rem;
            color: #2c3e50;
            border-left: 4px solid #f39c12;
            padding-left: 10px;
        }

        .form-group {
            margin-bottom: 14px;
        }

        .form-group label {
            display: block;
            font-size: 0.85rem;
            color: #666;
            margin-bottom: 5px;
        }

        .form-group input {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 0.95rem;
            transition: border 0.2s;
        }

        .form-group input:focus {
            outline: none;
            border-color: #f39c12;
        }

        .btn-row {
            display: flex;
            gap: 10px;
            margin-top: 20px;
            flex-wrap: wrap;
        }

        .btn-save {
            padding: 10px 24px;
            background: #f39c12;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 0.95rem;
            cursor: pointer;
            transition: background 0.2s;
        }

        .btn-save:hover { background: #d68910; }

        .btn-cancel {
            padding: 10px 24px;
            background: #ecf0f1;
            color: #555;
            border-radius: 6px;
            text-decoration: none;
            font-size: 0.95rem;
            transition: background 0.2s;
        }

        .btn-cancel:hover { background: #dde1e3; }

        @media (max-width: 480px) {
            .btn-row { flex-direction: column; }
            .btn-save, .btn-cancel { width: 100%; text-align: center; }
        }
    </style>
</head>
<body>

<header>
    <div class="logo">✏️</div>
    <div class="header-text">
        <h1>Modifier un Client</h1>
        <span>Administration — Mise à jour des informations</span>
    </div>
</header>

<div class="container">
    <div class="card">
        <h2>✏️ Modifier : {{ $client->nom }}</h2>

        <form action="{{ route('clients.update', $client->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Nom complet</label>
                <input type="text" name="nom" value="{{ $client->nom }}" required>
            </div>
            <div class="form-group">
                <label>Téléphone</label>
                <input type="text" name="telephone" value="{{ $client->telephone }}" required>
            </div>
            <div class="form-group">
                <label>Adresse</label>
                <input type="text" name="adresse" value="{{ $client->adresse }}" required>
            </div>
            <div class="form-group">
                <label>Ville</label>
                <input type="text" name="ville" value="{{ $client->ville }}" required>
            </div>
            <div class="form-group">
                <label>Code Postal</label>
                <input type="text" name="code_postale" value="{{ $client->code_postale }}" required>
            </div>
            <div class="form-group">
                <label>Pays</label>
                <input type="text" name="pays" value="{{ $client->pays }}" required>
            </div>

            <div class="btn-row">
                <button type="submit" class="btn-save">💾 Enregistrer</button>
                <a href="{{ route('clients.index') }}" class="btn-cancel">Annuler</a>
            </div>
        </form>
    </div>
</div>

</body>
</html>
