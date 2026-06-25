class Digicells_Chatbot_Admin {
    public function __construct() {
        add_action( 'admin_menu', array( $this, 'add_admin_menu' ) );
        add_action( 'admin_init', array( $this, 'register_settings' ) );
    }

    public function add_admin_menu() {
        add_menu_page(
            'AI Chatbot Settings',
            'Chatbot Pro',
            'manage_options',
            'digicells-chatbot',
            array( $this, 'render_admin_page' ),
            'dashicons-format-chat',
            30
        );
        add_submenu_page(
            'digicells-chatbot',
            'Chat History',
            'Chat History',
            'manage_options',
            'digicells-chat-history',
            array( $this, 'render_chat_history' )
        );
    }

    public function register_settings() {
        register_setting( 'digicells_chatbot_settings', 'digicells_google_search_enable' );
        register_setting( 'digicells_chatbot_settings', 'digicells_google_api_key' );
        register_setting( 'digicells_chatbot_settings', 'digicells_google_cx' );
        register_setting( 'digicells_chatbot_settings', 'digicells_admin_emails' );
        // Add more settings as needed.
    }

    public function render_admin_page() {
        include DIGICELLS_CHATBOT_PLUGIN_PATH . 'templates/admin-page.php';
    }

    public function render_chat_history() {
        // Display all chats with messages in a table
        include DIGICELLS_CHATBOT_PLUGIN_PATH . 'templates/chat-history.php';
    }
}