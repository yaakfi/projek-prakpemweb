-- Database: project_prakoemweb

-- Table: users
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) NOT NULL,
    role ENUM('admin', 'user') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table: rooms
CREATE TABLE IF NOT EXISTS rooms (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    capacity INT NOT NULL,
    floor INT NOT NULL,
    has_projector BOOLEAN DEFAULT FALSE,
    has_hdmi BOOLEAN DEFAULT FALSE,
    has_ac BOOLEAN DEFAULT FALSE,
    has_sound BOOLEAN DEFAULT FALSE,
    has_whiteboard BOOLEAN DEFAULT FALSE,
    custom_facilities TEXT DEFAULT NULL,
    image VARCHAR(255) DEFAULT NULL
);

-- Table: bookings
CREATE TABLE IF NOT EXISTS bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    room_id INT NOT NULL,
    booking_date DATE NOT NULL,
    start_time TIME NOT NULL,
    end_time TIME NOT NULL,
    purpose VARCHAR(255) NOT NULL,
    status VARCHAR(20) DEFAULT 'pending', -- approved, rejected
    user_viewed TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (room_id) REFERENCES rooms(id)
);

-- Insert Sample Rooms (Updated Data)
INSERT INTO rooms (id, name, capacity, floor, has_projector, has_hdmi, has_ac, has_sound, has_whiteboard, image) VALUES 
(1, 'F.201 (R. Kuliah)', 40, 2, TRUE, TRUE, TRUE, TRUE, TRUE, 'assets/img/room_f201.png'),
(2, 'F.202 (R. Kuliah)', 30, 2, TRUE, FALSE, TRUE, FALSE, TRUE, 'assets/img/room_f201.png'),
(4, 'Aula F', 100, 3, TRUE, TRUE, TRUE, TRUE, TRUE, 'assets/img/aula_f.jpg'),
(6, 'F 101', 40, 1, TRUE, TRUE, TRUE, TRUE, TRUE, 'assets/img/room_102.jpg'),
(8, 'F 102', 40, 1, TRUE, TRUE, TRUE, TRUE, TRUE, 'assets/img/room_102.jpg'),
(9, 'Lab Komputer', 25, 2, TRUE, TRUE, TRUE, FALSE, TRUE, NULL);

-- Insert Default Admin (Password: 123)
-- Hash generated using password_hash('123', PASSWORD_DEFAULT)
INSERT INTO users (username, password, email, role) VALUES 
('admin', '$2y$10$MYUbIlEVW7V0IZhU8Aot4.qsGC94TA9vurnv0BYgRNrifiXt4gLMS', 'admin@example.com', 'admin');

