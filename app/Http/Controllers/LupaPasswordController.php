<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;

class LupaPasswordController extends Controller
{

    public function formEmail()
    {
        return view('admin/LupaPassword');
    }

    public function kirimLink(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email'    => 'Format email tidak valid.',
        ]);

        $email = strtolower(trim($request->input('email')));

        Password::sendResetLink(['email' => $email]);

        return back()->with(
            'status',
            'Jika email tersebut terdaftar, link reset password sudah dikirim. Silakan cek inbox atau folder spam.'
        );
    }

    public function formReset(Request $request, string $token)
    {
        return view('admin/ResetPassword', [
            'token' => $token,
            'email' => $request->query('email'),
        ]);
    }

    public function reset(Request $request)
    {
        $request->validate([
            'token'    => ['required'],
            'email'    => ['required', 'email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'email.required'     => 'Email wajib diisi.',
            'email.email'        => 'Format email tidak valid.',
            'password.required'  => 'Password baru wajib diisi.',
            'password.min'       => 'Password baru minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $status = Password::reset(
            [
                'email'                 => strtolower(trim($request->input('email'))),
                'password'              => $request->input('password'),
                'password_confirmation' => $request->input('password_confirmation'),
                'token'                 => $request->input('token'),
            ],
            function (Admin $user, string $password) {
                $user->forceFill(['password' => $password])->save();

                event(new PasswordReset($user));
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return redirect()->route('login')
                ->with('status', 'Password berhasil diganti. Silakan login dengan password baru.');
        }

        return back()
            ->withInput($request->only('email'))
            ->with('error', 'Link reset tidak valid atau sudah kedaluwarsa. Silakan minta link baru.');
    }
}
