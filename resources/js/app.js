import './bootstrap';
import Alpine from 'alpinejs';

window.Alpine = Alpine;

/* Password show / hide */
document.addEventListener('click', (e) => {
    const btn = e.target.closest('[data-toggle-password]');
    if (!btn) return;
    const input = document.getElementById(btn.dataset.togglePassword);
    if (!input) return;
    const show = input.type === 'password';
    input.type = show ? 'text' : 'password';
    btn.textContent = show ? '🙈' : '👁';
});

/* Copy to clipboard */
document.addEventListener('click', async (e) => {
    const btn = e.target.closest('[data-copy]');
    if (!btn) return;
    try {
        await navigator.clipboard.writeText(btn.dataset.copy);
        const old = btn.textContent;
        btn.textContent = btn.dataset.copied || '✓';
        setTimeout(() => (btn.textContent = old), 1500);
    } catch (_) {}
});

/* Confirm destructive actions: <form data-confirm="Are you sure?"> */
document.addEventListener('submit', (e) => {
    const msg = e.target.dataset?.confirm;
    if (msg && !window.confirm(msg)) e.preventDefault();
});

/* Admin content form: show only the types / categories that match the chosen track */
Alpine.data('contentForm', (cfg) => ({
    track: cfg.track || '',
    type: cfg.type || '',
    trackTypes: cfg.trackTypes,
    standalone: cfg.standalone,
    categories: cfg.categories,
    get types() {
        return this.track ? (this.trackTypes[this.track] || []) : this.standalone;
    },
    get cats() {
        return this.categories.filter((c) => c.track === this.track);
    },
    syncType() {
        if (!this.types.includes(this.type)) this.type = this.types[0] || '';
    },
}));

/* AI mentor chat */
Alpine.data('mentor', (cfg) => ({
    messages: cfg.messages || [],
    conversationId: cfg.conversationId || null,
    input: '',
    busy: false,
    error: '',
    async send() {
        const text = this.input.trim();
        if (!text || this.busy) return;
        this.error = '';
        this.messages.push({ role: 'user', content: text });
        this.input = '';
        this.busy = true;
        this.$nextTick(() => this.scroll());
        try {
            const res = await fetch(cfg.sendUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                },
                body: JSON.stringify({ message: text, conversation_id: this.conversationId, lesson_id: cfg.lessonId || null }),
            });
            if (!res.ok) throw new Error(res.status);
            const data = await res.json();
            this.conversationId = data.conversation_id;
            this.messages.push(data.message);
        } catch (_) {
            this.error = cfg.errorText;
        } finally {
            this.busy = false;
            this.$nextTick(() => this.scroll());
        }
    },
    scroll() {
        const el = this.$refs.box;
        if (el) el.scrollTop = el.scrollHeight;
    },
}));

Alpine.start();

/* PWA */
if ('serviceWorker' in navigator && location.protocol === 'https:' || location.hostname === 'localhost') {
    window.addEventListener('load', () => navigator.serviceWorker?.register('/sw.js').catch(() => {}));
}
