# Exporetrade

Platform sourcing produk global (buyer & supplier) — **Next.js**.

## Fitur

- Tanpa login: siapa saja bisa jadi **buyer** (ajukan request) dan **supplier** (kirim penawaran / daftar profil)
- Board permintaan terbuka
- Alur: request → offer → accept → shipping → selesai
- Data tersimpan di browser (localStorage)

## Jalankan lokal

```bash
npm install
npm run dev
```

Buka [http://localhost:3000](http://localhost:3000)

## Deploy ke Vercel

1. Import repo `Exporetrade` di [vercel.com](https://vercel.com)
2. Framework Preset: **Next.js** (auto)
3. Root Directory: kosong / `.` (repo root)
4. Build Command: `npm run build` · Install: `npm install`
5. Deploy — **tidak perlu** Environment Variables / database

## Routes utama

| Path | Fungsi |
|------|--------|
| `/` | Home |
| `/requests` | Board permintaan |
| `/requests/new` | Ajukan sebagai buyer |
| `/suppliers` | Jaringan supplier |
| `/suppliers/new` | Daftar sebagai supplier |
