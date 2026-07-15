"use client";

import Link from "next/link";
import { FormEvent, useState } from "react";
import { useRouter } from "next/navigation";
import { useStore } from "@/lib/store";

export default function NewSupplierPage() {
  const { createSupplier, displayName } = useStore();
  const router = useRouter();
  const [form, setForm] = useState({
    companyName: "",
    country: "",
    contactPerson: displayName || "",
    phone: "",
    notes: "",
    specialty: "",
  });

  function onSubmit(e: FormEvent) {
    e.preventDefault();
    const s = createSupplier(form);
    router.push(`/suppliers/${s.id}`);
  }

  return (
    <div className="mx-auto max-w-xl animate-rise">
      <Link
        href="/suppliers"
        className="text-sm font-medium text-teal-700 hover:underline"
      >
        ← Jaringan Supplier
      </Link>
      <h1 className="font-display mt-3 text-3xl font-bold text-slate-900">
        Daftar sebagai Supplier
      </h1>
      <p className="mt-1 text-sm text-slate-500">
        Tanpa login — langsung buat profil supplier Anda.
      </p>
      <form onSubmit={onSubmit} className="card mt-6 space-y-4 p-6">
        {(
          [
            ["companyName", "Nama Perusahaan"],
            ["specialty", "Spesialisasi"],
            ["country", "Negara"],
            ["contactPerson", "Kontak Person"],
            ["phone", "Telepon"],
          ] as const
        ).map(([key, label]) => (
          <div key={key}>
            <label className="label" htmlFor={key}>
              {label}
            </label>
            <input
              id={key}
              className="input"
              required
              value={form[key]}
              onChange={(e) => setForm({ ...form, [key]: e.target.value })}
            />
          </div>
        ))}
        <div>
          <label className="label" htmlFor="notes">
            Catatan
          </label>
          <textarea
            id="notes"
            className="input min-h-[90px]"
            value={form.notes}
            onChange={(e) => setForm({ ...form, notes: e.target.value })}
          />
        </div>
        <button type="submit" className="btn-primary w-full">
          Publikasikan Profil
        </button>
      </form>
    </div>
  );
}
