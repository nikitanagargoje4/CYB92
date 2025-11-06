# CybaemTech Project

## Overview
This is a full-stack web application for CybaemTech, featuring a React + Vite frontend with TypeScript and shadcn/ui components, and a PHP backend connected to a MySQL database hosted on cPanel.

## Project Status
✅ **Import Complete** - Project successfully migrated to Replit environment (Nov 4, 2025)

## Architecture

### Frontend
- **Framework**: React 18 with Vite
- **Language**: TypeScript
- **UI Components**: shadcn/ui with Radix UI primitives
- **Styling**: Tailwind CSS
- **Routing**: React Router DOM
- **Port**: 5000

### Backend
- **Language**: PHP 8.2
- **Database**: MySQL (cPanel hosted)
- **Server**: PHP Development Server
- **Port**: 8000

## Database Configuration
Connected to cPanel MySQL database:
- Host: 82.25.105.94
- Database: cybaemtech_CYB_db
- User: cybaemtech_CYB_db
- Port: 3306
- Credentials stored securely in Replit Secrets

## Environment Setup

### Required Secrets (Already Configured)
- `DB_HOST` - Database host IP
- `DB_NAME` - Database name
- `DB_USER` - Database username
- `DB_PASSWORD` - Database password
- `DB_PORT` - Database port (3306)

## Workflows

### Backend Workflow
```bash
cd backend && php -S 0.0.0.0:8000 server.php
```
Status: ✅ Running

### Frontend Workflow
```bash
npm run dev
```
Status: ✅ Running on port 5000

## Recent Changes (Nov 4, 2025)
1. Installed all project dependencies using Bun
2. Configured database secrets for cPanel MySQL connection
3. Successfully started both frontend and backend workflows
4. Verified database connectivity (no connection errors in logs)

## User Preferences
- Database: Using external cPanel-hosted MySQL database
- Package Manager: Bun for faster installation

## Next Steps
The project is now fully set up and ready for development. You can:
- Access the frontend at the Replit webview
- Make changes to components in `src/` directory
- Modify backend APIs in `backend/api/` directory
- Add new features or update existing ones
