-- Database: project_prakoemweb

-- Table: users
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) NOT NULL,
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
    has_whiteboard BOOLEAN DEFAULT FALSE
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
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (room_id) REFERENCES rooms(id)
);

-- Insert Sample Rooms (Gedung F)
INSERT INTO rooms (name, capacity, floor, has_projector, has_hdmi, has_ac, has_sound, has_whiteboard) VALUES 
('F 201', 40, 2, TRUE, TRUE, TRUE, TRUE, TRUE),
('F 202', 30, 2, TRUE, FALSE, TRUE, FALSE, TRUE),
('F 301', 40, 3, TRUE, TRUE, TRUE, TRUE, TRUE),
('Lab Komputer', 25, 3, TRUE, TRUE, TRUE, FALSE, TRUE),
('F 305', 30, 3, FALSE, FALSE, TRUE, FALSE, TRUE);
