<?php
$user = "root";
$password = "root";
$dbname = "Delivery";
$host = "mysql-db";

$pdo = new PDO("mysql:host=$host;dbname=$dbname", $user, $password);
$total = $pdo-> query('SELECT COUNT(*)
FROM deliveries
INNER JOIN couriers
ON couriers.id = deliveries.courier_id')->fetchColumn();

$attent = $pdo->query("SELECT COUNT(*) FROM deliveries 
INNER JOIN couriers
ON couriers.id = deliveries.courier_id
WHERE status = 'pending'")->fetchColumn();


$livre = $pdo->query("SELECT COUNT(*) FROM deliveries
    INNER JOIN couriers
    ON couriers.id = deliveries.courier_id
    WHERE status = 'delivered'")-> fetchColumn();

$totalPrice = $pdo -> query("SELECT SUM(amount) FROM deliveries 
INNER JOIN couriers
ON  couriers.id = deliveries.courier_id ")-> fetchColumn();    

$avg = $pdo -> query("SELECT AVG(amount) FROM deliveries
INNER JOIN couriers
ON couriers.id = deliveries.courier_id ")-> fetchColumn();

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Statistiques des livraisons</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
        }

        body {
            background-color: #f3f6fb;
            color: #0f172a;
            padding: 28px 20px;
        }

        .container {
            max-width: 960px;
            margin: 0 auto;
        }

        /* Barre dyal les filtres */
        .filters {
            display: inline-flex;
            gap: 4px;
            background-color: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 4px;
            margin-bottom: 22px;
            box-shadow: 0 1px 4px rgba(15, 23, 42, 0.04);
        }

        .filter-btn {
            text-decoration: none;
            color: #475569;
            font-size: 0.9rem;
            font-weight: 600;
            padding: 8px 16px;
            border-radius: 8px;
            transition: background-color 0.15s, color 0.15s;
        }

        .filter-btn:hover {
            background-color: #f1f5f9;
        }

        .filter-btn.active {
            background-color: #2563eb;
            color: #ffffff;
        }

        /* Grille dyal 6 cartes (2 x 3) */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 18px;
            margin-bottom: 28px;
        }

        .card {
            background-color: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 22px 24px;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
        }

        .card-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .card-title {
            font-size: 0.9rem;
            font-weight: 600;
            color: #64748b;
        }

        .icon-box {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .icon-blue  { background-color: #eff6ff; color: #2563eb; }
        .icon-amber { background-color: #fffbeb; color: #d97706; }
        .icon-green { background-color: #ecfdf5; color: #059669; }
        .icon-gray  { background-color: #f1f5f9; color: #475569; }

        .card-value {
            font-size: 2rem;
            font-weight: 700;
            color: #0f172a;
            margin: 12px 0 8px;
        }

        .card-sub {
            font-size: 0.85rem;
            color: #64748b;
        }

        /* Barre de progression */
        .progress-track {
            width: 100%;
            height: 7px;
            background-color: #e2e8f0;
            border-radius: 999px;
            overflow: hidden;
            margin-top: 12px;
        }

        .progress-fill {
            height: 100%;
            background-color: #10b981;
            border-radius: 999px;
        }

        /* Formulaire d'ajout */
        .form-card {
            background-color: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 24px;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
        }

        .form-card h2 {
            font-size: 1.1rem;
            font-weight: 700;
            margin-bottom: 18px;
            color: #0f172a;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 16px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .form-group label {
            font-size: 0.85rem;
            font-weight: 600;
            color: #475569;
        }

        .form-group input,
        .form-group select {
            padding: 10px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 0.95rem;
            color: #0f172a;
            outline: none;
        }

        .form-group input:focus,
        .form-group select:focus {
            border-color: #2563eb;
        }

        .btn-submit {
            margin-top: 18px;
            background-color: #2563eb;
            color: #ffffff;
            border: none;
            padding: 12px 20px;
            border-radius: 8px;
            font-size: 0.95rem;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.15s;
        }

        .btn-submit:hover {
            background-color: #1d4ed8;
        }

        @media (max-width: 640px) {
            .stats-grid,
            .form-grid {
                grid-template-columns: 1fr;
            }
            .filters {
                display: flex;
                flex-wrap: wrap;
            }
        }
    </style>
</head>
<body>

<div class="container">

    <!-- Barre dyal les filtres -->
    <nav class="filters">
        <a href="?period=today" class="filter-btn active">Aujourd'hui</a>
        <a href="?period=7days" class="filter-btn">7 jours</a>
        <a href="?period=month" class="filter-btn">Ce mois</a>
        <a href="?period=year" class="filter-btn">Cette année</a>
    </nav>

    <section class="stats-grid">

        <!-- 1. Total des livraisons -->
        <div class="card">
            <div class="card-top">
                <span class="card-title">Total des livraisons</span>
                <div class="icon-box icon-blue">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/>
                        <polyline points="3.27 6.96 12 12.01 20.73 6.96"/>
                        <line x1="12" y1="22.08" x2="12" y2="12"/>
                    </svg>
                </div>
            </div>
            <div class="card-value"><?php echo $total; ?></div>
            <div class="card-sub">Toutes périodes confondues</div>
        </div>

        <!-- 2. En attente (pending) -->
        <div class="card">
            <div class="card-top">
                <span class="card-title">En attente (pending)</span>
                <div class="icon-box icon-amber">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="9"/>
                        <polyline points="12 7 12 12 15 14"/>
                    </svg>
                </div>
            </div>
            <div class="card-value"><?php echo $attent; ?></div>
            <div class="card-sub">En cours de traitement</div>
        </div>

        <!-- 3. Livrées (delivered) -->
        <div class="card">
            <div class="card-top">
                <span class="card-title">Livrées (delivered)</span>
                <div class="icon-box icon-green">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="9"/>
                        <polyline points="9 12 11.5 14.5 16 9.5"/>
                    </svg>
                </div>
            </div>
            <div class="card-value"><?php echo $livre; ?></div>
            <div class="card-sub">Commandes complétées</div>
        </div>

        <!-- 4. Chiffre d'affaires total -->
        <div class="card">
            <div class="card-top">
                <span class="card-title">Chiffre d'affaires total</span>
                <div class="icon-box icon-gray">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="2" y="5" width="20" height="14" rx="2"/>
                        <line x1="2" y1="10" x2="22" y2="10"/>
                    </svg>
                </div>
            </div>
            <div class="card-value"><?php echo $totalPrice; ?> DH</div>
            <div class="card-sub">Cumul des commandes enregistrées</div>
        </div>

        <!-- 5. Montant moyen par livraison -->
        <div class="card">
            <div class="card-top">
                <span class="card-title">Montant moyen par livraison</span>
                <div class="icon-box icon-blue">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="6" y1="19" x2="6" y2="13"/>
                        <line x1="12" y1="19" x2="12" y2="7"/>
                        <line x1="18" y1="19" x2="18" y2="10"/>
                    </svg>
                </div>
            </div>
            <div class="card-value"><?php echo $avg; ?> DH</div>
            <div class="card-sub">Calculé sur le nombre total de livraisons</div>
        </div>

    </section>

    <!-- Formulaire d'ajout de livraison (wjaed l $_POST) -->
    <section class="form-card">
        <h2>Ajouter une nouvelle livraison</h2>
        <form method="POST">
            <div class="form-grid">
                <div class="form-group">
                    <label for="client_name">Nom du client</label>
                    <input type="text" id="client_name" name="client_name" placeholder="Ex: Ahmed" required>
                </div>

                <div class="form-group">
                    <label for="amount">Montant (DH)</label>
                    <input type="number" step="0.01" id="amount" name="amount" placeholder="Ex: 150.00" required>
                </div>

                <div class="form-group">
                    <label for="status">Statut</label>
                    <select id="status" name="status">
                        <option value="pending">En attente (pending)</option>
                        <option value="delivered">Livrée (delivered)</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="courier_id">ID du livreur (courier_id)</label>
                    <input type="number" id="courier_id" name="courier_id" placeholder="Ex: 1" required>
                </div>
            </div>

            <button type="submit" class="btn-submit">Enregistrer la livraison</button>
        </form>
    </section>

</div>

</body>
</html>