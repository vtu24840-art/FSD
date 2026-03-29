-- Campus Event Portal Database
CREATE DATABASE IF NOT EXISTS campus_portal;
USE campus_portal;

-- Users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    student_id VARCHAR(20) UNIQUE NOT NULL,
    department VARCHAR(100),
    year_of_study INT,
    phone VARCHAR(20),
    role ENUM('student','admin') DEFAULT 'student',
    profile_image VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Event categories
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    icon VARCHAR(50) DEFAULT 'calendar',
    color VARCHAR(20) DEFAULT '#4f46e5'
);

-- Events table
CREATE TABLE IF NOT EXISTS events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    category_id INT,
    venue VARCHAR(200),
    event_date DATE NOT NULL,
    event_time TIME NOT NULL,
    end_time TIME,
    max_capacity INT DEFAULT 100,
    registered_count INT DEFAULT 0,
    image VARCHAR(255) DEFAULT NULL,
    organizer VARCHAR(100),
    is_featured TINYINT DEFAULT 0,
    status ENUM('upcoming','ongoing','completed','cancelled') DEFAULT 'upcoming',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
);

-- Registrations table
CREATE TABLE IF NOT EXISTS registrations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    event_id INT NOT NULL,
    registration_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    attendance_status ENUM('registered','attended','absent') DEFAULT 'registered',
    ticket_code VARCHAR(20) UNIQUE NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE,
    UNIQUE KEY unique_registration (user_id, event_id)
);

-- Announcements
CREATE TABLE IF NOT EXISTS announcements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    content TEXT,
    posted_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (posted_by) REFERENCES users(id) ON DELETE SET NULL
);

-- Insert default admin
INSERT INTO users (full_name, email, password, student_id, department, role)
VALUES ('Admin User', 'admin@campus.edu', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'ADMIN001', 'Administration', 'admin');

-- Insert categories
INSERT INTO categories (name, icon, color) VALUES
('Academic', 'book-open', '#3b82f6'),
('Cultural', 'music', '#8b5cf6'),
('Sports', 'activity', '#10b981'),
('Technical', 'cpu', '#f59e0b'),
('Workshop', 'tool', '#ef4444'),
('Social', 'users', '#06b6d4');

-- Insert sample events
INSERT INTO events (title, description, category_id, venue, event_date, event_time, end_time, max_capacity, organizer, is_featured, status) VALUES
('Annual Tech Symposium 2025', 'Join us for a full-day symposium featuring talks from industry leaders, workshops on emerging technologies, and networking opportunities. Topics include AI, Blockchain, and Cloud Computing.', 4, 'Main Auditorium', '2025-04-15', '09:00:00', '17:00:00', 500, 'CS Department', 1, 'upcoming'),
('Spring Cultural Fest', 'Celebrate diversity with performances, food stalls, art exhibitions, and cultural showcases from students across the campus.', 2, 'Campus Grounds', '2025-04-20', '11:00:00', '20:00:00', 1000, 'Cultural Committee', 1, 'upcoming'),
('Inter-Department Cricket Tournament', 'Annual cricket tournament open to all departments. Register your team and compete for the championship trophy!', 3, 'Sports Complex', '2025-04-10', '08:00:00', '18:00:00', 200, 'Sports Club', 0, 'upcoming'),
('Machine Learning Workshop', 'Hands-on workshop covering fundamentals of ML, practical projects using Python and TensorFlow. Laptops required.', 5, 'Computer Lab 3', '2025-04-08', '10:00:00', '13:00:00', 60, 'AI Research Club', 0, 'upcoming'),
('Research Paper Presentation', 'Present your research to faculty and peers. Open to final year students. Prizes for top 3 papers.', 1, 'Seminar Hall B', '2025-04-25', '09:30:00', '16:00:00', 150, 'Research Committee', 0, 'upcoming'),
('Campus Photography Contest', 'Capture the essence of campus life. Submit your best photos and win exciting prizes. Theme: "Moments of Learning"', 2, 'Art Gallery', '2025-05-01', '10:00:00', '15:00:00', 100, 'Photography Club', 0, 'upcoming');

-- Insert sample announcement
INSERT INTO announcements (title, content, posted_by) VALUES
('Registration Open for Tech Symposium', 'Early bird registrations are now open for the Annual Tech Symposium. Register before April 10 for a 20% discount on workshop sessions.', 1),
('New Facility: Innovation Lab', 'We are excited to announce the opening of our new Innovation Lab equipped with 3D printers, AR/VR equipment, and collaborative workspaces.', 1);
