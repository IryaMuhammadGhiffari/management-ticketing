"use client";

import { useState } from "react";
import Link from "next/link";
import { Menu, X } from "lucide-react";

const NAV_LINKS = [
  { href: "/", label: "Beranda" },
  { href: "/knowledge", label: "Panduan" },
  { href: "/track", label: "Cek Status" },
];

// Akun belum ada pada tahap ini; tombol Dashboard ditampilkan untuk semua.
const SHOW_DASHBOARD = true;

export function PortalLayout({ children }: { children: React.ReactNode }) {
  const [menuOpen, setMenuOpen] = useState(false);

  return (
    <div className="flex min-h-screen flex-col bg-background text-foreground">
      <header className="sticky top-0 z-50 h-[72px] border-b border-[#1F1F1F] bg-background/85 backdrop-blur">
        <div className="mx-auto flex h-full max-w-6xl items-center justify-between gap-4 px-5">
          <Link href="/" className="flex items-center gap-3" aria-label="EGZY Care">
            <span className="grid size-9 place-items-center rounded-[10px] bg-primary text-xl font-extrabold tracking-[-0.06em] text-primary-foreground">
              E
            </span>
            <span className="leading-none">
              <span className="block font-display text-[15px] font-bold tracking-[0.14em]">
                EGZY
              </span>
              <span className="mt-1 block font-mono text-[9px] uppercase tracking-[0.22em] text-muted-foreground">
                ● SUPPORT CENTER
              </span>
            </span>
          </Link>

          <nav className="hidden items-center gap-1 md:flex" aria-label="Navigasi utama">
            {NAV_LINKS.map((link) => (
              <Link
                key={link.href}
                href={link.href}
                className="rounded-full px-3 py-2 text-sm text-muted-foreground transition-colors hover:bg-secondary hover:text-foreground"
              >
                {link.label}
              </Link>
            ))}
            {SHOW_DASHBOARD ? (
              <Link
                href="/dashboard"
                className="rounded-full px-3 py-2 text-sm text-muted-foreground transition-colors hover:bg-secondary hover:text-foreground"
              >
                Dashboard
              </Link>
            ) : null}
          </nav>

          <div className="hidden items-center gap-3 md:flex">
            <Link
              href="/submit"
              className="rounded-full bg-primary px-4 py-2 text-sm font-semibold text-primary-foreground transition-opacity hover:opacity-90"
            >
              + Buat Tiket
            </Link>
            <Link
              href="/login"
              className="text-sm text-muted-foreground transition-colors hover:text-foreground"
            >
              Keluar
            </Link>
          </div>

          <button
            type="button"
            className="inline-flex items-center gap-2 rounded-full border border-border px-3 py-2 text-sm md:hidden"
            aria-expanded={menuOpen}
            aria-controls="menu-mobile"
            onClick={() => setMenuOpen((open) => !open)}
          >
            {menuOpen ? <X className="size-4" /> : <Menu className="size-4" />}
            Menu
          </button>
        </div>

        {menuOpen ? (
          <div
            id="menu-mobile"
            className="border-b border-border bg-popover px-5 pb-5 pt-2 md:hidden"
          >
            <nav className="flex flex-col gap-1" aria-label="Navigasi mobile">
              {NAV_LINKS.map((link) => (
                <Link
                  key={link.href}
                  href={link.href}
                  onClick={() => setMenuOpen(false)}
                  className="rounded-xl px-3 py-2.5 text-sm text-muted-foreground hover:bg-secondary hover:text-foreground"
                >
                  {link.label}
                </Link>
              ))}
              {SHOW_DASHBOARD ? (
                <Link
                  href="/dashboard"
                  onClick={() => setMenuOpen(false)}
                  className="rounded-xl px-3 py-2.5 text-sm text-muted-foreground hover:bg-secondary hover:text-foreground"
                >
                  Dashboard
                </Link>
              ) : null}
              <div className="mt-3 flex items-center gap-3">
                <Link
                  href="/submit"
                  onClick={() => setMenuOpen(false)}
                  className="rounded-full bg-primary px-4 py-2 text-sm font-semibold text-primary-foreground"
                >
                  + Buat Tiket
                </Link>
                <Link
                  href="/login"
                  onClick={() => setMenuOpen(false)}
                  className="text-sm text-muted-foreground"
                >
                  Keluar
                </Link>
              </div>
            </nav>
          </div>
        ) : null}
      </header>

      <main className="flex-1">{children}</main>

      <footer className="border-t border-border bg-card/60">
        <div className="mx-auto grid max-w-6xl gap-10 px-5 py-12 sm:grid-cols-2 lg:grid-cols-4">
          <div>
            <div className="flex items-center gap-3">
              <span className="grid size-9 place-items-center rounded-[10px] bg-primary text-xl font-extrabold tracking-[-0.06em] text-primary-foreground">
                E
              </span>
              <span className="leading-none">
                <span className="block font-display text-[15px] font-bold tracking-[0.14em]">
                  EGZY
                </span>
                <span className="mt-1 block font-mono text-[9px] uppercase tracking-[0.22em] text-muted-foreground">
                  ● SUPPORT CENTER
                </span>
              </span>
            </div>
            <p className="mt-5 max-w-xs text-sm leading-relaxed text-muted-foreground">
              Pusat dukungan teknis kiosk layanan publik: perangkat keras,
              perangkat lunak, integrasi pembayaran, dan jaringan.
            </p>
          </div>

          <FooterColumn
            title="Navigasi"
            links={[
              { href: "/", label: "Beranda" },
              { href: "/knowledge", label: "Basis Pengetahuan" },
              { href: "/track", label: "Cek Status Tiket" },
              { href: "/submit", label: "Pengajuan Tiket" },
            ]}
          />

          <FooterColumn
            title="Layanan"
            links={[
              { href: "/submit?service=Kiosk%20Hardware", label: "Kiosk Hardware" },
              {
                href: "/submit?service=Kiosk%20Software%20%2F%20Aplikasi",
                label: "Kiosk Software / Aplikasi",
              },
              {
                href: "/submit?service=Integrasi%20%26%20Payment%20Gateway",
                label: "Integrasi & Payment Gateway",
              },
              {
                href: "/submit?service=Jaringan%20%26%20Konektivitas",
                label: "Jaringan & Konektivitas",
              },
            ]}
          />

          <div>
            <h2 className="font-mono text-[10px] uppercase tracking-[0.22em] text-[#8A8A8A]">
              Kontak Support
            </h2>
            <ul className="mt-4 space-y-2 text-sm text-muted-foreground">
              <li>
                <a className="hover:text-foreground" href="mailto:support@egzy.id">
                  support@egzy.id
                </a>
              </li>
              <li>
                <a className="hover:text-foreground" href="tel:+622150001234">
                  021 5000 1234
                </a>
              </li>
              <li>Jakarta, Indonesia</li>
            </ul>
          </div>
        </div>
        <div className="border-t border-border">
          <p className="mx-auto max-w-6xl px-5 py-6 text-xs text-muted-foreground">
            © {new Date().getFullYear()} EGZY Ticketing Management System.
            Seluruh hak dilindungi.
          </p>
        </div>
      </footer>
    </div>
  );
}

function FooterColumn({
  title,
  links,
}: {
  title: string;
  links: { href: string; label: string }[];
}) {
  return (
    <div>
      <h2 className="font-mono text-[10px] uppercase tracking-[0.22em] text-[#8A8A8A]">
        {title}
      </h2>
      <ul className="mt-4 space-y-2 text-sm text-muted-foreground">
        {links.map((link) => (
          <li key={link.href}>
            <Link className="hover:text-foreground" href={link.href}>
              {link.label}
            </Link>
          </li>
        ))}
      </ul>
    </div>
  );
}
