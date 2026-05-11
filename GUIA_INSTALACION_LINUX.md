# Guía de Instalación y Despliegue en Linux (Ubuntu/Debian)

Esta guía explica paso a paso cómo desplegar el proyecto **SportRent Pro** en un servidor Linux.

## 1. Instalación del Servidor Web y Base de Datos (LAMP Stack)
Actualiza los repositorios e instala Apache, MySQL y PHP:

```bash
sudo apt update
sudo apt install apache2 mysql-server php php-mysql libapache2-mod-php
```

## 2. Configurar Base de Datos
Accede a MySQL para crear la base de datos y usuario:

```bash
sudo mysql
```

Dentro de la consola de MySQL:
```sql
CREATE DATABASE sportrent_db;
CREATE USER 'root'@'localhost' IDENTIFIED BY ''; -- O cambia la contraseña y ajusta config/db.php
GRANT ALL PRIVILEGES ON sportrent_db.* TO 'root'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

## 3. Desplegar el Proyecto
Clona o copia los archivos del proyecto a la ruta pública de Apache:

```bash
sudo cp -r /ruta/a/tu/proyecto/sportrent1 /var/www/html/sportrent1
```

Ajusta los permisos para que Apache pueda servir los archivos correctamente:
```bash
sudo chown -R www-data:www-data /var/www/html/sportrent1
sudo chmod -R 755 /var/www/html/sportrent1
```

## 4. Importar la Base de Datos
Importa el archivo SQL proporcionado:

```bash
mysql -u root sportrent_db < /var/www/html/sportrent1/database/sportrent_db.sql
```

## 5. Acceder al Sistema
Abre tu navegador y dirígete a:
`http://localhost/sportrent1` o `http://tu_ip/sportrent1`

**Credenciales de prueba:**
*   **Admin:** `admin@sportrent.com` / `12345`
*   **Usuario:** `juan@ejemplo.com` / `12345`
