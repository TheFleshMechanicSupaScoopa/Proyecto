// Buscador funcional para la tabla de calificaciones
document.addEventListener('DOMContentLoaded', function() {
	const searchInput = document.getElementById('searchInput');
	const table = document.getElementById('calificacionesTable');
	if (!searchInput || !table) return;
	searchInput.addEventListener('input', function() {
		const filter = searchInput.value.toLowerCase();
		const rows = table.getElementsByTagName('tr');
		for (let i = 1; i < rows.length; i++) { // Empieza en 1 para saltar el encabezado
			const rowText = rows[i].textContent.toLowerCase();
			rows[i].style.display = rowText.includes(filter) ? '' : 'none';
		}
	});
});

