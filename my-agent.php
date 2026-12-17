
<?php
/**
 * Plugin Name: My WP Agent
 * Description: My First WordPress Agent - Hello World.
 * Version: 1.0.0
 * Author: Demo
 */

if (!defined('ABSPATH')) {
    exit;
}

class My_WP_Agent {

    public function __construct() {
        add_action('admin_menu', [$this, 'add_menu']);
    }

    public function add_menu() {
        add_menu_page(
            'My WP Agent',
            'My WP Agent',
            'manage_options',
            'my-wp-agent',
            [$this, 'render_page'],
            'dashicons-admin-generic'
        );
    }

    public function render_page() {
        ?>
        <div class="wrap">
            <h1>My WP Agent</h1>
            <hr>
            <h2>Hello World!</h2>
            <p>Welcome to my first WordPress AI Agent.</p>
        </div>
        <?php
    }
}

new My_WP_Agent();
