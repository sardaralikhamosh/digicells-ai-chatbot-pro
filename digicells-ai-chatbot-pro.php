<?php
/**
 * Plugin Name: Digicells Ai Chatbot Pro
 * Plugin URI: https://hamaribooking.com
 * Description: AI-powered live chatbot that answers from website content & Google Search. Saves chat history and sends email summaries.
 * Version: 1.0.0
 * Author: Sardar Ali Khamosh(digicells)
 * Author URI: https://sardaralikhamosh.github.io
 * License: GPL-2.0+
 */

// Prevent direct access
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Define constants
define( 'DIGICELLS_CHATBOT_VERSION', '1.0.0' );
define( 'DIGICELLS_CHATBOT_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'DIGICELLS_CHATBOT_PLUGIN_PATH', plugin_dir_path( __FILE__ ) );

// Load required classes
require_once DIGICELLS_CHATBOT_PLUGIN_PATH . 'includes/class-db.php';
require_once DIGICELLS_CHATBOT_PLUGIN_PATH . 'includes/class-chatbot.php';
require_once DIGICELLS_CHATBOT_PLUGIN_PATH . 'includes/class-email.php';
require_once DIGICELLS_CHATBOT_PLUGIN_PATH . 'includes/class-admin.php';
require_once DIGICELLS_CHATBOT_PLUGIN_PATH . 'includes/class-frontend.php';

// Activation hook – create database tables
register_activation_hook( __FILE__, array( 'Digicells_Chatbot_DB', 'create_tables' ) );

// Initialize plugin
add_action( 'plugins_loaded', 'digicells_chatbot_init' );
function digicells_chatbot_init() {
    new Digicells_Chatbot_Admin();
    new Digicells_Chatbot_Frontend();
}