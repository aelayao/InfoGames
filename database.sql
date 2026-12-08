create database infogames;

create table usuarios (
    id_usu int(2) PRIMARY KEY AUTO_INCREMENT,
    usu varchar(12) NOT NULL UNIQUE,
    pass varchar(16) NOT NULL,
    correo varchar(30) NOT NULL,
    status int(1) NOT NULL DEFAULT 1
);

insert into usuarios (usu, pass, correo) values 
("gato777", "7890", "gato777@gmail.com"),
("casimiro", "csmr123", "casimiro@gmail.com"),
("juan", "juan123", "juanin@gmail.com"),
("perro222", "2222", "perro@gmail.com"),
("admin", "12345", "adm@gmail.com"),
("bananin", "bbna", "nanaba@gmail.com");

/*create table status(
    id_stat int(1) PRIMARY KEY AUTO_INCREMENT,
    status int(1) NOT NULL DEFAULT 1,
    hora time(6) NOT NULL DEFAULT 000000,
    fecha
    id_usu int(2)
);*/