document.querySelectorAll('.cmr-preview').forEach(button => {
    const css = button.previousElementSibling.querySelector('textarea');
    const frame = document.createElement('iframe');
    frame.title = css.getAttribute('aria-label');
    frame.style.cssText = 'width:100%;height:420px;display:block;margin-top:1em';
    button.addEventListener('click', () => {
        frame.onload = () => {
            if (!frame.contentDocument) return;
            const style = frame.contentDocument.createElement('style');
            style.textContent = css.value;
            frame.contentDocument.head.append(style);
        };
        frame.src = button.dataset.url;
        button.after(frame);
    });
});
