"use client";

import { useState } from "react";
import Link from "next/link";
import { useRouter } from "next/navigation";
import { z } from "zod";

import { Button } from "@/components/ui/button";
import { Input } from "@/components/ui/input";
import { authClient } from "@/lib/auth-client";

const registerSchema = z
  .object({
    name: z.string().trim().min(1, "Nama lengkap wajib diisi."),
    email: z.string().email("Format email tidak valid."),
    password: z.string().min(8, "Kata sandi minimal 8 karakter."),
    confirm: z.string(),
  })
  .refine((data) => data.password === data.confirm, {
    message: "Konfirmasi kata sandi tidak sama.",
    path: ["confirm"],
  });

export function RegisterForm() {
  const router = useRouter();
  const [step, setStep] = useState<1 | 2>(1);
  const [name, setName] = useState("");
  const [email, setEmail] = useState("");
  const [password, setPassword] = useState("");
  const [confirm, setConfirm] = useState("");
  const [otp, setOtp] = useState("");
  const [error, setError] = useState<string | null>(null);
  const [notice, setNotice] = useState<string | null>(null);
  const [pending, setPending] = useState(false);

  async function onRegister(event: React.FormEvent) {
    event.preventDefault();
    setError(null);
    setNotice(null);
    const parsed = registerSchema.safeParse({ name, email, password, confirm });
    if (!parsed.success) {
      setError(parsed.error.issues[0]?.message ?? "Periksa data Anda.");
      return;
    }

    setPending(true);
    const { error: signUpError } = await authClient.signUp.email({
      name: parsed.data.name,
      email: parsed.data.email,
      password: parsed.data.password,
    });
    if (signUpError) {
      setPending(false);
      setError(signUpError.message || "Gagal mendaftar.");
      return;
    }

    const { error: otpError } = await authClient.emailOtp.sendVerificationOtp({
      email: parsed.data.email,
      type: "email-verification",
    });
    setPending(false);
    if (otpError) {
      setError(otpError.message || "Gagal mengirim kode verifikasi.");
      return;
    }
    setEmail(parsed.data.email);
    setStep(2);
    setNotice("Kode 6 digit sudah dikirim ke email Anda.");
  }

  async function resend() {
    setError(null);
    setPending(true);
    const { error: resendError } = await authClient.emailOtp.sendVerificationOtp({
      email,
      type: "email-verification",
    });
    setPending(false);
    setNotice(
      resendError
        ? null
        : "Kode baru sudah dikirim. Kode sebelumnya tidak berlaku.",
    );
    if (resendError) setError("Gagal mengirim ulang kode.");
  }

  async function onVerify(event: React.FormEvent) {
    event.preventDefault();
    setError(null);
    setPending(true);
    const { error: verifyError } = await authClient.emailOtp.verifyEmail({
      email,
      otp,
    });
    if (verifyError) {
      setPending(false);
      setError(verifyError.message || "Kode verifikasi salah.");
      return;
    }

    const { error: signInError } = await authClient.signIn.email({
      email,
      password,
    });
    setPending(false);
    if (signInError) {
      setError("Email terverifikasi. Silakan masuk.");
      router.push("/login");
      return;
    }
    router.push("/");
    router.refresh();
  }

  if (step === 2) {
    return (
      <form onSubmit={onVerify} className="space-y-4">
        <p className="text-sm text-muted-foreground">
          Masukkan kode 6 digit yang dikirim ke <strong>{email}</strong>.
        </p>
        <div>
          <label htmlFor="otp" className="text-sm font-medium">
            Kode verifikasi
          </label>
          <Input
            id="otp"
            inputMode="numeric"
            autoComplete="one-time-code"
            maxLength={6}
            required
            value={otp}
            onChange={(event) =>
              setOtp(event.target.value.replace(/\D/g, "").slice(0, 6))
            }
            className="mt-1.5 font-mono tracking-[0.4em]"
          />
        </div>
        {notice ? <p className="text-sm text-accent-foreground">{notice}</p> : null}
        {error ? <p className="text-sm text-destructive">{error}</p> : null}
        <Button type="submit" disabled={pending} className="w-full rounded-full">
          {pending ? "Memverifikasi…" : "Verifikasi"}
        </Button>
        <div className="flex items-center justify-between text-sm text-muted-foreground">
          <button
            type="button"
            onClick={resend}
            disabled={pending}
            className="hover:text-foreground"
          >
            Kirim ulang kode
          </button>
          <Link href="/login" className="hover:text-foreground">
            Kembali ke masuk
          </Link>
        </div>
      </form>
    );
  }

  return (
    <form onSubmit={onRegister} className="space-y-4">
      <div>
        <label htmlFor="name" className="text-sm font-medium">
          Nama lengkap
        </label>
        <Input
          id="name"
          autoComplete="name"
          required
          value={name}
          onChange={(event) => setName(event.target.value)}
          className="mt-1.5"
        />
      </div>
      <div>
        <label htmlFor="email" className="text-sm font-medium">
          Email
        </label>
        <Input
          id="email"
          type="email"
          autoComplete="email"
          required
          value={email}
          onChange={(event) => setEmail(event.target.value)}
          className="mt-1.5"
        />
      </div>
      <div>
        <label htmlFor="password" className="text-sm font-medium">
          Kata sandi
        </label>
        <Input
          id="password"
          type="password"
          autoComplete="new-password"
          required
          value={password}
          onChange={(event) => setPassword(event.target.value)}
          className="mt-1.5"
        />
      </div>
      <div>
        <label htmlFor="confirm" className="text-sm font-medium">
          Konfirmasi kata sandi
        </label>
        <Input
          id="confirm"
          type="password"
          autoComplete="new-password"
          required
          value={confirm}
          onChange={(event) => setConfirm(event.target.value)}
          className="mt-1.5"
        />
      </div>

      {error ? <p className="text-sm text-destructive">{error}</p> : null}

      <Button type="submit" disabled={pending} className="w-full rounded-full">
        {pending ? "Mendaftar…" : "Daftar"}
      </Button>
      <p className="text-sm text-muted-foreground">
        Sudah punya akun?{" "}
        <Link href="/login" className="text-foreground hover:text-primary">
          Masuk
        </Link>
      </p>
    </form>
  );
}
