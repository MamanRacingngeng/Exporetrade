"use client";

import {
  createContext,
  useCallback,
  useContext,
  useEffect,
  useState,
  type ReactNode,
} from "react";
import {
  SEED_FULFILLMENTS,
  SEED_OFFERS,
  SEED_REQUESTS,
  SEED_SUPPLIERS,
} from "./seed";
import type { Fulfillment, Offer, ProductRequest, Supplier } from "./types";

const STORAGE_KEY = "exporetrade-v2";

interface StoreData {
  guestId: string;
  displayName: string;
  requests: ProductRequest[];
  offers: Offer[];
  fulfillments: Fulfillment[];
  suppliers: Supplier[];
}

interface AppStore extends StoreData {
  ready: boolean;
  setDisplayName: (name: string) => void;
  createRequest: (
    data: Omit<ProductRequest, "id" | "buyerId" | "status" | "createdAt">
  ) => ProductRequest;
  createOffer: (payload: {
    requestId: string;
    supplierName: string;
    totalPrice: number;
    currency: string;
    offerDetails: string;
  }) => Offer | null;
  respondOffer: (offerId: string, accept: boolean) => void;
  updateFulfillment: (
    requestId: string,
    data: {
      shippingProvider: string;
      trackingNumber: string;
      status: Fulfillment["status"];
    }
  ) => void;
  confirmReceipt: (requestId: string) => void;
  createSupplier: (
    data: Omit<Supplier, "id" | "ownerId" | "isFeatured">
  ) => Supplier;
}

const StoreContext = createContext<AppStore | null>(null);

function uid(prefix: string) {
  return `${prefix}-${Math.random().toString(36).slice(2, 9)}`;
}

function defaultData(): StoreData {
  return {
    guestId: uid("guest"),
    displayName: "",
    requests: SEED_REQUESTS,
    offers: SEED_OFFERS,
    fulfillments: SEED_FULFILLMENTS,
    suppliers: SEED_SUPPLIERS,
  };
}

export function StoreProvider({ children }: { children: ReactNode }) {
  const [data, setData] = useState<StoreData>(defaultData);
  const [ready, setReady] = useState(false);

  useEffect(() => {
    try {
      const raw = localStorage.getItem(STORAGE_KEY);
      if (raw) {
        const parsed = JSON.parse(raw) as Partial<StoreData>;
        setData({
          ...defaultData(),
          ...parsed,
          guestId: parsed.guestId || uid("guest"),
        });
      } else {
        const fresh = defaultData();
        setData(fresh);
        localStorage.setItem(STORAGE_KEY, JSON.stringify(fresh));
      }
    } catch {
      /* ignore */
    }
    setReady(true);
  }, []);

  useEffect(() => {
    if (!ready) return;
    localStorage.setItem(STORAGE_KEY, JSON.stringify(data));
  }, [data, ready]);

  const setDisplayName = useCallback((name: string) => {
    setData((prev) => ({ ...prev, displayName: name }));
  }, []);

  const createRequest = useCallback(
    (
      input: Omit<ProductRequest, "id" | "buyerId" | "status" | "createdAt">
    ) => {
      const req: ProductRequest = {
        ...input,
        id: uid("r"),
        buyerId: data.guestId,
        status: "pending_analysis",
        createdAt: new Date().toISOString(),
      };
      setData((prev) => ({
        ...prev,
        displayName: input.buyerName || prev.displayName,
        requests: [req, ...prev.requests],
      }));
      return req;
    },
    [data.guestId]
  );

  const createOffer = useCallback(
    (payload: {
      requestId: string;
      supplierName: string;
      totalPrice: number;
      currency: string;
      offerDetails: string;
    }) => {
      const offer: Offer = {
        id: uid("o"),
        requestId: payload.requestId,
        supplierId: data.guestId,
        supplierName: payload.supplierName,
        totalPrice: payload.totalPrice,
        currency: payload.currency,
        offerDetails: payload.offerDetails,
        status: "pending_buyer",
        sentAt: new Date().toISOString(),
      };
      setData((prev) => ({
        ...prev,
        offers: [...prev.offers, offer],
        requests: prev.requests.map((r) =>
          r.id === payload.requestId ? { ...r, status: "offered" } : r
        ),
      }));
      return offer;
    },
    [data.guestId]
  );

  const respondOffer = useCallback((offerId: string, accept: boolean) => {
    setData((prev) => {
      const offer = prev.offers.find((o) => o.id === offerId);
      if (!offer || offer.status !== "pending_buyer") return prev;

      const now = new Date().toISOString();
      const offers = prev.offers.map((o) =>
        o.id === offerId
          ? {
              ...o,
              status: (accept ? "accepted" : "rejected") as Offer["status"],
              respondedAt: now,
            }
          : o.id !== offerId &&
              o.requestId === offer.requestId &&
              o.status === "pending_buyer" &&
              accept
            ? { ...o, status: "rejected" as const, respondedAt: now }
            : o
      );

      if (!accept) {
        const stillPending = offers.some(
          (o) =>
            o.requestId === offer.requestId && o.status === "pending_buyer"
        );
        return {
          ...prev,
          offers,
          requests: prev.requests.map((r) =>
            r.id === offer.requestId
              ? {
                  ...r,
                  status: stillPending ? "offered" : "pending_analysis",
                }
              : r
          ),
        };
      }

      const fulfillment: Fulfillment = {
        id: uid("f"),
        requestId: offer.requestId,
        offerId: offer.id,
        status: "processing",
      };

      return {
        ...prev,
        offers,
        fulfillments: [...prev.fulfillments, fulfillment],
        requests: prev.requests.map((r) =>
          r.id === offer.requestId ? { ...r, status: "processing" } : r
        ),
      };
    });
  }, []);

  const updateFulfillment = useCallback(
    (
      requestId: string,
      payload: {
        shippingProvider: string;
        trackingNumber: string;
        status: Fulfillment["status"];
      }
    ) => {
      setData((prev) => {
        const fulfillments = prev.fulfillments.map((f) => {
          if (f.requestId !== requestId) return f;
          return {
            ...f,
            shippingProvider: payload.shippingProvider,
            trackingNumber: payload.trackingNumber,
            status: payload.status,
            shippedAt:
              payload.status === "shipped" || payload.status === "delivered"
                ? f.shippedAt ?? new Date().toISOString()
                : f.shippedAt,
          };
        });

        let requestStatus: ProductRequest["status"] = "processing";
        if (payload.status === "shipped" || payload.status === "delivered") {
          requestStatus = "shipped";
        }
        if (payload.status === "completed") requestStatus = "completed";

        return {
          ...prev,
          fulfillments,
          requests: prev.requests.map((r) =>
            r.id === requestId ? { ...r, status: requestStatus } : r
          ),
        };
      });
    },
    []
  );

  const confirmReceipt = useCallback((requestId: string) => {
    setData((prev) => ({
      ...prev,
      fulfillments: prev.fulfillments.map((f) =>
        f.requestId === requestId
          ? {
              ...f,
              status: "completed",
              buyerConfirmedAt: new Date().toISOString(),
            }
          : f
      ),
      requests: prev.requests.map((r) =>
        r.id === requestId ? { ...r, status: "completed" } : r
      ),
    }));
  }, []);

  const createSupplier = useCallback(
    (input: Omit<Supplier, "id" | "ownerId" | "isFeatured">) => {
      const supplier: Supplier = {
        ...input,
        id: uid("s"),
        ownerId: data.guestId,
        isFeatured: false,
      };
      setData((prev) => ({
        ...prev,
        displayName: input.contactPerson || prev.displayName,
        suppliers: [supplier, ...prev.suppliers],
      }));
      return supplier;
    },
    [data.guestId]
  );

  const value: AppStore = {
    ...data,
    ready,
    setDisplayName,
    createRequest,
    createOffer,
    respondOffer,
    updateFulfillment,
    confirmReceipt,
    createSupplier,
  };

  return (
    <StoreContext.Provider value={value}>{children}</StoreContext.Provider>
  );
}

export function useStore() {
  const ctx = useContext(StoreContext);
  if (!ctx) throw new Error("useStore must be used within StoreProvider");
  return ctx;
}
