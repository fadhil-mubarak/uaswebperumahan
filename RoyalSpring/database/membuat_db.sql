CREATE DATABASE royalspring;

USE royalspring;

CREATE TABLE users (

id INT AUTO_INCREMENT PRIMARY KEY,

username VARCHAR(50) NOT NULL,

password VARCHAR(100) NOT NULL

);

INSERT INTO users(username,password)

VALUES

('admin','admin123');

CREATE TABLE rumah(

id INT AUTO_INCREMENT PRIMARY KEY,

blok VARCHAR(10),

tipe VARCHAR(10),

harga BIGINT,

status ENUM('Tersedia','Booking','Terjual')

);

INSERT INTO rumah(blok,tipe,harga,status)

VALUES

('A1','36',250000000,'Tersedia'),

('A2','45',350000000,'Booking'),

('B1','60',500000000,'Terjual'),

('B2','90',650000000,'Tersedia');