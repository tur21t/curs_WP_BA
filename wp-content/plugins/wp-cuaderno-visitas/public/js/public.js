document.addEventListener('DOMContentLoaded', function () {
	var form = document.getElementById('wpcv-form');
	if (!form || typeof wpcvAjax === 'undefined') {
		return;
	}

	form.addEventListener('submit', function (e) {
		e.preventDefault();

		var notice = document.getElementById('wpcv-ajax-notice');
		var btn = form.querySelector('.wpcv-btn');
		var originalText = btn.textContent;

		btn.disabled = true;
		btn.textContent = wpcvAjax.i18n.enviando;
		notice.style.display = 'none';

		var formData = new FormData(form);
		formData.append('action', 'wpcv_enviar_mensaje');
		formData.append('nonce', wpcvAjax.nonce);

		fetch(wpcvAjax.url, {
			method: 'POST',
			body: formData,
			credentials: 'same-origin'
		})
			.then(function (res) { return res.json(); })
			.then(function (data) {
				notice.style.display = 'block';
				notice.classList.toggle('wpcv-notice--error', !data.success);
				notice.textContent = data.success ? data.data.message : (data.data && data.data.message ? data.data.message : wpcvAjax.i18n.error);

				if (data.success) {
					form.reset();
					setTimeout(function () { window.location.reload(); }, 1500);
				}
			})
			.catch(function () {
				notice.style.display = 'block';
				notice.classList.add('wpcv-notice--error');
				notice.textContent = wpcvAjax.i18n.error;
			})
			.finally(function () {
				btn.disabled = false;
				btn.textContent = originalText;
			});
	});
});
