import { AuthShell } from "@/components/auth/AuthShell";
import { RegisterForm } from "@/components/auth/RegisterForm";

export default function RegisterPage() {
  return (
    <AuthShell
      title="Daftar"
      description="Buat akun dengan nama lengkap dan email aktif. Kami akan mengirim kode verifikasi 6 digit."
    >
      <RegisterForm />
    </AuthShell>
  );
}
