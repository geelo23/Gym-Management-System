(() => {
    const root = document.querySelector('[data-coach]');
    if (!root) return;

    const launcher = root.querySelector('[data-coach-toggle]');
    const closeButton = root.querySelector('[data-coach-close]');
    const panel = root.querySelector('[data-coach-window]');
    const form = root.querySelector('[data-chat-form]');
    const input = root.querySelector('#coach-question');
    const messagesEl = root.querySelector('[data-messages]');
    const errorEl = root.querySelector('[data-error]');
    const sendButton = root.querySelector('[data-send]');
    const messages = [];

    function setOpen(open) {
        panel.hidden = !open;
        launcher.setAttribute('aria-expanded', String(open));
        launcher.setAttribute('aria-label', open ? 'Close Fitness Coach' : 'Open Fitness Coach');
        if (open) input.focus();
        else launcher.focus();
    }

    launcher.addEventListener('click', () => setOpen(panel.hidden));
    closeButton.addEventListener('click', () => setOpen(false));
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !panel.hidden) setOpen(false);
    });

    function addMessage(role, content) {
        const article = document.createElement('article');
        article.className = `chat-message ${role}`;
        const avatar = document.createElement('span');
        avatar.className = 'chat-avatar';
        avatar.textContent = role === 'assistant' ? 'G' : 'You';
        const body = document.createElement('div');
        const name = document.createElement('b');
        name.textContent = role === 'assistant' ? 'GymFit Coach' : 'You';
        const text = document.createElement('p');
        text.textContent = content;
        body.append(name, text);
        article.append(avatar, body);
        messagesEl.append(article);
        messagesEl.scrollTop = messagesEl.scrollHeight;
        return article;
    }

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        const question = input.value.trim();
        if (!question || sendButton.disabled) return;

        messages.push({ role: 'user', content: question });
        addMessage('user', question);
        input.value = '';
        errorEl.hidden = true;
        sendButton.disabled = true;
        sendButton.textContent = 'Thinking...';
        const pending = addMessage('assistant', 'Thinking...');

        try {
            const response = await fetch('/api/coach', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-Token': root.dataset.token,
                },
                body: JSON.stringify({ messages }),
            });
            const result = await response.json();
            if (!response.ok) throw new Error(result.error || 'The assistant could not respond.');

            pending.querySelector('p').textContent = result.reply;
            messages.push({ role: 'assistant', content: result.reply });
            if (messages.length > 10) messages.splice(0, messages.length - 10);
        } catch (error) {
            pending.remove();
            errorEl.textContent = error.message || 'The assistant could not respond. Please try again.';
            errorEl.hidden = false;
        } finally {
            sendButton.disabled = false;
            sendButton.innerHTML = 'Send <span aria-hidden="true">↑</span>';
            input.focus();
        }
    });
})();
