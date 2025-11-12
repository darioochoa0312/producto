CREATE DATABASE IF NOT EXISTS admin_producto;
USE admin_producto;

CREATE TABLE administradores (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nick VARCHAR(50),
  cedula VARCHAR(20) UNIQUE,
  mail VARCHAR(100) UNIQUE,
  password VARCHAR(255)
);

CREATE TABLE usuarios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100),
  codigo VARCHAR(20) UNIQUE,
  mail VARCHAR(100),
  password VARCHAR(255)
);

CREATE TABLE productos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100),
  serial VARCHAR(50),
  usuario_id INT,
  FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
);

INSERT INTO administradores (nick, cedula, mail, password) VALUES ('admin','1001','admin@admin.com',MD5('12345678'));
