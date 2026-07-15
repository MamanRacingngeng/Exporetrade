import type { NextConfig } from "next";

const nextConfig: NextConfig = {
  async redirects() {
    return [
      { source: "/login", destination: "/", permanent: false },
      { source: "/register", destination: "/", permanent: false },
      { source: "/admin", destination: "/requests", permanent: false },
      { source: "/admin/:path*", destination: "/requests", permanent: false },
      { source: "/buyer/requests", destination: "/requests", permanent: false },
      {
        source: "/buyer/requests/:path*",
        destination: "/requests/:path*",
        permanent: false,
      },
      {
        source: "/buyer/suppliers",
        destination: "/suppliers",
        permanent: false,
      },
      {
        source: "/buyer/suppliers/:path*",
        destination: "/suppliers/:path*",
        permanent: false,
      },
    ];
  },
};

export default nextConfig;
