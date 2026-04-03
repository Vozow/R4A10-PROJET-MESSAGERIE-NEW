document.addEventListener('DOMContentLoaded', function () {
    let token = localStorage.getItem("token");
    if (token) {
        $.post("https://messagerieiut3auth.alwaysdata.net/authentification.php/verification", { token: token })
            .done(function (data) {
                window.location.replace("../index.html");
            });
    }
});


const emailInput = document.getElementById('email-input');
const passwordInput = document.getElementById('password-input');

const validationButton = document.getElementById('validation');

const errorArea = document.getElementById('error-area');
const errorMessage = document.getElementById('error-message');


validationButton.addEventListener('click', function (e) {
    e.preventDefault();
    if (!emailInput.value || !passwordInput.value) {
        errorArea.style.display = 'block';
        errorMessage.textContent = "Veuillez remplir tous les champs";
    }
    else {
        authentificationRequest();
    }
});


function authentificationRequest() {
    $.post("https://messagerieiut3auth.alwaysdata.net/authentification.php/authentification", { email: emailInput.value, password: passwordInput.value })
        .done(function (data) {
            let token = data.data;
            localStorage.setItem("token", token);
            $.post("https://messagerieiut3auth.alwaysdata.net/authentification.php/get_username", { token: token })
                .done(function (userData) {
                    localStorage.setItem("username", userData.data);
                    $.post("https://messagerieiut3auth.alwaysdata.net/authentification.php/get_user_id", { token: token })
                        .done(function (idData) {
                            localStorage.setItem("userId", idData.data);
                            window.location.replace("../index.html");
                        });
                });
        })
        .fail(function (xhr) {
            if (xhr.status === 401 || xhr.status === 404) {
                errorArea.style.display = 'block';
                errorMessage.textContent = "Login ou mot de passe incorrect";
            }
            else {
                console.error('Code ' + xhr.status + " XHR (authentification)", xhr.responseText);
                errorArea.style.display = 'block';
                errorMessage.textContent = "Erreur. Veuillez réessayer plus tard.";
            }
        });
}
