CREATE DATABASE YouShop;
USE YouShop;
CREATE TABLE categorie(
    id INT AUTO_INCREMENT PRIMARY KEY ,
    nom  VARCHAR(255) NOT NULL
);
CREATE TABLE produit(
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(255),
    prix INT,
    qunatite INT,
    imag VARCHAR(255),
    descrption VARCHAR(255),
    id_categorie INT,
    FOREIGN KEY id_categorie REFERENCES categorie(id)

);
CREATE TABLE Tag(
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(255)
);
CREATE TABLE possede(
    id_produit INT ,
    id_tag INT,
    PRIMARY KEY (id_produit,id_tag),
    FOREIGN KEY (id_produit) REFERENCES produits(id),
    FOREIGN KEY (id_tag) REFERENCES tag(id)
    
);
INSERT INTO categorie (nom) VALUES
('Informatique'),
('Telephonie'),
('Electromenager'),
('Vetements'),
('Sport'),
('Maison');
INSERT INTO produits (nom, quantite, prix, imag, id_categorie) VALUES
('HP Pavilion 15',5, 6500, 'images/hp-pavilion.jpg', 1),
('Lenovo ThinkPad', 20, 7200, 'images/lenovo-thinkpad.jpg', 1),
('Souris Logitech',15, 150, 'images/souris-logitech.jpg', 1),
('Clavier mécanique',10, 450, 'images/clavier.jpg', 1),

('iPhone 15',30, 8500, 'images/iphone15.jpg', 2),
('Samsung Galaxy S24',40, 7800, 'images/samsung-s24.jpg', 2),
('Redmi Note 13',50, 2200, 'images/redmi-note13.jpg', 2),
('AirPods Pro',60, 1900, 'images/airpods.jpg', 2),

('Machine à laver LG',70, 4800, 'images/machine-laver.jpg', 3),
('Réfrigérateur Samsung',30, 6200, 'images/refrigerateur.jpg', 3),
('Micro-ondes',40, 900, 'images/micro-ondes.jpg', 3),

('T-shirt Nike',60, 250, 'images/tshirt-nike.jpg', 4),
('Jean homme',30, 350, 'images/jean.jpg', 4),
('Basket Adidas',80, 850, 'images/adidas.jpg', 4),

('Ballon football',40, 300, 'images/ballon.jpg', 5),
('Haltères',8, 250, 'images/halteres.jpg', 5),
('Tapis de sport',9, 180, 'images/tapis.jpg', 5),

('Chaise de bureau',4, 1200, 'images/chaise.jpg', 6),
('Lampe LED',7, 120, 'images/lampe.jpg', 6),
('Table de bureau',29, 1500, 'images/table.jpg', 6);
INSERT INTO tags (nom) VALUES
('Nouveau'),
('Promotion'),
('Best Seller'),
('Populaire'),
('Soldes'),
('Exclusif'),
('Tendance'),
('Qualité Premium'),
('Petit Prix'),
('Recommandé');