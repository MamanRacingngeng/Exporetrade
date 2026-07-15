import type { RequestStatus } from "@/lib/types";
import { REQUEST_STATUS_LABEL, statusColor } from "@/lib/status";

export function StatusBadge({ status }: { status: RequestStatus }) {
  return (
    <span
      className={`inline-flex rounded-full px-2.5 py-1 text-xs font-semibold ${statusColor(status)}`}
    >
      {REQUEST_STATUS_LABEL[status]}
    </span>
  );
}
