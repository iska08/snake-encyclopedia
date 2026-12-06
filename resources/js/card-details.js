const modal = document.querySelector('[data-card-details-modal]');

if (modal instanceof HTMLDialogElement) {
    const title = modal.querySelector('[data-card-details-title]');
    const content = modal.querySelector('[data-card-details-content]');

    document.addEventListener('click', (event) => {
        const target = event.target instanceof Element ? event.target : null;
        const trigger = target?.closest('[data-card-details-trigger]');

        if (!(trigger instanceof HTMLElement)) {
            return;
        }

        const card = trigger.closest('[data-card-preview]');
        const template = card?.querySelector('template[data-card-details-template]');

        if (!(template instanceof HTMLTemplateElement) || !title || !content) {
            return;
        }

        title.textContent = trigger.dataset.cardDetailsTitle ?? '';
        content.replaceChildren(template.content.cloneNode(true));
        modal.showModal();
        document.body.classList.add('modal-open');
    });

    modal.addEventListener('click', (event) => {
        if (event.target === modal) {
            modal.close();
        }
    });

    modal.addEventListener('close', () => {
        document.body.classList.remove('modal-open');
    });
}
