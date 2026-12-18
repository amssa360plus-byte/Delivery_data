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
require "index.html";
?>
