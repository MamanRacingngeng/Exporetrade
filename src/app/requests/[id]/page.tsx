"use client";

import Link from "next/link";
import { FormEvent, useState } from "react";
import { useParams } from "next/navigation";
import { StatusBadge } from "@/components/StatusBadge";
import { useStore } from "@/lib/store";
import { formatDate, formatMoney, OFFER_STATUS_LABEL } from "@/lib/status";
import type { Fulfillment } from "@/lib/types";

export default function RequestDetailPage() {
  const { id } = useParams<{ id: string }>();
  const {
    guestId,
    displayName,
    requests,
    offers,
    fulfillments,
    createOffer,
    respondOffer,
    updateFulfillment,
    confirmReceipt,
    ready,
  } = useStore();

  const request = requests.find((r) => r.id === id);
  const requestOffers = offers.filter((o) => o.requestId === id);
  const fulfillment = fulfillments.find((f) => f.requestId === id);
  const isOwner = request?.buyerId === guestId;
  const isSupplierOnDeal =
    fulfillment &&
    offers.some(
      (o) =>
        o.id === fulfillment.offerId &&
        o.supplierId === guestId &&
        o.status === "accepted"
    );

  const [supplierName, setSupplierName] = useState(displayName || "");
  const [price, setPrice] = useState("");
  const [details, setDetails] = useState("");
  const [provider, setProvider] = useState(fulfillment?.shippingProvider ?? "");
  const [tracking, setTracking] = useState(fulfillment?.trackingNumber ?? "");
  const [shipStatus, setShipStatus] = useState<Fulfillment["status"]>(
    fulfillment?.status ?? "processing"
  );

  if (!ready) return <p className="text-center text-slate-500">Memuat...</p>;

  if (!request) {
    return (
      <div className="card p-8 text-center text-slate-500">
        Permintaan tidak ditemukan.{" "}
        <Link href="/requests" className="text-teal-700">
          Kembali
        </Link>
      </div>
    );
  }

  const canOffer =
    !isOwner &&
    (request.status === "pending_analysis" || request.status === "offered") &&
    !requestOffers.some(
      (o) => o.supplierId === guestId && o.status === "pending_buyer"
    );

  function onOffer(e: FormEvent) {
    e.preventDefault();
    createOffer({
      requestId: request!.id,
      supplierName,
      totalPrice: Number(price),
      currency: "USD",
      offerDetails: details,
    });
    setPrice("");
    setDetails("");
  }

  function onFulfill(e: FormEvent) {
    e.preventDefault();
    updateFulfillment(request!.id, {
      shippingProvider: provider,
      trackingNumber: tracking,
      status: shipStatus,
    });
  }

  return (
    <div className="animate-rise space-y-6">
      <Link
        href="/requests"
        className="text-sm font-medium text-teal-700 hover:underline"
      >
        ← Board Permintaan
      </Link>

      <div className="card p-6">
        <div className="flex flex-wrap items-start justify-between gap-3">
          <div>
            <h1 className="font-display text-2xl font-bold text-slate-900">
              {request.productName}
            </h1>
            <p className="mt-1 text-sm text-slate-500">
              Buyer: {request.buyerName} · {formatDate(request.createdAt)}
              {isOwner ? " · (milik Anda)" : null}
            </p>
          </div>
          <StatusBadge status={request.status} />
        </div>

        <dl className="mt-6 grid gap-4 sm:grid-cols-2">
          {[
            ["Spesifikasi", request.specification],
            ["Quantity", request.quantity],
            ["Negara Tujuan", request.destinationCountry],
            ["Deadline", request.deadline],
            ["Catatan", request.additionalNotes || "—"],
          ].map(([k, v]) => (
            <div key={k}>
              <dt className="text-xs font-semibold uppercase tracking-wide text-slate-400">
                {k}
              </dt>
              <dd className="mt-1 text-sm text-slate-800">{v}</dd>
            </div>
          ))}
        </dl>
      </div>

      {requestOffers.length > 0 && (
        <div className="card space-y-4 p-6">
          <h2 className="font-display text-lg font-semibold">Penawaran</h2>
          {requestOffers.map((o) => (
            <div
              key={o.id}
              className="rounded-xl border border-slate-100 bg-slate-50/80 p-4"
            >
              <div className="flex flex-wrap items-center justify-between gap-2">
                <div>
                  <p className="text-xl font-bold text-teal-700">
                    {formatMoney(o.totalPrice, o.currency)}
                  </p>
                  <p className="text-sm font-medium text-slate-700">
                    {o.supplierName}
                  </p>
                </div>
                <span className="text-xs font-semibold text-slate-500">
                  {OFFER_STATUS_LABEL[o.status]}
                </span>
              </div>
              <p className="mt-2 text-sm text-slate-600">{o.offerDetails}</p>
              {isOwner && o.status === "pending_buyer" && (
                <div className="mt-4 flex gap-2">
                  <button
                    type="button"
                    className="btn-primary"
                    onClick={() => respondOffer(o.id, true)}
                  >
                    Terima
                  </button>
                  <button
                    type="button"
                    className="btn-secondary"
                    onClick={() => respondOffer(o.id, false)}
                  >
                    Tolak
                  </button>
                </div>
              )}
            </div>
          ))}
        </div>
      )}

      {canOffer && (
        <form onSubmit={onOffer} className="card space-y-4 p-6">
          <h2 className="font-display text-lg font-semibold">
            Kirim Penawaran (sebagai Supplier)
          </h2>
          <div>
            <label className="label">Nama Perusahaan / Supplier</label>
            <input
              className="input"
              required
              value={supplierName}
              onChange={(e) => setSupplierName(e.target.value)}
            />
          </div>
          <div>
            <label className="label">Harga Total (USD)</label>
            <input
              className="input"
              type="number"
              min={1}
              required
              value={price}
              onChange={(e) => setPrice(e.target.value)}
            />
          </div>
          <div>
            <label className="label">Detail Penawaran</label>
            <textarea
              className="input min-h-[90px]"
              required
              value={details}
              onChange={(e) => setDetails(e.target.value)}
            />
          </div>
          <button type="submit" className="btn-primary">
            Kirim Penawaran
          </button>
        </form>
      )}

      {fulfillment && (
        <div className="card space-y-4 p-6">
          <h2 className="font-display text-lg font-semibold">Fulfillment</h2>
          <dl className="grid gap-3 sm:grid-cols-2 text-sm">
            <div>
              <dt className="text-slate-400">Status</dt>
              <dd className="font-medium capitalize">{fulfillment.status}</dd>
            </div>
            <div>
              <dt className="text-slate-400">Kurir</dt>
              <dd className="font-medium">
                {fulfillment.shippingProvider || "—"}
              </dd>
            </div>
            <div>
              <dt className="text-slate-400">Tracking</dt>
              <dd className="font-medium">
                {fulfillment.trackingNumber || "—"}
              </dd>
            </div>
          </dl>

          {isSupplierOnDeal && (
            <form onSubmit={onFulfill} className="space-y-3 border-t border-slate-100 pt-4">
              <p className="text-sm font-medium text-slate-700">
                Update pengiriman (supplier)
              </p>
              <input
                className="input"
                placeholder="Shipping provider"
                value={provider}
                onChange={(e) => setProvider(e.target.value)}
                required
              />
              <input
                className="input"
                placeholder="Tracking number"
                value={tracking}
                onChange={(e) => setTracking(e.target.value)}
                required
              />
              <select
                className="input"
                value={shipStatus}
                onChange={(e) =>
                  setShipStatus(e.target.value as Fulfillment["status"])
                }
              >
                <option value="processing">Processing</option>
                <option value="shipped">Shipped</option>
                <option value="delivered">Delivered</option>
              </select>
              <button type="submit" className="btn-primary">
                Simpan Update
              </button>
            </form>
          )}

          {isOwner &&
            request.status === "shipped" &&
            !fulfillment.buyerConfirmedAt && (
              <button
                type="button"
                className="btn-primary"
                onClick={() => confirmReceipt(request.id)}
              >
                Konfirmasi Diterima
              </button>
            )}
        </div>
      )}
    </div>
  );
}
