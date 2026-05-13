<?php
/**
 * Application Configuration
 * Micro-Experience & Virtual Internship Platform
 */

// ── Environment ─────────────────────────────────────────────
define('APP_ENV',     getenv('APP_ENV') ?: 'development');
define('APP_DEBUG',   APP_ENV === 'development');

// ── Application ──────────────────────────────────────────────
define('APP_NAME',    'MicroXP');
define('APP_VERSION', '1.0.0');
define('APP_URL',     getenv('APP_URL') ?: 'http://localhost/micro-experience');
define('APP_ROOT',    dirname(__DIR__));

// ── Paths ────────────────────────────────────────────────────
define('VIEWS_PATH',   APP_ROOT . '/app/views');
define('UPLOAD_PATH',  APP_ROOT . '/public/uploads');
define('LOG_PATH',     APP_ROOT . '/logs');

// ── Session ──────────────────────────────────────────────────
define('SESSION_NAME',     'microxp_session');
define('SESSION_LIFETIME', 7200); // 2 jam

// ── Upload ───────────────────────────────────────────────────
define('UPLOAD_MAX_SIZE',   10 * 1024 * 1024); // 10 MB
define('UPLOAD_ALLOWED_TYPES', ['pdf', 'doc', 'docx', 'zip', 'jpg', 'jpeg', 'png']);

// ── Business Rules ───────────────────────────────────────────
define('PLATFORM_FEE_PERCENT', 10); // 10% platform fee
define('MAX_APPLICANTS_DEFAULT', 5);
define('MIN_PROJECT_DURATION', 1); // minggu
define('MAX_PROJECT_DURATION', 4); // minggu

// ── Security ─────────────────────────────────────────────────
define('PASSWORD_MIN_LENGTH', 8);
define('BCRYPT_COST', 12);

// ── Pagination ───────────────────────────────────────────────
define('ITEMS_PER_PAGE', 12);
