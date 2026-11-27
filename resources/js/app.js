import Alpine from 'alpinejs';
import collapse from '@alpinejs/collapse';
import i18n, {
  LANGUAGES,
  formatCurrency,
  formatCompact,
  formatDate,
  formatDateTime,
  formatTime,
  formatNumber,
} from './i18n.js';
import './pwa.js';

window.Alpine = Alpine;

// ─── Magics do Alpine expostos como globais ─────────────────────────────────
// As fábricas de página (dashboardPage(), campaignsPage(), …) são funções
// declaradas num <script>, fora do escopo de expressão do Alpine — que é onde
// o with(scope) coloca os magics. O Alpine injeta os magics no OBJETO DE DADOS
// (injectMagics), não no window, então um `$store` ou `$t` nu dentro dessas
// funções seria ReferenceError. Espelhamos os magics em window para que elas
// continuem legíveis. Alpine.store() devolve o mesmo proxy reativo do magic,
// então os getters que leem daqui continuam reativos.
window.$store = new Proxy(
  {},
  { get: (_target, name) => (typeof name === 'string' ? Alpine.store(name) : undefined) }
);
const registerMagic = Alpine.magic.bind(Alpine);
Alpine.magic = (name, callback) => {
  registerMagic(name, callback);
  Object.defineProperty(window, `$${name}`, { configurable: true, get: () => callback() });
};

Alpine.plugin(collapse);

// ─── localStorage helpers (espelham o persist do zustand) ───────────────────
function load(key, fallback) {
  try {
    const raw = localStorage.getItem(key);
    if (!raw) return fallback;
    const parsed = JSON.parse(raw);
    // zustand persist embrulha o estado em { state, version }
    return parsed && parsed.state ? parsed.state : parsed;
  } catch (_) {
    return fallback;
  }
}
function save(key, state) {
  try {
    localStorage.setItem(key, JSON.stringify({ state, version: 0 }));
  } catch (_) {}
}

const NL = window.NL || {};
const clone = (value) => JSON.parse(JSON.stringify(value ?? null));

// ─── i18n magics ─────────────────────────────────────────────────────────────
// Cada magic toca `ui.lang` (reativo) para que x-text/x-bind re-executem quando
// o idioma muda — é isso que deixa a interface inteira reativa à troca de língua.
Alpine.magic('t', () => (key, params) => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return i18n.t(key, params);
});
Alpine.magic('currency', () => (value) => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return formatCurrency(value, i18n.lang);
});
Alpine.magic('compact', () => (value) => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return formatCompact(value, i18n.lang);
});
Alpine.magic('date', () => (iso) => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return formatDate(iso, i18n.lang);
});
Alpine.magic('datetime', () => (iso) => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return formatDateTime(iso, i18n.lang);
});
Alpine.magic('time', () => (iso) => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return formatTime(iso, i18n.lang);
});
Alpine.magic('number', () => (value) => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return formatNumber(value, i18n.lang);
});
Alpine.magic('tArray', () => (key) => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return i18n.tArray(key);
});
Alpine.magic('lang', () => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return i18n.lang;
});
/** Uma taxa derivada: `null` vira travessão, nunca 0%. */
Alpine.magic('rate', () => (value, digits = 1) => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return formatRate(value, i18n.lang, digits);
});
Alpine.magic('nlH', () => (name, ...args) => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  const fn = window.nlHelpers[name];
  return typeof fn === 'function' ? fn(...args) : undefined;
});

// ─── UI store — chave nl-ui (tema, sidebar, toasts, cookies, prévia) ─────────
let toastId = 0;
const savedUi = load('nl-ui', {});
Alpine.store('ui', {
  darkMode: savedUi.darkMode ?? false,
  sidebarCollapsed: savedUi.sidebarCollapsed ?? false,
  sidebarMobileOpen: false,
  toasts: [],
  cookiesAccepted: savedUi.cookiesAccepted ?? false,
  showCookieBanner: false,
  /** Prévia do editor: largura de computador ou de celular — persistido. */
  previewDevice: savedUi.previewDevice ?? 'desktop',
  lang: i18n.lang,

  init() {
    this.applyTheme();
    Alpine.effect(() => {
      this.darkMode;
      this.sidebarCollapsed;
      this.cookiesAccepted;
      this.previewDevice;
      this.applyTheme();
      save('nl-ui', {
        darkMode: this.darkMode,
        sidebarCollapsed: this.sidebarCollapsed,
        cookiesAccepted: this.cookiesAccepted,
        previewDevice: this.previewDevice,
      });
    });
    document.addEventListener('i18n:changed', (e) => {
      this.lang = e.detail.lang;
    });
    if (!this.cookiesAccepted) {
      setTimeout(() => this.openCookieBanner(), 800);
    }
  },
  applyTheme() {
    const root = document.documentElement;
    if (this.darkMode) root.classList.add('dark');
    else root.classList.remove('dark');
  },
  toggleDarkMode() {
    this.darkMode = !this.darkMode;
  },
  setDarkMode(v) {
    this.darkMode = v;
  },
  toggleSidebar() {
    this.sidebarCollapsed = !this.sidebarCollapsed;
  },
  toggleSidebarMobile(v) {
    this.sidebarMobileOpen = v !== undefined ? v : !this.sidebarMobileOpen;
  },
  setPreviewDevice(device) {
    this.previewDevice = device;
  },
  setLang(lang) {
    i18n.setLang(lang);
    this.lang = lang;
  },
  get languages() {
    return LANGUAGES;
  },
  get currentLanguage() {
    return LANGUAGES.find((l) => l.code === this.lang) || LANGUAGES[0];
  },

  notify(message, type = 'info', duration = 4000) {
    const id = ++toastId;
    this.toasts.push({ id, message, type, duration });
    setTimeout(() => this.dismissToast(id), duration);
  },
  notifySuccess(m) {
    this.notify(m, 'success');
  },
  notifyError(m) {
    this.notify(m, 'error');
  },
  notifyWarning(m) {
    this.notify(m, 'warning');
  },
  dismissToast(id) {
    const i = this.toasts.findIndex((t) => t.id === id);
    if (i !== -1) this.toasts.splice(i, 1);
  },
  acceptCookies() {
    this.cookiesAccepted = true;
    this.showCookieBanner = false;
  },
  declineCookies() {
    this.cookiesAccepted = false;
    this.showCookieBanner = false;
  },
  openCookieBanner() {
    this.showCookieBanner = true;
  },
  closeCookieBanner() {
    this.showCookieBanner = false;
  },
});

// ─── Auth store — chave nl-auth (demo editor@boletim.com / demo123) ──────────
Alpine.store('auth', {
  user: load('nl-auth', { user: null }).user ?? null,

  init() {
    if (NL.user && !this.user) {
      this.user = NL.user;
    }
    Alpine.effect(() => {
      this.user;
      save('nl-auth', { user: this.user });
    });
  },
  get isAuthenticated() {
    return this.user !== null;
  },
  setUser(user) {
    this.user = user;
  },
  logout() {
    this.user = null;
  },
  updateProfile(patch) {
    if (!this.user) return;
    this.user = { ...this.user, ...patch };
  },
});

// ─── Store da newsletter — chave nl-data ─────────────────────────────────────
// Espelha newsletter/react stores/newsletter.ts: campanhas, assinantes,
// segmentos, automações e a publicação, com as mesmas ações.
const nextId = (rows) => (rows.length ? Math.max(...rows.map((r) => r.id)) + 1 : 1);

const EMAIL_RE = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;

const seed = () => ({
  campaigns: clone(NL.campaigns || []),
  subscribers: clone(NL.subscribers || []),
  segments: clone(NL.segments || []),
  automations: clone(NL.automations || []),
  publication: clone(NL.publication || {}),
});

/** Slug único dentro da lista de campanhas. */
function uniqueSlug(list, base, ignoreId) {
  const root = slugify(base) || 'edicao';
  let slug = root;
  let i = 2;
  while (list.some((c) => c.slug === slug && c.id !== ignoreId)) {
    slug = `${root}-${i++}`;
  }
  return slug;
}

const savedData = load('nl-data', {});
Alpine.store('nl', {
  campaigns: savedData.campaigns ?? clone(NL.campaigns || []),
  subscribers: savedData.subscribers ?? clone(NL.subscribers || []),
  segments: savedData.segments ?? clone(NL.segments || []),
  automations: savedData.automations ?? clone(NL.automations || []),
  publication: savedData.publication ?? clone(NL.publication || {}),

  init() {
    Alpine.effect(() => {
      this.campaigns.length;
      this.subscribers.length;
      this.segments.length;
      this.automations.length;
      this.publication.name;
      this.persist();
    });
  },

  /** Grava o estado atual (usado depois de mutações que não trocam o tamanho). */
  persist() {
    save('nl-data', {
      campaigns: this.campaigns,
      subscribers: this.subscribers,
      segments: this.segments,
      automations: this.automations,
      publication: this.publication,
    });
  },

  // ── Campanhas ──
  addCampaign(data) {
    const campaign = {
      ...data,
      id: nextId(this.campaigns),
      slug: uniqueSlug(this.campaigns, data.title),
      sentAt: null,
      sent: 0,
      opened: 0,
      clicked: 0,
      unsubscribed: 0,
      bounced: 0,
    };
    this.campaigns.push(campaign);
    return campaign;
  },
  updateCampaign(id, patch) {
    const i = this.campaigns.findIndex((c) => c.id === id);
    if (i === -1) return;
    const current = this.campaigns[i];
    const next = { ...current, ...patch };
    if (patch.title && patch.title !== current.title) {
      next.slug = uniqueSlug(this.campaigns, patch.title, id);
    }
    this.campaigns.splice(i, 1, next);
    this.persist();
  },
  removeCampaign(id) {
    this.campaigns = this.campaigns.filter((c) => c.id !== id);
  },
  duplicateCampaign(id) {
    const source = this.campaigns.find((c) => c.id === id);
    if (!source) return undefined;
    const copy = {
      ...clone(source),
      id: nextId(this.campaigns),
      slug: uniqueSlug(this.campaigns, `${source.title} copia`),
      title: `${source.title} (cópia)`,
      status: 'rascunho',
      scheduledAt: null,
      sentAt: null,
      sent: 0,
      opened: 0,
      clicked: 0,
      unsubscribed: 0,
      bounced: 0,
    };
    this.campaigns.push(copy);
    return copy;
  },
  scheduleCampaign(id, at) {
    this.updateCampaign(id, { status: 'agendada', scheduledAt: at });
  },
  unscheduleCampaign(id) {
    this.updateCampaign(id, { status: 'rascunho', scheduledAt: null });
  },
  /** Envia agora: grava os números absolutos; as taxas continuam derivadas. */
  sendCampaign(id) {
    const campaign = this.campaigns.find((c) => c.id === id);
    if (!campaign) return 0;
    const total = recipientsOf(campaign, this.segments, this.subscribers).length;
    this.updateCampaign(id, {
      status: 'enviada',
      sentAt: new Date().toISOString(),
      scheduledAt: null,
      sent: total,
      // Acabou de sair: ninguém abriu ainda. As taxas continuam sendo
      // calculadas a partir destes números — a campanha mostra 0,0%.
      opened: 0,
      clicked: 0,
      unsubscribed: 0,
      bounced: 0,
    });
    return total;
  },

  // ── Assinantes ──
  subscribe(email, name, plan = 'gratis') {
    return this.addSubscriber({
      name: name ?? String(email || '').split('@')[0],
      email,
      plan,
      source: 'site',
    });
  },
  addSubscriber(data) {
    const email = String(data.email ?? '').trim().toLowerCase();
    if (!EMAIL_RE.test(email)) return 'invalido';
    if (this.subscribers.some((s) => s.email.toLowerCase() === email)) return 'duplicado';
    const raw = String(data.name || email.split('@')[0]).trim();
    const name = raw
      .split(/[\s._-]+/)
      .filter(Boolean)
      .map((w) => w.charAt(0).toUpperCase() + w.slice(1))
      .join(' ');
    this.subscribers.push({
      id: nextId(this.subscribers),
      name: name || email,
      email,
      avatar: nlImage(`assinante-${email}`, 120, 120),
      status: 'ativo',
      plan: data.plan ?? 'gratis',
      tags: data.tags ?? [],
      source: data.source ?? 'site',
      joinedAt: new Date().toISOString(),
      canceledAt: null,
      opens: 0,
      clicks: 0,
      lastOpenAt: null,
    });
    return 'ok';
  },
  importSubscribers(rows) {
    const summary = { imported: 0, duplicated: 0, invalid: 0 };
    for (const row of rows) {
      const result = this.addSubscriber({
        name: row.name,
        email: row.email,
        tags: row.tags,
        source: 'importado',
      });
      if (result === 'ok') summary.imported++;
      else if (result === 'duplicado') summary.duplicated++;
      else summary.invalid++;
    }
    return summary;
  },
  updateSubscriber(id, patch) {
    const i = this.subscribers.findIndex((s) => s.id === id);
    if (i === -1) return;
    this.subscribers.splice(i, 1, { ...this.subscribers[i], ...patch });
    this.persist();
  },
  setSubscriberStatus(id, status) {
    this.updateSubscriber(id, {
      status,
      canceledAt: status === 'cancelado' ? new Date().toISOString() : null,
    });
  },
  removeSubscriber(id) {
    this.subscribers = this.subscribers.filter((s) => s.id !== id);
  },
  /** Aplica uma tag em vários assinantes de uma vez. */
  tagSubscribers(ids, tag) {
    const clean = String(tag ?? '').trim();
    if (!clean) return 0;
    let changed = 0;
    this.subscribers = this.subscribers.map((s) => {
      if (!ids.includes(s.id) || s.tags.includes(clean)) return s;
      changed++;
      return { ...s, tags: [...s.tags, clean] };
    });
    this.persist();
    return changed;
  },

  // ── Segmentos ──
  addSegment(data) {
    const segment = { ...clone(data), id: nextId(this.segments) };
    this.segments.push(segment);
    return segment;
  },
  updateSegment(id, patch) {
    const i = this.segments.findIndex((s) => s.id === id);
    if (i === -1) return;
    this.segments.splice(i, 1, { ...this.segments[i], ...clone(patch) });
    this.persist();
  },
  removeSegment(id) {
    this.segments = this.segments.filter((s) => s.id !== id);
    this.campaigns = this.campaigns.map((c) => (c.segmentId === id ? { ...c, segmentId: null } : c));
    this.persist();
  },

  // ── Automações ──
  toggleAutomation(id) {
    const i = this.automations.findIndex((a) => a.id === id);
    if (i === -1) return;
    this.automations.splice(i, 1, { ...this.automations[i], active: !this.automations[i].active });
    this.persist();
  },
  updateAutomation(id, patch) {
    const i = this.automations.findIndex((a) => a.id === id);
    if (i === -1) return;
    this.automations.splice(i, 1, { ...this.automations[i], ...patch });
    this.persist();
  },
  removeAutomation(id) {
    this.automations = this.automations.filter((a) => a.id !== id);
  },

  updatePublication(patch) {
    this.publication = { ...this.publication, ...clone(patch) };
    this.persist();
  },
  reset() {
    const fresh = seed();
    this.campaigns = fresh.campaigns;
    this.subscribers = fresh.subscribers;
    this.segments = fresh.segments;
    this.automations = fresh.automations;
    this.publication = fresh.publication;
    this.persist();
  },

  // ── Lookups usados direto nas telas ──
  campaignById(id) {
    return this.campaigns.find((c) => c.id === id);
  },
  campaignBySlug(slug) {
    return this.campaigns.find((c) => c.slug === slug);
  },
  segmentById(id) {
    if (id === null || id === undefined) return undefined;
    return this.segments.find((s) => s.id === id);
  },
  subscriberById(id) {
    return this.subscribers.find((s) => s.id === id);
  },
});

// ─── Editor store — chave nl-editor ──────────────────────────────────────────
/** `datetime-local` a partir de um ISO (ou de agora, quando não houver). */
function toLocalInput(iso) {
  const d = iso ? new Date(iso) : new Date();
  const pad = (n) => String(n).padStart(2, '0');
  return `${d.getFullYear()}-${pad(d.getMonth() + 1)}-${pad(d.getDate())}T${pad(d.getHours())}:${pad(d.getMinutes())}`;
}

/** ISO a partir do valor de um `datetime-local`. */
function fromLocalInput(value) {
  const d = new Date(value);
  return Number.isNaN(d.getTime()) ? new Date().toISOString() : d.toISOString();
}

const EMPTY_DRAFT = () => ({
  id: null,
  title: '',
  slug: '',
  subject: '',
  preheader: '',
  subjectB: '',
  abEnabled: false,
  blocks: [{ type: 'paragraph', text: '' }],
  segmentId: null,
  series: null,
  tags: [],
  status: 'rascunho',
  scheduleMode: 'agendar',
  scheduledAt: toLocalInput(),
  recurrence: 'semanal',
});

/** Bloco vazio do tipo pedido, já com os campos que aquele tipo usa. */
function emptyBlock(type) {
  if (type === 'list') return { type, items: [''] };
  if (type === 'image') return { type, seed: 'edicao-nova', text: '' };
  if (type === 'link') return { type, label: '', href: 'https://', text: '' };
  if (type === 'button') return { type, label: '', href: '/assinar' };
  if (type === 'divider') return { type };
  return { type, text: '' };
}

const savedEditor = load('nl-editor', {});
Alpine.store('editor', {
  draft: savedEditor.draft ?? EMPTY_DRAFT(),
  dirty: savedEditor.dirty ?? false,

  init() {
    Alpine.effect(() => {
      this.dirty;
      this.draft.id;
      this.draft.blocks.length;
      this.draft.tags.length;
      save('nl-editor', { draft: this.draft, dirty: this.dirty });
    });
  },

  loadFrom(campaign) {
    this.draft = {
      id: campaign.id,
      title: campaign.title,
      slug: campaign.slug,
      subject: campaign.subject,
      preheader: campaign.preheader,
      subjectB: campaign.subjectB ?? '',
      abEnabled: campaign.subjectB !== null,
      blocks: clone(campaign.blocks),
      segmentId: campaign.segmentId,
      series: campaign.series,
      tags: [...campaign.tags],
      status: campaign.status,
      scheduleMode: campaign.status === 'agendada' ? 'agendar' : 'agora',
      scheduledAt: toLocalInput(campaign.scheduledAt),
      recurrence: 'semanal',
    };
    this.dirty = false;
  },
  startNew() {
    this.draft = { ...EMPTY_DRAFT(), blocks: [{ type: 'paragraph', text: '' }], scheduledAt: toLocalInput() };
    this.dirty = false;
  },
  patch(patch) {
    this.draft = { ...this.draft, ...patch };
    this.dirty = true;
    this.persist();
  },
  setBlock(index, block) {
    this.draft.blocks.splice(index, 1, clone(block));
    this.dirty = true;
    this.persist();
  },
  addBlock(block, at) {
    this.draft.blocks.splice(at ?? this.draft.blocks.length, 0, clone(block));
    this.dirty = true;
  },
  removeBlock(index) {
    this.draft.blocks.splice(index, 1);
    if (this.draft.blocks.length === 0) this.draft.blocks.push({ type: 'paragraph', text: '' });
    this.dirty = true;
  },
  moveBlock(index, direction) {
    const target = index + direction;
    if (target < 0 || target >= this.draft.blocks.length) return;
    const blocks = this.draft.blocks;
    const tmp = blocks[index];
    blocks.splice(index, 1, blocks[target]);
    blocks.splice(target, 1, tmp);
    this.dirty = true;
    this.persist();
  },
  toggleAb(enabled) {
    this.draft = { ...this.draft, abEnabled: enabled, subjectB: enabled ? this.draft.subjectB : '' };
    this.dirty = true;
    this.persist();
  },
  markClean() {
    this.dirty = false;
  },
  reset() {
    this.draft = EMPTY_DRAFT();
    this.dirty = false;
  },
  persist() {
    save('nl-editor', { draft: this.draft, dirty: this.dirty });
  },
});

// ═══════════════════════════════════════════════════════════════════════════
// Porte de newsletter/react src/data/query.ts — nenhuma taxa é gravada:
// tudo aqui é derivado dos números absolutos.
// ═══════════════════════════════════════════════════════════════════════════

// ─── Imagens determinísticas por seed (nunca picsum) ─────────────────────────
const IMG = {
  work: [
    '1497366216548-37526070297c',
    '1497366811353-6870744d04b2',
    '1542744173-8e7e53415bb0',
    '1568992687947-868a62a9f521',
    '1521737711867-e3b97375f902',
    '1504384308090-c894fdcc538d',
    '1560264280-88b68371db39',
    '1486312338219-ce68d2c6f44d',
    '1521791136064-7986c2920216',
    '1560472354-b33ff0c44a43',
    '1516321318423-f06f85e504b3',
    '1600880292203-757bb62b4baf',
  ],
  people: [
    '1500648767791-00dcc994a43e',
    '1494790108377-be9c29b29330',
    '1507003211169-0a1dd7228f2d',
    '1438761681033-6461ffad8d80',
    '1633332755192-727a05c4013d',
    '1573496359142-b8d87734a5a2',
  ],
};

function imgHash(s) {
  let h = 0;
  for (let i = 0; i < s.length; i++) h = (h * 31 + s.charCodeAt(i)) >>> 0;
  return h;
}

function imgCategory(seed) {
  const s = String(seed).toLowerCase();
  if (/author|avatar|member|people|person|profile|staff|team|user|leitor|assinante/.test(s)) {
    return 'people';
  }
  return 'work';
}

function unsplash(id, w, h) {
  return `https://images.unsplash.com/photo-${id}?w=${w}&h=${h}&fit=crop&q=70&auto=format`;
}

/** URL determinística por seed — capas de edição e avatares. */
function nlImage(seed, w = 960, h = 640) {
  const ids = IMG[imgCategory(seed)];
  return unsplash(ids[imgHash('nl-' + seed) % ids.length], w, h);
}

// ─── Slug ────────────────────────────────────────────────────────────────────
function slugify(value) {
  return String(value ?? '')
    .normalize('NFD')
    .replace(/[̀-ͯ]/g, '')
    .toLowerCase()
    .replace(/[^a-z0-9]+/g, '-')
    .replace(/(^-|-$)/g, '');
}

// ─── Taxas: sempre derivadas, nunca gravadas ─────────────────────────────────
/** Divisão segura: `null` quando não há denominador (rascunho, por exemplo). */
function ratio(part, total) {
  if (!total || total <= 0) return null;
  return part / total;
}

/**
 * Todas as taxas de uma campanha. Campanha que ainda não foi enviada não tem
 * taxa — devolve `null` em tudo, e a interface mostra "—" em vez de 0%.
 */
function rates(c) {
  if (!c || c.status !== 'enviada' || c.sent <= 0) {
    return { openRate: null, clickRate: null, ctor: null, unsubRate: null, bounceRate: null };
  }
  return {
    openRate: ratio(c.opened, c.sent),
    clickRate: ratio(c.clicked, c.sent),
    ctor: ratio(c.clicked, c.opened),
    unsubRate: ratio(c.unsubscribed, c.sent),
    bounceRate: ratio(c.bounced, c.sent),
  };
}

/** Formata uma taxa como porcentagem; `null` vira o travessão. */
function formatRate(value, lang = 'pt-BR', digits = 1) {
  if (value === null || value === undefined) return '—';
  return new Intl.NumberFormat(lang === 'pt-BR' ? 'pt-BR' : lang === 'es' ? 'es-ES' : 'en-US', {
    style: 'percent',
    minimumFractionDigits: digits,
    maximumFractionDigits: digits,
  }).format(value);
}

/** Agendada com data no passado — estado derivado, não gravado. */
function isLate(c) {
  return c.status === 'agendada' && c.scheduledAt !== null && new Date(c.scheduledAt).getTime() < Date.now();
}

// ─── Listas de campanhas ─────────────────────────────────────────────────────
const bySentDesc = (a, b) =>
  new Date(b.sentAt ?? b.scheduledAt ?? 0).getTime() - new Date(a.sentAt ?? a.scheduledAt ?? 0).getTime();

/** Edições publicadas — é o que o site público mostra. */
function publishedCampaigns(list) {
  return list.filter((c) => c.status === 'enviada' && c.sentAt !== null).sort(bySentDesc);
}

function campaignsByStatus(list, status) {
  return list.filter((c) => c.status === status).sort(bySentDesc);
}

function countByStatus(list, status) {
  return list.filter((c) => c.status === status).length;
}

function scheduledCampaigns(list) {
  return list
    .filter((c) => c.status === 'agendada')
    .sort((a, b) => new Date(a.scheduledAt ?? 0).getTime() - new Date(b.scheduledAt ?? 0).getTime());
}

function lateCampaigns(list) {
  return list.filter(isLate);
}

/** Séries usadas nas edições (para o filtro do arquivo). */
function allSeries(list) {
  return [...new Set(list.map((c) => c.series).filter(Boolean))].sort((a, b) => a.localeCompare(b));
}

function allCampaignTags(list) {
  return [...new Set(list.flatMap((c) => c.tags))].sort((a, b) => a.localeCompare(b));
}

/** Edições agrupadas por mês de envio, do mais recente para o mais antigo. */
function groupByMonth(list) {
  const map = new Map();
  for (const c of list) {
    if (!c.sentAt) continue;
    const d = new Date(c.sentAt);
    const key = `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, '0')}`;
    if (!map.has(key)) map.set(key, { key, year: d.getFullYear(), month: d.getMonth(), items: [] });
    map.get(key).items.push(c);
  }
  return [...map.values()].sort((a, b) => b.key.localeCompare(a.key));
}

/** Rótulo "mês de ano" no idioma ativo. */
function monthLabel(year, month, lang = i18n.lang) {
  const locale = lang === 'pt-BR' ? 'pt-BR' : lang === 'es' ? 'es-ES' : 'en-US';
  return new Intl.DateTimeFormat(locale, { month: 'long', year: 'numeric' }).format(new Date(year, month, 1));
}

/** Edições da mesma série (ou com tag em comum), fora a atual. */
function relatedCampaigns(list, current, limit = 3) {
  const published = publishedCampaigns(list).filter((c) => c.id !== current.id);
  const score = (c) =>
    (c.series && c.series === current.series ? 10 : 0) + c.tags.filter((t) => current.tags.includes(t)).length;
  return published
    .map((c) => ({ c, s: score(c) }))
    .sort((a, b) => b.s - a.s)
    .slice(0, limit)
    .map((x) => x.c);
}

// ─── Corpo em blocos ─────────────────────────────────────────────────────────
function blockWords(blocks) {
  return blocks.reduce((total, b) => {
    const text = [b.text ?? '', b.label ?? '', ...(b.items ?? [])].join(' ');
    return total + text.split(/\s+/).filter(Boolean).length;
  }, 0);
}

/** Tempo de leitura da edição, a 200 palavras por minuto. */
function readingMinutes(blocks) {
  return Math.max(1, Math.round(blockWords(blocks) / 200));
}

/** Primeiro parágrafo (cortado) — usado como resumo nos cartões. */
function excerptFromBlocks(blocks, max = 160) {
  const first = blocks.find((b) => b.type === 'paragraph' && (b.text ?? '').trim().length > 0);
  const text = (first?.text ?? '').trim();
  if (text.length <= max) return text;
  return text.slice(0, max).replace(/\s+\S*$/, '') + '…';
}

/** Todos os links clicáveis do corpo (blocos `link` e `button`). */
function bodyLinks(blocks) {
  return blocks
    .filter((b) => (b.type === 'link' || b.type === 'button') && b.href)
    .map((b) => ({ href: b.href, label: b.label ?? b.href }));
}

// ─── Assinantes ──────────────────────────────────────────────────────────────
function subscribersByStatus(list, status) {
  return list.filter((s) => s.status === status);
}

function activeSubscribers(list) {
  return list.filter((s) => s.status === 'ativo');
}

function payingSubscribers(list) {
  return list.filter((s) => s.status === 'ativo' && s.plan !== 'gratis');
}

function countByPlan(list, plan) {
  return list.filter((s) => s.plan === plan).length;
}

function allSubscriberTags(list) {
  return [...new Set(list.flatMap((s) => s.tags))].sort((a, b) => a.localeCompare(b));
}

/** Receita recorrente mensal: mensalidade cheia + anuidade dividida por 12. */
function monthlyRevenue(list) {
  const plans = NL.plans || [];
  const price = (plan) => plans.find((p) => p.id === plan)?.price ?? 0;
  return list
    .filter((s) => s.status === 'ativo')
    .reduce((total, s) => {
      if (s.plan === 'mensal') return total + price('mensal');
      if (s.plan === 'anual') return total + price('anual') / 12;
      return total;
    }, 0);
}

function startOfMonth(d) {
  return new Date(d.getFullYear(), d.getMonth(), 1, 0, 0, 0, 0);
}

function inSameMonth(iso, ref) {
  if (!iso) return false;
  const d = new Date(iso);
  return d.getFullYear() === ref.getFullYear() && d.getMonth() === ref.getMonth();
}

function joinedThisMonth(list) {
  const now = new Date();
  return list.filter((s) => inSameMonth(s.joinedAt, now)).length;
}

function canceledThisMonth(list) {
  const now = new Date();
  return list.filter((s) => inSameMonth(s.canceledAt, now)).length;
}

function netGrowthThisMonth(list) {
  return joinedThisMonth(list) - canceledThisMonth(list);
}

/**
 * Série de crescimento dos últimos N meses — derivada das datas de inscrição
 * e de cancelamento, nunca de um total gravado.
 */
function growthSeries(list, months = 12, lang = i18n.lang) {
  const locale = lang === 'pt-BR' ? 'pt-BR' : lang === 'es' ? 'es-ES' : 'en-US';
  const fmt = new Intl.DateTimeFormat(locale, { month: 'short' });
  const base = startOfMonth(new Date());
  const points = [];

  for (let i = months - 1; i >= 0; i--) {
    const from = new Date(base.getFullYear(), base.getMonth() - i, 1);
    const to = new Date(base.getFullYear(), base.getMonth() - i + 1, 1);
    const novos = list.filter((s) => {
      const d = new Date(s.joinedAt);
      return d >= from && d < to;
    }).length;
    const cancelados = list.filter((s) => {
      if (!s.canceledAt) return false;
      const d = new Date(s.canceledAt);
      return d >= from && d < to;
    }).length;
    const total = list.filter((s) => {
      const joined = new Date(s.joinedAt) < to;
      const stillIn = !s.canceledAt || new Date(s.canceledAt) >= to;
      return joined && stillIn;
    }).length;
    points.push({ label: fmt.format(from).replace('.', ''), novos, cancelados, total });
  }

  return points;
}

function totalSeries(points) {
  return points.map((p) => ({ label: p.label, value: p.total }));
}

/** Quem cancelou mais recentemente. */
function recentCancellations(list, limit = 5) {
  return list
    .filter((s) => s.canceledAt !== null)
    .sort((a, b) => new Date(b.canceledAt).getTime() - new Date(a.canceledAt).getTime())
    .slice(0, limit);
}

/** Assinantes que mais abrem. */
function topReaders(list, limit = 5) {
  return [...list].sort((a, b) => b.opens - a.opens || b.clicks - a.clicks).slice(0, limit);
}

// ─── Segmentos: a contagem é sempre um filtro de verdade ─────────────────────
function daysSince(iso) {
  if (!iso) return null;
  return Math.floor((Date.now() - new Date(iso).getTime()) / 86400000);
}

/** Uma condição aplicada a um assinante. */
function matchesCondition(sub, cond) {
  const value = String(cond.value ?? '').trim();
  if (!value) return true;

  switch (cond.field) {
    case 'plano':
      return cond.operator === 'diferente' ? sub.plan !== value : sub.plan === value;
    case 'status':
      return cond.operator === 'diferente' ? sub.status !== value : sub.status === value;
    case 'origem':
      return cond.operator === 'diferente' ? sub.source !== value : sub.source === value;
    case 'tags': {
      const has = sub.tags.some((t) => t.toLowerCase() === value.toLowerCase());
      return cond.operator === 'nao-contem' ? !has : has;
    }
    case 'abriu': {
      const d = daysSince(sub.lastOpenAt);
      const limit = Number(value);
      if (Number.isNaN(limit)) return true;
      if (cond.operator === 'nao-contem') return d === null || d > limit;
      return d !== null && d <= limit;
    }
    case 'inscricao': {
      const d = daysSince(sub.joinedAt);
      const limit = Number(value);
      if (cond.operator === 'ultimos-dias') {
        return !Number.isNaN(limit) && d !== null && d <= limit;
      }
      const ref = new Date(value).getTime();
      if (Number.isNaN(ref)) return true;
      const joined = new Date(sub.joinedAt).getTime();
      return cond.operator === 'antes-de' ? joined < ref : joined > ref;
    }
    default:
      return true;
  }
}

/** Todas as condições valem ao mesmo tempo (E). */
function matchesSegment(sub, conditions) {
  return conditions.every((c) => matchesCondition(sub, c));
}

/** A lista filtrada pelo segmento — é ela que alimenta a contagem ao vivo. */
function segmentMembers(list, conditions) {
  return list.filter((s) => matchesSegment(s, conditions));
}

function segmentCount(list, conditions) {
  return segmentMembers(list, conditions).length;
}

/** Destinatários de uma campanha: o segmento dela, ou a lista ativa inteira. */
function recipientsOf(campaign, segments, subscribers) {
  const active = activeSubscribers(subscribers);
  const segment = segments.find((s) => s.id === campaign.segmentId);
  if (!segment) return active;
  return segmentMembers(active, segment.conditions);
}

// ─── Relatórios ──────────────────────────────────────────────────────────────
function campaignPerformance(list) {
  return publishedCampaigns(list).map((campaign) => ({ campaign, rates: rates(campaign) }));
}

/** Média de abertura ponderada pelos envios (não é média de porcentagens). */
function averageOpenRate(list) {
  const sent = list.filter((c) => c.status === 'enviada');
  return ratio(
    sent.reduce((t, c) => t + c.opened, 0),
    sent.reduce((t, c) => t + c.sent, 0)
  );
}

function averageClickRate(list) {
  const sent = list.filter((c) => c.status === 'enviada');
  return ratio(
    sent.reduce((t, c) => t + c.clicked, 0),
    sent.reduce((t, c) => t + c.sent, 0)
  );
}

function averageUnsubRate(list) {
  const sent = list.filter((c) => c.status === 'enviada');
  return ratio(
    sent.reduce((t, c) => t + c.unsubscribed, 0),
    sent.reduce((t, c) => t + c.sent, 0)
  );
}

function hashString(s) {
  let h = 0;
  for (let i = 0; i < s.length; i++) h = (h * 31 + s.charCodeAt(i)) >>> 0;
  return h;
}

/**
 * Cliques por link — derivados do corpo das campanhas enviadas.
 * O total de cliques da campanha é repartido entre os links dela, com peso
 * decrescente: o primeiro link do corpo recebe a maior fatia.
 */
function linkClicks(list, limit = 8) {
  const totals = new Map();

  for (const c of publishedCampaigns(list)) {
    const links = bodyLinks(c.blocks);
    if (links.length === 0 || c.clicked === 0) continue;
    const weights = links.map((_, i) => 1 / (i + 1));
    const sum = weights.reduce((a, b) => a + b, 0);
    let assigned = 0;
    links.forEach((link, i) => {
      const isLast = i === links.length - 1;
      const share = isLast ? c.clicked - assigned : Math.round((c.clicked * weights[i]) / sum);
      assigned += share;
      const current = totals.get(link.href);
      if (current) current.clicks += share;
      else totals.set(link.href, { url: link.href, label: link.label, clicks: share });
    });
  }

  return [...totals.values()].sort((a, b) => b.clicks - a.clicks).slice(0, limit);
}

/** Desempenho por hora de envio — agrupa as campanhas enviadas pela hora. */
function bestHours(list) {
  const map = new Map();
  for (const c of list) {
    if (c.status !== 'enviada' || !c.sentAt) continue;
    const hour = new Date(c.sentAt).getHours();
    const current = map.get(hour) ?? { sent: 0, opened: 0 };
    current.sent += c.sent;
    current.opened += c.opened;
    map.set(hour, current);
  }
  return [...map.entries()]
    .map(([hour, v]) => ({ hour, sent: v.sent, opened: v.opened, openRate: ratio(v.opened, v.sent) ?? 0 }))
    .sort((a, b) => a.hour - b.hour);
}

/**
 * As duas variantes do teste A/B de assunto.
 * A campanha guarda o total; a divisão entre A e B é determinística por slug,
 * então a vencedora é sempre a mesma em qualquer sessão.
 */
function abVariants(c) {
  if (!c || !c.subjectB || c.status !== 'enviada' || c.sent <= 0) return null;

  const sentA = Math.ceil(c.sent / 2);
  const sentB = c.sent - sentA;
  const share = 0.42 + (hashString(c.slug) % 17) / 100;
  const openedA = Math.min(sentA, Math.round(c.opened * share));
  const openedB = Math.min(sentB, c.opened - openedA);

  const rateA = ratio(openedA, sentA) ?? 0;
  const rateB = ratio(openedB, sentB) ?? 0;

  return [
    { key: 'A', subject: c.subject, sent: sentA, opened: openedA, openRate: rateA, winner: rateA >= rateB },
    { key: 'B', subject: c.subjectB, sent: sentB, opened: openedB, openRate: rateB, winner: rateB > rateA },
  ];
}

/** Campanhas que rodaram teste A/B de assunto. */
function abCampaigns(list) {
  return publishedCampaigns(list).filter((c) => c.subjectB !== null);
}

// ─── Automações ──────────────────────────────────────────────────────────────
function automationSent(a) {
  return a.steps.reduce((t, s) => t + s.sent, 0);
}

function automationOpenRate(a) {
  return ratio(
    a.steps.reduce((t, s) => t + s.opened, 0),
    a.steps.reduce((t, s) => t + s.sent, 0)
  );
}

function stepOpenRate(sent, opened) {
  return ratio(opened, sent);
}

/** Dia em que cada passo dispara, contado desde o gatilho. */
function stepOffsets(a) {
  let acc = 0;
  return a.steps.map((s) => {
    acc += s.waitDays;
    return acc;
  });
}

// ─── Histórico do assinante ──────────────────────────────────────────────────
/**
 * Linha do tempo do assinante — montada das datas dele e das campanhas que
 * saíram depois que ele entrou.
 */
function subscriberTimeline(sub, campaigns, limit = 6) {
  const events = [{ key: 'joined', at: sub.joinedAt }];

  if (sub.lastOpenAt) events.push({ key: 'opened', at: sub.lastOpenAt });
  if (sub.canceledAt) events.push({ key: 'canceled', at: sub.canceledAt });

  const joined = new Date(sub.joinedAt).getTime();
  const end = sub.canceledAt ? new Date(sub.canceledAt).getTime() : Date.now();
  for (const c of publishedCampaigns(campaigns)) {
    const at = new Date(c.sentAt).getTime();
    if (at >= joined && at <= end) events.push({ key: 'campaign', at: c.sentAt, label: c.title });
  }

  return events.sort((a, b) => new Date(b.at).getTime() - new Date(a.at).getTime()).slice(0, limit);
}

// ─── Busca ───────────────────────────────────────────────────────────────────
function searchCampaigns(list, term) {
  const q = String(term ?? '').trim().toLowerCase();
  if (!q) return list;
  return list.filter((c) =>
    [c.title, c.subject, c.preheader, c.series ?? '', c.tags.join(' '), excerptFromBlocks(c.blocks, 400)]
      .join(' ')
      .toLowerCase()
      .includes(q)
  );
}

function searchSubscribers(list, term) {
  const q = String(term ?? '').trim().toLowerCase();
  if (!q) return list;
  return list.filter((s) => [s.name, s.email, s.tags.join(' ')].join(' ').toLowerCase().includes(q));
}

// ─── Classes compartilhadas (espelham Badge.tsx / StatusPill.tsx) ────────────
const BADGE_SOFT = {
  brand: 'bg-brand-50 text-brand-600 dark:bg-brand-500/15 dark:text-brand-400',
  success: 'bg-success-50 text-success-700 dark:bg-success-500/15 dark:text-success-500',
  warning: 'bg-warning-50 text-warning-700 dark:bg-warning-500/15 dark:text-warning-500',
  error: 'bg-error-50 text-error-600 dark:bg-error-500/15 dark:text-error-500',
  gray: 'bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-300',
};
const BADGE_DOT = {
  brand: 'bg-brand-500',
  success: 'bg-success-500',
  warning: 'bg-warning-500',
  error: 'bg-error-500',
  gray: 'bg-gray-400',
};
const badgeClass = (color = 'brand') => BADGE_SOFT[color] ?? BADGE_SOFT.brand;
const badgeDotClass = (color = 'brand') => BADGE_DOT[color] ?? BADGE_DOT.brand;

const CAMPAIGN_COLOR = { rascunho: 'gray', agendada: 'warning', enviada: 'success' };
const CAMPAIGN_ICON = { rascunho: 'edit', agendada: 'clock', enviada: 'check-circle' };
const SUB_COLOR = { ativo: 'success', cancelado: 'gray', rejeitado: 'error' };
const PLAN_COLOR = { gratis: 'gray', mensal: 'brand', anual: 'warning' };
const SOURCE_ICON = { site: 'globe', importado: 'upload', indicacao: 'share', evento: 'calendar' };
const TRIGGER_ICON = { inscricao: 'user-plus', 'plano-pago': 'crown', tag: 'tag' };
const EVENT_ICON = {
  joined: 'user-plus',
  opened: 'mail-open',
  clicked: 'mouse-pointer',
  canceled: 'user-minus',
  campaign: 'send',
};

const BAR_TONE = {
  brand: 'bg-brand-500',
  success: 'bg-success-500',
  warning: 'bg-warning-500',
  error: 'bg-error-500',
};

const KPI_BG = {
  brand: 'bg-brand-50 dark:bg-brand-500/15',
  success: 'bg-success-50 dark:bg-success-500/15',
  warning: 'bg-warning-50 dark:bg-warning-500/15',
  error: 'bg-error-50 dark:bg-error-500/15',
  info: 'bg-blue-light-50 dark:bg-blue-light-500/15',
};
const KPI_COLOR = {
  brand: 'text-brand-500',
  success: 'text-success-600',
  warning: 'text-warning-600',
  error: 'text-error-500',
  info: 'text-blue-light-500',
};

const BLOCK_TYPES = [
  { type: 'paragraph', icon: 'file-text' },
  { type: 'heading', icon: 'type' },
  { type: 'quote', icon: 'quote' },
  { type: 'list', icon: 'list' },
  { type: 'image', icon: 'image' },
  { type: 'link', icon: 'link' },
  { type: 'divider', icon: 'divider' },
  { type: 'button', icon: 'mouse-pointer' },
];

/** Sementes prontas para o bloco de imagem — cada uma dá sempre a mesma foto. */
const BLOCK_SEEDS = [
  'edicao-capa',
  'edicao-pauta',
  'edicao-arquivo',
  'edicao-numeros-abertos',
  'edicao-bastidor',
];

const SEGMENT_FIELDS = ['plano', 'tags', 'abriu', 'inscricao', 'origem', 'status'];

/** Operadores que fazem sentido para cada campo. */
const SEGMENT_OPERATORS = {
  plano: ['igual', 'diferente'],
  status: ['igual', 'diferente'],
  origem: ['igual', 'diferente'],
  tags: ['contem', 'nao-contem'],
  abriu: ['ultimos-dias', 'nao-contem'],
  inscricao: ['ultimos-dias', 'antes-de', 'depois-de'],
};

const PLAN_VALUES = ['gratis', 'mensal', 'anual'];
const STATUS_VALUES = ['ativo', 'cancelado', 'rejeitado'];
const SOURCE_VALUES = ['site', 'importado', 'indicacao', 'evento'];
const SEGMENT_COLORS = ['#465fff', '#12b76a', '#f79009', '#0ba5ec', '#f04438', '#7592ff'];

function defaultCondition(field = 'plano') {
  const operator = SEGMENT_OPERATORS[field][0];
  const value =
    field === 'plano'
      ? 'mensal'
      : field === 'status'
        ? 'ativo'
        : field === 'origem'
          ? 'site'
          : field === 'tags'
            ? 'produto'
            : '30';
  return { field, operator, value };
}

/** Larguras reais da prévia: 600px é o padrão de e-mail; 375px, um celular. */
const PREVIEW_WIDTH = { desktop: 600, mobile: 375 };

// ─── CSV: leitura no navegador (FileReader), sem subir nada ──────────────────
/** Divide uma linha de CSV respeitando aspas duplas. */
function splitCsvLine(line, delimiter) {
  const out = [];
  let current = '';
  let quoted = false;
  for (let i = 0; i < line.length; i++) {
    const ch = line[i];
    if (ch === '"') {
      if (quoted && line[i + 1] === '"') {
        current += '"';
        i++;
      } else {
        quoted = !quoted;
      }
    } else if (ch === delimiter && !quoted) {
      out.push(current.trim());
      current = '';
    } else {
      current += ch;
    }
  }
  out.push(current.trim());
  return out;
}

/** Lê o CSV no navegador e devolve cabeçalho + linhas. */
function parseCsv(text, fileName) {
  const lines = String(text).split(/\r?\n/).filter((l) => l.trim().length > 0);
  if (lines.length === 0) return { headers: [], rows: [], fileName };
  const delimiter = (lines[0].match(/;/g) ?? []).length > (lines[0].match(/,/g) ?? []).length ? ';' : ',';
  const headers = splitCsvLine(lines[0], delimiter);
  const rows = lines.slice(1).map((l) => splitCsvLine(l, delimiter));
  return { headers, rows, fileName };
}

const paginate = (list, page, perPage) => list.slice((page - 1) * perPage, (page - 1) * perPage + perPage);
const pageCount = (total, perPage) => Math.max(1, Math.ceil(total / perPage));

/** Números de página com reticências, igual ao Pagination.tsx. */
function pageNumbers(page, totalPages) {
  const pages = [];
  for (let i = 1; i <= totalPages; i++) {
    if (i === 1 || i === totalPages || (i >= page - 1 && i <= page + 1)) pages.push(i);
    else if (pages[pages.length - 1] !== '...') pages.push('...');
  }
  return pages;
}

// ─── Opções dos gráficos (ApexCharts) ────────────────────────────────────────
// Ficam aqui para que os atributos do Blade continuem legíveis numa linha só.
function growthChartOptions(points, mode = 'total') {
  const categories = points.map((p) => p.label);
  if (mode === 'net') {
    return {
      chart: { type: 'bar', stacked: true },
      colors: ['#12b76a', '#f04438'],
      series: [
        { name: i18n.t('reports.newSubs'), data: points.map((p) => p.novos) },
        { name: i18n.t('reports.canceledSubs'), data: points.map((p) => -p.cancelados) },
      ],
      xaxis: { categories },
      yaxis: { labels: { formatter: (v) => String(Math.abs(Math.round(v))) } },
      plotOptions: { bar: { borderRadius: 4, columnWidth: '55%' } },
      tooltip: { y: { formatter: (v) => String(Math.abs(Math.round(v))) } },
      legend: { show: true, position: 'top', horizontalAlign: 'right' },
    };
  }
  return {
    chart: { type: 'area' },
    colors: ['#465fff'],
    series: [{ name: i18n.t('dashboard.chart.listSize'), data: points.map((p) => p.total) }],
    xaxis: { categories },
    yaxis: { labels: { formatter: (v) => formatCompact(Math.round(v), i18n.lang) } },
    fill: { type: 'gradient', gradient: { opacityFrom: 0.4, opacityTo: 0.05 } },
  };
}

/** Abertura e cliques por campanha — as dez mais recentes, da mais antiga p/ a nova. */
function campaignChartOptions(performance) {
  const rows = performance.slice(0, 10).reverse();
  return {
    chart: { type: 'bar' },
    colors: ['#12b76a', '#465fff'],
    series: [
      {
        name: i18n.t('metrics.openRate'),
        data: rows.map((p) => Number(((p.rates.openRate ?? 0) * 100).toFixed(1))),
      },
      {
        name: i18n.t('metrics.clickRate'),
        data: rows.map((p) => Number(((p.rates.clickRate ?? 0) * 100).toFixed(1))),
      },
    ],
    xaxis: {
      categories: rows.map((p) =>
        p.campaign.title.length > 22 ? `${p.campaign.title.slice(0, 22)}…` : p.campaign.title
      ),
      labels: { rotate: -35, trim: true },
    },
    yaxis: { labels: { formatter: (v) => `${Math.round(v)}%` } },
    plotOptions: { bar: { borderRadius: 4, columnWidth: '60%' } },
    legend: { show: true, position: 'top', horizontalAlign: 'right' },
    tooltip: { y: { formatter: (v) => `${v}%` } },
  };
}

/** Abertura agrupada pela hora do envio. */
function hoursChartOptions(hours) {
  return {
    chart: { type: 'bar' },
    colors: ['#f79009'],
    series: [{ name: i18n.t('metrics.openRate'), data: hours.map((h) => Number((h.openRate * 100).toFixed(1))) }],
    xaxis: { categories: hours.map((h) => `${String(h.hour).padStart(2, '0')}h`) },
    yaxis: { labels: { formatter: (v) => `${Math.round(v)}%` } },
    plotOptions: { bar: { borderRadius: 4, columnWidth: '50%' } },
    tooltip: { y: { formatter: (v) => `${v}%` } },
  };
}

window.nlHelpers = {
  growthChartOptions,
  campaignChartOptions,
  hoursChartOptions,
  // dados / imagens
  nlImage,
  slugify,
  emptyBlock,
  toLocalInput,
  fromLocalInput,
  EMAIL_RE,
  // taxas derivadas
  rates,
  formatRate: (v, digits) => formatRate(v, i18n.lang, digits ?? 1),
  isLate,
  // campanhas
  publishedCampaigns,
  campaignsByStatus,
  countByStatus,
  scheduledCampaigns,
  lateCampaigns,
  allSeries,
  allCampaignTags,
  groupByMonth,
  monthLabel: (year, month) => monthLabel(year, month, i18n.lang),
  relatedCampaigns,
  blockWords,
  readingMinutes,
  excerptFromBlocks,
  bodyLinks,
  // assinantes
  subscribersByStatus,
  activeSubscribers,
  payingSubscribers,
  countByPlan,
  allSubscriberTags,
  monthlyRevenue,
  joinedThisMonth,
  canceledThisMonth,
  netGrowthThisMonth,
  growthSeries: (list, months) => growthSeries(list, months ?? 12, i18n.lang),
  totalSeries,
  recentCancellations,
  topReaders,
  // segmentos
  matchesCondition,
  matchesSegment,
  segmentMembers,
  segmentCount,
  recipientsOf,
  defaultCondition,
  SEGMENT_FIELDS,
  SEGMENT_OPERATORS,
  SEGMENT_COLORS,
  PLAN_VALUES,
  STATUS_VALUES,
  SOURCE_VALUES,
  // relatórios
  campaignPerformance,
  averageOpenRate,
  averageClickRate,
  averageUnsubRate,
  linkClicks,
  bestHours,
  abVariants,
  abCampaigns,
  hashString,
  // automações
  automationSent,
  automationOpenRate,
  stepOpenRate,
  stepOffsets,
  // assinante
  subscriberTimeline,
  // busca
  searchCampaigns,
  searchSubscribers,
  // classes e mapas
  badgeClass,
  badgeDotClass,
  CAMPAIGN_COLOR,
  CAMPAIGN_ICON,
  SUB_COLOR,
  PLAN_COLOR,
  SOURCE_ICON,
  TRIGGER_ICON,
  EVENT_ICON,
  BAR_TONE,
  KPI_BG,
  KPI_COLOR,
  BLOCK_TYPES,
  BLOCK_SEEDS,
  PREVIEW_WIDTH,
  // CSV
  parseCsv,
  // paginação
  paginate,
  pageCount,
  pageNumbers,
  // formatos
  formatCurrency: (v) => formatCurrency(v, i18n.lang),
  formatCompact: (v) => formatCompact(v, i18n.lang),
  formatNumber: (v) => formatNumber(v, i18n.lang),
  formatDate: (iso) => formatDate(iso, i18n.lang),
  formatDateTime: (iso) => formatDateTime(iso, i18n.lang),
  formatTime: (iso) => formatTime(iso, i18n.lang),
};

// Traduz os nós estáticos ([data-i18n]) assim que o Alpine sobe.
document.addEventListener('alpine:initialized', () => i18n.applyDom(document));

Alpine.start();
