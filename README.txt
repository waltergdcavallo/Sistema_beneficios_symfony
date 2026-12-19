Sistema de beneficios en Symfony.

Detalles de despliegue:

Configurar .env.local: DATABASE_URL="mysql://root:@127.0.0.1:3306/sistema_beneficios_symfony?serverVersion=8&charset=utf8mb4" o distinta preferencia

En git-bash:

1: composer install
2: php bin/console doctrine:database:create
3: php bin/console doctrine:schema:create
4: php bin/console doctrine:fixtures:load
5: symfony server:start
6: entrar en http://127.0.0.1:8000/

Detalles sobre usuarios default de prueba:

Usuario pendiente: pendiente@gmail.com 12345678
Usuario vendedor: vendedor@gmail.com 12345678
Usuario admin: admin@gmail.com 12345678
Usuario super admin: superadmin@gmail.com 12345678