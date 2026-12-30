// Show / hide button on every password field of the admin screens.
(() => {
    const style = document.createElement('style');
    style.textContent = '.pw{display:block;position:relative}.pw input{padding-right:48px!important}'
        + '.pw input::-ms-reveal{display:none}'
        + '.pw .eye{position:absolute;top:50%;right:4px;width:40px!important;height:36px;margin:0!important;padding:0;display:grid;place-items:center;'
        + 'color:#5d6b66!important;background:none!important;border:0;box-shadow:none!important;border-radius:8px;transform:translateY(-50%)!important;cursor:pointer}'
        + '.pw .eye::after{display:none!important}.pw .eye:focus-visible{outline:2px solid var(--brand,#0f6b4f)}'
        + '.pw svg{width:20px;height:20px;fill:none;stroke:currentColor;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}';
    document.head.append(style);

    const open = '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>';
    const shut = open.replace('</svg>', '<path d="M4 4l16 16"/></svg>');

    document.querySelectorAll('input[type=password]').forEach((input) => {
        const wrap = document.createElement('span');
        const button = document.createElement('button');
        wrap.className = 'pw';
        input.before(wrap);
        button.type = 'button';
        button.className = 'eye';
        const draw = () => {
            const hidden = input.type === 'password';
            button.innerHTML = hidden ? open : shut;
            button.title = hidden ? 'Show password' : 'Hide password';
            button.setAttribute('aria-label', button.title);
        };
        button.addEventListener('click', () => { input.type = input.type === 'password' ? 'text' : 'password'; draw(); });
        wrap.append(input, button);
        draw();
        // Send it as a password again, so the browser does not remember it as ordinary text.
        input.form?.addEventListener('submit', () => { input.type = 'password'; });
    });
})();
