<?php
/**
 * WordPress 기본 설정 파일
 * SQLite 데이터베이스를 사용하는 설정
 */

// SQLite 데이터베이스 디렉토리 설정
define( 'DB_DIR', __DIR__ . '/wp-content/database/' );
define( 'DB_FILE', 'wordpress.db' );

// MySQL 설정 (SQLite 사용 시 아래 값은 실제로 사용되지 않음)
define( 'DB_NAME', 'wordpress' );
define( 'DB_USER', 'root' );
define( 'DB_PASSWORD', '' );
define( 'DB_HOST', 'localhost' );
define( 'DB_CHARSET', 'utf8mb4' );
define( 'DB_COLLATE', '' );

// 인증 고유 키와 솔트
define( 'AUTH_KEY',         'J@kP2mNqR8vT!uXwY#zA5bC6dE7fG9hI0j' );
define( 'SECURE_AUTH_KEY',  'K1lQ3nOsS9wU@vYxZ$aA6cD7eF8gH!iJ1k' );
define( 'LOGGED_IN_KEY',    'L2mR4oTtU0xV#wZy!bB7dE8fG9hI@jK2l' );
define( 'NONCE_KEY',        'M3nS5pUuV1yW$xAz@cC8eF9gH0iJ#kL3m' );
define( 'AUTH_SALT',        'N4oT6qVvW2zA%yBa!dD9fG0hI1jK$lM4n' );
define( 'SECURE_AUTH_SALT', 'O5pU7rWwX3aB&zCb@eE0gH1iJ2kL%mN5o' );
define( 'LOGGED_IN_SALT',   'P6qV8sXxY4bC^aDb!fF1hI2jK3lM&nO6p' );
define( 'NONCE_SALT',       'Q7rW9tYyZ5cD*bEc@gG2iJ3kL4mN^oP7q' );

// 테이블 접두사
$table_prefix = 'wp_';

// 디버그 모드 (개발 중에는 true로 설정)
define( 'WP_DEBUG', false );
define( 'WP_DEBUG_LOG', false );
define( 'WP_DEBUG_DISPLAY', false );

// 사이트 URL (PHP 내장 서버용)
define( 'WP_HOME', 'http://localhost:8080' );
define( 'WP_SITEURL', 'http://localhost:8080' );

// 절대 경로 설정
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

// WordPress 변수 및 경로 설정 포함
require_once ABSPATH . 'wp-settings.php';
