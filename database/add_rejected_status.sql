ALTER TABLE companies
MODIFY COLUMN status ENUM('pending', 'approved', 'rejected')
NOT NULL DEFAULT 'pending';