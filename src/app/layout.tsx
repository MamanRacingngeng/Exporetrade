import type { Metadata } from "next";
import { Outfit, DM_Sans } from "next/font/google";
import "./globals.css";
import { StoreProvider } from "@/lib/store";
import { Navbar } from "@/components/Navbar";

const display = Outfit({
  variable: "--font-display",
  subsets: ["latin"],
  weight: ["500", "600", "700", "800"],
});

const body = DM_Sans({
  variable: "--font-body",
  subsets: ["latin"],
  weight: ["400", "500", "600", "700"],
});

export const metadata: Metadata = {
  title: "Exporetrade — Global Product Sourcing",
  description:
    "Platform sourcing produk global. Ajukan kebutuhan sebagai buyer atau tawarkan penawaran sebagai supplier.",
};

export default function RootLayout({
  children,
}: Readonly<{
  children: React.ReactNode;
}>) {
  return (
    <html lang="id" className={`${display.variable} ${body.variable} h-full`}>
      <body className="mesh-bg min-h-full flex flex-col antialiased">
        <StoreProvider>
          <Navbar />
          <main className="mx-auto w-full max-w-6xl flex-1 px-4 py-8 sm:px-6 sm:py-10">
            {children}
          </main>
          <footer className="border-t border-slate-200/80 py-6 text-center text-xs text-slate-400">
            © {new Date().getFullYear()} Exporetrade
          </footer>
        </StoreProvider>
      </body>
    </html>
  );
}
