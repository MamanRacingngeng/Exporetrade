import type { Fulfillment, Offer, ProductRequest, Supplier } from "./types";

export const SEED_SUPPLIERS: Supplier[] = [
  {
    id: "s1",
    ownerId: "seed",
    companyName: "Nusantara Export Co.",
    country: "Indonesia",
    contactPerson: "Andi Pratama",
    phone: "+62 812-3456-7890",
    notes: "Spesialis produk pertanian dan makanan olahan.",
    isFeatured: true,
    specialty: "Agriculture & Food",
  },
  {
    id: "s2",
    ownerId: "seed",
    companyName: "Pacific Cargo Partners",
    country: "Singapore",
    contactPerson: "Mei Ling",
    phone: "+65 8123 4567",
    notes: "Jaringan logistik Asia-Pasifik untuk barang industri.",
    isFeatured: true,
    specialty: "Logistics & Freight",
  },
  {
    id: "s3",
    ownerId: "seed",
    companyName: "Jade Manufacturing Ltd.",
    country: "China",
    contactPerson: "Wei Chen",
    phone: "+86 138 0000 1122",
    notes: "OEM/ODM elektronik konsumen dan komponen.",
    isFeatured: false,
    specialty: "Electronics OEM",
  },
  {
    id: "s4",
    ownerId: "seed",
    companyName: "Sahara Textiles",
    country: "India",
    contactPerson: "Priya Sharma",
    phone: "+91 98765 43210",
    notes: "Tekstil, garmen, dan bahan baku kain.",
    isFeatured: false,
    specialty: "Textiles",
  },
];

export const SEED_REQUESTS: ProductRequest[] = [
  {
    id: "r1",
    buyerId: "seed-buyer",
    buyerName: "PT Horizon Import",
    productName: "Organic Coconut Oil",
    specification: "Virgin cold-pressed, 20L drums, food grade",
    quantity: "500 drums",
    destinationCountry: "Netherlands",
    deadline: "2026-09-15",
    additionalNotes: "Butuh sertifikat organik EU.",
    status: "pending_analysis",
    createdAt: "2026-07-01T08:00:00.000Z",
  },
  {
    id: "r2",
    buyerId: "seed-buyer",
    buyerName: "Greenbuild Co.",
    productName: "Bamboo Flooring Panels",
    specification: "Strand woven, 14mm, natural finish",
    quantity: "2,000 m²",
    destinationCountry: "Australia",
    deadline: "2026-08-30",
    additionalNotes: "Pengiriman ke Melbourne preferred.",
    status: "offered",
    createdAt: "2026-06-20T10:30:00.000Z",
  },
];

export const SEED_OFFERS: Offer[] = [
  {
    id: "o1",
    requestId: "r2",
    supplierId: "s1",
    supplierName: "Nusantara Export Co.",
    totalPrice: 28500,
    currency: "USD",
    offerDetails:
      "Termasuk packing export, FOB Surabaya. Lead time 4–5 minggu setelah PO.",
    status: "pending_buyer",
    sentAt: "2026-06-25T14:00:00.000Z",
  },
];

export const SEED_FULFILLMENTS: Fulfillment[] = [];
