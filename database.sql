create database infogames;

create table usuarios (
    id_usu int(2) PRIMARY KEY AUTO_INCREMENT,
    usu varchar(12) NOT NULL UNIQUE,
    pass varchar(16) NOT NULL,
    correo varchar(30) NOT NULL,
    status int(1) NOT NULL DEFAULT 1
);

/*create table status(
    id_stat int(1) PRIMARY KEY AUTO_INCREMENT,
    status int(1) NOT NULL DEFAULT 1,
    hora time(6) NOT NULL DEFAULT 000000,
    fecha
    id_usu int(2)
);*/