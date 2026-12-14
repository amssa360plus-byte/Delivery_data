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
    status ENUM('pending', 'delivred'),
    delivery_date date,
    courier_id INT NOT NULL

)

insert into couriers(name, phone, vehicle_type, description) VALUE
('Ahmed Ali', '0612345678', 'motorcycle', 'Experienced courier'),
('Youssef Amrani', '0623456789', 'car', 'Fast delivery'),
('Hamza Karim', '0634567890', 'motorcycle', 'Local delivery'),
('Omar Hassan', '0645678901', 'car', 'Long distance delivery'),
('Mehdi Said', '0656789012', 'motorcycle', 'City courier'),
('Anas Rami', '0667890123', 'car', 'Professional driver');
