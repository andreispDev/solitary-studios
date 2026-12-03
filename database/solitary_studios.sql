-- =====================================================================
-- Solitary Studios database
-- How to use:
--   1. Open phpMyAdmin (http://localhost/phpmyadmin)
--   2. Click "Import", choose this file and press "Go"
-- This creates the database, all tables and the starting game data.
-- =====================================================================

CREATE DATABASE IF NOT EXISTS solitary_studios
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE solitary_studios;

-- ---------------------------------------------------------------------
-- Admin accounts (the first one is created on admin/setup.php)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- ---------------------------------------------------------------------
-- Games shown on the website
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS games (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    slug VARCHAR(150) NOT NULL UNIQUE,      -- used in the url: game.php?slug=goodnight
    tagline VARCHAR(255) DEFAULT '',
    description TEXT,
    cover_image VARCHAR(255) DEFAULT NULL,  -- card image (best size 630 x 500)
    hero_image VARCHAR(255) DEFAULT NULL,   -- wide background image at the top of the game page
    trailer_video VARCHAR(255) DEFAULT NULL,
    download_url VARCHAR(255) DEFAULT '',
    is_featured TINYINT(1) DEFAULT 0,       -- 1 = show on the home page
    sort_order INT DEFAULT 0,               -- lower number = shown first
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- ---------------------------------------------------------------------
-- Screenshots of each game (one game has many screenshots)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS game_screenshots (
    id INT AUTO_INCREMENT PRIMARY KEY,
    game_id INT NOT NULL,
    image_path VARCHAR(255) NOT NULL,
    sort_order INT DEFAULT 0,
    FOREIGN KEY (game_id) REFERENCES games(id) ON DELETE CASCADE
);

-- ---------------------------------------------------------------------
-- Messages sent from the contact form
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    mobile VARCHAR(30) DEFAULT '',
    message TEXT NOT NULL,
    is_read TINYINT(1) DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- ---------------------------------------------------------------------
-- Starting data
-- ---------------------------------------------------------------------
INSERT INTO games (title, slug, tagline, description, cover_image, hero_image, trailer_video, download_url, is_featured, sort_order) VALUES
('Nyctophobia: Devil Unleashed', 'nyctophobia-devil-unleashed', 'Our most popular horror release.', 'Nyctophobia: Devil Unleashed is the horror game that put Solitary Studios on the map. Step into the dark, find out what is waiting there, and try to make it out alive.

Watch the official release trailer, browse the screenshots, and download the game on itch.io.', 'assets/games/nyctophobia-devil-unleashed/cover.jpg', 'assets/games/nyctophobia-devil-unleashed/screenshots/07.png', 'assets/games/nyctophobia-devil-unleashed/trailer.mp4', 'https://solitarystudios.itch.io/nyctophobiadevilunleashed', 1, 1),
('Nyctophobia: Bloodline', 'nyctophobia-bloodline', 'The next chapter of the Nyctophobia series.', 'Nyctophobia: Bloodline continues the Nyctophobia series. The demo is out now, so you can get a first taste of what is coming.

Watch the demo trailer and download the demo on itch.io.', 'assets/games/nyctophobia-bloodline/cover.jpg', 'assets/games/nyctophobia-bloodline/screenshots/03.png', 'assets/games/nyctophobia-bloodline/trailer.mp4', 'https://solitarystudios.itch.io/nyctophobia-bloodline', 1, 2),
('GoodNight', 'goodnight', 'Some nights are longer than others.', 'GoodNight is a short horror experience from Solitary Studios.

Watch the official release trailer and download the game on itch.io.', 'assets/games/goodnight/cover.jpg', 'assets/games/goodnight/screenshots/08.png', 'assets/games/goodnight/trailer.mp4', 'https://solitarystudios.itch.io/goodnight', 1, 3),
('Uploaded', 'uploaded', 'A game by Solitary Studios.', 'Uploaded is a game by Solitary Studios.

Watch the gameplay video and download the game on itch.io.', 'assets/games/uploaded/cover.jpg', 'assets/games/uploaded/screenshots/04.png', 'assets/games/uploaded/trailer.mp4', 'https://solitarystudios.itch.io/uploaded', 0, 4),
('Under', 'under', 'What lies beneath?', 'Under is a realistic horror game from Solitary Studios.

Watch the official trailer and download the game on itch.io.', 'assets/games/under/cover.jpg', 'assets/games/under/screenshots/04.png', 'assets/games/under/trailer.mp4', 'https://solitarystudios.itch.io/under', 0, 5),
('Lucas: Basement Demo', 'lucas-basement-demo', 'Don''t go down to the basement.', 'Lucas: Basement Demo is a free demo from Solitary Studios.

Watch the trailer and download the demo on itch.io.', 'assets/games/lucas-basement-demo/cover.jpg', 'assets/games/lucas-basement-demo/extras/ss.png', 'assets/games/lucas-basement-demo/trailer.mp4', 'https://solitarystudios.itch.io/lucas-basement-demo', 0, 6),
('RonRon', 'ronron', 'A game by Solitary Studios.', 'RonRon is a game by Solitary Studios.

Browse the screenshots and download the game on itch.io.', 'assets/games/ronron/cover.jpg', 'assets/games/ronron/extras/1.png', NULL, 'https://solitarystudios.itch.io/ronron', 0, 7),
('The Missing', 'the-missing', 'Someone is gone. Find out why.', 'The Missing is a demo from Solitary Studios.

Browse the screenshots and download the demo on itch.io.', 'assets/games/the-missing/cover.png', 'assets/games/the-missing/screenshots/01.png', NULL, 'https://solitarystudios.itch.io/the-missing-demo', 0, 8),
('Triple Hell', 'triple-hell', 'Three times the trouble.', 'Triple Hell is a game by Solitary Studios.

Watch the trailer and download the game on itch.io.', 'assets/games/triple-hell/cover.jpg', 'assets/games/triple-hell/screenshots/03.png', 'assets/games/triple-hell/trailer.mp4', 'https://solitarystudios.itch.io/triple-hell', 0, 9);

INSERT INTO game_screenshots (game_id, image_path, sort_order) VALUES
(1, 'assets/games/nyctophobia-devil-unleashed/screenshots/01.png', 1),
(1, 'assets/games/nyctophobia-devil-unleashed/screenshots/02.png', 2),
(1, 'assets/games/nyctophobia-devil-unleashed/screenshots/03.png', 3),
(1, 'assets/games/nyctophobia-devil-unleashed/screenshots/04.png', 4),
(1, 'assets/games/nyctophobia-devil-unleashed/screenshots/05.png', 5),
(1, 'assets/games/nyctophobia-devil-unleashed/screenshots/06.png', 6),
(1, 'assets/games/nyctophobia-devil-unleashed/screenshots/07.png', 7),
(1, 'assets/games/nyctophobia-devil-unleashed/screenshots/08.png', 8),
(1, 'assets/games/nyctophobia-devil-unleashed/screenshots/09.png', 9),
(1, 'assets/games/nyctophobia-devil-unleashed/screenshots/10.png', 10),
(1, 'assets/games/nyctophobia-devil-unleashed/screenshots/11.png', 11),
(1, 'assets/games/nyctophobia-devil-unleashed/screenshots/12.png', 12),
(1, 'assets/games/nyctophobia-devil-unleashed/screenshots/13.png', 13),
(1, 'assets/games/nyctophobia-devil-unleashed/screenshots/14.png', 14),
(1, 'assets/games/nyctophobia-devil-unleashed/screenshots/15.png', 15),
(1, 'assets/games/nyctophobia-devil-unleashed/screenshots/16.png', 16),
(1, 'assets/games/nyctophobia-devil-unleashed/screenshots/17.png', 17),
(1, 'assets/games/nyctophobia-devil-unleashed/screenshots/18.png', 18),
(1, 'assets/games/nyctophobia-devil-unleashed/screenshots/19.png', 19),
(1, 'assets/games/nyctophobia-devil-unleashed/screenshots/20.png', 20),
(2, 'assets/games/nyctophobia-bloodline/screenshots/01.png', 1),
(2, 'assets/games/nyctophobia-bloodline/screenshots/02.png', 2),
(2, 'assets/games/nyctophobia-bloodline/screenshots/03.png', 3),
(2, 'assets/games/nyctophobia-bloodline/screenshots/04.png', 4),
(2, 'assets/games/nyctophobia-bloodline/screenshots/05.png', 5),
(2, 'assets/games/nyctophobia-bloodline/screenshots/06.png', 6),
(2, 'assets/games/nyctophobia-bloodline/screenshots/07.png', 7),
(3, 'assets/games/goodnight/screenshots/01.png', 1),
(3, 'assets/games/goodnight/screenshots/02.png', 2),
(3, 'assets/games/goodnight/screenshots/03.png', 3),
(3, 'assets/games/goodnight/screenshots/04.png', 4),
(3, 'assets/games/goodnight/screenshots/05.png', 5),
(3, 'assets/games/goodnight/screenshots/06.png', 6),
(3, 'assets/games/goodnight/screenshots/07.png', 7),
(3, 'assets/games/goodnight/screenshots/08.png', 8),
(3, 'assets/games/goodnight/screenshots/09.png', 9),
(4, 'assets/games/uploaded/screenshots/01.png', 1),
(4, 'assets/games/uploaded/screenshots/02.png', 2),
(4, 'assets/games/uploaded/screenshots/03.png', 3),
(4, 'assets/games/uploaded/screenshots/04.png', 4),
(4, 'assets/games/uploaded/screenshots/05.png', 5),
(4, 'assets/games/uploaded/screenshots/06.png', 6),
(4, 'assets/games/uploaded/screenshots/07.png', 7),
(4, 'assets/games/uploaded/screenshots/08.png', 8),
(4, 'assets/games/uploaded/screenshots/09.png', 9),
(5, 'assets/games/under/screenshots/01.png', 1),
(5, 'assets/games/under/screenshots/02.png', 2),
(5, 'assets/games/under/screenshots/03.png', 3),
(5, 'assets/games/under/screenshots/04.png', 4),
(5, 'assets/games/under/screenshots/05.png', 5),
(5, 'assets/games/under/screenshots/06.png', 6),
(5, 'assets/games/under/screenshots/07.png', 7),
(5, 'assets/games/under/screenshots/08.png', 8),
(6, 'assets/games/lucas-basement-demo/screenshots/01.png', 1),
(6, 'assets/games/lucas-basement-demo/screenshots/02.png', 2),
(6, 'assets/games/lucas-basement-demo/screenshots/03.png', 3),
(6, 'assets/games/lucas-basement-demo/screenshots/04.png', 4),
(6, 'assets/games/lucas-basement-demo/screenshots/05.png', 5),
(6, 'assets/games/lucas-basement-demo/screenshots/06.png', 6),
(6, 'assets/games/lucas-basement-demo/screenshots/07.png', 7),
(6, 'assets/games/lucas-basement-demo/screenshots/08.png', 8),
(6, 'assets/games/lucas-basement-demo/screenshots/09.png', 9),
(6, 'assets/games/lucas-basement-demo/screenshots/10.png', 10),
(6, 'assets/games/lucas-basement-demo/screenshots/11.png', 11),
(6, 'assets/games/lucas-basement-demo/screenshots/12.png', 12),
(6, 'assets/games/lucas-basement-demo/screenshots/13.png', 13),
(7, 'assets/games/ronron/screenshots/01.png', 1),
(7, 'assets/games/ronron/screenshots/02.png', 2),
(7, 'assets/games/ronron/screenshots/03.png', 3),
(7, 'assets/games/ronron/screenshots/04.png', 4),
(7, 'assets/games/ronron/screenshots/05.png', 5),
(8, 'assets/games/the-missing/screenshots/01.png', 1),
(8, 'assets/games/the-missing/screenshots/02.png', 2),
(8, 'assets/games/the-missing/screenshots/03.png', 3),
(8, 'assets/games/the-missing/screenshots/04.png', 4),
(8, 'assets/games/the-missing/screenshots/05.png', 5),
(8, 'assets/games/the-missing/screenshots/06.png', 6),
(8, 'assets/games/the-missing/screenshots/07.png', 7),
(8, 'assets/games/the-missing/screenshots/08.png', 8),
(9, 'assets/games/triple-hell/screenshots/01.png', 1),
(9, 'assets/games/triple-hell/screenshots/02.jpg', 2),
(9, 'assets/games/triple-hell/screenshots/03.png', 3),
(9, 'assets/games/triple-hell/screenshots/04.png', 4),
(9, 'assets/games/triple-hell/screenshots/05.png', 5),
(9, 'assets/games/triple-hell/screenshots/06.png', 6),
(9, 'assets/games/triple-hell/screenshots/07.png', 7),
(9, 'assets/games/triple-hell/screenshots/08.png', 8);
