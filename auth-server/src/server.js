/**
 * HTTP entry point for the Better Auth sidecar.
 *
 * Routes:
 *   ALL  /api/auth/*   Better Auth endpoints (sign-in, sign-up, Google OAuth,
 *                      get-session, sign-out, ...)
 *   GET  /health       Liveness probe
 *
 * The Laravel application is the only intended caller for credential
 * endpoints; the browser only navigates directly to the Google OAuth URLs.
 */

import dotenv from "dotenv";
import { fileURLToPath } from "node:url";
import { dirname, resolve } from "node:path";

const here = dirname(fileURLToPath(import.meta.url));

// Load both the sidecar .env and the Laravel .env (first file wins).
dotenv.config({
    path: [resolve(here, "../.env"), resolve(here, "../../.env")],
});

const { default: express } = await import("express");
const { default: cors } = await import("cors");
const { rateLimit } = await import("express-rate-limit");
const { toNodeHandler } = await import("better-auth/node");
const { auth, trustedOrigins } = await import("../auth.js");

const app = express();
const port = Number(process.env.PORT || 3001);

// Behind a reverse proxy (nginx / Vercel / Caddy) so rate limiting sees the
// real client address and secure cookies are detected correctly.
app.set("trust proxy", 1);

app.disable("x-powered-by");

// CORS is only a safety net: the browser never calls the credential
// endpoints directly, and OAuth redirects are top-level navigations.
app.use(
    cors({
        origin: trustedOrigins,
        credentials: true,
    })
);

// ---------------------------------------------------------------------------
// Internal-only credential endpoints
// ---------------------------------------------------------------------------
// Laravel is the only intended caller for sign-in/sign-up/session endpoints.
// Requiring a shared secret prevents a publicly reachable Node port from being
// used to create identities directly (which could squat/abuse emails).
// The Google OAuth callback and its error page must stay public because the
// browser is redirected to them by Google.
const internalSecret = process.env.BETTER_AUTH_INTERNAL_SECRET || "";

if (!internalSecret) {
    console.warn(
        "[better-auth] BETTER_AUTH_INTERNAL_SECRET is not set; " +
            "authentication endpoints are reachable without the internal secret."
    );
} else if (internalSecret.length < 32) {
    throw new Error(
        "BETTER_AUTH_INTERNAL_SECRET must be at least 32 characters."
    );
}

app.use("/api/auth", (req, res, next) => {
    if (req.path.startsWith("/callback/") || req.path === "/error") {
        return next();
    }

    if (!internalSecret || req.get("x-internal-auth") === internalSecret) {
        return next();
    }

    return res.status(401).json({
        code: "UNAUTHORIZED",
        message: "Unauthorized",
    });
});

// Parse JSON only after the internal-secret check so unauthorized callers are
// rejected before any body is processed. Better Auth still receives the parsed
// body through Express in this setup.
app.use(express.json({ limit: "64kb" }));

const authLimiter = rateLimit({
    windowMs: 60 * 1000,
    limit: 10,
    standardHeaders: "draft-8",
    legacyHeaders: false,
    message: {
        code: "TOO_MANY_REQUESTS",
        message: "Terlalu banyak percobaan. Silakan coba lagi dalam satu menit.",
    },
});

// Extra rate limiting for credential endpoints (Better Auth also rate limits).
app.use("/api/auth/sign-in", authLimiter);
app.use("/api/auth/sign-up", authLimiter);

// Better Auth handler must be mounted before other body parsers per docs.
app.all("/api/auth/{*any}", toNodeHandler(auth));

app.get("/health", (_req, res) => {
    res.json({ status: "ok", service: "better-auth" });
});

app.use((_req, res) => {
    res.status(404).json({ code: "NOT_FOUND", message: "Not found" });
});

app.use((err, _req, res, _next) => {
    console.error("[better-auth] unhandled error:", err);
    res.status(500).json({ code: "INTERNAL_SERVER_ERROR", message: "Internal server error" });
});

app.listen(port, () => {
    console.log(`[better-auth] listening on http://localhost:${port}`);
    console.log(`[better-auth] allowed app origins: ${trustedOrigins.join(", ")}`);
});
