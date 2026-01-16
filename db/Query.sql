-- Create Database
CREATE DATABASE IF NOT EXISTS radiant_beauty;
USE radiant_beauty;

-- Appointments Table
CREATE TABLE IF NOT EXISTS appointments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    preferred_date DATE NOT NULL,
    preferred_time VARCHAR(50) NOT NULL,
    service VARCHAR(100) NOT NULL,
    doctor VARCHAR(100),
    additional_notes TEXT,
    status ENUM('pending', 'confirmed', 'completed', 'cancelled') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_date (preferred_date),
    INDEX idx_email (email),
    INDEX idx_status (status)
);

-- Consultations Table
CREATE TABLE IF NOT EXISTS consultations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    consultation_date DATE NOT NULL,
    service VARCHAR(100) NOT NULL,
    message TEXT,
    status ENUM('pending', 'contacted', 'completed') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_date (consultation_date),
    INDEX idx_email (email)
);

-- Newsletter Subscribers Table
CREATE TABLE IF NOT EXISTS newsletter_subscribers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(100) NOT NULL UNIQUE,
    status ENUM('active', 'unsubscribed') DEFAULT 'active',
    subscribed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    unsubscribed_at TIMESTAMP NULL,
    INDEX idx_email (email),
    INDEX idx_status (status)
);

-- Contact Messages Table
CREATE TABLE IF NOT EXISTS contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    subject VARCHAR(200),
    message TEXT NOT NULL,
    status ENUM('new', 'read', 'replied', 'archived') DEFAULT 'new',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_status (status)
);

-- Services Table
CREATE TABLE IF NOT EXISTS services (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    category VARCHAR(50) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2),
    duration INT COMMENT 'Duration in minutes',
    image_url VARCHAR(255),
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_category (category),
    INDEX idx_active (is_active)
);

-- Doctors/Staff Table
CREATE TABLE IF NOT EXISTS staff (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    title VARCHAR(100),
    specialization VARCHAR(100),
    email VARCHAR(100) UNIQUE,
    phone VARCHAR(20),
    bio TEXT,
    image_url VARCHAR(255),
    facebook_url VARCHAR(255),
    twitter_url VARCHAR(255),
    instagram_url VARCHAR(255),
    linkedin_url VARCHAR(255),
    is_active BOOLEAN DEFAULT TRUE,
    display_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_active (is_active)
);

-- Blog Posts Table
CREATE TABLE IF NOT EXISTS blog_posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    slug VARCHAR(200) UNIQUE NOT NULL,
    excerpt TEXT,
    content TEXT NOT NULL,
    featured_image VARCHAR(255),
    author_id INT,
    category VARCHAR(50),
    tags VARCHAR(255),
    status ENUM('draft', 'published', 'archived') DEFAULT 'draft',
    views INT DEFAULT 0,
    published_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (author_id) REFERENCES staff(id) ON DELETE SET NULL,
    INDEX idx_slug (slug),
    INDEX idx_status (status),
    INDEX idx_published (published_at)
);

-- Testimonials Table
CREATE TABLE IF NOT EXISTS testimonials (
    id INT AUTO_INCREMENT PRIMARY KEY,
    client_name VARCHAR(100) NOT NULL,
    client_title VARCHAR(100),
    testimonial TEXT NOT NULL,
    rating INT CHECK (rating >= 1 AND rating <= 5),
    image_url VARCHAR(255),
    is_featured BOOLEAN DEFAULT FALSE,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_active (is_active),
    INDEX idx_featured (is_featured)
);

-- Gallery Images Table
CREATE TABLE IF NOT EXISTS gallery_images (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100),
    description TEXT,
    image_url VARCHAR(255) NOT NULL,
    category VARCHAR(50),
    display_order INT DEFAULT 0,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_category (category),
    INDEX idx_active (is_active)
);

-- Admin Users Table
CREATE TABLE IF NOT EXISTS admin_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    full_name VARCHAR(100),
    role ENUM('super_admin', 'admin', 'staff') DEFAULT 'staff',
    last_login TIMESTAMP NULL,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_username (username),
    INDEX idx_email (email)
);

-- Insert Sample Services
INSERT INTO services (name, category, description, price, duration) VALUES
('Mini Facelift', 'Facial Procedures', 'Non-surgical facial rejuvenation treatment', 159.50, 60),
('Body Contouring', 'Body Procedures', 'Advanced body sculpting procedure', 299.00, 90),
('Laser Hair Removal', 'Laser Therapy', 'Permanent hair reduction treatment', 125.00, 45),
('Anti-Aging Treatment', 'Anti-Aging', 'Comprehensive anti-aging facial treatment', 199.00, 75),
('Chemical Peel', 'Facial Procedures', 'Deep exfoliation and skin renewal', 149.00, 60),
('Botox Injection', 'Anti-Aging', 'Wrinkle reduction treatment', 350.00, 30),
('Dermal Fillers', 'Facial Procedures', 'Volume restoration and facial contouring', 450.00, 45),
('Microdermabrasion', 'Facial Procedures', 'Skin resurfacing treatment', 120.00, 50);

-- Insert Sample Staff
INSERT INTO staff (full_name, title, specialization, email, phone, bio) VALUES
('Dr. Sarah Mitchell', 'MD, FAAD', 'Lead Aesthetic Specialist', 'sarah.mitchell@radiantbeauty.com', '+1-555-0101', 'Dr. Mitchell has over 15 years of experience in aesthetic medicine and specializes in non-surgical facial rejuvenation.'),
('Dr. James Anderson', 'MD', 'Dermatologist', 'james.anderson@radiantbeauty.com', '+1-555-0102', 'Board-certified dermatologist with expertise in advanced laser treatments and skin care.'),
('Dr. Emily Roberts', 'MD, FACS', 'Cosmetic Surgeon', 'emily.roberts@radiantbeauty.com', '+1-555-0103', 'Specialized in cosmetic surgery with a focus on natural-looking results and patient satisfaction.');

-- Insert Sample Blog Posts
INSERT INTO blog_posts (title, slug, excerpt, content, category, author_id, status, published_at) VALUES
('Natural Glow Secrets for Party Season', 'natural-glow-secrets-party-season', 'Discover the best treatments to achieve radiant skin for the holidays', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Learn about our top treatments for achieving that perfect party glow...', 'Skincare', 1, 'published', '2024-12-15 10:00:00'),
('Top 10 Skincare Tips for Winter', 'top-10-skincare-tips-winter', 'Learn how to protect your skin during the cold winter months', 'Winter can be harsh on your skin. Here are our expert tips for maintaining healthy, glowing skin all season long...', 'Skincare', 2, 'published', '2024-12-10 10:00:00'),
('Anti-Aging Treatments That Work', 'anti-aging-treatments-that-work', 'Explore the most effective anti-aging procedures available today', 'Aging is natural, but that doesn\'t mean you can\'t look your best. Discover our most effective anti-aging treatments...', 'Anti-Aging', 3, 'published', '2024-12-05 10:00:00');

-- Insert Sample Testimonials
INSERT INTO testimonials (client_name, client_title, testimonial, rating, is_featured) VALUES
('Catalin Grelmar', 'Business Owner', 'Outstanding service and results! The team at Radiant Beauty truly cares about their clients. I highly recommend them for anyone looking for aesthetic treatments.', 5, TRUE),
('Jennifer Smith', 'Marketing Manager', 'Professional, friendly, and incredibly skilled. My experience exceeded all expectations. The results are amazing!', 5, TRUE),
('Michael Chen', 'Entrepreneur', 'The best aesthetic clinic I have ever visited. The doctors are knowledgeable and the facility is state-of-the-art.', 5, FALSE);

-- Create Views for Reports
CREATE OR REPLACE VIEW appointment_statistics AS
SELECT 
    DATE(preferred_date) as date,
    COUNT(*) as total_appointments,
    SUM(CASE WHEN status = 'confirmed' THEN 1 ELSE 0 END) as confirmed,
    SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending,
    SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed,
    SUM(CASE WHEN status = 'cancelled' THEN 1 ELSE 0 END) as cancelled
FROM appointments
GROUP BY DATE(preferred_date)
ORDER BY date DESC;

CREATE OR REPLACE VIEW popular_services AS
SELECT 
    service,
    COUNT(*) as booking_count,
    AVG(CASE 
        WHEN status = 'completed' THEN 1 
        WHEN status = 'cancelled' THEN 0 
        ELSE NULL 
    END) * 100 as completion_rate
FROM appointments
GROUP BY service
ORDER BY booking_count DESC;

-- Create Stored Procedures
DELIMITER //

CREATE PROCEDURE book_appointment(
    IN p_full_name VARCHAR(100),
    IN p_email VARCHAR(100),
    IN p_phone VARCHAR(20),
    IN p_preferred_date DATE,
    IN p_preferred_time VARCHAR(50),
    IN p_service VARCHAR(100),
    IN p_doctor VARCHAR(100),
    IN p_notes TEXT
)
BEGIN
    INSERT INTO appointments (
        full_name, email, phone, preferred_date, 
        preferred_time, service, doctor, additional_notes
    ) VALUES (
        p_full_name, p_email, p_phone, p_preferred_date,
        p_preferred_time, p_service, p_doctor, p_notes
    );
    
    SELECT LAST_INSERT_ID() as appointment_id;
END //

CREATE PROCEDURE add_newsletter_subscriber(
    IN p_email VARCHAR(100)
)
BEGIN
    INSERT INTO newsletter_subscribers (email)
    VALUES (p_email)
    ON DUPLICATE KEY UPDATE 
        status = 'active',
        subscribed_at = CURRENT_TIMESTAMP;
        
    SELECT ROW_COUNT() as success;
END //

DELIMITER ;

-- Create Triggers
DELIMITER //

CREATE TRIGGER update_appointment_timestamp
BEFORE UPDATE ON appointments
FOR EACH ROW
BEGIN
    SET NEW.updated_at = CURRENT_TIMESTAMP;
END //

CREATE TRIGGER increment_blog_views
AFTER INSERT ON blog_posts
FOR EACH ROW
BEGIN
    UPDATE blog_posts SET views = 0 WHERE id = NEW.id;
END //

DELIMITER ;

-- Sample Admin User (password: admin123 - hash this in production!)
INSERT INTO admin_users (username, email, password_hash, full_name, role) VALUES
('admin', 'admin@radiantbeauty.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'System Administrator', 'super_admin');

-- Grant Permissions (adjust as needed)
-- GRANT ALL PRIVILEGES ON radiant_beauty.* TO 'rb_user'@'localhost' IDENTIFIED BY 'your_secure_password';
-- FLUSH PRIVILEGES;