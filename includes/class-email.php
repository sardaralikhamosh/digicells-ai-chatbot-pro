class Digicells_Chatbot_Email {
    public static function send_admin_summary( $chat, $messages ) {
        $to = get_option( 'digicells_admin_emails', get_option( 'admin_email' ) );
        $subject = 'New Chat Summary - ' . $chat->user_name;
        $body = "Chat ID: {$chat->id}\nUser: {$chat->user_name} ({$chat->user_email})\n\nMessages:\n";
        foreach ( $messages as $msg ) {
            $body .= "[{$msg->sender}] {$msg->message}\n";
        }
        wp_mail( $to, $subject, $body );
    }

    public static function send_user_copy( $chat, $messages ) {
        $to = $chat->user_email;
        $subject = 'Your Chat History - Digicells Support';
        $body = "Thank you for contacting us. Here is a copy of our conversation:\n\n";
        foreach ( $messages as $msg ) {
            $body .= "[{$msg->sender}] {$msg->message}\n";
        }
        wp_mail( $to, $subject, $body );
    }
}