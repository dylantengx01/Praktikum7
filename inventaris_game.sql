CREATE DATABASE IF NOT EXISTS inventaris_game
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE inventaris_game;

CREATE TABLE IF NOT EXISTS game (
    id       INT UNSIGNED NOT NULL AUTO_INCREMENT,
    judul    VARCHAR(150) NOT NULL,
    genre    VARCHAR(100) NOT NULL,
    rilis    SMALLINT UNSIGNED NOT NULL,
    harga    INT UNSIGNED NOT NULL DEFAULT 0,
    PRIMARY KEY (id)
) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

INSERT INTO game (judul, genre, rilis, harga) VALUES
('Elden Ring', 'Action RPG', 2022, 599000),
('Hollow Knight', 'Metroidvania', 2017, 130999),
('Stardew Valley', 'Simulation', 2016, 115999);
