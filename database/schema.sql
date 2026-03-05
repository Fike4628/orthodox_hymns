-- Ethiopian Orthodox Hymns Database Schema
-- Created for the Ethiopian Orthodox Tewahedo Church Hymns Repository

-- Create database
CREATE DATABASE IF NOT EXISTS ethiopian_orthodox_hymns 
CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;

USE ethiopian_orthodox_hymns;
-- Users table
CREATE TABLE users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('super_admin', 'admin', 'editor', 'moderator', 'user') DEFAULT 'user',
    full_name VARCHAR(100),
    phone VARCHAR(20),
    church_affiliation VARCHAR(100),
    status ENUM('active', 'inactive', 'suspended', 'pending') DEFAULT 'active',
    email_verified_at TIMESTAMP NULL,
    last_login TIMESTAMP NULL,
    remember_token VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_role_status (role, status),
    INDEX idx_email_verified (email_verified_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Categories table
CREATE TABLE categories (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name_am VARCHAR(100) NOT NULL,
    name_om VARCHAR(100),
    name_en VARCHAR(100),
    description_am TEXT,
    description_om TEXT,
    description_en TEXT,
    color_code VARCHAR(7) DEFAULT '#4CAF50',
    icon_path VARCHAR(255),
    parent_id INT UNSIGNED NULL,
    sort_order INT DEFAULT 0,
    is_active BOOLEAN DEFAULT TRUE,
    created_by INT UNSIGNED NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (parent_id) REFERENCES categories(id) ON DELETE CASCADE,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY uk_name_am (name_am),
    INDEX idx_parent_active (parent_id, is_active)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Liturgical seasons table
CREATE TABLE liturgical_seasons (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name_am VARCHAR(100) NOT NULL,
    name_om VARCHAR(100),
    name_en VARCHAR(100),
    description TEXT,
    start_month TINYINT UNSIGNED,
    start_day TINYINT UNSIGNED,
    end_month TINYINT UNSIGNED,
    end_day TINYINT UNSIGNED,
    is_virtual BOOLEAN DEFAULT FALSE COMMENT 'If dates vary annually (e.g., Easter)',
    color_code VARCHAR(7) DEFAULT '#2196F3',
    icon_path VARCHAR(255),
    sort_order INT DEFAULT 0,
    is_active BOOLEAN DEFAULT TRUE,
    created_by INT UNSIGNED NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY uk_name_am (name_am),
    INDEX idx_active_order (is_active, sort_order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Hymns table
CREATE TABLE hymns (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title_am VARCHAR(255) NOT NULL,
    title_om VARCHAR(255),
    title_en VARCHAR(255),
    audio_path VARCHAR(255) NOT NULL,
    lyrics_am TEXT,
    lyrics_om TEXT,
    lyrics_en TEXT,
    duration INT UNSIGNED COMMENT 'Duration in seconds',
    file_size INT UNSIGNED COMMENT 'Size in bytes',
    bitrate INT UNSIGNED COMMENT 'Audio bitrate in kbps',
    sample_rate INT UNSIGNED COMMENT 'Audio sample rate in Hz',
    downloads_enabled BOOLEAN DEFAULT TRUE,
    download_count INT UNSIGNED DEFAULT 0,
    play_count INT UNSIGNED DEFAULT 0,
    favorite_count INT UNSIGNED DEFAULT 0,
    liturgical_season_id INT UNSIGNED,
    uploaded_by INT UNSIGNED NOT NULL,
    reviewed_by INT UNSIGNED,
    status ENUM('draft', 'pending', 'approved', 'rejected', 'archived') DEFAULT 'pending',
    rejection_reason TEXT,
    metadata JSON COMMENT 'Additional metadata in JSON format',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    reviewed_at TIMESTAMP NULL,
    published_at TIMESTAMP NULL,
    FOREIGN KEY (uploaded_by) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (reviewed_by) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (liturgical_season_id) REFERENCES liturgical_seasons(id) ON DELETE SET NULL,
    FULLTEXT INDEX ft_search_am (title_am, lyrics_am),
    FULLTEXT INDEX ft_search_om (title_om, lyrics_om),
    INDEX idx_status_published (status, published_at),
    INDEX idx_season (liturgical_season_id),
    INDEX idx_uploaded_by (uploaded_by)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Hymn categories (many-to-many relationship)
CREATE TABLE hymn_categories (
    hymn_id INT UNSIGNED NOT NULL,
    category_id INT UNSIGNED NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (hymn_id, category_id),
    FOREIGN KEY (hymn_id) REFERENCES hymns(id) ON DELETE CASCADE,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE,
    INDEX idx_category_hymn (category_id, hymn_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- User favorites
CREATE TABLE user_favorites (
    user_id INT UNSIGNED NOT NULL,
    hymn_id INT UNSIGNED NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (user_id, hymn_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (hymn_id) REFERENCES hymns(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Playlists
CREATE TABLE playlists (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    is_public BOOLEAN DEFAULT FALSE,
    play_count INT UNSIGNED DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user (user_id, is_public)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Playlist hymns
CREATE TABLE playlist_hymns (
    playlist_id INT UNSIGNED NOT NULL,
    hymn_id INT UNSIGNED NOT NULL,
    sort_order INT DEFAULT 0,
    added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (playlist_id, hymn_id),
    FOREIGN KEY (playlist_id) REFERENCES playlists(id) ON DELETE CASCADE,
    FOREIGN KEY (hymn_id) REFERENCES hymns(id) ON DELETE CASCADE,
    INDEX idx_playlist_order (playlist_id, sort_order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Activity logs
CREATE TABLE activity_logs (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NULL,
    activity_type VARCHAR(50) NOT NULL,
    description TEXT,
    ip_address VARCHAR(45),
    user_agent TEXT,
    metadata JSON,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_user_activity (user_id, activity_type, created_at),
    INDEX idx_activity_date (activity_type, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert default admin user (password: admin123)
INSERT INTO users (username, email, password, role, full_name, status) VALUES 
('admin', 'admin@ethiopianhymns.org', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'System Administrator', 'active');

-- Insert default categories
INSERT INTO categories (name_am, name_om, name_en, description_am, color_code, sort_order, created_by) VALUES 
('የማርያም ፋርፋና', 'Faarfanna Dubartii Maariyaam', 'Hymns of St. Mary', 'የቅዱስ ድንግል ማርያምን የሚያመሰግኑ ፋርፋናዎች', '#E91E63', 1, 1),
('የስእልት ፋርፋና', 'Faarfanna Sii\'oola', 'Lent Hymns', 'የጾመ ስእልት ዘመን ፋርፋናዎች', '#9C27B0', 2, 1),
('የፋሲካ ፋርፋና', 'Faarfanna Faasikaa', 'Easter Hymns', 'የፋሲካ በዓል ፋርፋናዎች', '#4CAF50', 3, 1),
('የገና ፋርፋና', 'Faarfanna Ganna', 'Christmas Hymns', 'የገና በዓል ፋርፋናዎች', '#FF5722', 4, 1),
('የቅዱሳን ፋርፋና', 'Faarfanna Qulqulloota', 'Saints Hymns', 'የቅዱሳንን የሚያመሰግኑ ፋርፋናዎች', '#3F51B5', 5, 1),
('አጠቃላይ ፋርፋና', 'Faarfanna Guutuu', 'General Hymns', 'አጠቃላይ የቤተክርስቲያን ፋርፋናዎች', '#607D8B', 6, 1),
('የአዲስ ዓመት ፋርፋና', 'Faarfanna Bara Haarawaa', 'New Year Hymns', 'የኢትዮጵያ አዲስ ዓመት ፋርፋናዎች', '#FF9800', 7, 1),
('የነቢያት ፋርፋና', 'Faarfanna Faaruu Warabii', 'Prophetic Hymns', 'የነቢያትን የሚያመሰግኑ ፋርፋናዎች', '#795548', 8, 1);

-- Insert default liturgical seasons
INSERT INTO liturgical_seasons (name_am, name_om, name_en, description, start_month, start_day, end_month, end_day, color_code, sort_order, created_by) VALUES 
('ስእልት', 'Sii\'oola', 'Great Lent', 'የጾመ ስእልት ዘመን', 3, 10, 4, 15, '#9C27B0', 1, 1),
('ፋሲካ', 'Faasikaa', 'Easter Season', 'የፋሲካ ዘመን', 4, 16, 5, 15, '#4CAF50', 2, 1),
('ገነት', 'Genet', 'New Year', 'የኢትዮጵያ አዲስ ዓመት', 9, 11, 9, 20, '#FF5722', 3, 1);

-- Insert sample hymns
INSERT INTO hymns (title_am, title_om, title_en, audio_path, lyrics_am, duration, file_size, uploaded_by, status, published_at) VALUES 
('የእመቤታችን ማርያም መዝሙር', 'Faarfanna Dubartii Maariyaam', 'Hymn to Our Lady Mary', 
 'audio/hymn_001.mp3', 
 'ማርያም ማርያም የእግዚአብሔር እናት\nየሰማይ ንግሥት የምድር መስተዋት\nበአንቺ ምስጋና ሰማይ ይሞላል\nበአንቺ ክብር ምድር ትጸናለች', 
 272, 4259840, 1, 'approved', NOW()),

('የጾመ ነቢያት መዝሙር', 'Faarfanna Tsoome Nebiyat', 'Fast of the Prophets Hymn', 
 'audio/hymn_002.mp3', 
 'ጾመ ነቢያት በእውነት ነው\nየእግዚአብሔር ቃል እናዘምርበታለሁ\nበጸሎትና በጾም እንጸናለን\nበቅዱሳን መንገድ እንሄዳለን', 
 225, 3538944, 1, 'approved', NOW()),

('የፋሲካ መዝሙር', 'Faarfanna Faasikaa', 'Easter Hymn', 
 'audio/hymn_003.mp3', 
 'ፋሲካ በዓል የምስጋና በዓል\nክርስቶስ ተነስቶ ሞትን አሸነፈ\nበምስጋና እንዘምር እንደምስጋኜ\nበፍቅርና በሰላም እንኖራለን', 
 312, 4894720, 1, 'approved', NOW());

-- Link hymns to categories
INSERT INTO hymn_categories (hymn_id, category_id) VALUES 
(1, 1), (1, 6),  -- Mary hymn -> Mary category + General
(2, 2), (2, 6),  -- Prophets hymn -> Lent category + General  
(3, 3), (3, 6);  -- Easter hymn -> Easter category + General

-- Create indexes for better performance
CREATE INDEX idx_hymns_title ON hymns(title_am);
CREATE INDEX idx_hymns_status_created ON hymns(status, created_at);
CREATE INDEX idx_categories_active ON categories(is_active);
CREATE INDEX idx_users_active ON users(status);

-- Create view for approved hymns with categories
CREATE VIEW approved_hymns AS
SELECT h.*, GROUP_CONCAT(c.name_am) as categories
FROM hymns h
LEFT JOIN hymn_categories hc ON h.id = hc.hymn_id
LEFT JOIN categories c ON hc.category_id = c.id
WHERE h.status = 'approved'
GROUP BY h.id;

-- Grant necessary permissions (adjust as needed for your setup)
-- GRANT SELECT, INSERT, UPDATE, DELETE ON ethiopian_orthodox_hymns.* TO 'hymns_user'@'localhost' IDENTIFIED BY 'your_password';
-- FLUSH PRIVILEGES;
