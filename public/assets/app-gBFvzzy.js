
import './stimulus_bootstrap.js';
import './styles/app.css';


/* ==========================================
   1. AFFICHER / MASQUER LE MOT DE PASSE
========================================== */

window.togglePassword = function(id, button) {

    const password = document.getElementById(id);

    if (!password) {
        return;
    }

    if (password.type === "password") {

        password.type = "text";
        button.textContent = "🙈";

        button.setAttribute(
            "aria-label",
            "Masquer le mot de passe"
        );

        button.setAttribute("aria-pressed", "true");

    } else {

        password.type = "password";
        button.textContent = "👁";

        button.setAttribute(
            "aria-label",
            "Afficher le mot de passe"
        );

        button.setAttribute("aria-pressed", "false");

    }
};


/* ==========================================
   2. CADEAU SURPRISE
========================================== */

function initGift() {

    const giftButton =
        document.getElementById('gift-button');

    const giftModal =
        document.getElementById('gift-modal');

    const closeGift =
        document.getElementById('close-gift');

    const continueAdventure =
        document.getElementById('continue-adventure');


    // Vérifier que nous sommes sur la page d'accueil

    if (!giftButton || !giftModal) {
        return;
    }


    // Éviter une double initialisation

    if (giftButton.dataset.initialized === 'true') {
        return;
    }

    giftButton.dataset.initialized = 'true';


    // Ouvrir le cadeau

    giftButton.addEventListener('click', function() {

        if (!giftModal.open) {

            giftModal.showModal();

            document.body.style.overflow = 'hidden';

        }

    });


    // Fermer avec la croix

    closeGift.addEventListener('click', function() {

        giftModal.close();

    });


    // Fermer avec le bouton Continuer mon aventure

    continueAdventure.addEventListener(
        'click',
        function() {

            giftModal.close();

        }
    );


    // Fermer en cliquant à l'extérieur

    giftModal.addEventListener('click', function(event) {

        if (event.target === giftModal) {

            giftModal.close();

        }

    });


    // Restaurer le défilement après fermeture

    giftModal.addEventListener('close', function() {

        document.body.style.overflow = '';

        giftButton.focus();

    });

}


/* ==========================================
   3. CHARGEMENT DE LA PAGE
========================================== */

if (document.readyState === 'loading') {

    document.addEventListener(
        'DOMContentLoaded',
        initGift
    );

} else {

    initGift();

}


/* Compatibilité avec Symfony UX Turbo */

document.addEventListener('turbo:load', initGift);


/* Nettoyage avant la mise en cache */

document.addEventListener('turbo:before-cache', function() {

    const giftModal =
        document.getElementById('gift-modal');

    const giftButton =
        document.getElementById('gift-button');

    if (giftModal && giftModal.open) {

        giftModal.close();

    }

    document.body.style.overflow = '';

    if (giftButton) {

        delete giftButton.dataset.initialized;

    }

});
