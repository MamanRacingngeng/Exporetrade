"use client";

import { FormEvent, useState } from "react";
import { useRouter } from "next/navigation";
import Link from "next/link";
import { useStore } from "@/lib/store";

export default function NewRequestPage() {
  const { createRequest, displayName } = useStore();
  const router = useRouter();
  const [form, setForm] = useState({
    buyerName: displayName || "",
    productName: "",
    specification: "",
    quantity: "",
    destinationCountry: "",
    deadline: "",
    additionalNotes: "",
  });

  function onSubmit(e: FormEvent) {
    e.preventDefault();
    const req = createRequest(form);
    router.push(`/requests/${req.id}`);
  }

  return (
    <div className="mx-auto max-w-xl animate-rise">
      <Link
        href="/requests"
        className="text-sm font-medium text-teal-700 hover:underline"
      >
        ← Board Permintaan
      </Link>
      <h1 className="font-display mt-3 text-3xl font-bold text-slate-900">
        Ajukan sebagai Buyer
      </h1>
      <p className="mt-1 text-sm text-slate-500">
        Siapa saja bisa membuat permintaan — tidak perlu akun.
      </p>
      <form onSubmit={onSubmit} className="card mt-6 space-y-4 p-6">
        <div>
          <label className="label" htmlFor="buyerName">
            Nama / Perusahaan
          </label>
          <input
            id="buyerName"
            className="input"
            required
            value={form.buyerName}
            onChange={(e) => setForm({ ...form, buyerName: e.target.value })}
          />
        </div>
        {(
          [
            ["productName", "Nama Produk", "text"],
            ["specification", "Spesifikasi", "text"],
            ["quantity", "Quantity", "text"],
            ["destinationCountry", "Negara Tujuan", "text"],
            ["deadline", "Deadline", "date"],
          ] as const
        ).map(([key, label, type]) => (
          <div key={key}>
            <label className="label" htmlFor={key}>
              {label}
            </label>
            <input
              id={key}
              type={type}
              className="input"
              required
              value={form[key]}
              onChange={(e) => setForm({ ...form, [key]: e.target.value })}
            />
          </div>
        ))}
        <div>
          <label className="label" htmlFor="notes">
            Catatan Tambahan
          </label>
          <textarea
            id="notes"
            className="input min-h-[90px]"
            value={form.additionalNotes}
            onChange={(e) =>
              setForm({ ...form, additionalNotes: e.target.value })
            }
          />
        </div>
        <button type="submit" className="btn-primary w-full">
          Publikasikan Permintaan
        </button>
      </form>
    </div>
  );
}
