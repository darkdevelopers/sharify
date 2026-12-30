function selectorFor(el) {
    const parts = [];
    while (el && el !== document.documentElement) {
        if (el.id) {
            parts.unshift('#' + CSS.escape(el.id));
            break;
        }
        const same = [...el.parentElement.children].filter(c => c.localName === el.localName);
        const nth = same.length > 1 ? `:nth-of-type(${same.indexOf(el) + 1})` : '';
        parts.unshift(el.localName + nth);
        el = el.parentElement;
    }
    return parts.join(' > ');
}

document.addEventListener('mouseover', e => e.target.style.outline = '2px solid red');
document.addEventListener('mouseout', e => e.target.style.outline = '');
document.addEventListener('click', e => {
    e.preventDefault();
    e.stopPropagation();
    parent.postMessage({
        selector: selectorFor(e.target),
        text: e.target.textContent.trim().slice(0, 100),
    }, '*');
}, true);