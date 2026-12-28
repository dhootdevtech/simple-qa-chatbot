// Chat box script (v5)
document.querySelectorAll('.sqac-chat').forEach(function (chat) {
	const log = chat.querySelector('.sqac-log');
	const form = chat.querySelector('.sqac-form');
	const input = form.querySelector('input');

	// textContent shows text only, never runs HTML.
	function addMessage(text, who) {
		const div = document.createElement('div');
		div.className = 'sqac-msg sqac-' + who;
		div.textContent = text;
		log.appendChild(div);
		log.scrollTop = log.scrollHeight;
		return div;
	}

	function send(values) {
		const body = new URLSearchParams({ action: 'sqac_reply', nonce: sqacData.nonce, ...values });
		fetch(sqacData.url, { method: 'POST', body: body })
			.then((response) => response.json())
			.then((result) => {
				const box = addMessage(result.data.reply, 'bot');
				if (result.data.options.length) {
					addOptions(box, result.data);
				}
				log.scrollTop = log.scrollHeight;
			})
			.catch(() => addMessage('Something went wrong. Refresh and try again.', 'bot'));
	}

	function addOptions(box, data) {
		data.options.forEach(function (option) {
			const label = document.createElement('label');
			const check = document.createElement('input');
			check.type = 'checkbox';
			check.value = option;
			label.append(check, ' ' + option);
			box.appendChild(label);
		});
		const button = document.createElement('button');
		button.type = 'button';
		button.textContent = 'Submit';
		button.addEventListener('click', function () {
			const chosen = [...box.querySelectorAll('input:checked')].map((c) => c.value).join(', ');
			if (!chosen) return;
			button.disabled = true;
			addMessage(chosen, 'user');
			send({ id: data.id, choices: chosen });
		});
		box.appendChild(button);
	}

	chat.querySelectorAll('.sqac-questions button').forEach(function (button) {
		button.addEventListener('click', function () {
			addMessage(button.textContent, 'user');
			send({ id: button.dataset.id });
		});
	});

	form.addEventListener('submit', function (event) {
		event.preventDefault(); // Stop the page reload.
		const message = input.value.trim();
		if (!message) return;
		addMessage(message, 'user');
		input.value = '';
		send({ message: message });
	});
});