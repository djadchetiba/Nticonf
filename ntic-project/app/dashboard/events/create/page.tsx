import { redirect } from "next/navigation";

export default function DashboardEventsCreateRedirect() {
  redirect("/dashboard/organizer/events/create");
}
