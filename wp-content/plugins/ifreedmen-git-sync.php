<?php
/**
 * WordPress to Git Sync Plugin
 * 
 * Plugin Name: iFreedmen Git Sync
 * Plugin URI: https://ifreedmen.website
 * Description: Automatically sync WordPress changes to GitHub repository
 * Version: 1.0.0
 * Author: iFreedmen Creative Suites
 * Author URI: https://ifreedmen.website
 * License: GPL-2.0+
 * Text Domain: ifreedmen-git-sync
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Main plugin class
 */
class IFreedmen_Git_Sync {
    
    private $github_api_url;
    private $github_token;
    private $github_repo;
    
    public function __construct() {
        $this->github_api_url = get_option('ifreedmen_github_api_url', '');
        $this->github_token = get_option('ifreedmen_github_token', '');
        $this->github_repo = get_option('ifreedmen_github_repo', '');
        
        $this->init_hooks();
    }
    
    /**
     * Initialize WordPress hooks
     */
    private function init_hooks() {
        // Hook into theme customizer save
        add_action('customize_save_after', array($this, 'sync_theme_changes'));
        
        // Hook into post save
        add_action('save_post', array($this, 'sync_post_changes'), 10, 3);
        
        // Hook into plugin activation/deactivation
        add_action('activated_plugin', array($this, 'sync_plugin_changes'));
        add_action('deactivated_plugin', array($this, 'sync_plugin_changes'));
        
        // Add admin menu
        add_action('admin_menu', array($this, 'add_admin_menu'));
        
        // Add settings
        add_action('admin_init', array($this, 'register_settings'));
    }
    
    /**
     * Sync theme changes to GitHub
     */
    public function sync_theme_changes() {
        $this->log_change('theme_customizer', 'Theme customizer settings updated');
        $this->trigger_github_workflow('wordpress-update', array(
            'sync_type' => 'theme-changes',
            'timestamp' => current_time('mysql')
        ));
    }
    
    /**
     * Sync post changes
     */
    public function sync_post_changes($post_id, $post, $update) {
        // Skip autosaves and revisions
        if (wp_is_post_autosave($post_id) || wp_is_post_revision($post_id)) {
            return;
        }
        
        $this->log_change('post_update', sprintf('Post updated: %s (ID: %d)', $post->post_title, $post_id));
    }
    
    /**
     * Sync plugin changes
     */
    public function sync_plugin_changes($plugin) {
        $this->log_change('plugin_change', 'Plugin modified: ' . $plugin);
        $this->trigger_github_workflow('wordpress-update', array(
            'sync_type' => 'plugin-changes',
            'plugin' => $plugin,
            'timestamp' => current_time('mysql')
        ));
    }
    
    /**
     * Log changes to file
     */
    private function log_change($type, $message) {
        $log_file = WP_CONTENT_DIR . '/git-sync.log';
        $timestamp = current_time('mysql');
        $log_entry = sprintf("[%s] %s: %s\n", $timestamp, $type, $message);
        error_log($log_entry, 3, $log_file);
    }
    
    /**
     * Trigger GitHub workflow via repository dispatch
     */
    private function trigger_github_workflow($event_type, $data) {
        if (empty($this->github_token) || empty($this->github_repo)) {
            return false;
        }
        
        $url = sprintf('https://api.github.com/repos/%s/dispatches', $this->github_repo);
        
        $response = wp_remote_post($url, array(
            'headers' => array(
                'Authorization' => 'token ' . $this->github_token,
                'Accept' => 'application/vnd.github.v3+json',
                'Content-Type' => 'application/json',
            ),
            'body' => json_encode(array(
                'event_type' => $event_type,
                'client_payload' => $data
            ))
        ));
        
        if (is_wp_error($response)) {
            $this->log_change('error', 'Failed to trigger GitHub workflow: ' . $response->get_error_message());
            return false;
        }
        
        return true;
    }
    
    /**
     * Add admin menu
     */
    public function add_admin_menu() {
        add_options_page(
            'Git Sync Settings',
            'Git Sync',
            'manage_options',
            'ifreedmen-git-sync',
            array($this, 'settings_page')
        );
    }
    
    /**
     * Register settings
     */
    public function register_settings() {
        register_setting('ifreedmen_git_sync', 'ifreedmen_github_api_url');
        register_setting('ifreedmen_git_sync', 'ifreedmen_github_token');
        register_setting('ifreedmen_git_sync', 'ifreedmen_github_repo');
    }
    
    /**
     * Settings page
     */
    public function settings_page() {
        ?>
        <div class="wrap">
            <h1>Git Sync Settings</h1>
            <form method="post" action="options.php">
                <?php settings_fields('ifreedmen_git_sync'); ?>
                <table class="form-table">
                    <tr>
                        <th scope="row">GitHub API URL</th>
                        <td>
                            <input type="text" name="ifreedmen_github_api_url" 
                                   value="<?php echo esc_attr($this->github_api_url); ?>" 
                                   class="regular-text" />
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">GitHub Token</th>
                        <td>
                            <input type="password" name="ifreedmen_github_token" 
                                   value="<?php echo esc_attr($this->github_token); ?>" 
                                   class="regular-text" />
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">GitHub Repository</th>
                        <td>
                            <input type="text" name="ifreedmen_github_repo" 
                                   value="<?php echo esc_attr($this->github_repo); ?>" 
                                   class="regular-text" 
                                   placeholder="username/repository" />
                        </td>
                    </tr>
                </table>
                <?php submit_button(); ?>
            </form>
        </div>
        <?php
    }
}

// Initialize the plugin
new IFreedmen_Git_Sync();
