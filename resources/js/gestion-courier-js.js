document.addEventListener("DOMContentLoaded", function () {
    const toggleSidebar = document.getElementById("toggleSidebar");
    const body = document.body;

    toggleSidebar.addEventListener("click", function () {
        body.classList.toggle("nav_open");
    });
});


// update form 
function updateForm() {
    const type = document.getElementById('type').value;
    const entityLabel = document.getElementById('entity-label');
    const dateLabel = document.getElementById('date-label');
    const entitySelect = document.getElementById('entity_id');
    const dateField = document.getElementById('date_field');
    const defaultOption = document.getElementById('default-option');

    if (type === 'entrant') {
        entityLabel.textContent = 'Expéditeur';
        dateLabel.textContent = 'Reçu le';
        defaultOption.textContent = 'Sélectionner Expéditeur';
    } else {
        entityLabel.textContent = 'Destinataire';
        dateLabel.textContent = 'Envoyé le';
        defaultOption.textContent = 'Sélectionner Destinataire';
    }

    entitySelect.setAttribute('name', type === 'entrant' ? 'expediteur_id' : 'destinataire_id');
    dateField.setAttribute('name', type === 'entrant' ? 'date_reception' : 'date_envoi');
}
function update() {
    var statutId = document.getElementById('statut_id').value;
    if (statutId == 5) {
        document.getElementById('commentaire-container').style.display = 'block';
    } else {
        document.getElementById('commentaire-container').style.display = 'none';
    }
}



// reactiver courrier

document.querySelectorAll('#reactivateBtn').forEach(function(button) {
    button.addEventListener('click', function() {
        const courrierId = this.getAttribute('data-courrier-id');
        fetch(`/courriers/${courrierId}/reactiver`, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                },
                body: JSON.stringify({
                    _method: 'PATCH',
                })
            })
            .then(response => response.json())
            .then(data => {
                console.log(data);  
                if (data.success) {
                    alert('Courrier réactivé avec succès!');
                    const badge = this.closest('.card-body').querySelector('.badge.bg-warning');
                    if (badge) {
                        // badge.classList.replace('bg-warning', 'bg-success');
                        badge.textContent = 'En attente';
                    }
                    this.remove();
                } else {
                    alert('Une erreur s\'est produite lors de la réactivation du courrier.');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Une erreur s\'est produite.');
            });
    });
});


//calculate days

function calculateDays() {
    var startDate = document.getElementById('start_date').value;
    var endDate = document.getElementById('end_date').value;

    if (startDate && endDate) {
        var start = new Date(startDate);
        var end = new Date(endDate);

        var diffTime = end - start;
        var diffDays = diffTime / (1000 * 3600 * 24);

        if (diffDays < 0) {
            alert('La date de fin doit être après la date de début.');
            document.getElementById('days_difference').value = '';
        } else {
            document.getElementById('days_difference').value = diffDays;
        }
    }
}
document.getElementById('start_date').addEventListener('change', calculateDays);
document.getElementById('end_date').addEventListener('change', calculateDays);



//gestion presence

function toggleFields(selectElement) {
    const row = selectElement.closest('tr');
    const heureEntreeField = row.querySelector('input[name="heure_entree"]');
    const heureSortieField = row.querySelector('input[name="heure_sortie"]');
    const motifField = row.querySelector('input[name="motif"]');
    const typeCongeField = row.querySelector('input[name="type_conge"]');

    const type = selectElement.value;

    if (type === 'presence') {
        heureEntreeField.disabled = false;
        heureSortieField.disabled = false;
    } else {
        heureEntreeField.disabled = true;
        heureSortieField.disabled = true;
    }
}
document.addEventListener('DOMContentLoaded', function() {
    const selects = document.querySelectorAll('select[name="type"]');
    selects.forEach(select => toggleFields(select));
});
document.addEventListener('DOMContentLoaded', function() {
    const saveButtons = document.querySelectorAll('.save-pointage');

    saveButtons.forEach(button => {
        button.addEventListener('click', function() {
            const row = button.closest('tr');
            const date = row.querySelector('input[name="date_range"]').value;
            // console.log(date);
            const type = row.querySelector('select[name="type"]').value;
            const heureEntree = row.querySelector('input[name="heure_entree"]').value;
            const heureSortie = row.querySelector('input[name="heure_sortie"]').value;

            const formData = {
                date: date,
                type: type,
                heure_entree: heureEntree,
                heure_sortie: heureSortie,
                user_id: button.getAttribute('data-employee-id')
            };
            axios.post('/pointages/gestion-presences/store', formData)
                .then(response => {
                    const row = button.closest('tr');
                    row.classList.add('bg-success', 'text-white');
                    setTimeout(() => row.classList.remove('bg-success', 'text-white'),
                        3000);
                    alert(response.data.message);
                })
                .catch(error => {
                    if (error.response && error.response.status === 409) {
                        alert(error.response.data.message);
                    } else {
                        alert('Une erreur est survenue. Veuillez réessayer.');
                    }
                });

        });
    });
});

