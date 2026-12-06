const formModal = document.querySelector('[data-snake-form-modal]');

if (formModal instanceof HTMLElement) {
    const form = formModal.querySelector('[data-snake-form]');
    const modalTitle = formModal.querySelector('[data-snake-form-title]');
    const methodInput = formModal.querySelector('[data-snake-form-method]');
    const errorMessage = formModal.querySelector('[data-snake-form-error]');
    const galleryFields = formModal.querySelector('[data-snake-gallery-fields]');
    const submitButton = formModal.querySelector('[data-snake-form-submit]');
    const deleteModal = document.querySelector('[data-snake-delete-modal]');
    const deleteForm = deleteModal?.querySelector('[data-snake-delete-form]');
    const translations = JSON.parse(formModal.dataset.translations ?? '{}');
    const storeUrl = formModal.dataset.storeUrl;

    function showSnakeFormModal() {
        formModal.classList.remove('hidden');
        document.body.classList.add('modal-open');
        formModal.querySelector('input:not([type="hidden"])')?.focus();
    }

    function closeSnakeFormModal() {
        formModal.classList.add('hidden');
        document.body.classList.remove('modal-open');
    }

    function setError(message = '') {
        errorMessage.textContent = message;
        errorMessage.classList.toggle('hidden', message === '');
    }

    function setFieldValue(name, value) {
        const field = form.elements.namedItem(name);

        if (!(field instanceof HTMLElement) || !('value' in field)) {
            return;
        }

        field.value = value ?? '';
    }

    function updateSnakeFormFields(snake) {
        for (const field of form.querySelectorAll('[name]')) {
            const { name } = field;
            const nestedField = name.match(/^(ciri_fisik|habitat)\[(.+)\]$/);
            const value = nestedField
                ? snake[nestedField[1]]?.[nestedField[2]]
                : snake[name];

            if (name !== '_token' && name !== '_method' && name !== 'edit_slug') {
                setFieldValue(name, value);
            }
        }

        setFieldValue('edit_slug', snake.slug);
        renderGalleryFields(snake.galeris ?? []);
    }

    function appendGalleryField(container, labelText, name, value, id) {
        const wrapper = document.createElement('div');
        const label = document.createElement('label');
        const textarea = document.createElement('textarea');

        wrapper.className = 'snake-gallery-field';
        label.htmlFor = id;
        label.className = 'mb-1 block text-sm font-medium text-slate-300';
        label.textContent = labelText;
        textarea.id = id;
        textarea.name = name;
        textarea.rows = 2;
        textarea.maxLength = 255;
        textarea.className = 'form-input';
        textarea.value = value ?? '';

        wrapper.append(label, textarea);
        container.append(wrapper);
    }

    function renderGalleryFields(galleries) {
        galleryFields.replaceChildren();

        if (!Array.isArray(galleries) || galleries.length === 0) {
            return;
        }

        const section = document.createElement('section');
        const heading = document.createElement('h2');
        const imageList = document.createElement('div');

        section.className = 'space-y-4 border-t border-white/10 pt-6';
        heading.className = 'text-lg font-semibold text-white';
        heading.textContent = translations.gallery;
        imageList.className = 'space-y-4';

        galleries.forEach((image, index) => {
            const imageCard = document.createElement('div');
            const hiddenId = document.createElement('input');
            const imageElement = document.createElement('img');
            const captions = document.createElement('div');

            imageCard.className = 'grid gap-4 rounded-xl border border-white/10 bg-black/10 p-4 md:grid-cols-2';
            hiddenId.type = 'hidden';
            hiddenId.name = `galeris[${index}][id]`;
            hiddenId.value = image.id;
            imageElement.className = 'h-40 w-full rounded-lg object-cover md:col-span-2 md:max-w-sm';
            imageElement.alt = translations.imageAlt;
            imageElement.src = new URL(`/${String(image.url_gambar ?? '').replace(/^\/+/, '')}`, window.location.origin).href;
            captions.className = 'contents';

            appendGalleryField(captions, translations.captionId, `galeris[${index}][caption]`, image.caption, `gallery-caption-${index}`);
            appendGalleryField(captions, translations.captionEn, `galeris[${index}][caption_en]`, image.caption_en, `gallery-caption-en-${index}`);
            imageCard.append(hiddenId, imageElement, captions);
            imageList.append(imageCard);
        });

        section.append(heading, imageList);
        galleryFields.append(section);
    }

    function prepareForm(mode) {
        form.reset();
        form.action = storeUrl;
        methodInput.disabled = true;
        methodInput.value = '';
        submitButton.disabled = mode === 'edit';
        setFieldValue('edit_slug', '');
        setError('');
        galleryFields.replaceChildren();
        modalTitle.textContent = mode === 'edit' ? translations.edit : translations.add;
        submitButton.textContent = mode === 'edit' ? translations.update : translations.save;
    }

    function openCreateModal() {
        prepareForm('create');
        showSnakeFormModal();
    }

    async function openEditModal(button) {
        prepareForm('edit');
        modalTitle.textContent = translations.loading;
        showSnakeFormModal();

        try {
            const response = await fetch(button.dataset.formDataUrl, {
                headers: { Accept: 'application/json' },
                credentials: 'same-origin',
            });

            if (!response.ok) {
                throw new Error(`Form data request failed with status ${response.status}`);
            }

            const { ular } = await response.json();
            form.action = button.dataset.updateUrl;
            methodInput.disabled = false;
            methodInput.value = 'PUT';
            modalTitle.textContent = translations.edit;
            updateSnakeFormFields(ular);
            submitButton.disabled = false;
        } catch (error) {
            console.error(error);
            modalTitle.textContent = translations.edit;
            setError(translations.loadError);
        }
    }

    document.addEventListener('click', (event) => {
        const target = event.target instanceof Element ? event.target : null;
        const createTrigger = target?.closest('[data-open-snake-create]');
        const editTrigger = target?.closest('[data-open-snake-edit]');
        const deleteTrigger = target?.closest('[data-open-snake-delete]');
        const closeTrigger = target?.closest('[data-close-snake-form]');

        if (createTrigger) {
            openCreateModal();
        } else if (editTrigger instanceof HTMLElement) {
            openEditModal(editTrigger);
        } else if (deleteTrigger instanceof HTMLElement && deleteForm) {
            deleteForm.action = deleteTrigger.dataset.deleteUrl;
            deleteModal.classList.remove('hidden');
            document.body.classList.add('modal-open');
        } else if (closeTrigger) {
            closeSnakeFormModal();
        } else if (event.target === formModal) {
            closeSnakeFormModal();
        } else if (event.target === deleteModal) {
            deleteModal.classList.add('hidden');
            document.body.classList.remove('modal-open');
        } else if (target?.closest('[data-close-snake-delete]')) {
            deleteModal.classList.add('hidden');
            document.body.classList.remove('modal-open');
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !formModal.classList.contains('hidden')) {
            closeSnakeFormModal();
        }
        if (event.key === 'Escape' && deleteModal && !deleteModal.classList.contains('hidden')) {
            deleteModal.classList.add('hidden');
            document.body.classList.remove('modal-open');
        }
    });

    if (formModal.dataset.openOnLoad === 'true') {
        if (formModal.dataset.initialUpdateUrl) {
            form.action = formModal.dataset.initialUpdateUrl;
            methodInput.disabled = false;
            methodInput.value = 'PUT';
            renderGalleryFields(JSON.parse(formModal.dataset.initialGalleries ?? '[]'));
            modalTitle.textContent = translations.edit;
            submitButton.textContent = translations.update;
        }

        showSnakeFormModal();
    }

    formModal.querySelector('[data-snake-form-close]')?.addEventListener('click', closeSnakeFormModal);
}
