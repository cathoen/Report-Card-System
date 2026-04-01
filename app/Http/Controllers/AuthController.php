<?php

namespace App\Http\Controllers;

use App\Utils\HttpResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use app\Models\Admin;
use App\Models\Teacher;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

use function PHPUnit\Framework\returnSelf;

class AuthController extends Controller
{
    use HttpResponse;

    public function view()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $valid = Validator::make($request->all(), [
            'no_induk' => 'required|integer',
            'password' => 'required',
            'logininfo' => 'required'
        ], [
            'no_induk.required' => 'No induk harus terisi !',
            'no_induk.integer' => 'No induk harus berupa angka !',
            'password.required' => 'Password harus diisi !',
            'logininfo.required' => 'Belum memilih login sebagai apa !'
        ]);

        if ($valid->fails()) {
            return $this->error($valid->errors()->first());
        }

        if ($request->logininfo == 'admin') {
            if (Auth::guard('admin')->attempt([
                'no_induk' => $request->no_induk,
                'password' => $request->password
            ])) {
                $request->session()->regenerate();

                return $this->success('Berhasil melakukan login !', route('admin.students'));
            } else {
                return $this->error('Your credential is not valid !');
            }
        } else if ($request->logininfo == 'teacher') {
            if (Auth::guard('teacher')->attempt([
                'no_induk' => $request->no_induk,
                'password' => $request->password
            ])) {
                $request->session()->regenerate();

                return $this->success('Berhasil melakukan login !', route('teacher.home'));
            } else {
                return $this->error('Your credential is not valid');
            }
        } else {
            return $this->error('Unknown Error');
        }
    }

    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();
        Auth::guard('teacher')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
