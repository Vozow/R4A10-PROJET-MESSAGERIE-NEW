document.addEventListener('DOMContentLoaded', function () {
    const token = localStorage.getItem("token");
    const currentUser = localStorage.getItem("username");

    if (!token) {
        window.location.replace("vue/authentification.html");
        return;
    }

    $.post("https://messagerieiut3auth.alwaysdata.net/authentification.php/verification", { token: token })
        .fail(function () {
            localStorage.removeItem("token");
            window.location.replace("vue/authentification.html");
        });


    const conversation_section = document.getElementById("conversations");
    
    function loadConversations() {
        $.ajax({
            url: "https://messagerieiut3backend.alwaysdata.net/conversation.php/by_username",
            type: "POST",
            data: { username: currentUser },
            headers: { "Authorization": "Bearer " + token },
            dataType: "json",
            success: function (data) {
                if (data.data) {
                    conversation_section.innerHTML = "";
                    data.data.forEach(conversation => {
                        const otherUser = conversation.user1 === currentUser ? conversation.user2 : conversation.user1;
                        const conversationDiv = document.createElement("button");
                        conversationDiv.className = "conversation";
                        conversationDiv.setAttribute("data-id", conversation.idConversation);
                        conversationDiv.innerHTML = `<img src="vue/image/avatar.png" alt="Avatar" class="avatar"> <h2>${otherUser}</h2>`;
                        conversationDiv.addEventListener("click", function () {
                            localStorage.setItem("currentConversationId", conversation.idConversation);
                            window.location.href = "vue/conversation.html";
                        });
                        conversation_section.appendChild(conversationDiv);
                    });
                }
            }
        });
    }
    
    loadConversations();
    setInterval(loadConversations, 5000);


    document.getElementById("logout").addEventListener("click", function () {
        localStorage.removeItem("token");
        window.location.replace("vue/authentification.html");
    });


    const searchInput = document.getElementById("search-input");
    const searchResults = document.getElementById("search-results");

    searchInput.addEventListener("input", function () {
        const searchTerm = this.value.trim().toLowerCase();
        if (searchTerm.length === 0) {
            searchResults.style.display = "none";
            return;
        }
        $.post("https://messagerieiut3auth.alwaysdata.net/authentification.php/get_users", { token: token }, function (data) {
            if (data.data) {
                const users = data.data.filter(user => {
                    const username = user.username || user;
                    return username.toLowerCase().includes(searchTerm) && username !== currentUser;
                });
                searchResults.innerHTML = "";
                if (users.length > 0) {
                    users.forEach(user => {
                        const username = user.username || user;
                        const result = document.createElement("div");
                        result.textContent = username;
                        result.addEventListener("click", function () {
                            $.ajax({
                                url: "https://messagerieiut3backend.alwaysdata.net/conversation.php/by_username",
                                type: "POST",
                                data: { username: currentUser },
                                headers: { "Authorization": "Bearer " + token },
                                dataType: "json",
                                success: function (data) {
                                    let conversationExists = false;
                                    if (data.data && data.data.length > 0) {
                                        data.data.forEach(conversation => {
                                            if (conversation.user1 === username || conversation.user2 === username) {
                                                localStorage.setItem("currentConversationId", conversation.idConversation);
                                                window.location.href = "vue/conversation.html";
                                                conversationExists = true;
                                            }
                                        });
                                    }
                                    if (!conversationExists) {
                                        createConversation(username, token, currentUser);
                                    }
                                },
                                error: function (xhr) {
                                    if (xhr.status === 404) {
                                        createConversation(username, token, currentUser);
                                    }
                                }
                            });
                            searchInput.value = "";
                            searchResults.style.display = "none";
                        });
                        searchResults.appendChild(result);
                    });
                    searchResults.style.display = "block";
                } else {
                    const noResult = document.createElement("div");
                    noResult.textContent = "Aucun utilisateur trouvé";
                    searchResults.appendChild(noResult);
                    searchResults.style.display = "block";
                }
            }
        })
    });


    document.addEventListener("click", function (event) {
        if (event.target !== searchInput) {
            searchResults.style.display = "none";
        }
    });
});


function createConversation(otherUser, token, currentUser) {
    const currentUserId = localStorage.getItem("userId");    
    $.ajax({
        url: "https://messagerieiut3backend.alwaysdata.net/conversation.php/create",
        type: "POST",
        data: { 
            user1: currentUser,
            user2: otherUser,
            id_user1: currentUserId,
            id_user2: null
        },
        headers: { "Authorization": "Bearer " + token },
        dataType: "json",
        success: function (data) {
            if (data.data && data.data.idConversation) {
                localStorage.setItem("currentConversationId", data.data.idConversation);
                window.location.href = "vue/conversation.html";
            }
        }
    });
}
