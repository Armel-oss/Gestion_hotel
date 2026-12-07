document.addEventListener('DOMContentLoaded', function () {

    document.querySelectorAll('.form-suppression').forEach(function (form) {

        form.addEventListener('submit', function (event) {

            const confirmation = confirm(
                'Voulez-vous vraiment supprimer cette chambre ?'
            );

            if (!confirmation) {
                event.preventDefault();
            }

        });

    });

});