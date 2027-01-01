// Pasting a copied web page into the post editor keeps headings, links and
// pictures: the clipboard HTML is converted to Markdown. Plain text, code and
// HTML source paste as before.
(function () {
    function realSrc(img) {
        var lazy = img.getAttribute('data-src') || img.getAttribute('data-original') || img.getAttribute('data-lazy-src');
        var src = lazy || img.getAttribute('src') || '';
        if (src.indexOf('//') === 0) src = 'https:' + src;
        return /^https?:\/\//i.test(src) ? src.replace(/^http:/i, 'https:').replace(/ /g, '%20') : '';
    }

    var service = new TurndownService({ headingStyle: 'atx', bulletListMarker: '-', codeBlockStyle: 'fenced' });
    service.remove(['script', 'style', 'noscript', 'button', 'form']);
    service.addRule('image', {
        filter: 'img',
        replacement: function (content, node) {
            var src = realSrc(node);
            return src ? '\n\n![](<' + src + '>)\n\n' : '';
        },
    });
    service.addRule('rawBlocks', {
        filter: ['iframe', 'table'],
        replacement: function (content, node) {
            return '\n\n' + node.outerHTML.replace(/\n\s*\n/g, '\n') + '\n\n';
        },
    });

    document.addEventListener('paste', function (event) {
        var wrapper = event.target.closest && event.target.closest('.CodeMirror');
        var data = event.clipboardData;
        if (!wrapper || !wrapper.CodeMirror || !data) return;

        var html = data.getData('text/html');
        var text = data.getData('text/plain').trim();
        if (!html || text.charAt(0) === '<') return;

        var body = new DOMParser().parseFromString(html, 'text/html').body;
        if (!body.querySelector('img, a[href], h1, h2, h3, h4, p, ul, ol, table, b, strong')) return;

        var markdown = service.turndown(body).replace(/\n{3,}/g, '\n\n').trim();
        if (!markdown) return;

        event.preventDefault();
        event.stopImmediatePropagation();
        wrapper.CodeMirror.replaceSelection(markdown + '\n\n');
    }, true);
})();
