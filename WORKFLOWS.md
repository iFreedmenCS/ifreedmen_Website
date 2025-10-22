# Workflow Guide

## GitHub Actions Workflows

This repository uses GitHub Actions to automate deployment and maintenance tasks.

### Available Workflows

#### 1. Deploy Theme (`deploy-theme.yml`)
Deploys the WordPress theme to production.

**Triggers:**
- Automatic: Push to main branch with theme changes
- Manual: Workflow dispatch

**Usage:**
```bash
# Manual trigger
gh workflow run deploy-theme.yml
```

**What it does:**
1. Checks out code
2. Installs Node.js dependencies
3. Builds theme assets
4. Creates deployment package
5. Deploys to production server
6. Creates deployment summary

---

#### 2. Plugin Updates (`plugin-updates.yml`)
Checks for WordPress plugin updates weekly.

**Triggers:**
- Automatic: Weekly on Monday at 9 AM UTC
- Manual: Workflow dispatch with optional plugin name

**Usage:**
```bash
# Check all plugins
gh workflow run plugin-updates.yml

# Check specific plugin
gh workflow run plugin-updates.yml -f plugin_name="nexter"
```

**What it does:**
1. Sets up PHP and WP-CLI
2. Checks for plugin updates
3. Creates update report
4. Opens GitHub issue if updates found

---

#### 3. WordPress-to-Git Sync (`wordpress-sync.yml`)
Syncs WordPress changes back to the Git repository.

**Triggers:**
- Manual: Workflow dispatch with sync type
- Automatic: WordPress webhook (repository_dispatch)

**Sync Types:**
- `theme-changes`: Sync theme modifications
- `plugin-changes`: Sync plugin configurations
- `full-sync`: Sync everything

**Usage:**
```bash
# Sync theme changes
gh workflow run wordpress-sync.yml -f sync_type=theme-changes

# Sync plugin changes
gh workflow run wordpress-sync.yml -f sync_type=plugin-changes

# Full sync
gh workflow run wordpress-sync.yml -f sync_type=full-sync
```

**What it does:**
1. Creates sync branch
2. Fetches changes from WordPress
3. Commits changes to sync branch
4. Creates pull request for review

---

#### 4. Staging-Production Deploy (`staging-production.yml`)
Manages deployment to staging and production environments.

**Triggers:**
- Automatic: PR merge to main (production)
- Manual: Workflow dispatch with environment choice

**Usage:**
```bash
# Deploy to staging
gh workflow run staging-production.yml -f environment=staging

# Deploy to production
gh workflow run staging-production.yml -f environment=production
```

**Deployment Process:**

**Staging:**
1. Checkout code
2. Create deployment package
3. Deploy to staging server
4. Run post-deployment tests
5. Create summary

**Production:**
1. Checkout code
2. Build production assets
3. Create backup
4. Deploy to production
5. Clear caches
6. Run smoke tests
7. Create deployment tag
8. Send notifications

---

## Workflow Secrets

Configure these in GitHub Settings > Secrets:

### Required Secrets
- `DEPLOY_SSH_KEY`: SSH private key for server access
- `PRODUCTION_HOST`: Production server hostname
- `PRODUCTION_PATH`: Path to WordPress installation
- `STAGING_HOST`: Staging server hostname
- `STAGING_PATH`: Staging WordPress path
- `WORDPRESS_API_URL`: WordPress REST API endpoint
- `WORDPRESS_API_KEY`: API authentication key

### Optional Secrets
- `SLACK_WEBHOOK`: Slack notification webhook
- `EMAIL_RECIPIENT`: Email for notifications

---

## Best Practices

### Theme Development
1. Create feature branch from main
2. Make theme changes locally
3. Test thoroughly
4. Create pull request
5. Merge triggers automatic deployment

### WordPress Changes
1. Make changes in WordPress admin
2. Changes logged by Git Sync plugin
3. Trigger manual sync workflow
4. Review PR created by workflow
5. Merge after review

### Plugin Updates
1. Review weekly update report
2. Test updates in staging
3. Deploy to production when ready
4. Monitor for issues

### Deployment
1. Always deploy to staging first
2. Test in staging environment
3. Review deployment summary
4. Deploy to production
5. Monitor production site

---

## Troubleshooting

### Workflow Fails
1. Check workflow logs in Actions tab
2. Verify secrets are configured
3. Check server connectivity
4. Review error messages

### Deployment Issues
1. Verify SSH key is valid
2. Check server disk space
3. Ensure correct permissions
4. Review deployment logs

### Sync Problems
1. Check WordPress plugin settings
2. Verify GitHub token permissions
3. Review webhook configuration
4. Check API connectivity

---

## Monitoring Workflows

### View Workflow Status
```bash
# List recent runs
gh run list

# View specific run
gh run view <run-id>

# Watch run in real-time
gh run watch <run-id>
```

### Workflow Logs
```bash
# Download logs
gh run download <run-id>

# View logs
gh run view <run-id> --log
```

### Cancel Running Workflow
```bash
gh run cancel <run-id>
```

---

## Custom Workflow Triggers

### From WordPress
The Git Sync plugin can trigger workflows via repository dispatch:

```php
// In WordPress plugin
$response = wp_remote_post($github_api_url, array(
    'headers' => array(
        'Authorization' => 'token ' . $github_token,
        'Accept' => 'application/vnd.github.v3+json',
    ),
    'body' => json_encode(array(
        'event_type' => 'wordpress-update',
        'client_payload' => array(
            'sync_type' => 'theme-changes'
        )
    ))
));
```

### Via API
```bash
curl -X POST \
  -H "Accept: application/vnd.github.v3+json" \
  -H "Authorization: token YOUR_TOKEN" \
  https://api.github.com/repos/iFreedmenCS/ifreedmen_Website/dispatches \
  -d '{"event_type":"wordpress-update","client_payload":{"sync_type":"full-sync"}}'
```

---

## Support
For workflow questions: support@ifreedmen.website
