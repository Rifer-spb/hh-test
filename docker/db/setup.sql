DROP USER IF EXISTS 'user';
CREATE USER 'user'@'%';

CREATE DATABASE IF NOT EXISTS ocenka CHARACTER SET utf8 COLLATE utf8_general_ci;
GRANT ALL ON ocenka.* TO 'user'@'%' IDENTIFIED BY 'password';

