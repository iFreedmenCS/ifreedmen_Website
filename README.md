# iFreedmen Website Builder

Sovereign WordPress builder powered by Nexter and iFreedmen Creative Suites. A simple, white-label site creation platform at iFreedmen.website.

## Overview

This repository contains a complete WordPress website builder with automated deployment workflows, GitHub integration, and AI-powered asset management through Bind AI. The system enables seamless content management with version control and automated staging-to-production deployments.

## Features

- **White-label WordPress Theme**: Custom theme powered by Nexter page builder
- **Automated Deployments**: GitHub Actions workflows for theme and plugin deployment
- **WordPress-to-Git Sync**: Automatic commits from WordPress edits
- **Bind AI Integration**: Smart asset sync and optimization
- **Staging & Production Pipelines**: Streamlined deployment workflows
- **Version Control**: Full Git integration for all WordPress changes

## Architecture

### Theme Structure
```
wp-content/themes/ifreedmen-theme/
├── style.css           # Theme stylesheet with metadata
├── functions.php       # Theme functions and hooks
├── index.php          # Main template file
├── header.php         # Header template
├── footer.php         # Footer template
├── sidebar.php        # Sidebar template
├── js/
│   └── main.js        # Theme JavaScript
└── package.json       # Node.js dependencies
```

### GitHub Workflows

#### 1. Theme Deployment (`deploy-theme.yml`)
- **Trigger**: Push to main branch (theme changes) or manual dispatch
- **Actions**: Build theme assets, create package, deploy to production
- **Artifacts**: Theme deployment package with 30-day retention

#### 2. Plugin Updates (`plugin-updates.yml`)
- **Trigger**: Weekly schedule (Monday 9 AM UTC) or manual dispatch
- **Actions**: Check for plugin updates, create update reports, open issues
- **Monitoring**: Tracks Nexter, SEO plugins, forms, and security plugins

#### 3. WordPress-to-Git Sync (`wordpress-sync.yml`)
- **Trigger**: Manual dispatch or WordPress webhook
- **Actions**: Fetch WordPress changes, create sync branch, open PR
- **Sync Types**: Theme changes, plugin changes, or full sync

#### 4. Staging-Production Deploy (`staging-production.yml`)
- **Trigger**: PR merge to main or manual dispatch
- **Environments**: Staging and Production with separate configs
- **Actions**: Build assets, create backups, deploy, run tests

## Installation

### Prerequisites
- WordPress 6.0+
- PHP 7.4+
- Node.js 18+
- Git

### Setup Steps

1. **Clone the repository**
   ```bash
   git clone https://github.com/iFreedmenCS/ifreedmen_Website.git
   cd ifreedmen_Website
   ```

2. **Install theme dependencies**
   ```bash
   cd wp-content/themes/ifreedmen-theme
   npm install
   ```

3. **Configure WordPress**
   - Copy theme to WordPress themes directory
   - Activate "iFreedmen Theme" from WordPress admin
   - Activate "iFreedmen Git Sync" plugin

4. **Configure GitHub Secrets**
   Add the following secrets to your GitHub repository:
   - `DEPLOY_SSH_KEY`: SSH key for deployment
   - `PRODUCTION_HOST`: Production server hostname
   - `PRODUCTION_PATH`: Production server path
   - `STAGING_HOST`: Staging server hostname
   - `STAGING_PATH`: Staging server path
   - `WORDPRESS_API_URL`: WordPress REST API URL
   - `WORDPRESS_API_KEY`: WordPress API authentication key

5. **Configure Git Sync Plugin**
   - Navigate to Settings > Git Sync in WordPress admin
   - Enter GitHub API URL, token, and repository name
   - Save settings

## Usage

### Theme Development
```bash
cd wp-content/themes/ifreedmen-theme
npm run build    # Build production assets
npm run watch    # Watch for changes during development
```

### Manual Deployment
```bash
# Deploy theme to production
# Trigger via GitHub Actions UI or:
gh workflow run deploy-theme.yml

# Deploy to staging
gh workflow run staging-production.yml -f environment=staging

# Deploy to production
gh workflow run staging-production.yml -f environment=production
```

### WordPress Sync
```bash
# Sync theme changes
gh workflow run wordpress-sync.yml -f sync_type=theme-changes

# Sync plugin changes
gh workflow run wordpress-sync.yml -f sync_type=plugin-changes

# Full sync
gh workflow run wordpress-sync.yml -f sync_type=full-sync
```

## Bind AI Asset Sync

The Bind AI integration provides intelligent asset management:

### Features
- **Auto-tagging**: Automatic image and media tagging
- **Smart Cropping**: AI-powered image cropping
- **Alt Text Generation**: Accessibility text generation
- **Duplicate Detection**: Prevent duplicate uploads
- **Image Optimization**: Automatic compression and resizing

### Configuration
Edit `bind-ai-config.yml` to customize:
- Sync directories and schedules
- Image optimization settings
- AI feature toggles
- Security policies

## Workflows

### Content Update Flow
1. Edit content in WordPress
2. Git Sync plugin logs changes
3. Workflow triggered via repository dispatch
4. Changes synced to Git branch
5. Pull request created for review
6. Merge to main triggers deployment

### Theme Development Flow
1. Make changes to theme files locally
2. Commit and push to feature branch
3. Create pull request
4. On merge to main, deployment workflow runs
5. Theme deployed to production

### Staging to Production
1. Test changes in staging environment
2. Create PR from staging branch
3. Review and approve changes
4. Merge triggers production deployment
5. Automated backup created
6. Assets deployed
7. Cache cleared
8. Smoke tests run

## Plugin Configuration

### iFreedmen Git Sync Plugin
The custom WordPress plugin enables automatic syncing of WordPress changes to GitHub.

**Features**:
- Customizer change detection
- Post update tracking
- Plugin activation/deactivation monitoring
- GitHub workflow triggering
- Change logging

**Configuration**: Settings > Git Sync

## Nexter Integration

The theme is designed to work seamlessly with the Nexter page builder:

- Theme support for Nexter builder enabled
- Custom post types for creative content
- Widget areas for flexible layouts
- Responsive design optimized for Nexter

## Security

- All sensitive credentials stored in GitHub Secrets
- File upload validation and scanning
- Secure API communication
- Regular plugin update checks
- Automated backup before deployments

## Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Test thoroughly
5. Submit a pull request

## Support

For issues and questions:
- GitHub Issues: https://github.com/iFreedmenCS/ifreedmen_Website/issues
- Documentation: https://ifreedmen.website/docs
- Email: support@ifreedmen.website

## License

GPL-2.0-or-later - See LICENSE file for details

## Credits

- **iFreedmen Creative Suites**: Core development
- **Nexter**: Page builder integration
- **Bind AI**: Asset management and optimization

---

Built with ❤️ by iFreedmen Creative Suites
