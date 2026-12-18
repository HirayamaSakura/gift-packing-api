DROP DATABASE IF EXISTS game_gift_db_test;
CREATE DATABASE game_gift_db_test
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE game_gift_db_test;

CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    total_packed INT DEFAULT 0 NOT NULL
) CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

CREATE TABLE gift_types(
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) UNIQUE NOT NULL
) CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

CREATE TABLE packing_records(
id INT PRIMARY KEY AUTO_INCREMENT,
user_id INT NOT NULL,
gift_type_id INT NOT NULL,
packed_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

FOREIGN KEY (user_id) REFERENCES users(id)
 ON DELETE RESTRICT,
 FOREIGN KEY (gift_type_id) REFERENCES gift_types(id)
 ON DELETE RESTRICT
) CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

-- usersの初期データ
INSERT INTO users (id, name, total_packed) VALUES
(1, '三田', 0),
(2, '参田', 0),
(3, '黒須', 0);

-- gift_typesの初期データ
INSERT INTO gift_types (id, name) VALUES
(1, 'ぬいぐるみ'),
(2, 'おもちゃ'),
(3, '絵本');