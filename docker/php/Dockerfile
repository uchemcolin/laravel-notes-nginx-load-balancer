# =============================================================================
# Laravel Application Dockerfile
# =============================================================================
# 
# This Dockerfile builds a container for running a Laravel PHP application
# using PHP-FPM (FastCGI Process Manager).
#
# Base Image: PHP 8.4 with FPM (FastCGI Process Manager)
# Purpose: Serve PHP applications with better performance than CGI
# =============================================================================

# -----------------------------------------------------------------------------
# Stage 1: Base Image
# -----------------------------------------------------------------------------
# Use official PHP 8.4 FPM image as the base
# - FPM version is optimized for running PHP applications in production
# - Alpine-based for smaller size, or Debian-based for compatibility
FROM php:8.4-fpm

# -----------------------------------------------------------------------------
# Stage 2: System Dependencies
# -----------------------------------------------------------------------------
# Install required system packages for PHP extensions and application needs
#
# Package Breakdown:
# - git: Version control and dependency management
# - curl: HTTP client for fetching dependencies
# - libpng-dev: PNG image processing (required for GD extension)
# - libonig-dev: Regular expression handling (required for mbstring)
# - libxml2-dev: XML parsing (required for XML extensions)
# - zip/unzip: Archive handling for Composer and file operations
#
# Best Practice: Combine apt-get update and install in one RUN layer
# to reduce image size by avoiding cache pollution.
#
# Cleanup: Remove package lists to reduce image size
RUN apt-get update && apt-get install -y \
    git curl libpng-dev libonig-dev libxml2-dev zip unzip \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# -----------------------------------------------------------------------------
# Stage 3: PHP Extensions Installation
# -----------------------------------------------------------------------------
# Install and enable PHP extensions required for Laravel
#
# Extension Breakdown:
# - pdo_mysql: MySQL database driver for PDO
# - mbstring: Multibyte string handling (required for UTF-8)
# - exif: Image metadata extraction
# - pcntl: Process control (used by queue workers, scheduled tasks)
# - bcmath: Binary calculator (required for precise calculations)
# - gd: Image manipulation library (for resizing, thumbnails)
#
# Note: These are Laravel core requirements from the official docs
RUN docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd

# -----------------------------------------------------------------------------
# Stage 4: Composer Installation
# -----------------------------------------------------------------------------
# Copy Composer from the official Composer image
# - Composer is PHP's dependency manager
# - Using --from=composer:latest ensures we always get the latest stable version
# - This is more efficient than installing via installer script
#
# Alternative: Could use `COPY --from=composer/composer:latest /usr/bin/composer /usr/bin/composer`
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# -----------------------------------------------------------------------------
# Stage 5: Working Directory
# -----------------------------------------------------------------------------
# Set the working directory for all subsequent commands
# - /var/www is the standard web root in many Linux distributions
# - All application code will live here
WORKDIR /var/www

# -----------------------------------------------------------------------------
# Stage 6: Application Code Copy
# -----------------------------------------------------------------------------
# Copy all application files into the container
# - Uses .dockerignore to exclude unnecessary files (vendor/, node_modules/, etc.)
# - Copy before Composer install to allow for better layer caching
#
# Note: Copying after system dependencies allows Docker to cache
# the dependency installation layer
COPY . .

# -----------------------------------------------------------------------------
# Stage 7: PHP Dependencies Installation
# -----------------------------------------------------------------------------
# Install PHP dependencies using Composer
#
# Flags:
# - --no-interaction: Prevents prompts (important for CI/CD)
# - --no-dev: Optional - would skip dev dependencies in production
# - --prefer-dist: Downloads distribution archives for faster installation
#
# Note: --no-interaction is recommended for automated builds
RUN composer install --no-interaction

# -----------------------------------------------------------------------------
# Stage 8: Permission Configuration
# -----------------------------------------------------------------------------
# Set correct permissions for Laravel directories
#
# - www-data:user/group for the web server
# - storage: Writable for logs, sessions, cache, file uploads
# - bootstrap/cache: Writable for compiled views, route cache, config cache
#
# Security Principle: Only grant write permissions to directories that
# absolutely need them (storage and bootstrap/cache)
#
# Permission Breakdown:
# - chown -R: Recursively change ownership
# - chmod -R 755: Owner read/write/execute, Group read/execute, Others read/execute
RUN chown -R www-data:www-data /var/www \
    && chmod -R 755 storage \
    && chmod -R 755 bootstrap/cache

# -----------------------------------------------------------------------------
# Stage 9: Port Configuration
# -----------------------------------------------------------------------------
# Expose port 8000 for the Laravel development server
#
# Note: This is a development port; production typically uses port 80 or 443
# For production, consider using Nginx or Apache with PHP-FPM instead of artisan serve
EXPOSE 8000

# -----------------------------------------------------------------------------
# Stage 10: Container Startup Command
# -----------------------------------------------------------------------------
# Start the Laravel development server
#
# Command Breakdown:
# - php artisan serve: Starts Laravel's built-in development server
# - --host=0.0.0.0: Listen on all interfaces (allows external connections)
# - --port=8000: Bind to port 8000
#
# Important: This is intended for DEVELOPMENT only!
# For production, use a proper web server configuration (Nginx/Apache) with PHP-FPM
#
# Alternative: For production, you might use:
# CMD ["php-fpm"]  # When using Nginx as a separate container
#
# Or with environment variables:
# CMD sh -c "php artisan serve --host=0.0.0.0 --port=${PORT:-8000}"
CMD ["php", "artisan", "serve", "--host=0.0.0.0", "--port=8000"]