document.addEventListener('DOMContentLoaded', () => {

    // --- LÓGICA DEL MENÚ PARA CELULARES ---
    const btnAdminMenu = document.getElementById('btn-admin-menu');
    const adminAside = document.getElementById('admin-aside');

    if (btnAdminMenu && adminAside) {
        btnAdminMenu.addEventListener('click', () => {
            adminAside.classList.toggle('d-none'); 
        });
    }

    // ---LÓGICA DEL BOTÓN "SÍ, ELIMINAR" DENTRO DEL MODAL ---
    const btnConfirmar = document.getElementById('btn-confirmar-accion');
    
    if (btnConfirmar) {
        btnConfirmar.addEventListener('click', () => {
            if (formularioParaEliminar) {
                formularioParaEliminar.submit();
            }
        });
    }
});

// --- LÓGICA PARA ABRIR LA VENTANA DE CONFIRMACIÓN ---
let formularioParaEliminar = null; 

function confirmarEliminacion(event) {
    event.preventDefault(); 
    
    const botonPresionado = event.currentTarget;
    formularioParaEliminar = botonPresionado.closest('form');
    
    const miVentana = new bootstrap.Modal(document.getElementById('modalConfirmacion'));
    miVentana.show();
}