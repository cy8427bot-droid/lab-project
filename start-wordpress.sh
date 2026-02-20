#!/bin/bash
# WordPress 시작 스크립트 (PHP 내장 서버 + SQLite)

PORT=${1:-8080}
DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"

echo "WordPress를 시작합니다..."
echo "주소: http://localhost:${PORT}"
echo "종료하려면 Ctrl+C를 누르세요."
echo ""

# wp-content/database 디렉토리 생성 (없는 경우)
mkdir -p "${DIR}/wp-content/database"

# PHP 내장 웹 서버 시작
php -S "0.0.0.0:${PORT}" -t "${DIR}" "${DIR}/index.php"
