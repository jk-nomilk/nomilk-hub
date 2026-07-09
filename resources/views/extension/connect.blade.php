<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Connect Extension – Nomilk Hub</title>
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body {
      font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
      background: #fafafa;
      display: flex;
      align-items: center;
      justify-content: center;
      min-height: 100vh;
      padding: 24px;
      color: #18181b;
    }
    .card {
      background: #fff;
      border: 1px solid #e4e4e7;
      border-radius: 16px;
      padding: 40px;
      max-width: 400px;
      width: 100%;
      text-align: center;
    }
    .icon {
      width: 52px; height: 52px;
      background: #18181b;
      border-radius: 14px;
      display: flex; align-items: center; justify-content: center;
      margin: 0 auto 20px;
      font-size: 24px;
    }
    h1 { font-size: 20px; font-weight: 700; margin-bottom: 8px; }
    .desc { font-size: 14px; color: #71717a; margin-bottom: 28px; line-height: 1.5; }
    .user-pill {
      display: inline-flex; align-items: center; gap: 8px;
      background: #f4f4f5; border-radius: 999px;
      padding: 6px 14px 6px 6px;
      font-size: 13px; font-weight: 500;
      margin-bottom: 28px;
    }
    .user-avatar {
      width: 28px; height: 28px; border-radius: 50%;
      background: #18181b; color: #fff;
      display: flex; align-items: center; justify-content: center;
      font-size: 11px; font-weight: 700;
    }
    .btn-connect {
      width: 100%; padding: 12px;
      background: #18181b; color: #fff;
      border: none; border-radius: 10px;
      font-size: 14px; font-weight: 600;
      cursor: pointer;
    }
    .btn-connect:hover { background: #3f3f46; }
    .btn-connect:disabled { background: #a1a1aa; cursor: not-allowed; }
    .success {
      display: none;
      color: #16a34a;
      font-size: 14px;
      font-weight: 500;
      margin-top: 16px;
    }
    .error {
      display: none;
      color: #b91c1c;
      font-size: 13px;
      margin-top: 16px;
    }
  </style>
</head>
<body>
  <div class="card">
    <div class="icon">🔌</div>
    <h1>Connect Extension</h1>
    <p class="desc">This will give the Nomilk Hub Chrome extension access to your account.</p>

    <div class="user-pill">
      <div class="user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
      {{ auth()->user()->name }}
    </div>

    <button class="btn-connect" id="connectBtn">Authorize Connection</button>
    <p class="success" id="success">✓ Connected! You can close this tab.</p>
    <p class="error" id="error"></p>
  </div>

  <script>
    const extId = @json($extId);
    const token = @json(auth()->user()->api_token);

    document.getElementById('connectBtn').addEventListener('click', function () {
      const btn = this;
      btn.disabled = true;
      btn.textContent = 'Connecting…';

      if (!extId) {
        showError('No extension ID provided. Please open this page from the extension.');
        btn.disabled = false;
        btn.textContent = 'Authorize Connection';
        return;
      }

      chrome.runtime.sendMessage(extId, { type: 'NOMILK_CONNECT', token }, function (response) {
        if (chrome.runtime.lastError || !response?.success) {
          showError('Could not reach the extension. Make sure it is installed and enabled.');
          btn.disabled = false;
          btn.textContent = 'Authorize Connection';
          return;
        }
        btn.style.display = 'none';
        document.getElementById('success').style.display = 'block';
      });
    });

    function showError(msg) {
      const el = document.getElementById('error');
      el.textContent = msg;
      el.style.display = 'block';
    }
  </script>
</body>
</html>
