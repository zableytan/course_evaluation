# Production Management System - Deployment Guide

## Prerequisites
- PHP 8.2+
- MySQL 8.0+
- Apache 2.4+ or Nginx 1.20+
- Composer (optional)

## Step 1: Clone & Configure

```bash
# Clone repository
git clone [repository-url] /var/www/production-management
cd /var/www/production-management

# Copy environment file
cp .env.example .env

# Edit .env with your settings
nano .env