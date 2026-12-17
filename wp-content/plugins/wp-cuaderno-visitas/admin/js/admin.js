document.addEventListener('DOMContentLoaded', function () {
	document.querySelectorAll('.wpcv-eliminar').forEach(function (link) {
		link.addEventListener('click', function (e) {
			if (!confirm('¿Seguro que quieres eliminar este mensaje?')) {
				e.preventDefault();
			}
		});
	});
});
