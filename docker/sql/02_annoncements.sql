-- Adminer 6.3.0 MariaDB 13.0.2-MariaDB-ubu2604 dump

SET NAMES utf8;
SET time_zone = '+00:00';
SET foreign_key_checks = 0;
SET sql_mode = 'NO_AUTO_VALUE_ON_ZERO';

SET NAMES utf8mb4;

DROP TABLE IF EXISTS `announcements`;
CREATE TABLE `announcements` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `tournament_id` int(11) NOT NULL,
    `title` varchar(200) NOT NULL,
    `content` text NOT NULL,
    `published_at` date NOT NULL,
    PRIMARY KEY (`id`),
    KEY `1` (`tournament_id`),
    CONSTRAINT `1` FOREIGN KEY (`tournament_id`) REFERENCES `tournaments` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

INSERT INTO announcements(tournament_id, title, content, published_at) VALUES
(1, 'Zmena času', 'Turnament sa začne o 14:00.', '2026-11-13'),
(1, 'Občerstvenie', 'S turnamentom sa spojil partner KebabTompoš, občerstvenie zadarmo nájdete za vstupom.', '2026-11-13'),
(2, 'Kabínky', 'Za vstupom sa budú nachádzať kabínky pre sledovateľov, kde si môžete odložiť Vaše osobné veci. Kľúč ku kabínke si zakúpite na vstupe za 2€', '2026-11-13'),
(3, 'Podpisy', 'Veľa z Vás malo záujem sa s hráčmi stretnúť, preto o 19:00 sa budete môcť stretnúť s hráčmi v oddychovej zóne.', '2026-11-13'),
(4, 'Súťaž', 'Náš sponsor Prazer si prichystal súťaž pre každého zúčastneného. Medzi výhrami sú rôzne klávesnice, myšky a aj slúchadlá. Výherca bude informovaný prostredníctvom e-mailu najneskôr týždeň po konci turnamenta.', '2026-11-13')

-- 2026-11-13 07:46:18 UTC