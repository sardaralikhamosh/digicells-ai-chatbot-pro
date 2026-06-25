jQuery(document).ready(function($) {
    var chat_id = 0;
    var chatStarted = false;

    // Toggle chat popup
    $('#digicells-chat-icon').on('click', function() {
        $('#digicells-chat-popup').toggle();
    });
    $('.close-chat').on('click', function() {
        $('#digicells-chat-popup').hide();
        if (chatStarted) {
            endChat();
        }
    });

    // Start chat after user info
    $('#digicells-start-chat').on('click', function() {
        var name = $('#user_name').val();
        var email = $('#user_email').val();
        var country = $('#user_country').val();
        var phone = $('#user_phone').val();
        if (!name || !email || !country || !phone) {
            alert('All fields are required.');
            return;
        }
        // AJAX to create chat session (we'll implement a separate endpoint)
        $.post(digicells_ajax.ajax_url, {
            action: 'digicells_create_chat',
            name: name,
            email: email,
            country: country,
            phone: phone,
            nonce: digicells_ajax.nonce
        }, function(response) {
            if (response.success) {
                chat_id = response.data.chat_id;
                chatStarted = true;
                $('#digicells-chat-user-info').hide();
                $('#digicells-chat-input-area').show();
                // Optionally show welcome message from bot
                addMessage('bot', 'Hello! How can I assist you today?');
            }
        });
    });

    // Send message
    $('#digicells-chat-send').on('click', function() {
        var msg = $('#digicells-chat-input').val();
        if (!msg) return;
        addMessage('user', msg);
        $('#digicells-chat-input').val('');
        // Send to server
        $.post(digicells_ajax.ajax_url, {
            action: 'digicells_chat_send',
            chat_id: chat_id,
            message: msg,
            nonce: digicells_ajax.nonce
        }, function(response) {
            if (response.success) {
                addMessage('bot', response.data.reply);
            }
        });
    });

    function addMessage(sender, text) {
        var cls = (sender === 'bot') ? 'bot-msg' : 'user-msg';
        $('#digicells-chat-messages').append('<div class="' + cls + '">' + text + '</div>');
        // Scroll to bottom
        $('#digicells-chat-messages').scrollTop($('#digicells-chat-messages')[0].scrollHeight);
    }

    function endChat() {
        $.post(digicells_ajax.ajax_url, {
            action: 'digicells_chat_end',
            chat_id: chat_id,
            nonce: digicells_ajax.nonce
        });
    }
});