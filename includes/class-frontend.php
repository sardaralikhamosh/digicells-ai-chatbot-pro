class Digicells_Chatbot_Frontend {
    public function __construct() {
        add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_scripts' ) );
        add_action( 'wp_footer', array( $this, 'render_chat_popup' ) );
        add_action( 'wp_ajax_digicells_chat_send', array( $this, 'handle_ajax_send' ) );
        add_action( 'wp_ajax_nopriv_digicells_chat_send', array( $this, 'handle_ajax_send' ) );
        add_action( 'wp_ajax_digicells_chat_end', array( $this, 'handle_chat_end' ) );
        add_action( 'wp_ajax_nopriv_digicells_chat_end', array( $this, 'handle_chat_end' ) );
    }

    public function enqueue_scripts() {
        wp_enqueue_style( 'digicells-chatbot-style', DIGICELLS_CHATBOT_PLUGIN_URL . 'assets/css/chatbot-style.css', array(), DIGICELLS_CHATBOT_VERSION );
        wp_enqueue_script( 'digicells-chatbot-script', DIGICELLS_CHATBOT_PLUGIN_URL . 'assets/js/chatbot-script.js', array( 'jquery' ), DIGICELLS_CHATBOT_VERSION, true );
        wp_localize_script( 'digicells-chatbot-script', 'digicells_ajax', array(
            'ajax_url' => admin_url( 'admin-ajax.php' ),
            'nonce'    => wp_create_nonce( 'digicells_chat_nonce' )
        ) );
    }

    public function render_chat_popup() {
        // HTML for the chat icon and popup (hidden initially)
        ?>
        <div id="digicells-chat-container">
            <div id="digicells-chat-icon" class="digicells-chat-toggle">
                <img src="<?php echo DIGICELLS_CHATBOT_PLUGIN_URL . 'assets/images/icon.png'; ?>" alt="Chat" />
            </div>
            <div id="digicells-chat-popup" style="display:none;">
                <div id="digicells-chat-header">
                    <span class="bot-avatar"><img src="<?php echo DIGICELLS_CHATBOT_PLUGIN_URL . 'assets/images/avatar.png'; ?>" /></span>
                    <span class="bot-name">Support Agent</span>
                    <span class="close-chat">&times;</span>
                </div>
                <div id="digicells-chat-messages"></div>
                <div id="digicells-chat-user-info" style="display:block;">
                    <!-- User info fields -->
                    <input type="text" id="user_name" placeholder="Your Name" />
                    <input type="email" id="user_email" placeholder="Email" />
                    <input type="text" id="user_country" placeholder="Country" />
                    <input type="tel" id="user_phone" placeholder="Contact Number" />
                    <button id="digicells-start-chat">Start Chat</button>
                </div>
                <div id="digicells-chat-input-area" style="display:none;">
                    <input type="text" id="digicells-chat-input" placeholder="Type your message..." />
                    <button id="digicells-chat-send">Send</button>
                </div>
            </div>
        </div>
        <?php
    }

    // AJAX handlers: save messages, get bot response, end chat, send emails
    public function handle_ajax_send() {
        check_ajax_referer( 'digicells_chat_nonce', 'nonce' );
        // Process message: save user message, get bot reply, save bot reply, return JSON.
        $chat_id = intval( $_POST['chat_id'] );
        $message = sanitize_text_field( $_POST['message'] );
        // Save user message
        Digicells_Chatbot_DB::save_message( $chat_id, 'user', $message );
        // Get bot response
        $bot_reply = Digicells_Chatbot::get_response( $message, $chat_id );
        Digicells_Chatbot_DB::save_message( $chat_id, 'bot', $bot_reply );
        wp_send_json_success( array( 'reply' => $bot_reply ) );
    }

    public function handle_chat_end() {
        // Update ended_at, send emails (admin and user)
        $chat_id = intval( $_POST['chat_id'] );
        // Retrieve chat data
        $chat = Digicells_Chatbot_DB::get_chat( $chat_id );
        $messages = Digicells_Chatbot_DB::get_messages( $chat_id );
        // Send email to admin and user
        Digicells_Chatbot_Email::send_admin_summary( $chat, $messages );
        Digicells_Chatbot_Email::send_user_copy( $chat, $messages );
        wp_send_json_success();
    }
}