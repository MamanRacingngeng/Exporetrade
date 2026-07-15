import type { OfferStatus, RequestStatus } from "./types";

export const REQUEST_STATUS_LABEL: Record<RequestStatus, string> = {
  pending_analysis: "Menunggu Analisis",
  offered: "Ada Penawaran",
  processing: "Diproses",
  shipped: "Dikirim",
  completed: "Selesai",
};

export const OFFER_STATUS_LABEL: Record<OfferStatus, string> = {
  pending_buyer: "Menunggu Buyer",
  accepted: "Diterima",
  rejected: "Ditolak",
};

export function statusColor(status: RequestStatus): string {
  switch (status) {
    case "pending_analysis":
      return "bg-amber-100 text-amber-800";
    case "offered":
      return "bg-sky-100 text-sky-800";
    case "processing":
      return "bg-violet-100 text-violet-800";
    case "shipped":
      return "bg-indigo-100 text-indigo-800";
    case "completed":
      return "bg-emerald-100 text-emerald-800";
  }
}

export function formatMoney(amount: number, currency = "USD") {
  return new Intl.NumberFormat("en-US", {
    style: "currency",
    currency,
    maximumFractionDigits: 0,
  }).format(amount);
}

export function formatDate(iso: string) {
  return new Date(iso).toLocaleDateString("id-ID", {
    day: "numeric",
    month: "short",
    year: "numeric",
  });
}
