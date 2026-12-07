SET @add_mobile_industry = IF(
    (SELECT COUNT(*) FROM information_schema.columns WHERE table_schema = DATABASE() AND table_name = 'businesses' AND column_name = 'industry') = 0,
    'ALTER TABLE businesses ADD COLUMN industry VARCHAR(40) NOT NULL DEFAULT ''other''',
    'SELECT 1'
);
PREPARE mobile_industry_stmt FROM @add_mobile_industry;
EXECUTE mobile_industry_stmt;
DEALLOCATE PREPARE mobile_industry_stmt;
SET @add_mobile_listing = IF(
    (SELECT COUNT(*) FROM information_schema.columns WHERE table_schema = DATABASE() AND table_name = 'businesses' AND column_name = 'is_publicly_listed') = 0,
    'ALTER TABLE businesses ADD COLUMN is_publicly_listed TINYINT(1) NOT NULL DEFAULT 0',
    'SELECT 1'
);
PREPARE mobile_listing_stmt FROM @add_mobile_listing;
EXECUTE mobile_listing_stmt;
DEALLOCATE PREPARE mobile_listing_stmt;
SET @add_mobile_index = IF(
    (SELECT COUNT(*) FROM information_schema.statistics WHERE table_schema = DATABASE() AND table_name = 'businesses' AND index_name = 'idx_businesses_mobile_directory') = 0,
    'ALTER TABLE businesses ADD INDEX idx_businesses_mobile_directory (is_active, is_publicly_listed, industry, name)',
    'SELECT 1'
);
PREPARE mobile_index_stmt FROM @add_mobile_index;
EXECUTE mobile_index_stmt;
DEALLOCATE PREPARE mobile_index_stmt;
