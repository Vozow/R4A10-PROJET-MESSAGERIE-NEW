document.addEventListener('DOMContentLoaded', function () {
    const token = localStorage.getItem("token");
    const conversationId = localStorage.getItem("currentConversationId");
    const currentUser = localStorage.getItem("username");
    const messages_section = document.getElementById("messages");

    let nombreMessagesAffiches = 0;
    if (!token) {
        window.location.replace("authentification.html");
        return;
    }
    if (!conversationId) {
        window.location.replace("index.html");
        return;
    }
    $.post("https://messagerieiut3auth.alwaysdata.net/authentification.php/verification", { token: token })
        .fail(function () {
            localStorage.removeItem("token");
            window.location.replace("authentification.html");
        });

    function loadMessages() {
        $.ajax({
            url: "https://messagerieiut3backend.alwaysdata.net/message.php/id_conversation/" + conversationId,
            type: "GET",
            headers: { "Authorization": "Bearer " + token },
            dataType: "json",
            success: function (data) {
                const messagesServeur = data.data;
                if (messagesServeur && messagesServeur.length !== nombreMessagesAffiches) {
                    messages_section.innerHTML = "";
                    messagesServeur.forEach(message => {
                        const messageDiv = document.createElement("div");
                        messageDiv.className = message.auteur === currentUser ? "message-sent" : "message-received";
                        const messageDate = document.createElement("p");
                        messageDate.className = "message-date";
                        const dateObj = new Date(message.date);
                        messageDate.textContent = dateObj.toLocaleString('fr-FR', {
                            year: 'numeric', month: 'long', day: 'numeric',
                            hour: '2-digit', minute: '2-digit'
                        });
                        const messageContent = document.createElement("div");
                        messageContent.className = "message-content";
                        messageContent.textContent = message.message;
                        const messageSender = document.createElement("p");
                        messageSender.className = "message-sender";
                        messageSender.textContent = message.auteur;
                        messageDiv.appendChild(messageSender);
                        messageDiv.appendChild(messageContent);
                        messageDiv.appendChild(messageDate);
                        messages_section.appendChild(messageDiv);
                    });
                    nombreMessagesAffiches = messagesServeur.length;
                    messages_section.scrollTop = messages_section.scrollHeight;
                }
            }
        });
    }

    document.getElementById("message-form").addEventListener("submit", function (e) {
        e.preventDefault();
        const messageInput = document.getElementById("message-input");
        const messageContent = messageInput.value.trim();
        if (currentUser && conversationId) {
            if (messageContent) {
                messageInput.disabled = true;
                $.ajax({
                    url: "https://messagerieiut3backend.alwaysdata.net/message.php/create",
                    type: "POST",
                    data: {
                        idConversation: conversationId,
                        message: messageContent,
                        auteur: currentUser,
                        date: new Date().toISOString()
                    },
                    headers: { "Authorization": "Bearer " + token },
                    dataType: "json",
                    success: function () {
                        messageInput.value = "";
                        messageInput.disabled = false;
                        messageInput.focus();
                        loadMessages();
                    }
                });
            }
        }
    });

    document.getElementById("logout").addEventListener("click", function () {
        localStorage.removeItem("token");
        window.location.replace("authentification.html");
    });

    loadMessages();
    setInterval(loadMessages, 3000);

});