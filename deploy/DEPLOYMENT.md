# FindIt AWS EC2 Deployment

## Server

Provision Ubuntu 22.04 or 24.04 with Nginx, MySQL 8, Redis, PHP 8.3+, Composer, Node 20+, Supervisor, and Certbot.

## Release Commands

```bash
cd /var/www/findit
composer install --no-dev --optimize-autoloader
npm ci
npm run build
php artisan key:generate --force
php artisan migrate --force
php artisan storage:link
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
sudo supervisorctl reread
sudo supervisorctl update
sudo supervisorctl restart findit-worker:*
sudo systemctl reload nginx
```

## SSL

```bash
sudo certbot --nginx -d example.com -d www.example.com
```

## Production Notes

Use `QUEUE_CONNECTION=redis`, `CACHE_STORE=redis`, `SESSION_DRIVER=redis`, `BROADCAST_CONNECTION=pusher`, and configure Pusher/WebSocket credentials. Store uploaded files on S3 for multi-server deployments. Run `php artisan schedule:work` under Supervisor if scheduled cleanup jobs are added.
