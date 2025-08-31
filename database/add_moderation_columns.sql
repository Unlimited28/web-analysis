-- Add moderation columns to blogs table
ALTER TABLE blogs ADD COLUMN IF NOT EXISTS moderation_status ENUM('pending', 'approved', 'rejected', 'flagged') DEFAULT 'pending';
ALTER TABLE blogs ADD COLUMN IF NOT EXISTS moderation_reason TEXT DEFAULT NULL;
ALTER TABLE blogs ADD COLUMN IF NOT EXISTS moderated_by INT DEFAULT NULL;
ALTER TABLE blogs ADD COLUMN IF NOT EXISTS moderated_at TIMESTAMP NULL DEFAULT NULL;
ALTER TABLE blogs ADD COLUMN IF NOT EXISTS featured_image VARCHAR(255) DEFAULT NULL;

-- Add foreign key for moderated_by
ALTER TABLE blogs ADD CONSTRAINT IF NOT EXISTS fk_blogs_moderated_by FOREIGN KEY (moderated_by) REFERENCES users(id) ON DELETE SET NULL;

-- Add moderation columns to gallery table
ALTER TABLE gallery ADD COLUMN IF NOT EXISTS moderation_status ENUM('pending', 'approved', 'rejected', 'flagged') DEFAULT 'pending';
ALTER TABLE gallery ADD COLUMN IF NOT EXISTS moderation_reason TEXT DEFAULT NULL;
ALTER TABLE gallery ADD COLUMN IF NOT EXISTS moderated_by INT DEFAULT NULL;
ALTER TABLE gallery ADD COLUMN IF NOT EXISTS moderated_at TIMESTAMP NULL DEFAULT NULL;

-- Add foreign key for moderated_by
ALTER TABLE gallery ADD CONSTRAINT IF NOT EXISTS fk_gallery_moderated_by FOREIGN KEY (moderated_by) REFERENCES users(id) ON DELETE SET NULL;

-- Create indexes for better performance
CREATE INDEX IF NOT EXISTS idx_blogs_moderation_status ON blogs(moderation_status);
CREATE INDEX IF NOT EXISTS idx_gallery_moderation_status ON gallery(moderation_status);
CREATE INDEX IF NOT EXISTS idx_blogs_moderated_at ON blogs(moderated_at);
CREATE INDEX IF NOT EXISTS idx_gallery_moderated_at ON gallery(moderated_at);