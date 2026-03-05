-- Updated Schema: Remove audio requirements and add proper error handling
-- Run this to update your existing database

USE ethiopian_orthodox_hymns;

-- Modify hymns table to remove audio requirement and make fields optional
ALTER TABLE hymns 
    MODIFY COLUMN audio_path VARCHAR(255) NULL,
    MODIFY COLUMN title_am VARCHAR(255) NULL,
    MODIFY COLUMN title_om VARCHAR(255) NULL,
    MODIFY COLUMN title_en VARCHAR(255) NULL;

-- Add index for better performance
CREATE INDEX IF NOT EXISTS idx_hymns_created ON hymns(created_at DESC);

-- Verify the changes
DESCRIBE hymns;
