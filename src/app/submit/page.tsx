import { SubmitTicketForm } from "@/components/submit/SubmitTicketForm";
import { requireUser } from "@/server/auth";
import { listKioskOptions } from "@/server/kiosks";

export const dynamic = "force-dynamic";

type SearchParams = Record<string, string | string[] | undefined>;
function first(value: string | string[] | undefined): string | undefined {
  return Array.isArray(value) ? value[0] : value;
}

export default async function SubmitPage({
  searchParams,
}: {
  searchParams: Promise<SearchParams>;
}) {
  const [session, params] = await Promise.all([requireUser(), searchParams]);
  const kiosks = await listKioskOptions().catch(() => []);

  return (
    <div className="mx-auto max-w-4xl px-5 py-12">
      <header className="max-w-2xl">
        <p className="eyebrow">Pengajuan Tiket</p>
        <h1 className="mt-3 font-display text-2xl font-semibold sm:text-3xl">
          Laporkan kendala kiosk Anda
        </h1>
        <p className="mt-3 text-sm leading-relaxed text-muted-foreground">
          Isi tiga langkah di bawah. Nama dan email sudah terisi dari akun Anda,
          jadi Anda hanya perlu menambahkan detail kendala.
        </p>
      </header>

      <div className="mt-8">
        <SubmitTicketForm
          defaultName={session.user.name ?? ""}
          defaultEmail={session.user.email ?? ""}
          defaultService={first(params.service)}
          kiosks={kiosks}
        />
      </div>
    </div>
  );
}
