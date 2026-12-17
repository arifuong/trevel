/**
 * Applies the Better Auth schema using the official migration helper.
 *
 * Prefer the Laravel migration (database/migrations/*_create_better_auth_tables.php)
 * so schema changes are versioned with the application. This script exists as
 * a convenience for local development:
 *
 *   npm run migrate
 */

import dotenv from "dotenv";
import { fileURLToPath } from "node:url";
import { dirname, resolve } from "node:path";

const here = dirname(fileURLToPath(import.meta.url));

dotenv.config({
    path: [resolve(here, "../.env"), resolve(here, "../../.env")],
});

const { auth } = await import("../auth.js");
const { getMigrations } = await import("better-auth/db/migration");

const { toBeCreated, toBeAdded, runMigrations } = await getMigrations(auth.options);

if (toBeCreated.length === 0 && toBeAdded.length === 0) {
    console.log("[better-auth] database schema is up to date.");
    process.exit(0);
}

if (toBeCreated.length > 0) {
    console.log("[better-auth] tables to create:", toBeCreated.map((t) => t.table).join(", "));
}

if (toBeAdded.length > 0) {
    console.log("[better-auth] tables to update:", toBeAdded.map((t) => t.table).join(", "));
}

await runMigrations();
console.log("[better-auth] migration complete.");
process.exit(0);
