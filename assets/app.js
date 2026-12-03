/* ==========================================================
  assets/app.js — Confort d'utilisation avec jQuery
  ATTENTION : ce fichier n'apporte AUCUNE sécurité.
  Un attaquant peut désactiver JavaScript ou envoyer la requête
  sans passer par le formulaire. La sécurité est dans le PHP.
  ========================================================== */

$(function () {

    // 1. Placer le curseur dans le champ Login au chargement
    $('#login').trigger('focus');

    // 2. Afficher / masquer le mot de passe
    $('#voir-mdp').on('click', function () {
      const $mdp = $('#password');
      const visible = $mdp.attr('type') === 'text';
      $mdp.attr('type', visible ? 'password' : 'text');
      $(this).find('i').toggleClass('bi-eye bi-eye-slash');
    });

    // 3. Avant l'envoi : refuser les champs vides
    $('#form-login').on('submit', function (e) {
      let valide = true;

     ['login', 'password'].forEach(function (id) {
       const vide = String($('#' + id).val()).trim() === '';
       $('#' + id).toggleClass('is-invalid', vide);
       $('#erreur-' + id).toggleClass('d-block', vide);
       if (vide) {
         valide = false;
       }
     });

     if (!valide) {
       e.preventDefault(); // on bloque l'envoi
       return;
     }

     // 4. Bouton désactivé + spinner pendant l'envoi
     $('#btn-connexion')
       .prop('disabled', true)
       .find('.spinner-border').removeClass('d-none');
 });

 // 5. Retirer le message d'erreur dès que l'utilisateur tape
 $('#login, #password').on('input', function () {
   $(this).removeClass('is-invalid');
   $('#erreur-' + this.id).removeClass('d-block');
 });

});