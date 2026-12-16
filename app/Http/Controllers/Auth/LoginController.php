<?php

namespace App\Http\Controllers\Auth;

use App\Class\ActivityLog;
use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{

    use AuthenticatesUsers;

    /* protected $redirectTo = RouteServiceProvider::HOME; */
    protected $logger;

    public function __construct()
    {
        $this->logger = new ActivityLog();
        $this->middleware('guest')->except('logout');
    }

    public function logout(Request $request)
    {
        $this->logger->log('Logout', null, 'Terminou Sessão',null);
        Auth::logout();
        
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        

        return redirect('/login', 302)->with('success', 'Logout feito com sucesso!');
    }

    protected function authenticated(Request $request, $user)
    {

        /* $role = Auth::user()->role;
        $slug = Auth::user()->slug; */

        $this->logger->log('authentication',null, 'Logado com sucesso');

        /* switch ($role) {
            case 'admin':
                return redirect()->intended('/')->with('success', 'Login feito com sucesso. Bem-vindo, ' . $user->name . '!');
                break;
            case 'departmentHead':
                return redirect()->route('profile.index')->with('success', 'Login feito com sucesso. Bem-vindo, ' . $user->name . '!');
                break;
            case 'employee':
                return redirect()->route('profile.index')->with('success', 'Login feito com sucesso. Bem-vindo, ' . $user->name . '!');
                break;
            default:
                return 403; // fallback se algo estiver errado
        } */
         return redirect()->route('profile.index')->with('success', 'Login feito com sucesso. Bem-vindo, ' . $user->name . '!');
    }
}
