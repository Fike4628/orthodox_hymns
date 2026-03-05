-- Fix Users and Categories for Ethiopian Orthodox Hymns
-- Run this in phpMyAdmin to fix the foreign key error and add all categories

USE ethiopian_orthodox_hymns;

-- First, check if admin user exists, if not create it
INSERT IGNORE INTO users (id, username, email, password, role, full_name, status, created_at, updated_at) 
VALUES (1, 'admin', 'admin@ethiopianhymns.org', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'System Administrator', 'active', NOW(), NOW());

-- Clear existing categories to avoid duplicates
TRUNCATE TABLE hymn_categories;
DELETE FROM categories;

-- Insert all 11 categories in Oromo, Amharic, and English
INSERT INTO categories (id, name_om, name_am, name_en, description_om, description_am, color_code, sort_order, is_active, created_by, created_at, updated_at) VALUES 
(1, 'Fannoo (Masqala)', 'የመስቀል ፋርፋና', 'Finding of the Cross', 'Faarfannaa Fannoo Masqalaa', 'የመስቀል በዓል ፋርፋናዎች', '#E91E63', 1, TRUE, 1, NOW(), NOW()),
(2, 'Faarfannaa Dhaloota Kiristoos', 'የገና ፋርፋና', 'Christmas Hymns', 'Faarfannaa Dhaloota Gooftaa keenya Yesuus Kiristoos', 'የገና በዓል ፋርፋናዎች', '#FF5722', 2, TRUE, 1, NOW(), NOW()),
(3, 'Faarfannaa Cuuphaa (Timkat)', 'የጥምቀት ፋርፋና', 'Epiphany Hymns', 'Faarfannaa Cuuphaa Gooftaa keenya', 'የጥምቀት በዓል ፋርፋናዎች', '#2196F3', 3, TRUE, 1, NOW(), NOW()),
(4, 'Faarfannaa Hosaa\'iinaa', 'የሆሳዕና ፋርፋና', 'Palm Sunday Hymns', 'Faarfannaa Hosaa\'iinaa', 'የሆሳዕና በዓል ፋርፋናዎች', '#4CAF50', 4, TRUE, 1, NOW(), NOW()),
(5, 'Faarfannaa Du\'aa Ka\'uumsaa', 'የትንሳኤ ፋርፋና', 'Resurrection/Easter Hymns', 'Faarfannaa Du\'aa Ka\'uumsa Gooftaa keenya', 'የትንሳኤ በዓል ፋርፋናዎች', '#8BC34A', 5, TRUE, 1, NOW(), NOW()),
(6, 'Faarfannaa Bara Haarawaa', 'የአዲስ ዓመት ፋርፋና', 'New Year Hymns', 'Faarfannaa Bara Haarawaa Itoophiyaa', 'የአዲስ ዓመት ፋርፋናዎች', '#FF9800', 6, TRUE, 1, NOW(), NOW()),
(7, 'Faarfannaa Yeroo Hundaa', 'አጠቃላይ ፋርፋና', 'General/Anytime Hymns', 'Faarfannaa yeroo hundaa fayyadamuu dandeenyu', 'አጠቃላይ የቤተክርስቲያን ፋርፋናዎች', '#607D8B', 7, TRUE, 1, NOW(), NOW()),
(8, 'Faarfannaa Dubartii Maariyaam', 'የማርያም ፋርፋና', 'Hymns of St. Mary', 'Faarfannaa Dubartii Qulqullittii Maariyaam', 'የቅድስት ድንግል ማርያም ፋርፋናዎች', '#9C27B0', 8, TRUE, 1, NOW(), NOW()),
(9, 'Faarfannaa Ergammootaa', 'የሐዋርያት ፋርፋና', 'Apostles Hymns', 'Faarfannaa Ergammoota Qulqulluu', 'የሐዋርያት ፋርፋናዎች', '#3F51B5', 9, TRUE, 1, NOW(), NOW()),
(10, 'Faarfannaa Qulqullootaa', 'የቅዱሳን ፋርፋና', 'Saints Hymns', 'Faarfannaa Qulqulloota', 'የቅዱሳን ፋርፋናዎች', '#795548', 10, TRUE, 1, NOW(), NOW()),
(11, 'Faarfannaa Faaruu Gaabii', 'የጾም ፋርፋና', 'Fasting/Lent Hymns', 'Faarfannaa Faaruu Gaabii fi Soomaa', 'የጾም ዘመን ፋርፋናዎች', '#673AB7', 11, TRUE, 1, NOW(), NOW());

-- Verify the data
SELECT 'Users created:' as Info;
SELECT id, username, email, role FROM users;

SELECT 'Categories created:' as Info;
SELECT id, name_om, name_am, name_en FROM categories ORDER BY sort_order;
