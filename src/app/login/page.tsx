import { AuthShell } from "@/components/auth/AuthShell";
import { LoginForm } from "@/components/auth/LoginForm";

export default async function LoginPage({
  searchParams,
}: {
  searchParams: Promise<{ next?: string | string[] }>;
}) {
  const params = await searchParams;
  const next = Array.isArray(params.next) ? params.next[0] : params.next;

  return (
    <AuthShell
      title="Masuk"
      description="Masuk untuk mengajukan dan memantau tiket dukungan Anda."
    >
      <LoginForm next={next} />
    </AuthShell>
  );
}
