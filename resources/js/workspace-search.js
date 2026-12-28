const root = document.querySelector('.workspace-search');
if (root) setupSearch(root);

function setupSearch(root) {
    const input = root.querySelector('input');
    const panel = root.querySelector('.search-panel');
    const list = root.querySelector('[role=listbox]');
    const status = root.querySelector('[role=status]');
    const id = document.documentElement.lang.startsWith('id');
    const normalize = s => s.toLowerCase().replace(/[^\p{L}\p{N}]+/gu, ' ').trim();
    const menu = Array.from(document.querySelectorAll('.erp-sidebar')[0].querySelectorAll('a[href]'), link => {
        const section = link.closest('details')?.querySelector('summary').textContent.trim();
        const path = new URL(link.href).pathname;
        const report = path.includes('/reports/');
        const subtitle = (report ? (id ? 'Laporan' : 'Report') : (id ? 'Modul' : 'Module')) + ' · ' + section;
        const title = link.textContent.trim();
        const keywords = normalize([title, subtitle, path, path.includes('invoices') ? 'faktur invoice' : ''].join(' '));
        return { title, subtitle, url: link.href, keywords };
    });
    let timer, controller, selected = -1;
    if (/Mac/.test(navigator.platform)) root.querySelector('kbd').textContent = '⌘ K';

    function cancel() {
        clearTimeout(timer);
        controller?.abort();
    }

    function close() {
        cancel();
        panel.hidden = true;
        input.setAttribute('aria-expanded', 'false');
        input.removeAttribute('aria-activedescendant');
    }

    function select(index) {
        list.children[selected]?.setAttribute('aria-selected', 'false');
        selected = index;
        const element = list.children[index];
        if (!element) return input.removeAttribute('aria-activedescendant');
        element.setAttribute('aria-selected', 'true');
        input.setAttribute('aria-activedescendant', element.id);
        element.scrollIntoView({ block: 'nearest' });
    }

    function append({ title, subtitle, url }) {
        const item = document.createElement('a');
        item.href = url;
        item.id = 'workspace-option-' + list.children.length;
        item.tabIndex = -1;
        item.setAttribute('role', 'option');
        item.setAttribute('aria-selected', 'false');
        const detail = document.createElement('small');
        detail.textContent = subtitle;
        item.append(title, detail);
        list.append(item);
    }

    async function transactions(query) {
        controller = new AbortController();
        const { signal } = controller;
        const url = new URL(root.dataset.url);
        url.searchParams.set('q', query);
        try {
            const response = await fetch(url, { signal, headers: { Accept: 'application/json' } });
            if (!response.ok) throw Error();
            const rows = await response.json();
            if (signal.aborted) return;
            rows.forEach(append);
            status.textContent = list.childElementCount ? '' : (id ? 'Tidak ada hasil.' : 'No results.');
        } catch {
            if (!signal.aborted) status.textContent = id ? 'Transaksi gagal dimuat. Coba lagi.' : 'Could not load transactions. Try again.';
        }
    }

    function search() {
        cancel();
        select(-1);
        list.replaceChildren();
        panel.hidden = false;
        panel.scrollTop = 0;
        input.setAttribute('aria-expanded', 'true');
        const query = input.value.trim();
        const key = normalize(query);
        const words = key.split(' ');
        if (key) menu.filter(item => words.every(word => item.keywords.includes(word)))
            .sort((a, b) => Number(normalize(b.title).startsWith(key)) - Number(normalize(a.title).startsWith(key)))
            .forEach(append);
        if (query.length < 2) {
            status.textContent = id ? 'Ketik minimal 2 karakter untuk mencari transaksi.' : 'Type at least 2 characters to search transactions.';
            return;
        }
        status.textContent = id ? 'Mencari transaksi…' : 'Searching transactions…';
        timer = setTimeout(() => transactions(query), 320);
    }

    input.addEventListener('focus', search);
    input.addEventListener('input', search);
    input.addEventListener('click', () => { if (panel.hidden) search(); });
    input.addEventListener('keydown', event => {
        if (event.isComposing) return;
        if (event.key === 'Escape') {
            event.preventDefault();
            close();
            input.blur();
        } else if (['ArrowUp', 'ArrowDown'].includes(event.key)) {
            event.preventDefault();
            if (panel.hidden) search();
            const n = list.childElementCount;
            if (n) select(event.key === 'ArrowDown' ? (selected + 1) % n : (selected <= 0 ? n - 1 : selected - 1));
        } else if (event.key === 'Enter' && !panel.hidden) {
            event.preventDefault();
            list.children[Math.max(0, selected)]?.click();
        }
    });
    document.addEventListener('keydown', event => {
        if ((event.ctrlKey || event.metaKey) && event.key.toLowerCase() === 'k') {
            event.preventDefault();
            input.focus();
            input.select();
        }
    });
    for (const type of ['pointerdown', 'focusin']) {
        document.addEventListener(type, event => { if (!root.contains(event.target)) close(); });
    }
    window.addEventListener('pagehide', close);
}
