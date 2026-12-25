
import './stimulus_bootstrap.js';
import './styles/app.css';


/* ==========================================
   1. AFFICHER / MASQUER LE MOT DE PASSE
========================================== */

window.togglePassword = function (id, button) {

    const password = document.getElementById(id);

    if (!password) {
        return;
    }

    if (password.type === 'password') {

        password.type = 'text';

        button.textContent = '🙈';

        button.setAttribute(
            'aria-label',
            'Masquer le mot de passe'
        );

        button.setAttribute('aria-pressed', 'true');

    } else {

        password.type = 'password';

        button.textContent = '👁';

        button.setAttribute(
            'aria-label',
            'Afficher le mot de passe'
        );

        button.setAttribute('aria-pressed', 'false');

    }

};


/* ==========================================
   2. CADEAU SURPRISE - PAGE D'ACCUEIL
========================================== */

function initGift() {

    const giftButton = document.getElementById('gift-button');

    const giftModal = document.getElementById('gift-modal');

    const closeGift = document.getElementById('close-gift');

    const continueAdventure = document.getElementById(
        'continue-adventure'
    );


    // Vérifier que les éléments existent

    if (!giftButton || !giftModal) {
        return;
    }


    // Éviter les événements en double

    if (giftButton.dataset.initialized === 'true') {
        return;
    }

    giftButton.dataset.initialized = 'true';


    // Ouvrir la fenêtre surprise

    giftButton.addEventListener('click', function () {

        if (!giftModal.open) {

            giftModal.showModal();

            document.body.style.overflow = 'hidden';

        }

    });


    // Fermer avec le bouton X

    if (closeGift) {

        closeGift.addEventListener('click', function () {

            giftModal.close();

        });

    }


    // Fermer avec le bouton Continuer

    if (continueAdventure) {

        continueAdventure.addEventListener('click', function () {

            giftModal.close();

        });

    }


    // Fermer en cliquant à l'extérieur

    giftModal.addEventListener('click', function (event) {

        if (event.target === giftModal) {

            giftModal.close();

        }

    });


    // Réactiver le défilement après fermeture

    giftModal.addEventListener('close', function () {

        document.body.style.overflow = '';

        giftButton.focus();

    });

}


/* ==========================================
   3. MODIFICATION DU PROFIL ÉTUDIANT
========================================== */

window.toggleProfile = function (editing) {

    const profileDisplay = document.getElementById(
        'profile-display'
    );

    const profileEdit = document.getElementById(
        'profile-edit'
    );

    const editButton = document.getElementById(
        'edit-profile-button'
    );


    // Vérifier que les éléments existent

    if (!profileDisplay || !profileEdit || !editButton) {

        return;

    }


    if (editing) {

        // Masquer les informations personnelles

        profileDisplay.hidden = true;


        // Afficher le formulaire

        profileEdit.hidden = false;


        // Masquer le bouton Modifier

        editButton.hidden = true;


        // Placer le curseur dans le premier champ

        const firstInput = profileEdit.querySelector(
            'input:not([type="hidden"])'
        );

        if (firstInput) {

            firstInput.focus();

        }

    } else {

        // Afficher les informations personnelles

        profileDisplay.hidden = false;


        // Masquer le formulaire

        profileEdit.hidden = true;


        // Réafficher le bouton Modifier

        editButton.hidden = false;

        editButton.focus();

    }

};


/* ==========================================
   4. INITIALISATION DE L'APPLICATION
========================================== */

if (document.readyState === 'loading') {

    document.addEventListener(
        'DOMContentLoaded',
        initGift
    );

} else {

    initGift();

}


/* ==========================================
   5. COMPATIBILITÉ AVEC SYMFONY TURBO
========================================== */

document.addEventListener('turbo:load', initGift);

document.addEventListener('turbo:before-cache', function () {

    const giftModal = document.getElementById('gift-modal');

    const giftButton = document.getElementById('gift-button');

    if (giftModal && giftModal.open) {

        giftModal.close();

    }

    document.body.style.overflow = '';

    if (giftButton) {

        delete giftButton.dataset.initialized;

    }


    // Effacer les mots de passe avant la mise en cache

    const profileEdit = document.getElementById('profile-edit');

    if (profileEdit) {

        profileEdit.querySelectorAll(
            'input[autocomplete="current-password"], input[autocomplete="new-password"]'
        ).forEach(function (input) {

            input.value = '';

            input.type = 'password';

        });

    }

});
