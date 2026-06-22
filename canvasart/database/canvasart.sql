-- ============================================================
-- CanvasArt Gallery - Database SQL File
-- Created for University Final Lab Evaluation
-- ============================================================

-- Step 1: Create and select the database
CREATE DATABASE IF NOT EXISTS canvasart_gallery CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE canvasart_gallery;

-- ============================================================
-- TABLE: categories
-- Stores artwork categories (e.g., Painting, Sculpture)
-- ============================================================
CREATE TABLE IF NOT EXISTS categories (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    name       VARCHAR(100)  NOT NULL,
    slug       VARCHAR(100)  NOT NULL UNIQUE,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================================
-- TABLE: artworks
-- Stores all artwork information
-- ============================================================
CREATE TABLE IF NOT EXISTS artworks (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    title        VARCHAR(200)  NOT NULL,
    artist_name  VARCHAR(150)  NOT NULL,
    category_id  INT           NOT NULL,
    description  TEXT,
    medium       VARCHAR(100),          -- e.g., Oil on canvas
    dimensions   VARCHAR(100),          -- e.g., 24x36 inches
    year_created YEAR,
    price        DECIMAL(10,2) DEFAULT 0.00,
    image        VARCHAR(255)  NOT NULL,
    is_featured  TINYINT(1)    DEFAULT 0,  -- 1 = featured on homepage
    status       ENUM('active','inactive') DEFAULT 'active',
    created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================================
-- TABLE: admin_users
-- Stores admin login credentials
-- ============================================================
CREATE TABLE IF NOT EXISTS admin_users (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    username   VARCHAR(50)  NOT NULL UNIQUE,
    password   VARCHAR(255) NOT NULL,   -- bcrypt hashed
    email      VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================================
-- TABLE: contact_messages
-- Stores messages submitted via the contact form
-- ============================================================
CREATE TABLE IF NOT EXISTS contact_messages (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    name       VARCHAR(100) NOT NULL,
    email      VARCHAR(150) NOT NULL,
    subject    VARCHAR(200),
    message    TEXT         NOT NULL,
    is_read    TINYINT(1)   DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================================
-- SEED DATA: Categories
-- ============================================================
INSERT INTO categories (name, slug, description) VALUES
('Painting',    'painting',    'Traditional and contemporary paintings in various mediums.'),
('Sculpture',   'sculpture',   'Three-dimensional artworks in stone, metal, and mixed media.'),
('Photography', 'photography', 'Fine art photography and digital prints.'),
('Drawing',     'drawing',     'Pencil, charcoal, and ink drawings.'),
('Digital Art', 'digital-art', 'Computer-generated and digitally created artwork.'),
('Watercolor',  'watercolor',  'Delicate watercolor paintings on paper and canvas.');

-- ============================================================
-- SEED DATA: Admin User
-- Username: admin  |  Password: admin123
-- (Password hashed with bcrypt cost factor 10)
-- ============================================================
INSERT INTO admin_users (username, password, email) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@canvasart.com');
-- NOTE: The hash above corresponds to the plain-text password "password"
-- Run this PHP snippet to regenerate for "admin123":
--   echo password_hash('admin123', PASSWORD_BCRYPT);

-- ============================================================
-- SEED DATA: Sample Artworks
-- (images point to placeholder filenames – replace with real uploads)
-- ============================================================
INSERT INTO artworks (title, artist_name, category_id, description, medium, dimensions, year_created, price, image, is_featured) VALUES
('Golden Horizon',    'Elena Vasquez',  1, 'A breathtaking sunrise over rolling hills painted with expressive brushstrokes that capture the fleeting magic of early morning light.',             'Oil on Canvas',   '36x48 inches', 2023, 2400.00, 'artwork1.jpg', 1),
('Urban Geometry',    'Marcus Chen',    5, 'An exploration of city architecture through bold geometric shapes and a vibrant digital palette, reflecting the rhythm of modern urban life.',    'Digital Print',   '24x24 inches', 2024, 850.00,  'artwork2.jpg', 1),
('Silent Waters',     'Aria Patel',     6, 'Tranquil watercolor study of a misty lake at dawn. Soft washes of blue and grey evoke a profound sense of peace and solitude.',               'Watercolor',      '18x24 inches', 2023, 1200.00, 'artwork3.jpg', 1),
('Eternal Form',      'James Holloway', 2, 'A monumental marble sculpture exploring the duality of strength and vulnerability in the human form.',                                          'Marble',          '24 inches tall', 2022, 8500.00, 'artwork4.jpg', 1),
('Fragments of Time', 'Sofia Nakamura', 3, 'Black-and-white documentary photograph capturing the beauty found in everyday decay and the passage of time.',                                  'Silver Gelatin',  '16x20 inches', 2024, 650.00,  'artwork5.jpg', 1),
('Ember Dance',       'Leo Reyes',      4, 'Charcoal and conte crayon drawing inspired by flamenco dancers. Dynamic lines convey motion, passion, and raw emotional energy.',              'Charcoal/Conté',  '20x30 inches', 2023, 980.00,  'artwork6.jpg', 1),
('Verdant Dreams',    'Elena Vasquez',  1, 'Lush impressionistic garden scene rendered in thick impasto strokes, celebrating the abundance and chaos of untended nature.',                 'Acrylic on Board','30x40 inches', 2023, 1800.00, 'artwork7.jpg', 0),
('Neon Labyrinth',    'Marcus Chen',    5, 'A cyberpunk-inspired digital artwork of a maze-like cityscape lit by neon reflections in rain-soaked streets.',                               'Digital',         '4K Resolution', 2024, 420.00,  'artwork8.jpg', 0),
('Morning Mist',      'Aria Patel',     6, 'Delicate watercolor capturing fog lifting off a mountain valley, using wet-on-wet technique for soft, luminous atmospheric effects.',          'Watercolor',      '12x16 inches', 2024, 750.00,  'artwork9.jpg', 0);

-- ============================================================
-- END OF SQL FILE
-- ============================================================