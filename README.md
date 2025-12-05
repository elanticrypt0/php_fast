# Flight PHP Application

Aplicación web moderna construida con **Flight PHP v3** framework, Docker, y MySQL.

## 🚀 Inicio Rápido

### Prerequisitos
- Docker y Docker Compose
- Git

### Instalación

1. **Clonar el repositorio**
   ```bash
   git clone <tu-repositorio>
   cd phpf
   ```

2. **Configurar variables de entorno**
   ```bash
   cp env-example .env
   # Editar .env con tus configuraciones
   ```

3. **Iniciar los contenedores**
   ```bash
   docker-compose up -d
   ```

4. **Acceder a la aplicación**
   ```
   http://localhost:8081
   ```

## 📁 Estructura del Proyecto

```
phpf/
├── www/                      # Código fuente de la aplicación
│   ├── app/
│   │   ├── commands/        # CLI commands (Runway)
│   │   ├── config/          # Configuración (bootstrap, routes, services)
│   │   ├── controllers/     # Controladores
│   │   ├── middlewares/     # Middlewares
│   │   ├── models/          # Modelos de datos
│   │   ├── views/           # Vistas/Templates
│   │   └── utils/           # Utilidades
│   ├── public/              # Web root (index.php, assets)
│   └── vendor/              # Dependencias Composer
├── docker-compose.yaml      # Configuración Docker
├── Dockerfile              # Imagen Docker personalizada
└── CLAUDE.md               # Guía para desarrollo con Claude Code
```

## 🛠️ Comandos Disponibles

### Docker
```bash
# Iniciar contenedores
docker-compose up -d

# Ver logs
docker logs app
docker logs mysql

# Detener contenedores
docker-compose down

# Reiniciar y reconstruir
./docker_reset.sh

# Acceder al contenedor
docker exec -it app bash
```

### Desarrollo
```bash
# Instalar dependencias
composer install

# Servidor PHP integrado (sin Docker)
composer start

# CLI Runway
php runway [comando]
```

## 🔗 Enlaces Útiles

### Documentación
- [Flight PHP Docs](https://docs.flightphp.com) - Documentación oficial del framework
- [Flight PHP GitHub](https://github.com/flightphp/core) - Repositorio del framework
- [Runway CLI](https://github.com/flightphp/runway) - Herramienta CLI para Flight PHP

### Herramientas y Librerías
- [Tracy Debugger](https://tracy.nette.org) - Debugger y error handler
- [Active Record](https://github.com/flightphp/active-record) - ORM oficial para Flight PHP
- [PHP-FIG PSR](https://www.php-fig.org/psr/) - Estándares de código PHP

### Docker
- [Docker Docs](https://docs.docker.com) - Documentación oficial de Docker
- [Docker Compose](https://docs.docker.com/compose/) - Guía de Docker Compose
- [PHP Docker Images](https://hub.docker.com/_/php) - Imágenes oficiales de PHP

### Recursos de Aprendizaje
- [PHP The Right Way](https://phptherightway.com) - Mejores prácticas de PHP
- [Composer](https://getcomposer.org/doc/) - Gestor de dependencias
- [PSR-1 Coding Standard](https://www.php-fig.org/psr/psr-1/) - Estándar de código

## 📝 Configuración

### Base de Datos
Edita las variables en `.env`:
```env
ROOTPASSWORD=super_secret_pass!
FLIGHT_DB=homestead_db
FLIGHT_USER=homestead
FLIGHT_PASSWORD=abc1234
```

Luego configura en `www/app/config/config.php` y descomenta las líneas de DB en `www/app/config/services.php`.

### Puerto de la Aplicación
Por defecto: `8081`. Cambiar `APP_PORT` en `.env` si es necesario.

## 🎨 Características

- ✅ Layout responsive con menú hamburguesa
- ✅ Sistema de rutas organizado
- ✅ Página 404 personalizada
- ✅ Tracy Debugger integrado
- ✅ Docker con PHP 8.3 + Apache + MySQL 5.7
- ✅ CSS modular y variables CSS personalizadas
- ✅ API REST de ejemplo

## 🤝 Contribución

Lee `CLAUDE.md` para guías de desarrollo y mejores prácticas del proyecto.

## 📄 Licencia

MIT License - Ver el archivo LICENSE para más detalles.

---

**Desarrollado con ❤️ usando Flight PHP Framework**
