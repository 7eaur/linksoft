'use strict';

// These row indexes group inputs on submission; they are not checkout field names.
document.querySelectorAll('.showField').forEach(editor => {
    const cards = () => Array.from(editor.querySelectorAll('.copyField[data-field-index]'));
    let nextIndex = Math.max(0, ...cards().map(card => Number(card.dataset.fieldIndex))) + 1;

    function showOptions(card) {
        const group = card.querySelector('.option-generator');
        const visible = card.querySelector('.typeClass').value === 'select';
        group.classList.toggle('d-none', !visible);
        group.querySelectorAll('input').forEach(input => { input.disabled = !visible; });
    }

    function indexInputs(container, index) {
        container.querySelectorAll('[name^="field_"]').forEach(input => {
            input.name = input.name.replace(/\[\d+\]/, '[' + index + ']');
        });
    }

    cards().forEach(showOptions);
    editor.addEventListener('change', event => {
        if (event.target.matches('.typeClass')) showOptions(event.target.closest('.copyField'));
    });

    editor.addEventListener('click', event => {
        const button = event.target.closest('button');
        if (!button) return;
        const card = button.closest('.copyField');
        if (!card) return;

        if (button.matches('.copyFormData')) {
            const copy = card.cloneNode(true);
            const index = nextIndex++;
            copy.dataset.fieldIndex = index;
            indexInputs(copy, index);
            copy.querySelector('.typeClass').value = card.querySelector('.typeClass').value;
            copy.querySelector('.removeContentDiv').classList.remove('d-none');
            showOptions(copy);
            editor.append(copy);
        } else if (button.matches('.addOptionData')) {
            const group = button.closest('.option-generator');
            const copy = button.closest('.row').cloneNode(true);
            copy.querySelectorAll('input').forEach(input => { input.value = ''; });
            indexInputs(copy, card.dataset.fieldIndex);
            const remove = copy.querySelector('.addOptionData');
            remove.classList.remove('addOptionData', 'btn-primary');
            remove.classList.add('removeOptionData', 'btn-danger');
            remove.querySelector('.fa-plus').classList.replace('fa-plus', 'fa-minus');
            group.append(copy);
        } else if (button.matches('.removeOptionData')) {
            button.closest('.row').remove();
        } else if (button.matches('.removeContentDiv')) {
            card.remove();
        }
    });
});
