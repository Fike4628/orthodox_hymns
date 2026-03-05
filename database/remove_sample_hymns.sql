-- Remove Sample/Unwanted Hymns from Database
-- Run this script in phpMyAdmin to remove the 3 unwanted hymns

-- Delete hymns with Amharic titles (sample hymns)
DELETE FROM hymns 
WHERE title LIKE '%የእመቤታችን ማርያም%' 
   OR title LIKE '%የጾመ ነቢያት%' 
   OR title LIKE '%የፋሲካ%'
   OR title LIKE 'Faarfanna Dubartii Maariyaam%'
   OR title LIKE 'Faarfanna Faasikaa%'
   OR title LIKE 'Faarfanna Tsoome%'
   OR lyrics LIKE '%ማርያም ማርያም የእግዚአብሔር እናት%'
   OR lyrics LIKE '%ጾመ ነቢያት በእውነት ነው%'
   OR lyrics LIKE '%ፋሲካ በዓል የምስጋና በዓል%';

-- Verify deletion
SELECT COUNT(*) as remaining_hymns FROM hymns;

-- Show remaining hymns
SELECT id, title, category_id, created_at FROM hymns ORDER BY created_at DESC;
