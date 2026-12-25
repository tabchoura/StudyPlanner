
import './stimulus_bootstrap.js';
import './styles/app.css';


/* ==========================================
   1. AFFICHER / MASQUER LE MOT DE PASSE
========================================== */

window.togglePassword = function(id, button) {

    let password = document.getElementById(id);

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
   2. INITIALISATION DE LA PAGE D'ACCUEIL
========================================== */

function initHomePage() {

    const homePage = document.querySelector('.home-page');

    // Vérifier que nous sommes sur la page d'accueil

    if (!homePage) {
        return;
    }

    // Éviter d'initialiser plusieurs fois la même page

    if (homePage.dataset.initialized === 'true') {
        return;
    }

    homePage.dataset.initialized = 'true';

    initGift();
    initDemoPlanner();

}


/* ==========================================
   3. CADEAU SURPRISE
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


    // Vérifier que les éléments existent

    if (!giftButton || !giftModal) {
        return;
    }


    // Ouvrir le cadeau

    giftButton.addEventListener('click', function() {

        if (!giftModal.open) {

            giftModal.showModal();

            document.body.style.overflow = 'hidden';

        }

    });


    // Fermer le cadeau avec la croix

    if (closeGift) {

        closeGift.addEventListener('click', function() {

            giftModal.close();

        });

    }


    // Fermer avec le bouton Continuer mon aventure

    if (continueAdventure) {

        continueAdventure.addEventListener(
            'click',
            function() {

                giftModal.close();

            }
        );

    }


    // Fermer en cliquant à l'extérieur

    giftModal.addEventListener('click', function(event) {

        if (event.target === giftModal) {

            giftModal.close();

        }

    });


    // Restaurer le défilement après fermeture
    // Fonctionne aussi avec la touche Échap

    giftModal.addEventListener('close', function() {

        document.body.style.overflow = '';

        giftButton.focus();

    });

}


/* ==========================================
   4. PLANNING DE DÉMONSTRATION
========================================== */

function initDemoPlanner() {

    const planner =
        document.getElementById('demo-planner');

    if (!planner) {
        return;
    }


    // Récupérer les éléments du planning

    const checkboxes =
        planner.querySelectorAll('.demo-checkbox');

    const percentage =
        document.getElementById('demo-percentage');

    const progressBar =
        document.getElementById('demo-progress-bar');

    const progressTrack =
        document.getElementById('demo-progress-track');

    const progressCount =
        document.getElementById('demo-progress-count');

    const message =
        document.getElementById('demo-message');

    const resetButton =
        document.getElementById('reset-demo');


    if (checkboxes.length === 0) {
        return;
    }


    /* ======================================
       CALCULER LA PROGRESSION
    ====================================== */

    function updateProgress() {

        const totalSessions = checkboxes.length;

        let completedSessions = 0;


        // Parcourir toutes les séances

        checkboxes.forEach(function(checkbox) {

            const session =
                checkbox.closest('.demo-session');

            const status =
                session.querySelector('.demo-status');


            if (checkbox.checked) {

                completedSessions++;

                status.textContent = 'Terminée';

            } else {

                status.textContent = 'Prévue';

            }

        });


        // Calculer le pourcentage

        const progress = Math.round(

            (completedSessions / totalSessions) * 100

        );


        // Mettre à jour le pourcentage affiché

        percentage.textContent = progress + '%';


        // Mettre à jour la barre de progression

        progressBar.style.width = progress + '%';

        progressTrack.setAttribute(
            'aria-valuenow',
            progress
        );


        // Afficher le nombre de séances terminées

        progressCount.textContent =

            completedSessions + ' séance(s) terminée(s) sur '
            + totalSessions;


        // Afficher un message motivant

        if (progress === 100) {

            message.textContent =
                'Bravo ! Toutes tes séances sont terminées. ♡';

            message.style.backgroundColor = '#E3ECD9';
            message.style.color = '#526B45';

        } else if (progress === 0) {

            message.textContent =
                'Chaque réussite commence par un premier pas. ♡';

            message.style.backgroundColor = '#FAEDCA';
            message.style.color = '#80612D';

        } else {

            message.textContent =
                'Progress, not perfection. ♡';

            message.style.backgroundColor = '#FAEDCA';
            message.style.color = '#80612D';

        }

    }


    /* ======================================
       ÉCOUTER LES CASES À COCHER
    ====================================== */

    checkboxes.forEach(function(checkbox) {

        checkbox.addEventListener(
            'change',
            updateProgress
        );

    });


    /* ======================================
       RÉINITIALISER LE PLANNING
    ====================================== */

    if (resetButton) {

        resetButton.addEventListener('click', function() {

            checkboxes.forEach(function(checkbox, index) {

                checkbox.checked = index < 2;

            });

            updateProgress();

        });

    }


    // Afficher la progression initiale

    updateProgress();

}


/* ==========================================
   5. CHARGEMENT DE LA PAGE
========================================== */

if (document.readyState === 'loading') {

    document.addEventListener(
        'DOMContentLoaded',
        initHomePage
    );

} else {

    initHomePage();

}


// Compatibilité avec Symfony UX Turbo

document.addEventListener(
    'turbo:load',
    initHomePage
);


// Nettoyer la page avant sa mise en cache par Turbo

document.addEventListener('turbo:before-cache', function() {

    const homePage =
        document.querySelector('.home-page');

    const giftModal =
        document.getElementById('gift-modal');

    if (giftModal && giftModal.open) {

        giftModal.close();

    }

    document.body.style.overflow = '';

    if (homePage) {

        delete homePage.dataset.initialized;

    }

});
