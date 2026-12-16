<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserSession;
use App\Services\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthModuleController extends Controller
{
    public function index(Request $request)
    {
        $sessions = collect();

        if (Auth::check()) {
            $currentToken = $request->session()->get('inventory_session_token');
            $sessions = UserSession::where('user_id', Auth::id())
                ->where('is_active', true)
                ->orderByDesc('last_activity_at')
                ->get()
                ->map(function ($s) use ($currentToken) {
                    $s->is_current = ($s->session_token === $currentToken);
                    return $s;
                });
        } else {
            // Tampilan contoh perangkat sesuai wireframe saat belum login
            $sessions = collect([
                (object) ['id' => 0, 'device_name' => 'Chrome - Windows', 'ip_address' => '192.168.1.8', 'last_activity_at' => now(), 'is_current' => true],
                (object) ['id' => 0, 'device_name' => 'Safari - iPhone', 'ip_address' => '10.0.0.21', 'last_activity_at' => now()->subHours(2), 'is_current' => false],
                (object) ['id' => 0, 'device_name' => 'Chrome - Android', 'ip_address' => '10.0.0.34', 'last_activity_at' => now()->subDay(), 'is_current' => false],
            ]);
        }

        return view('modules.auth.index', [
            'title' => 'Modul 1 - Login dan Autentikasi',
            'breadcrumb' => 'Beranda / Modul 1 - Login dan Autentikasi',
            'sessions' => $sessions,
            'resetToken' => $request->query('token'),
            'resetEmail' => $request->query('email'),
        ]);
    }

    public function login(Request $request)
    {
        $request->validate([
            'login' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $loginInput = trim($request->input('login'));
        $user = User::where('username', $loginInput)
            ->orWhere('email', $loginInput)
            ->first();

        if ($user && $user->status !== 'Aktif') {
            return back()->withInput()->with('error', 'Akun tidak aktif. Hubungi Administrator.');
        }

        if ($user && $user->locked_until && now()->lt($user->locked_until)) {
            $sisaMenit = now()->diffInMinutes($user->locked_until) + 1;
            return back()->withInput()->with('error', "Akun dikunci sementara karena 5x gagal login. Coba lagi dalam {$sisaMenit} menit.");
        }

        if ($user && Hash::check($request->input('password'), $user->password)) {
            $user->update([
                'failed_login_attempts' => 0,
                'locked_until' => null,
                'last_login_at' => now(),
            ]);

            Auth::login($user);
            $request->session()->regenerate();

            $token = Str::random(64);
            $request->session()->put('inventory_session_token', $token);

            UserSession::create([
                'user_id' => $user->id,
                'session_token' => $token,
                'device_name' => $this->detectDevice($request->userAgent()),
                'ip_address' => $request->ip(),
                'last_activity_at' => now(),
                'expires_at' => now()->addMinutes(15),
                'is_active' => true,
            ]);

            AuditLogger::record('Login', 'Login', "Pengguna {$user->username} berhasil login.", $user, $request);

            return redirect()->route('dashboard')->with('success', "Selamat datang, {$user->name}!");
        }

        if ($user) {
            $attempts = $user->failed_login_attempts + 1;
            $lockTime = $attempts >= 5 ? now()->addMinutes(15) : null;

            $user->update([
                'failed_login_attempts' => $attempts,
                'locked_until' => $lockTime,
            ]);

            AuditLogger::record(
                'Login',
                'Gagal',
                "Percobaan login gagal ke-{$attempts} untuk {$user->username}" . ($lockTime ? ' (akun dikunci sementara).' : '.'),
                $user,
                $request
            );

            if ($lockTime) {
                return back()->withInput()->with('error', 'Setelah 5 kali gagal login, akun dikunci sementara selama 15 menit.');
            }
        }

        return back()->withInput()->with('error', 'Username/Email atau Kata Sandi tidak valid.');
    }

    public function sendResetLink(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        $user = User::where('email', $request->input('email'))->first();
        if (!$user) {
            return back()->withInput()->with('error', 'Email tidak terdaftar pada sistem.');
        }

        $plainToken = Str::random(64);

        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $user->email],
            [
                'token' => Hash::make($plainToken),
                'created_at' => now(),
            ]
        );

        $resetUrl = route('auth.index', ['token' => $plainToken, 'email' => $user->email]);

        AuditLogger::record('Lupa Kata Sandi', 'Reset', "Permintaan tautan reset kata sandi untuk {$user->email}.", $user, $request);

        return back()->with('success', "Tautan reset kata sandi telah diproses untuk {$user->email}. Tautan atur ulang: {$resetUrl}");
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'token' => ['nullable', 'string'],
        ], [
            'password.min' => 'Kata sandi baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        $user = User::where('email', $request->input('email'))->first();
        if (!$user) {
            return back()->withInput()->with('error', 'Email terdaftar tidak ditemukan.');
        }

        if ($request->filled('token')) {
            $record = DB::table('password_reset_tokens')->where('email', $user->email)->first();
            if (!$record || !Hash::check($request->input('token'), $record->token)) {
                return back()->withInput()->with('error', 'Token reset kata sandi tidak valid atau sudah kedaluwarsa.');
            }
            DB::table('password_reset_tokens')->where('email', $user->email)->delete();
        }

        $user->update([
            'password' => $request->input('password'),
            'failed_login_attempts' => 0,
            'locked_until' => null,
        ]);

        AuditLogger::record('Atur Ulang Kata Sandi', 'Ubah', "Kata sandi diperbarui untuk {$user->username}.", $user, $request);

        return redirect()->route('auth.index')->with('success', 'Kata sandi baru berhasil disimpan. Silakan masuk kembali.');
    }

    public function endSession(Request $request, int $id)
    {
        if (!Auth::check()) {
            return redirect()->route('auth.index')->with('error', 'Silakan login terlebih dahulu untuk mengelola sesi aktif.');
        }

        $session = UserSession::where('user_id', Auth::id())->where('id', $id)->first();
        if (!$session) {
            return back()->with('error', 'Sesi tidak ditemukan.');
        }

        $isCurrent = ($session->session_token === $request->session()->get('inventory_session_token'));
        $session->update(['is_active' => false]);

        AuditLogger::record('Pengelolaan Sesi', 'Ubah', "Mengakhiri sesi perangkat {$session->device_name} ({$session->ip_address}).", Auth::user(), $request);

        if ($isCurrent) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return redirect()->route('auth.index')->with('success', 'Sesi perangkat ini telah diakhiri.');
        }

        return back()->with('success', 'Sesi perangkat terpilih berhasil diakhiri.');
    }

    public function logout(Request $request)
    {
        $user = Auth::user();
        $token = $request->session()->get('inventory_session_token');

        if ($token) {
            UserSession::where('session_token', $token)->update(['is_active' => false]);
        }

        if ($user) {
            AuditLogger::record('Logout', 'Logout', "Pengguna {$user->username} keluar dari sistem.", $user, $request);
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('auth.index')->with('success', 'Anda telah keluar dari aplikasi.');
    }

    public function keepAlive(Request $request)
    {
        $token = $request->session()->get('inventory_session_token');
        if ($token) {
            UserSession::where('session_token', $token)->update([
                'last_activity_at' => now(),
                'expires_at' => now()->addMinutes(15),
            ]);
        }

        return response()->json(['status' => 'ok']);
    }

    private function detectDevice(?string $userAgent): string
    {
        $ua = $userAgent ?? '';
        $browser = str_contains($ua, 'Edg') ? 'Edge'
            : (str_contains($ua, 'Chrome') ? 'Chrome'
            : (str_contains($ua, 'Safari') ? 'Safari'
            : (str_contains($ua, 'Firefox') ? 'Firefox' : 'Browser')));

        $platform = str_contains($ua, 'Windows') ? 'Windows'
            : (str_contains($ua, 'iPhone') ? 'iPhone'
            : (str_contains($ua, 'Android') ? 'Android'
            : (str_contains($ua, 'Mac') ? 'macOS' : 'Perangkat')));

        return "{$browser} - {$platform}";
    }
}