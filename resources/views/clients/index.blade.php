<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Clients</title>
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
            background: #3498db;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            flex-shrink: 0;
            box-shadow: 0 2px 6px rgba(52,152,219,0.5);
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
            max-width: 1100px;
            margin: 30px auto;
            padding: 0 16px;
        }

        /* ---- Formulaire ---- */
        .card {
            background: white;
            border-radius: 10px;
            padding: 24px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            margin-bottom: 30px;
        }

        .card h2 {
            margin-bottom: 18px;
            font-size: 1.1rem;
            color: #2c3e50;
            border-left: 4px solid #3498db;
            padding-left: 10px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 12px;
        }

        .form-grid input {
            padding: 10px 12px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 0.9rem;
            width: 100%;
            transition: border 0.2s;
        }

        .form-grid input:focus {
            outline: none;
            border-color: #3498db;
        }

        .btn-add {
            margin-top: 14px;
            padding: 10px 24px;
            background: #3498db;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 0.95rem;
            cursor: pointer;
            transition: background 0.2s;
        }

        .btn-add:hover { background: #2980b9; }

        /* ---- Table ---- */
        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.9rem;
        }

        thead {
            background: #2c3e50;
            color: white;
        }

        thead th {
            padding: 12px 14px;
            text-align: left;
            white-space: nowrap;
        }

        tbody tr {
            border-bottom: 1px solid #eee;
            transition: background 0.15s;
        }

        tbody tr:hover { background: #f7f9fc; }

        tbody td {
            padding: 11px 14px;
            white-space: nowrap;
        }

        .actions { display: flex; gap: 8px; align-items: center; }

        .btn-edit {
            padding: 6px 12px;
            background: #f39c12;
            color: white;
            border-radius: 5px;
            text-decoration: none;
            font-size: 0.82rem;
        }

        .btn-edit:hover { background: #d68910; }

        .btn-delete {
            padding: 6px 12px;
            background: #e74c3c;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 0.82rem;
            cursor: pointer;
        }

        .btn-delete:hover { background: #c0392b; }

        .badge {
            display: inline-block;
            background: #eaf4fb;
            color: #2980b9;
            border-radius: 20px;
            padding: 2px 10px;
            font-size: 0.8rem;
        }

        @media (max-width: 600px) {
            header { font-size: 1rem; }
            .btn-add { width: 100%; }
        }
    </style>
</head>
<body>

<header>
    <div class="logo">👥</div>
    <div class="header-text">
        <h1>Gestion des Clients</h1>
        <span>Administration — Base de données clients</span>
    </div>
</header>

<div class="container">

    {{-- Formulaire d'ajout --}}
    <div class="card">
        <h2>Ajouter un client</h2>
        <form action="{{ route('clients.store') }}" method="POST">
            @csrf
            <div class="form-grid">
                <input type="text" name="nom"          placeholder="Nom complet"  required>
                <input type="text" name="telephone"    placeholder="Téléphone"    required>
                <input type="text" name="adresse"      placeholder="Adresse"      required>
                <input type="text" name="ville"        placeholder="Ville"        required>
                <input type="text" name="code_postale" placeholder="Code postal"  required>
                <input type="text" name="pays"         placeholder="Pays"         required>
            </div>
            <button type="submit" class="btn-add">+ Ajouter</button>
        </form>
    </div>

    {{-- Liste des clients --}}
    <div class="card">
        <h2>Liste des clients <span class="badge">{{ count($clients) }}</span></h2>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nom</th>
                        <th>Téléphone</th>
                        <th>Adresse</th>
                        <th>Ville</th>
                        <th>Code Postal</th>
                        <th>Pays</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($clients as $client)
                    <tr>
                        <td>{{ $client->id }}</td>
                        <td>{{ $client->nom }}</td>
                        <td>{{ $client->telephone }}</td>
                        <td>{{ $client->adresse }}</td>
                        <td>{{ $client->ville }}</td>
                        <td>{{ $client->code_postale }}</td>
                        <td>{{ $client->pays }}</td>
                        <td>
                            <div class="actions">
                                <a class="btn-edit" href="{{ route('clients.edit', $client->id) }}">✏️ Modifier</a>
                                <form action="{{ route('clients.destroy', $client->id) }}" method="POST"
                                      onsubmit="return confirm('Supprimer ce client ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-delete">🗑️ Supprimer</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" style="text-align:center; padding:20px; color:#999;">
                            Aucun client trouvé.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
</body>
</html>
