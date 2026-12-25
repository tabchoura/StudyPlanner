import './stimulus_bootstrap.js';
import './styles/app.css';

window.togglePassword = function(id, button) {

    let password = document.getElementById(id);

    if (password.type === "password") {

        password.type = "text";
        button.textContent = "🙈";
        button.setAttribute("aria-label", "Masquer le mot de passe");
        button.setAttribute("aria-pressed", "true");

    } else {

        password.type = "password";
        button.textContent = "👁";
        button.setAttribute("aria-label", "Afficher le mot de passe");
        button.setAttribute("aria-pressed", "false");

    }
};