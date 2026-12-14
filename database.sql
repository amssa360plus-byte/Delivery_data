create database Delivery;
use Delivery

create table couriers(
    id int primary key auto_increment,
    name varchar(100) not null,
    phone varchar(10) not null ,
    vehicle_type ENUM('motorcycle', 'car') NOT NULL,
    description text not null
)

create table deliveries(
    id int primary key auto_increment,
    order_redference varchar(100),
    description text,
    amount decimal(8, 2),
    status ENUM('pending', 'delivered'),
    delivery_date date,
    courier_id INT NOT NULL

)
ALTER TABLE deliveries
MODIFY status ENUM('pending', 'delivered');



insert into couriers(name, phone, vehicle_type, description) VALUE
('Ahmed Ali', '0612345678', 'motorcycle', 'Experienced courier'),
('Youssef Amrani', '0623456789', 'car', 'Fast delivery'),
('Hamza Karim', '0634567890', 'motorcycle', 'Local delivery'),
('Omar Hassan', '0645678901', 'car', 'Long distance delivery'),
('Mehdi Said', '0656789012', 'motorcycle', 'City courier'),
('Anas Rami', '0667890123', 'car', 'Professional driver');

select * from couriers;


insert into deliveries(order_redference, description, amount, status, delivery_date, courier_id) VALUE
('CMD001', 'Electronics', 750.00, 'delivered', '2026-01-05', 1),
('CMD002', 'Clothes', 250.00, 'pending', '2026-01-08', 2),
('CMD003', 'Food products', 120.00, 'delivered', '2026-01-12', 3),
('CMD004', 'Computer accessories', 1200.00, 'delivered', '2026-01-15', 4),
('CMD005', 'Books', 180.00, 'pending', '2026-01-20', 5),
('CMD006', 'Smartphone', 2200.00, 'delivered', '2026-01-25', 6),

('CMD007', 'Shoes', 450.00, 'delivered', '2026-02-02', 1),
('CMD008', 'Watch', 650.00, 'pending', '2026-02-05', 2),
('CMD009 ', 'Kitchen tools', 320.00, 'delivered', '2026-02-09', 3),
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

select * from deliveries
inner join couriers
on couriers.id = deliveries.courier_id


update deliveries
set amount = 300
where id = 3

update deliveries
set delivery_date = '2027-12-12'
where id = 3


delete from deliveries
where id = 3


select * from deliveries
inner join couriers
on couriers.id = deliveries.courier_id
where  status = 'delivered'


select * from deliveries
inner join couriers
on couriers.id = deliveries.courier_id
where amount >= 500

select * from deliveries
inner join couriers
on couriers.id = deliveries.courier_id = couriers.id
where delivery_date between '2026-01-05' and '2026-02-22'

select * from deliveries
inner join couriers
on couriers.id = deliveries.courier_id
where name = 'Ahmed Ali'

select * from deliveries
inner join couriers
on couriers.id = deliveries.courier_id
where name like 'A%'

select * from deliveries
inner join couriers
on couriers.id = deliveries.courier_id
order by delivery_date asc

select * from deliveries
inner join couriers
on couriers.id = deliveries.courier_id
order by amount desc
limit 10

select status, count(*)
from deliveries
inner join couriers
on couriers.id = deliveries.courier_id
where status = 'delivered'

select status, count(*)
from deliveries
inner join couriers
on couriers.id = deliveries.courier_id
where status = 'pending'

select status, avg(amount)
from deliveries
inner join couriers
on couriers.id = deliveries.courier_id
where status = 'delivered'

select deliveries.order_redference, amount
from deliveries
inner join couriers
on couriers.id = deliveries.courier_id
where amount = (
    select min(amount)
    from deliveries
    )

select deliveries.status , count(*)
from deliveries
inner join couriers
on couriers.id = deliveries.courier_id
where status = 'delivered' and delivery_date between '2026-01-05' and '2026-02-22'


