export type RequestStatus =
  | "pending_analysis"
  | "offered"
  | "processing"
  | "shipped"
  | "completed";

export type OfferStatus = "pending_buyer" | "accepted" | "rejected";

export type FulfillmentStatus =
  | "processing"
  | "shipped"
  | "delivered"
  | "completed";

export interface ProductRequest {
  id: string;
  buyerId: string;
  buyerName: string;
  productName: string;
  specification: string;
  quantity: string;
  destinationCountry: string;
  deadline: string;
  additionalNotes: string;
  status: RequestStatus;
  createdAt: string;
}

export interface Offer {
  id: string;
  requestId: string;
  supplierId: string;
  supplierName: string;
  totalPrice: number;
  currency: string;
  offerDetails: string;
  status: OfferStatus;
  sentAt: string;
  respondedAt?: string;
}

export interface Fulfillment {
  id: string;
  requestId: string;
  offerId: string;
  status: FulfillmentStatus;
  shippingProvider?: string;
  trackingNumber?: string;
  shippedAt?: string;
  buyerConfirmedAt?: string;
}

export interface Supplier {
  id: string;
  ownerId: string;
  companyName: string;
  country: string;
  contactPerson: string;
  phone: string;
  notes: string;
  isFeatured: boolean;
  specialty: string;
}
