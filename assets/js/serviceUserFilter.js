// public/js/serviceUserFilter.js
document.addEventListener('DOMContentLoaded', function() {
    const serviceSelect = document.getElementById('courrier_service');
    const assignedUserElement = document.getElementById('assigned-user');
    
    if (serviceSelect && assignedUserElement) {
        serviceSelect.addEventListener('change', function(e) {
            const selectedServiceId = e.target.value;
            
            if (selectedServiceId) {
                assignDefaultUser(selectedServiceId);
            } else {
                resetUserAssignment();
            }
        });
    }
    
    async function assignDefaultUser(serviceId) {
        try {
            // Afficher un indicateur de chargement
            showLoadingState();
            
            const response = await fetch(`/autocomplete/service/${serviceId}/default-user`);
            const data = await response.json();
            
            if (data.success && data.user) {
                updateUserAssignment(data.user);
            } else {
                resetUserAssignment();
                console.warn('Aucun utilisateur par défaut trouvé pour ce service');
            }
        } catch (error) {
            console.error('Erreur lors de l\'assignation automatique:', error);
            resetUserAssignment();
        }
    }
    
    function updateUserAssignment(user) {
        if (assignedUserElement) {
            assignedUserElement.innerHTML = `
                <i class="fas fa-user-check text-success me-2"></i>
                <strong>${user.nom_complet}</strong> 
                <small class="text-muted">(${user.service})</small>
            `;
            assignedUserElement.classList.remove('text-muted');
            assignedUserElement.classList.add('text-success');
            
            // Si vous avez un champ caché pour stocker l'ID utilisateur
            const hiddenUserField = document.getElementById('assigned_user_id');
            if (hiddenUserField) {
                hiddenUserField.value = user.id;
            }
        }
    }
    
    function resetUserAssignment() {
        if (assignedUserElement) {
            assignedUserElement.innerHTML = '<i class="fas fa-user-times me-2"></i>Aucun utilisateur assigné';
            assignedUserElement.classList.remove('text-success');
            assignedUserElement.classList.add('text-muted');
            
            // Réinitialiser le champ caché
            const hiddenUserField = document.getElementById('assigned_user_id');
            if (hiddenUserField) {
                hiddenUserField.value = '';
            }
        }
    }
    
    function showLoadingState() {
        if (assignedUserElement) {
            assignedUserElement.innerHTML = `
                <i class="fas fa-spinner fa-spin me-2"></i>
                Attribution en cours...
            `;
            assignedUserElement.classList.remove('text-success');
            assignedUserElement.classList.add('text-info');
        }
    }
});