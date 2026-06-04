-- Legacy patch file kept for reference.
-- For InfinityFree, import database/infinityfree_import.sql into the database created in the hosting control panel.
-- This file intentionally avoids advanced shared-hosting features and special privileges.

INSERT INTO app_settings (setting_key, setting_value) VALUES
('portal_title', 'ONLINE SAFETY PORTAL'),
('plant_name', 'NTPC Thermal Plant Safety Observation System'),
('max_upload_size_text', 'PDF/JPG/DOC UPTO 2 MB'),
('total_safety_observations_display', '20046'),
('total_safety_suggestions_display', '0'),
('total_reported_near_miss_display', '0')
ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value), updated_at = NOW();
