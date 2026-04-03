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
const usernameInput = document.getElementById('username-input');
const passwordInput = document.getElementById('password-input');

const validationButton = document.getElementById('validation');

const errorArea = document.getElementById('error-area');
const errorMessage = document.getElementById('error-message');


validationButton.addEventListener('click', function (e) {
    e.preventDefault();
    if (!emailInput.value || !usernameInput.value || !passwordInput.value) {
        errorArea.style.display = 'block';
        errorMessage.textContent = "Veuillez remplir tous les champs";
    }
    else {
        inscriptionRequest();
    }
});


function inscriptionRequest() {
    $.post("https://messagerieiut3auth.alwaysdata.net/authentification.php/check_utilisateur", { username: usernameInput.value })
        .done(function (data) {
            $.post("https://messagerieiut3auth.alwaysdata.net/authentification.php/inscription", { email: emailInput.value, username: usernameInput.value, password: passwordInput.value })
                .done(function () {
                    window.alert("Inscription réussie ! Vous allez être redirigé vers la page de connexion.");
                    window.location.replace("authentification.html");
                })
                .fail(function () {
                    errorArea.style.display = 'block';
                    errorMessage.textContent = "Erreur lors de l'inscription. Veuillez réessayer plus tard.";
                });
        })
        .fail(function () {
            errorArea.style.display = 'block';
            errorMessage.textContent = "Username déjà utilisé. Veuillez en choisir un autre.";
        });
}