// =========================================================
// Hotel Confort — script.js
// Comportements partagés sur toutes les pages
// =========================================================

// Icônes pour le bouton afficher/masquer mot de passe
const iconeOeilFerme = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>';
const iconeOeilOuvert = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>';

document.addEventListener('DOMContentLoaded', function () {
    // Menu mobile
    const toggle = document.querySelector('.menu-toggle');
    const navLinks = document.querySelector('.nav-links');

    if (toggle && navLinks) {
        toggle.addEventListener('click', function () {
            navLinks.classList.toggle('open');
        });
    }

    // Affichage/masquage des mots de passe (icône œil)
    document.querySelectorAll('.password-toggle').forEach(function (bouton) {
        bouton.addEventListener('click', function () {
            const champ = bouton.previousElementSibling;
            const estVisible = champ.type === 'text';
            champ.type = estVisible ? 'password' : 'text';
            bouton.innerHTML = estVisible ? iconeOeilOuvert : iconeOeilFerme;
        });
    });

    // Validation simple : date de départ après date d'arrivée
    const arrivee = document.querySelector('input[name="date_arrivee"]');
    const depart = document.querySelector('input[name="date_depart"]');

    if (arrivee && depart) {
        const today = new Date().toISOString().split('T')[0];
        arrivee.setAttribute('min', today);

        arrivee.addEventListener('change', function () {
            depart.setAttribute('min', arrivee.value);
            if (depart.value && depart.value <= arrivee.value) {
                depart.value = '';
            }
        });
    }

    // Confirmation avant suppression (admin)
    document.querySelectorAll('.confirm-delete').forEach(function (el) {
        el.addEventListener('click', function (e) {
            if (!confirm('Confirmer la suppression ? Cette action est irréversible.')) {
                e.preventDefault();
            }
        });
    });
});

/**
 * Calcule le nombre de nuits et le prix total à partir des dates
 * et du prix par nuit. Utilisé sur la page de détail / réservation.
 */
function calculerTotal(prixParNuit) {
    const arrivee = document.querySelector('input[name="date_arrivee"]');
    const depart = document.querySelector('input[name="date_depart"]');
    const resultEl = document.getElementById('prix-total-resultat');

    if (!arrivee || !depart || !resultEl) return;

    if (arrivee.value && depart.value) {
        const d1 = new Date(arrivee.value);
        const d2 = new Date(depart.value);
        const nuits = Math.round((d2 - d1) / (1000 * 60 * 60 * 24));

        if (nuits > 0) {
            const total = nuits * prixParNuit;
            resultEl.innerHTML =
                nuits + ' nuit(s) × ' + prixParNuit.toLocaleString('fr-FR') + ' FCFA = ' +
                '<strong>' + total.toLocaleString('fr-FR') + ' FCFA</strong>';
            resultEl.style.display = 'block';
        } else {
            resultEl.innerHTML = '<span style="color:#c0392b">La date de départ doit être après la date d\'arrivée.</span>';
            resultEl.style.display = 'block';
        }
    }
}
