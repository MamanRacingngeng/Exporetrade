"use client";

import Link from "next/link";
import { StatusBadge } from "@/components/StatusBadge";
import { useStore } from "@/lib/store";
import { formatDate } from "@/lib/status";

export default function RequestsPage() {
  const { requests, guestId, ready } = useStore();

  if (!ready) {
    return <p className="text-center text-slate-500">Memuat...</p>;
  }

  const sorted = [...requests].sort(
    (a, b) => +new Date(b.createdAt) - +new Date(a.createdAt)
  );

  return (
    <div className="animate-rise space-y-6">
      <div className="flex flex-wrap items-end justify-between gap-4">
        <div>
          <h1 className="font-display text-3xl font-bold text-slate-900">
            Board Permintaan
          </h1>
          <p className="mt-1 text-sm text-slate-500">
            Buyer melihat & mengelola request mereka. Supplier bisa kirim
            penawaran ke permintaan terbuka.
          </p>
        </div>
        <div className="flex gap-2">
          <Link href="/requests/new" className="btn-primary">
            + Ajukan Produk
          </Link>
        </div>
      </div>

      <div className="space-y-3">
        {sorted.map((r) => {
          const mine = r.buyerId === guestId;
          return (
            <Link
              key={r.id}
              href={`/requests/${r.id}`}
              className="card flex flex-wrap items-center justify-between gap-3 p-5 transition hover:border-teal-200 hover:shadow-md"
            >
              <div>
                <div className="flex flex-wrap items-center gap-2">
                  <h2 className="font-semibold text-slate-900">
                    {r.productName}
                  </h2>
                  {mine && (
                    <span className="rounded-full bg-teal-50 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wide text-teal-700">
                      Request Anda
                    </span>
                  )}
                </div>
                <p className="mt-0.5 text-sm text-slate-500">
                  {r.buyerName} · {r.destinationCountry} · {r.quantity} ·{" "}
                  {formatDate(r.createdAt)}
                </p>
              </div>
              <StatusBadge status={r.status} />
            </Link>
          );
        })}
      </div>
    </div>
  );
}
