class Digicells_Chatbot {
    public static function get_response( $query, $chat_id ) {
        // 1. Check if Google Search is enabled in settings
        $use_google = get_option( 'digicells_google_search_enable', false );

        $answer = '';

        // 2. Search website content first (always)
        $answer = self::search_website( $query );
        if ( ! empty( $answer ) ) {
            return $answer;
        }

        // 3. If no answer and Google is enabled, use Google
        if ( $use_google ) {
            $answer = self::search_google( $query );
        }

        // 4. Fallback message
        if ( empty( $answer ) ) {
            $answer = "I'm sorry, I couldn't find an answer. Please contact our support team.";
        }

        return $answer;
    }

    private static function search_website( $query ) {
        // Search posts/pages (exclude irrelevant)
        $args = array(
            'post_type'      => array( 'post', 'page' ),
            's'              => $query,
            'posts_per_page' => 1,
            'post_status'    => 'publish'
        );
        $search = new WP_Query( $args );
        if ( $search->have_posts() ) {
            $post = $search->posts[0];
            // Extract the most relevant snippet (maybe use excerpt or first 200 words)
            $content = wp_strip_all_tags( $post->post_content );
            // Could use more advanced NLP (e.g., cosine similarity) but for demo we return first paragraph
            return wp_trim_words( $content, 30, '...' );
        }
        return '';
    }

    private static function search_google( $query ) {
        $api_key = get_option( 'digicells_google_api_key' );
        $cx      = get_option( 'digicells_google_cx' );
        if ( empty( $api_key ) || empty( $cx ) ) {
            return '';
        }
        $url = add_query_arg( array(
            'key' => $api_key,
            'cx'  => $cx,
            'q'   => urlencode( $query ),
            'num' => 1
        ), 'https://www.googleapis.com/customsearch/v1' );

        $response = wp_remote_get( $url );
        if ( is_wp_error( $response ) ) {
            return '';
        }
        $body = wp_remote_retrieve_body( $response );
        $data = json_decode( $body, true );
        if ( ! empty( $data['items'][0]['snippet'] ) ) {
            return $data['items'][0]['snippet'];
        }
        return '';
    }
}