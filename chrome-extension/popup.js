const BASE_URL = 'http://nomilk-hub.test';

const STATUS_CONFIG = {
  active:    { label: 'Active',    badgeClass: 'status-active',    dotClass: 'dot-active' },
  deploying: { label: 'Deploying', badgeClass: 'status-deploying', dotClass: 'dot-deploying' },
  error:     { label: 'Error',     badgeClass: 'status-error',     dotClass: 'dot-error' },
  inactive:  { label: 'Inactive',  badgeClass: 'status-inactive',  dotClass: 'dot-inactive' },
};

const AVATAR_COLORS = {
  'red-600':    '#dc2626',
  'rose-600':   '#e11d48',
  'orange-600': '#ea580c',
  'amber-600':  '#d97706',
  'yellow-500': '#eab308',
  'lime-600':   '#65a30d',
  'green-700':  '#15803d',
  'emerald-600':'#059669',
  'teal-600':   '#0d9488',
  'cyan-600':   '#0891b2',
  'sky-600':    '#0284c7',
  'blue-600':   '#2563eb',
  'blue-700':   '#1d4ed8',
  'indigo-600': '#4f46e5',
  'violet-600': '#7c3aed',
  'purple-600': '#9333ea',
  'fuchsia-600':'#c026d3',
  'pink-600':   '#db2777',
  'stone-600':  '#57534e',
  'gray-600':   '#4b5563',
  'zinc-600':   '#52525b',
};

function avatarColor(color) {
  return AVATAR_COLORS[color] ?? '#52525b';
}

function formatDeployedAt(iso) {
  if (!iso) return 'Never deployed';
  const diff = Math.floor((Date.now() - new Date(iso)) / 1000);
  if (diff < 60) return 'just now';
  if (diff < 3600) return `${Math.floor(diff / 60)} min ago`;
  if (diff < 86400) return `${Math.floor(diff / 3600)}h ago`;
  return `${Math.floor(diff / 86400)}d ago`;
}

function getTabDomain(tab) {
  try {
    return new URL(tab.url).hostname.replace(/^www\./, '');
  } catch {
    return null;
  }
}

// ── API ───────────────────────────────────────────────────────────────────────

async function fetchUser(token) {
  const res = await fetch(`${BASE_URL}/api/user`, {
    headers: { Authorization: `Bearer ${token}`, Accept: 'application/json' },
  });
  if (res.status === 401) return null;
  if (!res.ok) throw new Error(`Server error (${res.status})`);
  return res.json();
}

async function fetchSites(token) {
  const res = await fetch(`${BASE_URL}/api/sites`, {
    headers: { Authorization: `Bearer ${token}`, Accept: 'application/json' },
  });
  if (!res.ok) throw new Error(`Server error (${res.status})`);
  return res.json();
}

// ── State views ───────────────────────────────────────────────────────────────

function renderNotConnected() {
  document.getElementById('userBadge').innerHTML = '';
  document.getElementById('app').innerHTML = `
    <div class="state-box">
      <svg width="32" height="32" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 9V5.25A2.25 2.25 0 0110.5 3h6a2.25 2.25 0 012.25 2.25v13.5A2.25 2.25 0 0116.5 21h-6a2.25 2.25 0 01-2.25-2.25V15m-3 0l-3-3m0 0l3-3m-3 3H15" />
      </svg>
      <span>Not connected to Hub</span>
      <p style="font-size:11px;color:#a1a1aa;text-align:center;line-height:1.5">Sign in to your Nomilk Hub account<br>to manage your sites from here.</p>
      <button class="btn-connect" id="connectBtn">Connect to Hub</button>
    </div>`;
  document.getElementById('connectBtn').addEventListener('click', () => {
    const extId = chrome.runtime.id;
    chrome.tabs.create({ url: `${BASE_URL}/extension/connect?ext_id=${extId}` });
  });
}

function renderError(message) {
  document.getElementById('app').innerHTML = `
    <div class="state-box">
      <svg width="28" height="28" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
      </svg>
      <span>${message}</span>
    </div>`;
}

function renderUserBadge(user) {
  const initial = user.name.charAt(0).toUpperCase();
  document.getElementById('userBadge').innerHTML = `
    <div class="user-avatar" style="background:#16a34a" title="${user.name}">${initial}</div>`;
}

// ── Matched view ──────────────────────────────────────────────────────────────

function renderMatched(site, allSites) {
  const status = STATUS_CONFIG[site.status] ?? STATUS_CONFIG.inactive;
  const color = avatarColor(site.color);

  return `
    <div class="matched-wrap">
      <div class="matched-site">
        <div class="site-avatar" style="background:${color}">${site.domain[0].toUpperCase()}</div>
        <div class="site-info">
          <div class="site-domain">${site.domain}</div>
          <div class="site-meta">
            <span class="status-badge ${status.badgeClass}">
              <span class="status-dot ${status.dotClass}"></span>${status.label}
            </span>
            <span>PHP ${site.php_version}</span>
            <span>${formatDeployedAt(site.deployed_at)}</span>
          </div>
        </div>
      </div>
      <button class="btn-login-large" data-site-id="${site.id}">Login to ${site.domain}</button>
      <button class="switch-site-btn" id="switchSiteBtn">Login to a different site</button>
    </div>
    <div class="sites-list" id="switchSiteList" style="display:none; border-top: 1px solid #e4e4e7;">
      ${allSites.filter(s => s.id !== site.id).map(s => {
        const st = STATUS_CONFIG[s.status] ?? STATUS_CONFIG.inactive;
        return `<div class="site-item">
          <div class="site-avatar" style="background:${avatarColor(s.color)};width:30px;height:30px;font-size:12px">${s.domain[0].toUpperCase()}</div>
          <div class="site-info">
            <div class="site-domain">${s.domain}</div>
            <div class="site-meta">
              <span class="status-badge ${st.badgeClass}"><span class="status-dot ${st.dotClass}"></span>${st.label}</span>
            </div>
          </div>
          <button class="btn-login" data-site-id="${s.id}">Login</button>
        </div>`;
      }).join('')}
    </div>
    <div class="footer">
      <a class="footer-link" href="${BASE_URL}/sites" target="_blank">All sites &rarr;</a>
    </div>`;
}

// ── List view ─────────────────────────────────────────────────────────────────

function renderSiteRow(site) {
  const status = STATUS_CONFIG[site.status] ?? STATUS_CONFIG.inactive;
  const color = avatarColor(site.color);

  const div = document.createElement('div');
  div.className = 'site-item';
  div.innerHTML = `
    <div class="site-avatar" style="background:${color}">${site.domain[0].toUpperCase()}</div>
    <div class="site-info">
      <div class="site-domain">${site.domain}</div>
      <div class="site-meta">
        <span class="status-badge ${status.badgeClass}">
          <span class="status-dot ${status.dotClass}"></span>${status.label}
        </span>
        <span>PHP ${site.php_version} &middot; ${formatDeployedAt(site.deployed_at)}</span>
      </div>
    </div>
    <button class="btn-login" data-site-id="${site.id}">Login</button>`;
  return div;
}

function renderList(sites) {
  const app = document.getElementById('app');
  let filtered = [...sites];

  app.innerHTML = `
    <div class="search-wrap">
      <input type="text" id="searchInput" placeholder="Search sites…" autocomplete="off" />
    </div>
    <div class="sites-list" id="sitesList"></div>
    <div class="footer">
      <span class="footer-count" id="siteCount"></span>
      <a class="footer-link" href="${BASE_URL}/sites" target="_blank">Open Hub &rarr;</a>
    </div>`;

  const sitesList = document.getElementById('sitesList');
  const searchInput = document.getElementById('searchInput');
  const siteCount = document.getElementById('siteCount');

  function draw(query = '') {
    sitesList.innerHTML = '';
    filtered = query
      ? sites.filter(s => s.domain.toLowerCase().includes(query.toLowerCase()))
      : sites;

    if (filtered.length === 0) {
      sitesList.innerHTML = `<div class="state-box"><span>No sites match "${query}"</span></div>`;
    } else {
      filtered.forEach(site => sitesList.appendChild(renderSiteRow(site)));
    }

    siteCount.textContent = query
      ? `${filtered.length} of ${sites.length} sites`
      : `${sites.length} sites`;
  }

  draw();
  searchInput.addEventListener('input', e => draw(e.target.value));
  searchInput.focus();
}

// ── Login handler ─────────────────────────────────────────────────────────────

async function handleLogin(siteId, btn) {
  const original = btn.textContent;
  btn.disabled = true;
  btn.textContent = 'Logging in…';

  try {
    const { apiToken } = await chrome.storage.local.get('apiToken');

    const res = await fetch(`${BASE_URL}/api/login-tokens`, {
      method: 'POST',
      headers: {
        Authorization: `Bearer ${apiToken}`,
        'Content-Type': 'application/json',
        Accept: 'application/json',
      },
      body: JSON.stringify({ site_id: siteId }),
    });

    if (!res.ok) throw new Error('Could not generate login token.');

    const { token, url } = await res.json();

    const [tab] = await chrome.tabs.query({ active: true, currentWindow: true });
    await chrome.tabs.update(tab.id, { url: `${url}?hub_token=${token}` });

    window.close();
  } catch (err) {
    btn.disabled = false;
    btn.textContent = original;
    alert(err.message);
  }
}

// ── Init ──────────────────────────────────────────────────────────────────────

async function init() {
  document.getElementById('app').innerHTML = `<div class="state-box"><span>Loading…</span></div>`;

  const { apiToken } = await chrome.storage.local.get('apiToken');

  if (!apiToken) {
    renderNotConnected();
    return;
  }

  let user, sites, tabDomain;

  try {
    const [fetchedUser, fetchedSites, tabs] = await Promise.all([
      fetchUser(apiToken),
      fetchSites(apiToken),
      chrome.tabs.query({ active: true, currentWindow: true }),
    ]);

    if (!fetchedUser) {
      renderNotConnected();
      return;
    }

    user = fetchedUser;
    sites = fetchedSites;
    tabDomain = tabs[0] ? getTabDomain(tabs[0]) : null;
  } catch (err) {
    renderError(err.message);
    return;
  }

  renderUserBadge(user);

  const matchedSite = tabDomain ? sites.find(s => s.domain === tabDomain) : null;
  const app = document.getElementById('app');

  if (matchedSite) {
    app.innerHTML = renderMatched(matchedSite, sites);

    document.getElementById('switchSiteBtn').addEventListener('click', () => {
      const list = document.getElementById('switchSiteList');
      const btn = document.getElementById('switchSiteBtn');
      const visible = list.style.display !== 'none';
      list.style.display = visible ? 'none' : 'block';
      btn.textContent = visible ? 'Login to a different site' : 'Hide list';
    });
  } else {
    renderList(sites);
  }

  app.addEventListener('click', e => {
    const btn = e.target.closest('[data-site-id]');
    if (btn) handleLogin(Number(btn.dataset.siteId), btn);
  });
}

document.getElementById('refreshBtn').addEventListener('click', init);
document.getElementById('settingsBtn').addEventListener('click', () => chrome.runtime.openOptionsPage());

init();
