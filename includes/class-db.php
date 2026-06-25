class Digicells_Chatbot_DB {
    public static function create_tables() {
        global $wpdb;
        $charset_collate = $wpdb->get_charset_collate();

        $table_chats = $wpdb->prefix . 'digicells_chats';
        $sql_chats = "CREATE TABLE $table_chats (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_name VARCHAR(100) NOT NULL,
            user_email VARCHAR(100) NOT NULL,
            user_country VARCHAR(100),
            user_phone VARCHAR(50),
            started_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            ended_at DATETIME,
            status TINYINT(1) DEFAULT 1,
            INDEX (user_email)
        ) $charset_collate;";

        $table_msgs = $wpdb->prefix . 'digicells_messages';
        $sql_msgs = "CREATE TABLE $table_msgs (
            id INT AUTO_INCREMENT PRIMARY KEY,
            chat_id INT NOT NULL,
            sender ENUM('user','bot','system') DEFAULT 'user',
            message TEXT NOT NULL,
            sent_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (chat_id) REFERENCES $table_chats(id) ON DELETE CASCADE
        ) $charset_collate;";

        require_once( ABSPATH . 'wp-admin/includes/upgrade.php' );
        dbDelta( $sql_chats );
        dbDelta( $sql_msgs );
    }
}