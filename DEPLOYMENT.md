# Deployment Guide

## Overview
This guide covers deploying the iFreedmen WordPress website builder to various hosting environments.

## Deployment Methods

### 1. Automated GitHub Actions Deployment

The repository includes automated workflows for deployment. This is the recommended method.

#### Setup
1. Configure GitHub Secrets (see main README)
2. Push changes to main branch
3. Workflow automatically deploys

### 2. Manual Deployment

#### Via FTP/SFTP
```bash
# Build theme
cd wp-content/themes/ifreedmen-theme
npm run build

# Upload files
sftp user@yourserver.com
put -r wp-content/themes/ifreedmen-theme /path/to/wordpress/wp-content/themes/
```

#### Via SSH/rsync
```bash
# Build and sync
cd wp-content/themes/ifreedmen-theme
npm run build

# Sync to server
rsync -avz --exclude 'node_modules' \
  wp-content/themes/ifreedmen-theme/ \
  user@server:/path/to/wordpress/wp-content/themes/ifreedmen-theme/
```

#### Via Git on Server
```bash
# On server
cd /path/to/wordpress
git pull origin main
cd wp-content/themes/ifreedmen-theme
npm install
npm run build
```

## Environment Configuration

### Staging Environment
- **URL**: https://staging.ifreedmen.website
- **Purpose**: Testing and preview
- **Deployment**: Automatic on staging branch merge

### Production Environment
- **URL**: https://ifreedmen.website
- **Purpose**: Live site
- **Deployment**: Automatic on main branch merge or manual trigger

## Pre-Deployment Checklist

- [ ] All tests passing
- [ ] Theme assets built
- [ ] Database backup created
- [ ] WordPress core updated
- [ ] Plugins updated
- [ ] Cache cleared
- [ ] SSL certificate valid

## Post-Deployment Verification

1. **Check homepage loads**
   ```bash
   curl -I https://ifreedmen.website
   ```

2. **Verify theme active**
   - Login to WordPress admin
   - Navigate to Appearance > Themes
   - Confirm iFreedmen Theme is active

3. **Test key pages**
   - Homepage
   - Sample post
   - Sample page
   - Contact form (if configured)

4. **Check console for errors**
   - Open browser developer tools
   - Check for JavaScript errors
   - Verify CSS loading correctly

5. **Test mobile responsiveness**
   - Check on various screen sizes
   - Verify navigation works

## Rollback Procedure

If deployment fails:

1. **Revert Git commit**
   ```bash
   git revert HEAD
   git push origin main
   ```

2. **Or restore from backup**
   - Stop web server
   - Restore backed up files
   - Restart web server

3. **Clear caches**
   - WordPress cache
   - CDN cache
   - Browser cache

## Monitoring

After deployment, monitor:
- Server error logs
- WordPress debug log
- Google Search Console
- Site uptime
- Page load speed

## Troubleshooting

### Theme not displaying correctly
- Clear all caches
- Regenerate theme assets: `npm run build`
- Check file permissions

### Deployment fails
- Verify SSH key is correct
- Check server disk space
- Verify server is reachable
- Check GitHub Actions logs

### Database errors
- Restore from backup
- Check database credentials
- Verify database server is running

## Support
For deployment issues, contact: support@ifreedmen.website
