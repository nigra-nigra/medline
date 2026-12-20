const PHONE_MASK = '+7 (___) ___-__-__';

const formatPhone = (raw) => {
    let digits = String(raw || '').replace(/\D/g, '');

    if (digits.length && (digits[0] === '8' || digits[0] === '7')) {
        digits = digits.slice(1);
    }

    digits = digits.slice(0, 10);

    if (!digits.length) {
        return '';
    }

    let out = '+7 (' + digits.slice(0, 3);

    if (digits.length >= 3) out += ')';
    if (digits.length > 3) out += ' ' + digits.slice(3, 6);
    if (digits.length > 6) out += '-' + digits.slice(6, 8);
    if (digits.length > 8) out += '-' + digits.slice(8, 10);

    return out;
};

const attachPhoneMask = (field) => {
    if (!field || field.dataset.phoneMaskReady === '1') {
        return;
    }

    field.dataset.phoneMaskReady = '1';
    field.placeholder = PHONE_MASK;
    field.setAttribute('inputmode', 'tel');
    field.setAttribute('maxlength', String(PHONE_MASK.length));

    if (field.value) {
        field.value = formatPhone(field.value);
    }

    const apply = () => {
        field.value = formatPhone(field.value);
    };

    field.addEventListener('input', apply);
    field.addEventListener('change', apply);
    field.addEventListener('blur', apply);
};

const initPhoneMasks = (root) => {
    (root || document).querySelectorAll('[data-phone-mask]').forEach((el) => {
        attachPhoneMask(el.matches('input') ? el : el.querySelector('input'));
    });
};

document.addEventListener('DOMContentLoaded', () => initPhoneMasks());
document.addEventListener('livewire:navigated', () => initPhoneMasks());
document.addEventListener('livewire:init', () => {
    if (window.Livewire && typeof window.Livewire.hook === 'function') {
        window.Livewire.hook('morph.updated', ({ el }) => initPhoneMasks(el));
    }
});
