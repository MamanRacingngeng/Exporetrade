"use client";

import Link from "next/link";
import { useStore } from "@/lib/store";

export default function SuppliersPage() {
  const { suppliers, guestId, ready } = useStore();
  if (!ready) return <p className="text-center text-slate-500">Memuat...</p>;

  const featured = suppliers.filter((s) => s.isFeatured);
  const others = suppliers.filter((s) => !s.isFeatured);

  return (
    <div className="animate-rise space-y-8">
      <div className="flex flex-wrap items-end justify-between gap-4">
        <div>
          <h1 className="font-display text-3xl font-bold text-slate-900">
            Jaringan Supplier
          </h1>
          <p className="mt-1 text-sm text-slate-500">
            Lihat profil supplier atau daftarkan bisnis Anda.
          </p>
        </div>
        <Link href="/suppliers/new" className="btn-primary">
          + Daftar sebagai Supplier
        </Link>
      </div>

      {featured.length > 0 && (
        <section>
          <h2 className="mb-3 text-sm font-semibold uppercase tracking-wide text-teal-700">
            Featured
          </h2>
          <div className="grid gap-4 sm:grid-cols-2">
            {featured.map((s) => (
              <Link
                key={s.id}
                href={`/suppliers/${s.id}`}
                className="card group p-5 transition hover:-translate-y-0.5 hover:border-teal-200"
              >
                <p className="text-xs font-semibold text-teal-600">
                  {s.specialty}
                </p>
                <h3 className="mt-1 font-display text-lg font-semibold text-slate-900 group-hover:text-teal-800">
                  {s.companyName}
                </h3>
                <p className="mt-1 text-sm text-slate-500">{s.country}</p>
              </Link>
            ))}
          </div>
        </section>
      )}

      <section>
        <h2 className="mb-3 text-sm font-semibold uppercase tracking-wide text-slate-400">
          Semua Supplier
        </h2>
        <div className="grid gap-3 sm:grid-cols-2">
          {[...featured, ...others].map((s) => (
            <Link
              key={s.id}
              href={`/suppliers/${s.id}`}
              className="card p-4 transition hover:border-teal-200"
            >
              <div className="flex items-start justify-between gap-2">
                <div>
                  <h3 className="font-semibold text-slate-900">
                    {s.companyName}
                  </h3>
                  <p className="text-sm text-slate-500">
                    {s.specialty} · {s.country}
                  </p>
                </div>
                {s.ownerId === guestId && (
                  <span className="rounded-full bg-teal-50 px-2 py-0.5 text-[10px] font-bold uppercase text-teal-700">
                    Anda
                  </span>
                )}
              </div>
            </Link>
          ))}
        </div>
      </section>
    </div>
  );
}
