// JavaScript para vocabulario - Versión simplificada y funcional
document.addEventListener('DOMContentLoaded', function() {
    
    // Función para cambiar pestañas - MÁS SIMPLE
    window.showTab = function(event, tabName) {
        // Prevenir CUALQUIER comportamiento por defecto
        if (event) {
            event.preventDefault();
            event.stopPropagation();
        }
        
        // 1. Ocultar todos los contenidos
        document.querySelectorAll('.tab-content').forEach(function(content) {
            content.classList.remove('active');
        });
        
        // 2. Desactivar todos los tabs
        document.querySelectorAll('.tab').forEach(function(tab) {
            tab.classList.remove('active');
        });
        
        // 3. Mostrar el contenido correcto
        const targetContent = document.getElementById(tabName);
        if (targetContent) {
            targetContent.classList.add('active');
        }
        
        // 4. Activar el tab correcto
        if (event && event.target) {
            event.target.classList.add('active');
        }
        
        // Debug
        console.log('Pestaña activada:', tabName);
        
        return false; // Extra prevención
    };
    
    // Otras funciones
    window.editWord = function(id, english, spanish, observation) {
        document.getElementById('edit_id').value = id;
        document.getElementById('edit_english').value = english;
        document.getElementById('edit_spanish').value = spanish;
        document.getElementById('edit_observation').value = observation;
        document.getElementById('editModal').style.display = 'block';
    };
    
    window.closeEdit = function() {
        document.getElementById('editModal').style.display = 'none';
    };
    
    // Modal click outside
    const editModal = document.getElementById('editModal');
    if (editModal) {
        editModal.addEventListener('click', function(e) {
            if (e.target === this) {
                window.closeEdit();
            }
        });
    }
    
    // Auto-logout warning
    if (typeof sessionStartTime !== 'undefined' && typeof sessionTimeout !== 'undefined') {
        let warningShown = false;
        setInterval(function() {
            if (!warningShown && (Date.now() - sessionStartTime) > (sessionTimeout - 600000)) {
                warningShown = true;
                alert('Tu sesión expirará en 10 minutos por seguridad. Guarda tu trabajo.');
            }
        }, 60000);
    }
    
    console.log('JavaScript cargado - Pestañas listas');
});