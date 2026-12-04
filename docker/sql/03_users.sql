SET NAMES utf8mb4;

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `username` varchar(50) NOT NULL,
    `password_hash` varchar(255) NOT NULL,
    `role` varchar(20) NOT NULL DEFAULT 'user',
    PRIMARY KEY (`id`),
    UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

INSERT INTO `users` (`username`, `password_hash`, `role`) VALUES
('admin', '$2y$10$YHcJ4gcmZweLwbVhJzploeE/ovFe51K0g7DoUFjaL2wdJ3h4aRJWO', 'admin'),
('hrac', '$2y$10$1l3V9W1jDTK1Dt0p6eXXg.JSmwWfLfycBc/qtJee0Tx4EfaU1QZ9a', 'user');