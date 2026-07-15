"use client";

import Link from "next/link";
import { usePathname } from "next/navigation";

export function Navbar() {
  const pathname = usePathname();

  const linkClass = (href: string) =>
    `text-sm font-medium transition-colors ${
      pathname === href || pathname.startsWith(href + "/")
        ? "text-teal-700"
        : "text-slate-600 hover:text-teal-700"
    }`;

  return (
    <header className="sticky top-0 z-50 border-b border-slate-200/70 bg-[#f7fafb]/85 backdrop-blur-md">
      <div className="mx-auto flex max-w-6xl items-center justify-between gap-4 px-4 py-3.5 sm:px-6">
        <Link
          href="/"
          className="font-display text-xl font-semibold tracking-tight text-slate-900"
        >
          Expore<span className="text-teal-600">trade</span>
        </Link>

        <nav className="flex flex-wrap items-center justify-end gap-3 sm:gap-5">
          <Link href="/requests" className={linkClass("/requests")}>
            Permintaan
          </Link>
          <Link href="/suppliers" className={linkClass("/suppliers")}>
            Supplier
          </Link>
          <Link
            href="/requests/new"
            className="rounded-lg bg-teal-600 px-3.5 py-1.5 text-sm font-semibold text-white shadow-sm transition hover:bg-teal-500"
          >
            Ajukan Produk
          </Link>
          <Link href="/suppliers/new" className="btn-secondary !px-3 !py-1.5">
            Daftar Supplier
          </Link>
        </nav>
      </div>
    </header>
  );
}
