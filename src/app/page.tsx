import Image from "next/image";
import Link from "next/link";

export default function HomePage() {
  return (
    <div className="space-y-16 sm:space-y-24">
      {/* Hero */}
      <section className="relative overflow-hidden rounded-[1.75rem] shadow-[0_25px_60px_-20px_rgba(11,31,51,0.45)] animate-rise">
        <div className="relative min-h-[520px] sm:min-h-[620px]">
          <Image
            src="/images/gambardashboard.jpg"
            alt="International shipping containers"
            fill
            priority
            className="object-cover object-center"
            sizes="(max-width: 1200px) 100vw, 1152px"
          />
          <div className="absolute inset-0 bg-gradient-to-r from-[#0b1f33]/92 via-[#0b1f33]/72 to-[#0b1f33]/30" />
          <div className="absolute inset-0 bg-gradient-to-t from-[#0b1f33]/75 via-transparent to-transparent" />

          <div className="relative z-10 flex h-full min-h-[520px] sm:min-h-[620px] flex-col justify-center px-6 py-14 sm:px-12 lg:px-16">
            <p className="mb-4 inline-flex w-fit items-center gap-2 rounded-full border border-white/20 bg-white/10 px-3 py-1 text-xs font-medium text-teal-100 backdrop-blur-sm animate-rise-delay-1">
              <span className="h-1.5 w-1.5 rounded-full bg-teal-300 animate-pulse" />
              Global trade · Buyer &amp; Supplier
            </p>

            <h1 className="font-display max-w-xl text-4xl font-extrabold leading-[1.05] tracking-tight text-white sm:text-5xl lg:text-6xl animate-rise-delay-1">
              Exporetrade
            </h1>
            <p className="mt-4 max-w-lg text-lg font-semibold text-teal-50 sm:text-2xl animate-rise-delay-2">
              Your Global Product Sourcing Partner
            </p>
            <p className="mt-4 max-w-lg text-sm leading-relaxed text-slate-200/95 sm:text-base animate-rise-delay-2">
              Platform sourcing untuk buyer dan supplier. Ajukan kebutuhan
              produk, kirim penawaran, dan kelola proses hingga pengiriman —
              semuanya dalam satu tempat.
            </p>

            <div className="mt-8 flex flex-wrap gap-3 animate-rise-delay-3">
              <Link
                href="/requests/new"
                className="rounded-xl bg-teal-500 px-6 py-3.5 text-sm font-bold text-white shadow-lg shadow-teal-900/30 transition hover:bg-teal-400 hover:scale-[1.02]"
              >
                Ajukan sebagai Buyer
              </Link>
              <Link
                href="/requests"
                className="rounded-xl border border-white/30 bg-white/10 px-6 py-3.5 text-sm font-bold text-white backdrop-blur-sm transition hover:bg-white/20"
              >
                Jelajahi Permintaan
              </Link>
              <Link
                href="/suppliers/new"
                className="rounded-xl border border-teal-300/40 bg-teal-500/20 px-6 py-3.5 text-sm font-bold text-teal-50 backdrop-blur-sm transition hover:bg-teal-500/35"
              >
                Daftar sebagai Supplier
              </Link>
            </div>
          </div>
        </div>
      </section>

      {/* How it works */}
      <section className="space-y-6">
        <div className="max-w-2xl">
          <h2 className="font-display text-2xl font-bold text-slate-900 sm:text-3xl">
            Cara kerja
          </h2>
          <p className="mt-2 text-sm text-slate-600 sm:text-base">
            Tidak perlu akun. Langsung pilih peran sesuai kebutuhan Anda.
          </p>
        </div>

        <div className="grid gap-5 sm:grid-cols-3">
          {[
            {
              step: "01",
              title: "Buyer mengajukan",
              desc: "Isi spesifikasi, quantity, dan destinasi. Permintaan langsung tampil di board terbuka.",
              href: "/requests/new",
              cta: "Ajukan produk",
            },
            {
              step: "02",
              title: "Supplier menawar",
              desc: "Lihat permintaan terbuka, kirim harga dan detail penawaran dari sisi supplier.",
              href: "/requests",
              cta: "Lihat permintaan",
            },
            {
              step: "03",
              title: "Deal & pengiriman",
              desc: "Buyer terima offer. Supplier update tracking. Buyer konfirmasi penerimaan.",
              href: "/suppliers",
              cta: "Lihat supplier",
            },
          ].map((f, i) => (
            <article
              key={f.step}
              className={`card flex flex-col p-6 transition hover:-translate-y-1 hover:border-teal-200 hover:shadow-[0_16px_40px_rgba(13,148,136,0.12)] ${
                i === 0
                  ? "animate-rise"
                  : i === 1
                    ? "animate-rise-delay-1"
                    : "animate-rise-delay-2"
              }`}
            >
              <span className="font-display text-3xl font-bold text-teal-600/25">
                {f.step}
              </span>
              <h3 className="font-display mt-2 text-lg font-semibold text-slate-900">
                {f.title}
              </h3>
              <p className="mt-2 flex-1 text-sm leading-relaxed text-slate-600">
                {f.desc}
              </p>
              <Link
                href={f.href}
                className="mt-5 text-sm font-semibold text-teal-700 hover:underline"
              >
                {f.cta} →
              </Link>
            </article>
          ))}
        </div>
      </section>

      {/* Quick links */}
      <section className="card overflow-hidden">
        <div className="grid sm:grid-cols-2">
          <div className="border-b border-slate-100 bg-gradient-to-br from-teal-50 to-white p-8 sm:border-b-0 sm:border-r">
            <h3 className="font-display text-xl font-bold text-slate-900">
              Untuk Buyer
            </h3>
            <p className="mt-2 text-sm text-slate-600">
              Publikasikan kebutuhan produk dan terima penawaran dari supplier.
            </p>
            <Link href="/requests/new" className="btn-primary mt-5 inline-flex">
              Mulai sekarang
            </Link>
          </div>
          <div className="bg-gradient-to-br from-slate-50 to-white p-8">
            <h3 className="font-display text-xl font-bold text-slate-900">
              Untuk Supplier
            </h3>
            <p className="mt-2 text-sm text-slate-600">
              Tampilkan profil bisnis Anda dan tawarkan penawaran ke permintaan
              aktif.
            </p>
            <Link
              href="/suppliers/new"
              className="btn-secondary mt-5 inline-flex"
            >
              Buat profil supplier
            </Link>
          </div>
        </div>
      </section>
    </div>
  );
}
