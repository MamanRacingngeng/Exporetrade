"use client";

import Link from "next/link";
import { useParams } from "next/navigation";
import { useStore } from "@/lib/store";

export default function SupplierShowPage() {
  const { id } = useParams<{ id: string }>();
  const { suppliers, guestId, ready } = useStore();
  if (!ready) return <p className="text-center text-slate-500">Memuat...</p>;

  const s = suppliers.find((x) => x.id === id);

  if (!s) {
    return (
      <div className="card p-8 text-center text-slate-500">
        Supplier tidak ditemukan.
      </div>
    );
  }

  return (
    <div className="animate-rise mx-auto max-w-lg space-y-4">
      <Link
        href="/suppliers"
        className="text-sm font-medium text-teal-700 hover:underline"
      >
        ← Jaringan Supplier
      </Link>
      <div className="card p-6">
        {s.isFeatured && (
          <span className="rounded-full bg-teal-50 px-2.5 py-1 text-xs font-semibold text-teal-700">
            Featured
          </span>
        )}
        {s.ownerId === guestId && (
          <span className="ml-2 rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-600">
            Profil Anda
          </span>
        )}
        <h1 className="font-display mt-3 text-2xl font-bold text-slate-900">
          {s.companyName}
        </h1>
        <p className="text-sm text-teal-700">{s.specialty}</p>
        <dl className="mt-6 space-y-3 text-sm">
          <div>
            <dt className="text-slate-400">Negara</dt>
            <dd className="font-medium">{s.country}</dd>
          </div>
          <div>
            <dt className="text-slate-400">Kontak</dt>
            <dd className="font-medium">{s.contactPerson}</dd>
          </div>
          <div>
            <dt className="text-slate-400">Telepon</dt>
            <dd className="font-medium">{s.phone}</dd>
          </div>
          <div>
            <dt className="text-slate-400">Catatan</dt>
            <dd className="text-slate-700">{s.notes || "—"}</dd>
          </div>
        </dl>
        <Link href="/requests" className="btn-primary mt-6 inline-flex">
          Lihat permintaan terbuka
        </Link>
      </div>
    </div>
  );
}
