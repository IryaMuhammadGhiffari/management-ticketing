import { beforeEach, describe, expect, it, vi } from "vitest";

const mockRequireUser = vi.fn();
const mockGetSession = vi.fn();
const mockQuery = vi.fn();
const mockWithTransaction = vi.fn();
const mockGetStorage = vi.fn();

vi.mock("@/server/auth", () => ({
  requireUser: () => mockRequireUser(),
  getSession: () => mockGetSession(),
}));

vi.mock("@/server/db", () => ({
  query: (...args: unknown[]) => mockQuery(...args),
  withTransaction: (...args: unknown[]) => mockWithTransaction(...args),
}));

vi.mock("@/server/storage", () => ({
  getStorage: () => mockGetStorage(),
}));

describe("tickets server authz", () => {
  beforeEach(() => {
    vi.clearAllMocks();
    mockGetStorage.mockReturnValue({
      createDownloadUrl: vi.fn(async (key: string) => `https://signed.example/${key}`),
    });
  });

  it("listMyTickets membatasi ke created_by pengguna biasa", async () => {
    mockRequireUser.mockResolvedValue({ user: { id: "u1", role: "user", email: "a@b.com" } });
    mockQuery.mockResolvedValue([]);
    const { listMyTickets } = await import("@/server/tickets");
    await listMyTickets();
    expect(mockQuery).toHaveBeenCalledTimes(1);
    const [sql, params] = mockQuery.mock.calls[0];
    expect(String(sql)).toContain("created_by = $1");
    expect(params[0]).toBe("u1");
    expect(params[params.length - 1]).toBe(20);
  });

  it("listMyTickets admin tidak dipaksa filter created_by", async () => {
    mockRequireUser.mockResolvedValue({ user: { id: "admin1", role: "admin", email: "admin@x.com" } });
    mockQuery.mockResolvedValue([]);
    const { listMyTickets } = await import("@/server/tickets");
    await listMyTickets("EGZ-2026-0001");
    const [sql, params] = mockQuery.mock.calls[0];
    expect(String(sql)).not.toContain("created_by =");
    expect(params).toContain("EGZ-2026-0001");
  });

  it("getTicket menolak tiket milik orang lain (404/null)", async () => {
    mockRequireUser.mockResolvedValue({ user: { id: "u1", role: "user" } });
    mockQuery.mockResolvedValue([{ id: "t1", created_by: "u2", ticket_code: "EGZ-2026-0001" }]);
    const { getTicket } = await import("@/server/tickets");
    const result = await getTicket("t1");
    expect(result).toBeNull();
  });

  it("getTicket mengizinkan pemilik", async () => {
    mockRequireUser.mockResolvedValue({ user: { id: "u1", role: "user" } });
    const row = { id: "t1", created_by: "u1", ticket_code: "EGZ-2026-0001" };
    mockQuery.mockResolvedValue([row]);
    const { getTicket } = await import("@/server/tickets");
    const result = await getTicket("t1");
    expect(result?.id).toBe("t1");
  });

  it("listTicketComments tidak pernah mengambil catatan internal", async () => {
    mockQuery.mockResolvedValue([]);
    const { listTicketComments } = await import("@/server/tickets");
    await listTicketComments("t1");
    const [sql, params] = mockQuery.mock.calls[0];
    expect(String(sql)).toContain("is_internal_note = false");
    expect(params).toEqual(["t1"]);
  });

  it("addRequesterComment menolak tiket milik orang lain", async () => {
    mockRequireUser.mockResolvedValue({ user: { id: "u1", role: "user", name: "A" } });
    mockQuery.mockResolvedValue([{ id: "t1", created_by: "u2" }]); // getTicketRow
    const { addRequesterComment } = await import("@/server/tickets");
    const res = await addRequesterComment("t1", "halo");
    expect(res).toEqual({ ok: false, error: "Tiket tidak ditemukan." });
    // no insert
    expect(mockQuery).toHaveBeenCalledTimes(1);
  });

  it("addRequesterComment menyimpan balasan pengadu sebagai non-internal", async () => {
    mockRequireUser.mockResolvedValue({ user: { id: "u1", role: "user", name: "A", email: "a@b.com" } });
    mockQuery
      .mockResolvedValueOnce([{ id: "t1", created_by: "u1" }]) // getTicketRow
      .mockResolvedValueOnce([]); // insert
    const { addRequesterComment } = await import("@/server/tickets");
    const res = await addRequesterComment("t1", "  halo  ");
    expect(res).toEqual({ ok: true });
    const [sql, params] = mockQuery.mock.calls[1];
    expect(String(sql).toLowerCase()).toContain("insert into ticket_comments");
    expect(String(sql)).toContain("is_internal_note");
    expect(params).toEqual(["t1", "u1", "A", "requester", "halo"]);
    // last literal false is in SQL, not param
    expect(String(sql)).toContain("false");
  });
});
