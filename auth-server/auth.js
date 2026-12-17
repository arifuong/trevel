/**
 * Better Auth configuration for PT. Zein Internasional.
 *
 * This service is the authentication authority for the Laravel application.
 * It shares the Laravel MySQL database, but owns its own tables
 * (auth_users, auth_accounts, auth_sessions, auth_verifications) so that the
 * existing `users` table and all legacy application data stay untouched.
 *
 * Passwords are verified with bcrypt so the existing Laravel hashes
 * ($2y$ / $2b$) keep working for every legacy user.
 */

import { betterAuth } from "better-auth";
import { bearer } from "better-auth/plugins";
import { createPool } from "mysql2/promise";
import bcrypt from "bcryptjs";

// ---------------------------------------------------------------------------
// Environment
// ---------------------------------------------------------------------------
// The server loads ../../.env (Laravel) and ./.env in src/server.js before
// this module is imported, so process.env is ready here.

const GOOGLE_CALLBACK_PATH = "/api/auth/callback/google";
const baseURL = (process.env.BETTER_AUTH_URL || "http://localhost:3001")
    .trim()
    .replace(/\/+$/, "");
const expectedGoogleRedirectURI = `${baseURL}${GOOGLE_CALLBACK_PATH}`;
const googleRedirectURI = (process.env.GOOGLE_REDIRECT_URI || expectedGoogleRedirectURI).trim();

try {
    const parsedBaseURL = new URL(baseURL);
    if (!['http:', 'https:'].includes(parsedBaseURL.protocol) || parsedBaseURL.pathname !== '/') {
        throw new Error();
    }
} catch {
    throw new Error("BETTER_AUTH_URL must be an absolute http(s) origin, such as http://localhost:3001.");
}

if (googleRedirectURI !== expectedGoogleRedirectURI) {
    throw new Error(
        `GOOGLE_REDIRECT_URI must exactly match BETTER_AUTH_URL plus "${GOOGLE_CALLBACK_PATH}".`
    );
}

if (!process.env.GOOGLE_CLIENT_ID?.trim() || !process.env.GOOGLE_CLIENT_SECRET?.trim()) {
    throw new Error("GOOGLE_CLIENT_ID and GOOGLE_CLIENT_SECRET must both be configured.");
}
const appURL = process.env.APP_URL || "http://localhost:8000";
const cookieDomain = process.env.COOKIE_DOMAIN || "";
const isHttps = baseURL.startsWith("https://");

/**
 * Origins allowed to be used as callbackURL / errorCallbackURL.
 *
 * Better Auth compares origins exactly, so `http://127.0.0.1:8000` and
 * `http://localhost:8000` are DIFFERENT origins. Developers open the Laravel
 * app through either loopback name, so both must be trusted. Extra origins can
 * be supplied with BETTER_AUTH_TRUSTED_ORIGINS (comma separated).
 */
function resolveTrustedOrigins(applicationURL) {
    const origins = new Set();

    const add = (value) => {
        if (typeof value !== "string") return;
        const trimmed = value.trim().replace(/\/$/, "");
        if (trimmed !== "") origins.add(trimmed);
    };

    add(applicationURL);

    try {
        const parsed = new URL(applicationURL);

        if (["localhost", "127.0.0.1", "[::1]", "::1"].includes(parsed.hostname)) {
            const port = parsed.port ? `:${parsed.port}` : "";
            add(`${parsed.protocol}//localhost${port}`);
            add(`${parsed.protocol}//127.0.0.1${port}`);
        }
    } catch {
        // Invalid APP_URL: Better Auth will report the real configuration error.
    }

    for (const origin of (process.env.BETTER_AUTH_TRUSTED_ORIGINS || "").split(",")) {
        add(origin);
    }

    return [...origins];
}

export const trustedOrigins = resolveTrustedOrigins(appURL);

const appHost = (() => {
    try {
        return new URL(appURL).hostname;
    } catch {
        return "";
    }
})();
const authHost = (() => {
    try {
        return new URL(baseURL).hostname;
    } catch {
        return "";
    }
})();

if (appHost && authHost && appHost !== authHost) {
    // The Google callback sets the session cookie on the auth service host.
    // The browser only sends that cookie to Laravel when both share a host.
    console.warn(
        `[better-auth] APP_URL host (${appHost}) does not match the auth ` +
            `service host (${authHost}). Google login cookies will not reach ` +
            `Laravel. Use the same loopback host for APP_URL, BETTER_AUTH_URL ` +
            `and GOOGLE_REDIRECT_URI.`
    );
}

if (!process.env.BETTER_AUTH_SECRET || process.env.BETTER_AUTH_SECRET.length < 32) {
    throw new Error(
        "BETTER_AUTH_SECRET is missing or shorter than 32 characters. " +
            "Generate one with: node -e \"console.log(require('crypto').randomBytes(32).toString('base64'))\""
    );
}

// ---------------------------------------------------------------------------
// Database (MySQL, shared with Laravel)
// ---------------------------------------------------------------------------
export const pool = createPool({
    host: process.env.DB_HOST || "127.0.0.1",
    port: Number(process.env.DB_PORT || 3306),
    user: process.env.DB_USERNAME || "root",
    password: process.env.DB_PASSWORD || "",
    database: process.env.DB_DATABASE || "zein_tour",
    waitForConnections: true,
    connectionLimit: 10,
    charset: "utf8mb4",
});

// ---------------------------------------------------------------------------
// Password hashing: bcrypt (compatible with existing Laravel hashes)
// ---------------------------------------------------------------------------
function normalizeBcryptHash(hash) {
    // Laravel emits $2y$; bcryptjs understands it, but normalising keeps the
    // comparison robust across bcrypt implementations.
    if (typeof hash === "string" && hash.startsWith("$2y$")) {
        return "$2b$" + hash.slice(4);
    }
    return hash;
}

export const passwordHasher = {
    hash: (password) => bcrypt.hash(password, 10),
    verify: ({ password, hash }) => bcrypt.compare(password, normalizeBcryptHash(hash)),
};

// ---------------------------------------------------------------------------
// Auth instance
// ---------------------------------------------------------------------------
export const auth = betterAuth({
    appName: "Zein Tour",
    baseURL,
    basePath: "/api/auth",
    secret: process.env.BETTER_AUTH_SECRET,
    database: pool,
    trustedOrigins,

    emailAndPassword: {
        enabled: true,
        minPasswordLength: 8,
        maxPasswordLength: 128,
        autoSignIn: true,
        password: passwordHasher,
    },

    socialProviders: {
        google: {
            clientId: process.env.GOOGLE_CLIENT_ID || "",
            clientSecret: process.env.GOOGLE_CLIENT_SECRET || "",
            prompt: "select_account",
        },
    },

    account: {
        modelName: "auth_accounts",
        accountLinking: {
            enabled: true,
            // Google verifies the email address, so linking an existing
            // account by email is safe.
            trustedProviders: ["google"],
        },
    },

    user: {
        modelName: "auth_users",
        additionalFields: {
            phone: {
                type: "string",
                required: false,
                input: true,
            },
        },
    },

    session: {
        modelName: "auth_sessions",
        expiresIn: 60 * 60 * 24 * 30, // 30 days
        updateAge: 60 * 60 * 24, // refresh once per day
    },

    verification: {
        modelName: "auth_verifications",
    },

    advanced: {
        cookiePrefix: "zein",
        defaultCookieAttributes: {
            httpOnly: true,
            sameSite: "lax",
            secure: isHttps,
        },
        ...(cookieDomain
            ? {
                  crossSubDomainCookies: {
                      enabled: true,
                      domain: cookieDomain,
                  },
              }
            : {}),
    },

    plugins: [bearer()],

    rateLimit: {
        enabled: true,
        window: 60,
        max: 20,
    },
});
