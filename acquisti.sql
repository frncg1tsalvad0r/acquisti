DROP DATABASE IF EXISTS acquisti;
CREATE DATABASE acquisti;
USE acquisti;

CREATE TABLE Ordini (
	id INT AUTO_INCREMENT PRIMARY KEY,
	data DATE
);
INSERT INTO Ordini (id,data) VALUES (1, '2026-04-08');

CREATE TABLE Prodotti (
	id INT AUTO_INCREMENT PRIMARY KEY,
	descrizione VARCHAR(50) UNIQUE
);
INSERT INTO Prodotti (id,descrizione) VALUES (1, 'Pane Cassetta 500g');
INSERT INTO Prodotti (id,descrizione) VALUES (2, 'Pasta 500g');
INSERT INTO Prodotti (id,descrizione) VALUES (3, 'Caffe 250g');

CREATE TABLE RigheOrdine (
	id INT AUTO_INCREMENT PRIMARY KEY,
	id_ordine INT,
	id_prodotto INT,
	quantita FLOAT,
	FOREIGN KEY(id_ordine) REFERENCES Ordini(id) ON DELETE CASCADE ON UPDATE CASCADE,
	FOREIGN KEY(id_prodotto) REFERENCES Prodotti(id) ON DELETE CASCADE ON UPDATE CASCADE
);

INSERT INTO RigheOrdine (id, id_ordine, id_prodotto, quantita) VALUES (1, 1, 1, 3);
INSERT INTO RigheOrdine (id, id_ordine, id_prodotto, quantita) VALUES (2, 1, 3, 7);

CREATE TABLE Utenti (
	username VARCHAR(50) PRIMARY KEY,
	pswd VARCHAR(50),
	privilegio enum('admin', 'user') 
);

INSERT INTO Utenti (username, pswd, privilegio) VALUES ('anna', 'anna', 'admin');
INSERT INTO Utenti (username, pswd, privilegio) VALUES ('mario', 'mario', 'user');
