<?php
/**
 * Plugin Name: My WP Agent
 * Description: A configurable WordPress admin dashboard for your first AI agent.
 * Version: 1.1.0
 * Author: Demo
 */

if (!defined('ABSPATH')) {
    exit;
}

class My_WP_Agent {
    const OPTION_KEY = 'my_wp_agent_settings';

    public function __construct() {
        add_action('admin_menu', [$this, 'add_menu']);
        add_action('admin_init', [$this, 'register_settings']);
    }

    public function add_menu() {
        add_menu_page(
            'My WP Agent',
            'My WP Agent',
            'manage_options',
            'my-wp-agent',
            [$this, 'render_page'],
            'dashicons-admin-generic',
            56
        );
    }

    public function register_settings() {
        register_setting(
            'my_wp_agent_settings',
            self::OPTION_KEY,
            [
                'type'              => 'array',
                'sanitize_callback' => [$this, 'sanitize_settings'],
                'default'           => $this->get_default_settings(),
            ]
        );

        add_settings_section(
            'my_wp_agent_general',
            'Agent settings',
            [$this, 'render_settings_section'],
            'my-wp-agent'
        );

        add_settings_field(
            'agent_name',
            'Agent name',
            [$this, 'render_agent_name_field'],
            'my-wp-agent',
            'my_wp_agent_general'
        );

        add_settings_field(
            'welcome_message',
            'Welcome message',
            [$this, 'render_welcome_message_field'],
            'my-wp-agent',
            'my_wp_agent_general'
        );

        add_settings_field(
            'show_environment',
            'Environment details',
            [$this, 'render_environment_field'],
            'my-wp-agent',
            'my_wp_agent_general'
        );
    }

    public function get_default_settings() {
        return [
            'agent_name'       => 'My WP Agent',
            'welcome_message'  => 'Welcome to your WordPress AI Agent.',
            'show_environment' => true,
        ];
    }

    public function get_settings() {
        return wp_parse_args(
            get_option(self::OPTION_KEY, []),
            $this->get_default_settings()
        );
    }

    public function sanitize_settings($settings) {
        $settings = is_array($settings) ? $settings : [];

        return [
            'agent_name' => sanitize_text_field(
                isset($settings['agent_name']) ? $settings['agent_name'] : 'My WP Agent'
            ),
            'welcome_message' => sanitize_textarea_field(
                isset($settings['welcome_message']) ? $settings['welcome_message'] : ''
            ),
            'show_environment' => !empty($settings['show_environment']),
        ];
    }

    public function render_settings_section() {
        echo '<p>' . esc_html__('Customize the dashboard displayed to WordPress administrators.', 'my-wp-agent') . '</p>';
    }

    public function render_agent_name_field() {
        $settings = $this->get_settings();
        printf(
            '<input type="text" name="%1$s[agent_name]" id="agent_name" value="%2$s" class="regular-text">',
            esc_attr(self::OPTION_KEY),
            esc_attr($settings['agent_name'])
        );
    }

    public function render_welcome_message_field() {
        $settings = $this->get_settings();
        printf(
            '<textarea name="%1$s[welcome_message]" id="welcome_message" rows="4" class="large-text">%2$s</textarea>',
            esc_attr(self::OPTION_KEY),
            esc_textarea($settings['welcome_message'])
        );
    }

    public function render_environment_field() {
        $settings = $this->get_settings();
        printf(
            '<label><input type="checkbox" name="%1$s[show_environment]" value="1"%2$s> %3$s</label>',
            esc_attr(self::OPTION_KEY),
            checked($settings['show_environment'], true, false),
            esc_html__('Show WordPress, PHP, and plugin details', 'my-wp-agent')
        );
    }

    public function render_page() {
        if (!current_user_can('manage_options')) {
            wp_die(esc_html__('You do not have permission to access this page.', 'my-wp-agent'));
        }

        $settings = $this->get_settings();
        ?>
        <div class="wrap">
            <h1><?php echo esc_html($settings['agent_name']); ?></h1>
            <hr>
            <h2><?php esc_html_e('Hello, WordPress!', 'my-wp-agent'); ?></h2>
            <p><?php echo esc_html($settings['welcome_message']); ?></p>

            <?php if (!empty($settings['show_environment'])) : ?>
                <h2><?php esc_html_e('Environment', 'my-wp-agent'); ?></h2>
                <table class="widefat striped" style="max-width: 700px;">
                    <tbody>
                        <tr>
                            <td><strong><?php esc_html_e('WordPress', 'my-wp-agent'); ?></strong></td>
                            <td><?php echo esc_html(get_bloginfo('version')); ?></td>
                        </tr>
                        <tr>
                            <td><strong><?php esc_html_e('PHP', 'my-wp-agent'); ?></strong></td>
                            <td><?php echo esc_html(PHP_VERSION); ?></td>
                        </tr>
                        <tr>
                            <td><strong><?php esc_html_e('Site language', 'my-wp-agent'); ?></strong></td>
                            <td><?php echo esc_html(get_locale()); ?></td>
                        </tr>
                        <tr>
                            <td><strong><?php esc_html_e('Multisite', 'my-wp-agent'); ?></strong></td>
                            <td><?php echo is_multisite() ? esc_html__('Enabled', 'my-wp-agent') : esc_html__('Disabled', 'my-wp-agent'); ?></td>
                        </tr>
                    </tbody>
                </table>
            <?php endif; ?>

            <hr>
            <form action="options.php" method="post">
                <?php
                settings_fields('my_wp_agent_settings');
                do_settings_sections('my-wp-agent');
                submit_button(__('Save Agent Settings', 'my-wp-agent'));
                ?>
            </form>
        </div>
        <?php
    }
}

new My_WP_Agent();
