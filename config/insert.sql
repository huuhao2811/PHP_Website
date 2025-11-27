INSERT INTO roles (role_name) VALUES
('admin'),
('manager'),
('client');


----------------------------------------
INSERT INTO users (username, email, password_hash, role_id, is_active)
VALUES
('admin_user', 'admin@example.com', 'hashed_pw_admin', 1, 1),
('manager_user', 'manager@example.com', 'hashed_pw_manager', 2, 1),
('client_user', 'client@example.com', 'hashed_pw_client', 3, 1); 

----------------------------------------

INSERT INTO categories (name, slug, parent_id) VALUES
('Action', 'action', NULL),
('Comedy', 'comedy', NULL),
('Sci-Fi', 'sci-fi', NULL),
('Superhero', 'superhero', 1);

----------------------------------------

INSERT INTO movies (title, slug, description, image, director, year, duration_minutes, rating)
VALUES
('Avengers: Endgame', 'avengers-endgame', 'The final battle with Thanos.', 'endgame.jpg', 'Russo Brothers', 2019, 180, 8.4),
('Interstellar', 'interstellar', 'Journey through space and time.', 'interstellar.jpg', 'Christopher Nolan', 2014, 169, 8.6),
('Rush Hour', 'rush-hour', 'Action comedy with Jackie Chan and Chris Tucker.', 'rushhour.jpg', 'Brett Ratner', 1998, 98, 7.0);

----------------------------------------

INSERT INTO movie_categories (movie_id, category_id) VALUES
-- Avengers
(1, 1),
(1, 4),

-- Interstellar
(2, 3),

-- Rush Hour
(3, 1),
(3, 2);

----------------------------------------

INSERT INTO branches (name, address, city, google_map_link) VALUES
('CGV Vincom Center', '72 Lê Thánh Tôn, Q1', 'Ho Chi Minh', 'https://maps.google.com/cgv-vincom'),
('Galaxy Nguyễn Du', '116 Nguyễn Du, Q1', 'Ho Chi Minh', 'https://maps.google.com/galaxy-nguyendu'),
('BHD Bitexco', '2 Hải Triều, Q1', 'Ho Chi Minh', 'https://maps.google.com/bhd-bitexco');

----------------------------------------

INSERT INTO showtimes (movie_id, show_date, start_time, end_time) VALUES
-- Avengers Endgame
(1, '2025-02-01', '13:00', '16:00'),
(1, '2025-02-01', '18:30', '21:30'),

-- Interstellar
(2, '2025-02-02', '14:00', '17:00'),
(2, '2025-02-02', '19:00', '22:00'),

-- Rush Hour
(3, '2025-02-01', '10:00', '12:00');

----------------------------------------

INSERT INTO branch_showtimes (branch_id, showtime_id) VALUES
-- CGV Vincom
(1, 1),
(1, 2),

-- BHD Bitexco
(3, 3),
(3, 4),

-- Galaxy Nguyễn Du
(2, 5);

