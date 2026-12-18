# 🚚 Delivery_data — SQL : Insertion et manipulation des données

---

## 1. Création de la base de données et des tables

```sql
-- Création de la base de données
create database Delivery;
-- Sélection de la base à utiliser
use Delivery;

-- Table des livreurs
create table couriers(
    id int primary key auto_increment,
    name varchar(100) not null,
    phone varchar(10) not null,
    vehicle_type ENUM('motorcycle', 'car') NOT NULL,
    description text not null
);

-- Table des livraisons (courier_id référence l'id d'un livreur)
create table deliveries(
    id int primary key auto_increment,
    order_redference varchar(100),
    description text,
    amount decimal(8, 2),
    status ENUM('pending', 'delivered'),
    delivery_date date,
    courier_id INT NOT NULL
);

-- Modification de la colonne status (valeurs autorisées : pending / delivered)
ALTER TABLE deliveries
MODIFY status ENUM('pending', 'delivered');
```

---

## 2. Insertion des données

```sql
-- Insertion des 6 livreurs
insert into couriers(name, phone, vehicle_type, description) VALUE
('Ahmed Ali', '0612345678', 'motorcycle', 'Experienced courier'),
('Youssef Amrani', '0623456789', 'car', 'Fast delivery'),
('Hamza Karim', '0634567890', 'motorcycle', 'Local delivery'),
('Omar Hassan', '0645678901', 'car', 'Long distance delivery'),
('Mehdi Said', '0656789012', 'motorcycle', 'City courier'),
('Anas Rami', '0667890123', 'car', 'Professional driver');

-- Afficher tous les livreurs
select * from couriers;

-- Insertion des 30 livraisons
insert into deliveries(order_redference, description, amount, status, delivery_date, courier_id) VALUE
('CMD001', 'Electronics', 750.00, 'delivered', '2026-01-05', 1),
('CMD002', 'Clothes', 250.00, 'pending', '2026-01-08', 2),
('CMD003', 'Food products', 120.00, 'delivered', '2026-01-12', 3),
('CMD004', 'Computer accessories', 1200.00, 'delivered', '2026-01-15', 4),
('CMD005', 'Books', 180.00, 'pending', '2026-01-20', 5),
('CMD006', 'Smartphone', 2200.00, 'delivered', '2026-01-25', 6),
('CMD007', 'Shoes', 450.00, 'delivered', '2026-02-02', 1),
('CMD008', 'Watch', 650.00, 'pending', '2026-02-05', 2),
('CMD009', 'Kitchen tools', 320.00, 'delivered', '2026-02-09', 3),
('CMD010', 'Laptop', 5500.00, 'delivered', '2026-02-12', 4),
('CMD011', 'Toys', 150.00, 'pending', '2026-02-17', 5),
('CMD012', 'Headphones', 850.00, 'delivered', '2026-02-22', 6),
('CMD013', 'Clothing', 380.00, 'delivered', '2026-03-03', 1),
('CMD014', 'Furniture', 1800.00, 'pending', '2026-03-06', 2),
('CMD015', 'Perfume', 550.00, 'delivered', '2026-03-10', 3),
('CMD016', 'Monitor', 1600.00, 'delivered', '2026-03-14', 4),
('CMD017', 'Sport equipment', 920.00, 'pending', '2026-03-19', 5),
('CMD018', 'Tablet', 2400.00, 'delivered', '2026-03-25', 6),
('CMD019', 'Backpack', 280.00, 'delivered', '2026-04-02', 1),
('CMD020', 'Printer', 1350.00, 'pending', '2026-04-07', 2),
('CMD021', 'Groceries', 200.00, 'delivered', '2026-04-11', 3),
('CMD022', 'Gaming keyboard', 700.00, 'delivered', '2026-04-15', 4),
('CMD023', 'Camera', 3200.00, 'pending', '2026-04-20', 5),
('CMD024', 'Office supplies', 400.00, 'delivered', '2026-04-26', 6),
('CMD025', 'Mobile accessories', 350.00, 'delivered', '2026-05-03', 1),
('CMD026', 'Television', 4200.00, 'pending', '2026-05-08', 2),
('CMD027', 'Books collection', 600.00, 'delivered', '2026-05-13', 3),
('CMD028', 'Washing machine', 2800.00, 'delivered', '2026-05-18', 4),
('CMD029', 'Sports shoes', 480.00, 'pending', '2026-05-23', 5),
('CMD030', 'Gaming console', 3900.00, 'delivered', '2026-05-29', 6);
```

---

## 3. Requêtes de manipulation et d'analyse

### Afficher toutes les livraisons avec les informations du livreur
```sql
select * from deliveries
inner join couriers
on couriers.id = deliveries.courier_id;
```

### Modifier le montant
```sql
update deliveries
set amount = 300
where id = 3;
```

### Modifier la date
```sql
update deliveries
set delivery_date = '2027-12-12'
where id = 3;
```

### Supprimer la livraison
```sql
delete from deliveries
where id = 3;
```

### Afficher uniquement les livraisons effectuées
```sql
select * from deliveries
inner join couriers
on couriers.id = deliveries.courier_id
where status = 'delivered';
```

### Afficher les livraisons dont le montant est supérieur ou égal à 500
```sql
select * from deliveries
inner join couriers
on couriers.id = deliveries.courier_id
where amount >= 500;
```

### Afficher les livraisons entre deux dates
```sql
select * from deliveries
inner join couriers
on couriers.id = deliveries.courier_id
where delivery_date between '2026-01-05' and '2026-02-22';
```

### Afficher les livraisons d'un livreur précis (Ahmed Ali)
```sql
select * from deliveries
inner join couriers
on couriers.id = deliveries.courier_id
where name = 'Ahmed Ali';
```

### Afficher les livraisons des livreurs dont le nom commence par la lettre A
```sql
select * from deliveries
inner join couriers
on couriers.id = deliveries.courier_id
where name like 'A%';
```

### Afficher les livraisons triées par date (de la plus ancienne à la plus récente)
```sql
select * from deliveries
inner join couriers
on couriers.id = deliveries.courier_id
order by delivery_date asc;
```

### Afficher les 10 livraisons les plus chères
```sql
select * from deliveries
inner join couriers
on couriers.id = deliveries.courier_id
order by amount desc
limit 10;
```

### Compter le nombre de livraisons effectuées
```sql
select status, count(*)
from deliveries
inner join couriers
on couriers.id = deliveries.courier_id
where status = 'delivered';
```

### Compter le nombre de livraisons en attente
```sql
select status, count(*)
from deliveries
inner join couriers
on couriers.id = deliveries.courier_id
where status = 'pending';
```

### Calculer le montant moyen des livraisons effectuées
```sql
select status, avg(amount)
from deliveries
inner join couriers
on couriers.id = deliveries.courier_id
where status = 'delivered';
```

### Afficher la livraison ayant le montant le plus bas
```sql
select deliveries.order_redference, amount
from deliveries
inner join couriers
on couriers.id = deliveries.courier_id
where amount = (
    select min(amount)
    from deliveries
);
```

### Afficher la livraison ayant le montant le plus élevé
```sql
select order_redference, amount
from deliveries
inner join couriers
on couriers.id = deliveries.courier_id
where amount = (
    select max(amount)
    from deliveries
);
```

### Compter les livraisons effectuées entre deux dates
```sql
select deliveries.status, count(*)
from deliveries
inner join couriers
on couriers.id = deliveries.courier_id
where status = 'delivered'
  and delivery_date between '2026-01-05' and '2026-02-22';
```

### Montant total des livraisons en attente
```sql
select status, sum(amount)
from deliveries
where status = 'pending';
```
![Diagramme BDD](./Pasted%20image.png)