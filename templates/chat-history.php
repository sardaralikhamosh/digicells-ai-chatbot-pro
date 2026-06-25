<?php
$chats = Digicells_Chatbot_DB::get_all_chats();
foreach ( $chats as $chat ) {
    echo '<div class="chat-session">';
    echo '<h3>Chat #' . $chat->id . ' - ' . $chat->user_name . ' (' . $chat->user_email . ')</h3>';
    echo '<p>Started: ' . $chat->started_at . ' | Ended: ' . $chat->ended_at . '</p>';
    $messages = Digicells_Chatbot_DB::get_messages( $chat->id );
    echo '<ul>';
    foreach ( $messages as $msg ) {
        echo '<li><strong>' . $msg->sender . ':</strong> ' . $msg->message . '</li>';
    }
    echo '</ul></div>';
}