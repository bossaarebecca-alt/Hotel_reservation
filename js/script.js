// =========================================================
// Hotel Confort — script.js
// Comportements partagés sur toutes les pages
// =========================================================

document.addEventListener('DOMContentLoaded', function () {
    // Menu mobile
    const toggle = document.querySelector('.menu-toggle');
    const navLinks = document.querySelector('.nav-links');

    if (toggle && navLinks) {
        toggle.addEventListener('click', function () {
            navLinks.classList.toggle('open');
        });
    }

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
