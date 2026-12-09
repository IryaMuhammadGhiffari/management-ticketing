import { Pool, type PoolClient } from "@neondatabase/serverless";

const globalForDb = globalThis as unknown as { egzyPool?: Pool };

function createPool(): Pool {
  const connectionString = process.env.DATABASE_URL;
  if (!connectionString) {
    throw new Error("DATABASE_URL belum diatur.");
  }
  return new Pool({ connectionString });
}

/** Pool dipakai bersama; jangan membuat pool baru per permintaan. */
export function getPool(): Pool {
  if (!globalForDb.egzyPool) {
    globalForDb.egzyPool = createPool();
  }
  return globalForDb.egzyPool;
}

/** Helper query sederhana untuk SELECT/INSERT tanpa transaksi. */
export async function query<T extends Record<string, unknown>>(
  text: string,
  params: unknown[] = [],
): Promise<T[]> {
  const result = await getPool().query(text, params);
  return result.rows as T[];
}

/** Jalankan beberapa perintah dalam satu transaksi. */
export async function withTransaction<T>(
  fn: (client: PoolClient) => Promise<T>,
): Promise<T> {
  const client = await getPool().connect();
  try {
    await client.query("begin");
    const result = await fn(client);
    await client.query("commit");
    return result;
  } catch (error) {
    await client.query("rollback");
    throw error;
  } finally {
    client.release();
  }
}
