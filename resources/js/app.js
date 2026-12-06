import htmx from 'htmx.org';

window.htmx = htmx;

const copyToClipboard = async (value) => {
    if (navigator.clipboard && window.isSecureContext) {
        await navigator.clipboard.writeText(value);

        return;
    }

    const textarea = document.createElement('textarea');
    textarea.value = value;
    textarea.setAttribute('readonly', '');
    textarea.style.position = 'fixed';
    textarea.style.opacity = '0';
    document.body.appendChild(textarea);
    textarea.select();

    const copied = document.execCommand('copy');
    textarea.remove();

    if (!copied) {
        throw new Error('Não foi possível copiar o link.');
    }
};

document.addEventListener('click', async (event) => {
    if (!(event.target instanceof Element)) {
        return;
    }

    const button = event.target.closest('[data-copy]');

    if (!(button instanceof HTMLButtonElement)) {
        return;
    }

    const value = button.dataset.copy;

    if (!value) {
        return;
    }

    const originalLabel = button.textContent;

    try {
        await copyToClipboard(value);
        button.textContent = 'Copiado';
    } catch {
        button.textContent = 'Falhou';
    }

    window.setTimeout(() => {
        button.textContent = originalLabel;
    }, 2000);
});
