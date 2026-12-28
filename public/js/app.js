// Portal de Talleres y Cursos CBTA #134 - JavaScript

document.addEventListener('DOMContentLoaded', () => {
    // Auto-cierre suave de alertas de éxito/información
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
            alert.style.opacity = '0';
            alert.style.transform = 'translateY(-8px)';
            setTimeout(() => alert.remove(), 500);
        }, 5000);
    });

    // Desplazamiento automático si se envió una búsqueda o filtro
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.has('q') || urlParams.has('categoria')) {
        const catalogo = document.getElementById('catalogo');
        if (catalogo) {
            catalogo.scrollIntoView({ behavior: 'smooth' });
        }
    }
});
