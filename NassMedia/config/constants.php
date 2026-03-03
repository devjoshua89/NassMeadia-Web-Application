<?php
define('BASE_URL', 'http://localhost/NassMedia');
define('SITE_NAME', 'Nass Media World');
define('SITE_TAGLINE', 'Cinematic Storytelling. Visual Excellence.');
define('UPLOAD_PATH', __DIR__ . '/../uploads/');
define('UPLOAD_URL', BASE_URL . '/uploads/');
define('MAX_FILE_SIZE', 50 * 1024 * 1024); // 50MB
define('ALLOWED_IMAGE_TYPES', ['image/jpeg', 'image/png', 'image/webp', 'image/gif']);
define('ALLOWED_VIDEO_TYPES', ['video/mp4', 'video/webm', 'video/ogg']);
define('ADMIN_EMAIL', 'admin@nassmedia.com');
