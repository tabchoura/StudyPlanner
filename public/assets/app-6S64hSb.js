import './stimulus_bootstrap.js';
/*
 * Welcome to your app's main JavaScript file!
 *
 * This file will be included onto the page via the importmap() Twig function,
 * which should already be in your base.html.twig.
 */
import './styles/app.css';

console.log('This log comes from assets/app.js - welcome to AssetMapper! 🎉');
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