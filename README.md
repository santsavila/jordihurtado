# jordihurtado - PrestaShop Dockerizado

Proyecto preparado para levantar una tienda PrestaShop con Docker:

- `web`: Apache + PHP 8.2
- `db`: MariaDB
- `phpmyadmin`: administrador visual de la base de datos
- Código PHP en `htdocs/prestashop`
- Base inicial en `database/init/01-bdd_prestashop.sql`

## 1. Requisitos

Instalar:

- Docker Desktop
- Git
- Visual Studio Code

## 2. Levantar el proyecto localmente

Desde la carpeta del proyecto:

```bash
docker compose up -d --build
```

La primera vez puede tardar porque importa la base de datos.

## 3. Abrir el sitio

Tienda:

```text
http://localhost:8080/prestashop/
```

Panel administrativo de PrestaShop:

```text
http://localhost:8080/prestashop/admin783ycq9k77eduvy1rxx/
```

phpMyAdmin:

```text
http://localhost:8081
```

Credenciales de phpMyAdmin:

```text
Servidor: db
Usuario: root
Contraseña: root_password
Base: bdd_prestashop
```

## 4. Editar en Visual Studio Code

Abre esta carpeta completa en VS Code.

El código que antes iría en `htdocs` ahora está en:

```text
htdocs/prestashop
```

Como el volumen está montado en Docker, cualquier cambio que hagas en VS Code se refleja en el contenedor.

## 5. Comandos útiles

Ver contenedores:

```bash
docker compose ps
```

Ver logs:

```bash
docker compose logs -f web
docker compose logs -f db
```

Apagar:

```bash
docker compose down
```

Apagar y borrar la base cargada:

```bash
docker compose down -v
```

Volver a importar desde cero:

```bash
docker compose down -v
docker compose up -d --build
```

## 6. Subir a GitHub

```bash
git init
git add .
git commit -m "Dockerizar proyecto PrestaShop"
git branch -M main
git remote add origin https://github.com/TU_USUARIO/jordihurtado.git
git push -u origin main
```

Cambia `TU_USUARIO` por tu usuario real de GitHub.

## 7. Cargar en una nube/VPS

En el servidor:

```bash
git clone https://github.com/TU_USUARIO/jordihurtado.git
cd jordihurtado
docker compose up -d --build
```

Si vas a usar dominio real, entra a phpMyAdmin y actualiza:

```sql
UPDATE ecualatino_shop_url
SET domain = 'tudominio.com',
    domain_ssl = 'tudominio.com',
    physical_uri = '/prestashop/'
WHERE id_shop_url = 1;

UPDATE ecualatino_configuration
SET value = 'tudominio.com'
WHERE name IN ('PS_SHOP_DOMAIN', 'PS_SHOP_DOMAIN_SSL');
```

Después limpia caché:

```bash
docker compose exec web rm -rf /var/www/html/prestashop/var/cache/*
docker compose restart web
```

## 8. Nota de seguridad

Este proyecto contiene una copia de una tienda PrestaShop y una base de datos exportada. Si el repositorio será público, no subas datos reales, contraseñas, correos de clientes ni llaves privadas. Para despliegue real, se recomienda usar un repositorio privado.
