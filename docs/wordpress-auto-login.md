# WordPress Auto-Login

Allow dashboard users to log in to a WordPress site with one click, using a server-to-server token flow via a shared "Nomilk Core" WordPress plugin.

## Security Model

- Tokens are registered **server-to-server** (dashboard backend → WP plugin). Browsers cannot register tokens directly.
- Only the **token** appears in the URL — no email, no user identifier.
- Tokens are **hashed (SHA-256)** in the WP database. A DB leak does not expose usable tokens.
- Tokens expire after **60 seconds** and are **single-use** (deleted on first consumption).
- Each site has its own **shared API secret**, stored encrypted in the dashboard database.

## Sequence

```
Browser        Dashboard          WP Plugin
  |                |                  |
  |-- click -----> |                  |
  |                |-- POST /token -> |  (server-to-server, X-Nomilk-Secret header)
  |                |<-- { token } --- |
  |<-- login URL - |                  |
  |                                   |
  |-------- GET /auth/login?token --> |
  |                                   |-- validate & delete token
  |                                   |-- wp_set_auth_cookie()
  |<-------- redirect /wp-admin/ ---- |
```

---

## Implementation Plan

### 1. Database — Dashboard

Add two columns to the `sites` table:

```php
// Migration
$table->string('api_secret')->nullable();  // encrypted, per-site shared secret
$table->string('wp_admin_url')->nullable(); // e.g. https://example.com
```

- Generate `api_secret` automatically when a site is created.
- Store it encrypted using Laravel's `encrypted` cast on the `Site` model.

```php
// Site model
protected function casts(): array
{
    return [
        'api_secret' => 'encrypted',
    ];
}
```

---

### 2. WordPress Plugin — `nomilk-core`

Create a WordPress plugin that registers two REST API endpoints.

#### Token Registration Endpoint

```
POST /wp-json/nomilk/v1/auth/token
Header: X-Nomilk-Secret: {shared_secret}
Body:   { "email": "user@example.com" }
```

Logic:
1. Validate `X-Nomilk-Secret` header against the secret stored in WP options (`nomilk_api_secret`).
2. Find WP user by email — return `403` if not found.
3. Generate a cryptographically secure token: `bin2hex(random_bytes(32))`.
4. Store as a WP transient (60s TTL):
   ```
   key:   "nomilk_auth_" . hash('sha256', $token)
   value: $user_id
   ```
5. Return `{ "token": "abc123..." }`.

#### Login Endpoint

```
GET /wp-json/nomilk/v1/auth/login?token={token}
```

Logic:
1. Hash the incoming token: `hash('sha256', $token)`.
2. Look up transient `"nomilk_auth_" . $hash` — return `403` if missing or expired.
3. Delete the transient immediately (single-use).
4. Call `wp_set_auth_cookie($user_id, true)` to create a proper WP session.
5. Redirect to `/wp-admin/`.

#### Plugin Options

Store the shared secret in WP options during plugin setup:
```
Option name: nomilk_api_secret
```

Provide a settings page (or WP-CLI command) to set/rotate the secret.

---

### 3. Dashboard — `SiteLogin` Livewire Action

Add a `login()` method to the site's Livewire component (e.g. `Sites/ShowSite`):

```php
public function login(): void
{
    $site = Site::findOrFail($this->siteId);

    $response = Http::withHeaders([
        'X-Nomilk-Secret' => $site->api_secret,
    ])->post($site->wp_admin_url . '/wp-json/nomilk/v1/auth/token', [
        'email' => Auth::user()->email,
    ]);

    if (! $response->successful()) {
        // handle error — flash message or toast
        return;
    }

    $token = $response->json('token');
    $loginUrl = $site->wp_admin_url . '/wp-json/nomilk/v1/auth/login?token=' . $token;

    $this->dispatch('open-url', url: $loginUrl);
}
```

On the frontend, listen for `open-url` and open it in a new tab:
```js
window.addEventListener('open-url', ({ detail }) => {
    window.open(detail.url, '_blank');
});
```

The "Log In" button should show a loading state while the server-to-server request is in flight:
```blade
<x-button wire:click="login" loadingTarget="login" icon="si-wordpress">Log In</x-button>
```

---

### 4. Error Handling

| Scenario | Response |
|---|---|
| WP site unreachable | Show toast: "Could not connect to site" |
| Email not found in WP | Show toast: "No WordPress user found for your email" |
| Invalid secret | Show toast: "Authentication failed" |
| Token expired before use | WP redirects to `/wp-login.php` — acceptable UX |

---

### 5. Secret Rotation

Provide a way to rotate the `api_secret` from the dashboard (e.g. a button in Site → Settings). When rotated:
1. Generate a new secret in the dashboard.
2. The user must update the secret in WP options (`nomilk_api_secret`) to match.

Future improvement: automate the sync via an authenticated API call to the plugin.

---

## Files to Create / Modify

### Dashboard
| File | Action |
|---|---|
| `database/migrations/xxxx_add_login_fields_to_sites_table.php` | New |
| `app/Models/Site.php` | Add `api_secret` encrypted cast |
| `app/Livewire/Sites/ShowSite.php` | Add `login()` action |
| `resources/views/livewire/sites/show-site.blade.php` | Wire up Log In button |
| `resources/views/components/layouts/app.blade.php` | Add `open-url` JS listener |

### WordPress Plugin
| File | Action |
|---|---|
| `nomilk-core/nomilk-core.php` | Plugin bootstrap |
| `nomilk-core/src/Auth.php` | Token registration + login endpoints |
| `nomilk-core/src/Settings.php` | WP admin settings page for API secret |