#!/usr/bin/env bash
set -euo pipefail
export PATH="$HOME/bin:/usr/local/cpanel/3rdparty/lib/path-bin:/usr/local/bin:/usr/bin:/bin"
export GIT_TERMINAL_PROMPT=0
cd "$HOME/ismaindra.web.id"
exec 9> "$HOME/.portfolio-deploy.lock"
flock -n 9 || exit 0
[[ $(git branch --show-current) == main && -f .env && -L public/storage ]]
git fetch -q --no-tags https://github.com/imismaindra/pribadi.git +    refs/heads/production:refs/remotes/origin/production +    refs/heads/main:refs/remotes/origin/main
target=$(git rev-parse refs/remotes/origin/production)
git merge-base --is-ancestor "$target" refs/remotes/origin/main
if [[ $(git rev-parse HEAD) == "$target" && $(cat public/deployed.txt 2>/dev/null || true) == "$target" ]]; then
    exit 0
fi
git diff --quiet HEAD -- || { echo "Tracked files modified on server"; exit 1; }
git merge --ff-only "$target"
[[ $(git rev-parse HEAD) == "$target" ]]
composer install --no-dev --prefer-dist --optimize-autoloader --no-interaction --no-progress
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan route:list --except-vendor > /dev/null
curl -fsS --max-time 20 https://ismaindra.web.id/sitemap.xml -o /dev/null
printf '%s\n' "$target" > storage/framework/deployed.tmp
mv storage/framework/deployed.tmp public/deployed.txt
