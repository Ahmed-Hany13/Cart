CREATE DATABASE if NOT EXISTS pms_331;
USE pms_331;

CREATE TABLE if NOT EXISTS users(
    id INT AUTO_INCREMENT primary key,
    name varchar(255) NOT NULL
);

CREATE TABLE if NOT EXISTS products(
    id INT AUTO_INCREMENT primary key,
    name varchar(255) NOT NULL,
    price decimal(8,2) NOT NULL,
    image varchar(255)
);

CREATE TABLE if NOT EXISTS orders(
    id INT AUTO_INCREMENT primary key,
    user_id INT NOT NULL,
    total decimal(8,2),
    create_at TIMESTAMP,
    FOREIGN KEY (user_id) references users(id)
);  

CREATE TABLE if NOT EXISTS order_items(
    id INT AUTO_INCREMENT primary key,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    qty INT NOT NULL,
    price decimal(8,2) NOT NULL,
    create_at TIMESTAMP,
    FOREIGN KEY (order_id) references orders(id),
    FOREIGN KEY (product_id) references products(id)
);  

INSERT INTO users (name) Values 
("Ahmed"),
("Hany"),
("Khaled");

INSERT INTO products (name,price)Values
("Lap",25000),
("Phone",15000),
("Airpods",2000);