# Better Auth sidecar (Node)

Better Auth is a TypeScript-only framework, so it cannot run inside PHP. This
folder contains a small Express service that:

- owns the authentication tables (`auth_users`, `auth_accounts`,
  `auth_sessions`, `auth_verifications`),
- verifies email/password credentials with **bcrypt** (existing Laravel
  `$2y$` hashes keep working),
- handles **Google OAuth 2.0**,
- shares the Laravel MySQL database.

The Laravel app calls this service server-to-server and then opens its normal
Laravel session, so existing routes, middleware, guards and the login/register
UI stay exactly the same.

## Requirements

- Node.js >= 20
- MySQL (the same database used by Laravel)

## Install

```bash
cd auth-server
npm install
```

## Configuration

All values can live in the Laravel `.env` (the service loads `../.env`).
Alternatively copy `.env.example` to `auth-server/.env`.

| Variable | Description |
| --- | --- |
| `BETTER_AUTH_SECRET` | Random secret, min. 32 chars |
| `BETTER_AUTH_INTERNAL_SECRET` | Shared secret Laravel sends on every server-to-server call; must match the Laravel value |
| `BETTER_AUTH_URL` | Public URL of this service, e.g. `http://localhost:3001` |
| `APP_URL` | Laravel app URL (trusted origin), e.g. `http://localhost:8000` |
| `BETTER_AUTH_TRUSTED_ORIGINS` | Optional extra allowed origins, comma separated. `localhost` and `127.0.0.1` from `APP_URL` are trusted automatically |
| `PORT` | Service port (default `3001`) |
| `GOOGLE_CLIENT_ID` | Google OAuth client id |
| `GOOGLE_CLIENT_SECRET` | Google OAuth client secret |
| `GOOGLE_REDIRECT_URI` | Must end with `/api/auth/callback/google` |
| `COOKIE_DOMAIN` | Optional, only when running on a subdomain |
| `DB_*` | MySQL connection (falls back to Laravel defaults) |

> **Loopback hosts:** `http://localhost` and `http://127.0.0.1` are different
> origins for cookies and for Better Auth. Use the **same host** in `APP_URL`,
> `BETTER_AUTH_URL` and `GOOGLE_REDIRECT_URI` (Google only accepts one redirect
> URI) and open the app on that host. The OAuth callback is generated from
> `APP_URL`, so a request opened via `127.0.0.1` still finishes on the host that
> matches `GOOGLE_REDIRECT_URI`.

Generate a secret:

```bash
node -e "console.log(require('crypto').randomBytes(32).toString('base64'))"
```

## Run

```bash
npm start          # production
npm run dev        # watch mode
```

Health probe: `GET http://localhost:3001/health`

## Database schema

Create/update the tables from Laravel (recommended, versioned migration):

```bash
php artisan migrate
```

The migration also mirrors every existing Laravel user into Better Auth so
legacy accounts can sign in immediately. For local experiments you can also
run `npm run migrate` (official Better Auth migration helper).

## Google Cloud Console

1. Open **Google Cloud Console → APIs & Services → Credentials**.
2. **Create credentials → OAuth client ID → Web application**.
3. Authorized JavaScript origin: `http://localhost:8000` (and the production app URL).
4. Authorized redirect URI: `http://localhost:3001/api/auth/callback/google`
   (must equal `GOOGLE_REDIRECT_URI`).
5. Copy the client id/secret into `.env`.

## Endpoints used by Laravel

| Endpoint | Purpose |
| --- | --- |
| `POST /api/auth/sign-in/email` | Verify email/password |
| `POST /api/auth/sign-up/email` | Create credential account |
| `POST /api/auth/sign-in/social` | Build Google authorization URL |
| `GET /api/auth/get-session` | Resolve OAuth session from cookie |
| `POST /api/auth/sign-out` | Revoke session |
| `GET /api/auth/callback/google` | Google redirect URI |

## Production notes

Deploy this service as its own Node process (or container) next to Laravel.
The Laravel app must be able to reach `BETTER_AUTH_URL`, and the browser must
be able to reach the Google callback URL. When the service runs on a
subdomain (e.g. `auth.example.com`), set `COOKIE_DOMAIN=.example.com` so the
OAuth session cookie reaches the Laravel app during the callback.

Recommended production setup:

1. Set `NODE_ENV=production` and use Node.js 24 (tested version: `24.16.0`).
2. Set strong values for `BETTER_AUTH_SECRET` and
   `BETTER_AUTH_INTERNAL_SECRET` (separate, both >= 32 chars).
3. Use HTTPS for `APP_URL`, `BETTER_AUTH_URL` and `GOOGLE_REDIRECT_URI`
   (cookies are marked `Secure` automatically on HTTPS).
4. Put the service behind nginx/Caddy/systemd and let the proxy forward
   `X-Forwarded-For`/`X-Forwarded-Proto` (`trust proxy` is already enabled).
5. **Expose only the Google callback path publicly**
   (`/api/auth/callback/*` and `/api/auth/error`). Keep the credential and
   session endpoints (`/api/auth/sign-in*`, `/api/auth/sign-up*`,
   `/api/auth/get-session`, `/api/auth/sign-out`) reachable only from the
   Laravel host/private network. The shared secret is a second layer of
   defence, not a replacement for network restrictions.
6. Keep the Laravel scheduler/worker able to reach the service; do not put it
   on the public internet unnecessarily.
7. Run `php artisan migrate` on deploy before starting the sidecar, then start
   the sidecar with a process supervisor:

   ```bash
   cd auth-server
   npm ci --omit=dev
   NODE_ENV=production npm start
   ```

8. Health probe for the load balancer: `GET /health`.
