<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/constants.php';

// ──────────────────────────────────────────────
//  SANITIZATION & SECURITY
// ──────────────────────────────────────────────
function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
}

function generateSlug($string) {
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $string)));
    return trim($slug, '-');
}

// ──────────────────────────────────────────────
//  FILE UPLOAD HANDLER
// ──────────────────────────────────────────────
function handleFileUpload($file, $subdir = 'media', $allowedTypes = null) {
    global $conn;
    if (!$allowedTypes) {
        $allowedTypes = array_merge(ALLOWED_IMAGE_TYPES, ALLOWED_VIDEO_TYPES);
    }
    if ($file['error'] !== UPLOAD_ERR_OK) return ['success' => false, 'message' => 'Upload error'];
    if ($file['size'] > MAX_FILE_SIZE) return ['success' => false, 'message' => 'File too large (max 50MB)'];
    
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mimeType = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);
    
    if (!in_array($mimeType, $allowedTypes)) {
        return ['success' => false, 'message' => 'File type not allowed'];
    }
    
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $filename = uniqid('nm_', true) . '.' . $ext;
    $uploadDir = UPLOAD_PATH . $subdir . '/';
    
    if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
    
    $destination = $uploadDir . $filename;
    if (!move_uploaded_file($file['tmp_name'], $destination)) {
        return ['success' => false, 'message' => 'Failed to save file'];
    }
    
    return ['success' => true, 'filename' => $filename, 'path' => $subdir . '/' . $filename, 'url' => UPLOAD_URL . $subdir . '/' . $filename];
}

// ──────────────────────────────────────────────
//  DATABASE HELPERS
// ──────────────────────────────────────────────
function getSettings() {
    global $conn;
    $result = $conn->query("SELECT `key`, `value` FROM settings");
    $settings = [];
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $settings[$row['key']] = $row['value'];
        }
    }
    return $settings;
}

function getSetting($key, $default = '') {
    global $conn;
    $stmt = $conn->prepare("SELECT `value` FROM settings WHERE `key` = ?");
    $stmt->bind_param('s', $key);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($row = $res->fetch_assoc()) return $row['value'];
    return $default;
}

function getServices($visibleOnly = true) {
    global $conn;
    $where = $visibleOnly ? "WHERE visible = 1" : "";
    $result = $conn->query("SELECT * FROM services $where ORDER BY order_num ASC, title ASC");
    return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
}

function getFeaturedProjects($limit = 6) {
    global $conn;
    $stmt = $conn->prepare("SELECT * FROM portfolio_projects WHERE featured = 1 ORDER BY order_num ASC, created_at DESC LIMIT ?");
    $stmt->bind_param('i', $limit);
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

function getProjectsByProductLine($line, $limit = 6) {
    global $conn;
    $stmt = $conn->prepare("SELECT * FROM portfolio_projects WHERE product_line = ? ORDER BY order_num ASC, created_at DESC LIMIT ?");
    $stmt->bind_param('si', $line, $limit);
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

function getLatestPosts($limit = 3) {
    global $conn;
    $stmt = $conn->prepare("SELECT * FROM blog_posts WHERE status = 'published' ORDER BY created_at DESC LIMIT ?");
    $stmt->bind_param('i', $limit);
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

// ──────────────────────────────────────────────
//  PAGINATION
// ──────────────────────────────────────────────
function paginate($total, $perPage, $currentPage, $baseUrl) {
    $totalPages = ceil($total / $perPage);
    if ($totalPages <= 1) return '';
    $html = '<nav class="nm-pagination"><ul class="pagination justify-content-center">';
    
    $sep = strpos($baseUrl, '?') === false ? '?' : '&';

    // Prev
    $prevClass = $currentPage <= 1 ? 'disabled' : '';
    $prevUrl = $currentPage <= 1 ? '#' : $baseUrl . $sep . "page=" . ($currentPage - 1);
    $html .= "<li class='page-item $prevClass'><a class='page-link' href='$prevUrl'>&#8592;</a></li>";

    for ($i = 1; $i <= $totalPages; $i++) {
        $active = $i === $currentPage ? 'active' : '';
        $html .= "<li class='page-item $active'><a class='page-link' href='{$baseUrl}{$sep}page=$i'>$i</a></li>";
    }

    // Next
    $nextClass = $currentPage >= $totalPages ? 'disabled' : '';
    $nextUrl = $currentPage >= $totalPages ? '#' : $baseUrl . $sep . "page=" . ($currentPage + 1);
    $html .= "<li class='page-item $nextClass'><a class='page-link' href='$nextUrl'>&#8594;</a></li>";

    $html .= '</ul></nav>';
    return $html;
}

// ──────────────────────────────────────────────
//  DATE FORMATTING
// ──────────────────────────────────────────────
function niceDate($dateStr) {
    return date('F j, Y', strtotime($dateStr));
}

function timeAgo($dateStr) {
    $now = time();
    $then = strtotime($dateStr);
    $diff = $now - $then;
    if ($diff < 60) return 'just now';
    if ($diff < 3600) return floor($diff/60) . 'm ago';
    if ($diff < 86400) return floor($diff/3600) . 'h ago';
    if ($diff < 604800) return floor($diff/86400) . 'd ago';
    return niceDate($dateStr);
}

// ──────────────────────────────────────────────
//  MEDIA HELPERS
// ──────────────────────────────────────────────
function getYoutubeEmbedUrl($url) {
    $videoId = getYoutubeId($url);
    if (!$videoId) return null;
    return "https://www.youtube.com/embed/" . $videoId . "?autoplay=0&rel=0";
}

function getYoutubeId($url) {
    $yt_rx = '/^.*(?:(?:youtu\.be\/|v\/|vi\/|u\/\w\/|embed\/|shorts\/)|(?:(?:watch)?\?v(?:i)?=|\&v(?:i)?=))([^#\&\?]*).*/';
    preg_match($yt_rx, $url, $matches);
    return isset($matches[1]) ? $matches[1] : null;
}

function getYoutubeThumbnail($url, $quality = 'maxresdefault') {
    $videoId = getYoutubeId($url);
    if (!$videoId) return null;
    return "https://img.youtube.com/vi/" . $videoId . "/" . $quality . ".jpg";
}
