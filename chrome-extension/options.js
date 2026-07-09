const BASE_URL = 'http://nomilk-hub.test';

const statusDot = document.getElementById('statusDot');
const statusText = document.getElementById('statusText');
const connectBtn = document.getElementById('connectBtn');
const disconnectBtn = document.getElementById('disconnectBtn');
const toast = document.getElementById('toast');

function showToast(message) {
  toast.textContent = message;
  toast.style.display = 'inline';
  setTimeout(() => { toast.style.display = 'none'; }, 2500);
}

function setConnected(name) {
  statusDot.classList.add('connected');
  statusText.textContent = `Connected as ${name}`;
  connectBtn.textContent = 'Reconnect';
  disconnectBtn.style.display = 'inline-block';
}

function setDisconnected() {
  statusDot.classList.remove('connected');
  statusText.textContent = 'Not connected';
  connectBtn.textContent = 'Connect with Hub';
  disconnectBtn.style.display = 'none';
}

async function checkConnection() {
  const { apiToken } = await chrome.storage.local.get('apiToken');
  if (!apiToken) { setDisconnected(); return; }

  try {
    const res = await fetch(`${BASE_URL}/api/user`, {
      headers: { Authorization: `Bearer ${apiToken}`, Accept: 'application/json' },
    });
    if (!res.ok) throw new Error();
    const user = await res.json();
    setConnected(user.name);
  } catch {
    setDisconnected();
  }
}

connectBtn.addEventListener('click', () => {
  const extId = chrome.runtime.id;
  chrome.tabs.create({ url: `${BASE_URL}/extension/connect?ext_id=${extId}` });

  // Listen for the token coming back from the hub
  chrome.storage.onChanged.addListener(function onChanged(changes) {
    if (changes.apiToken) {
      chrome.storage.onChanged.removeListener(onChanged);
      checkConnection();
      showToast('Connected successfully.');
    }
  });
});

disconnectBtn.addEventListener('click', () => {
  chrome.storage.local.remove('apiToken', () => {
    setDisconnected();
    showToast('Disconnected.');
  });
});

checkConnection();
