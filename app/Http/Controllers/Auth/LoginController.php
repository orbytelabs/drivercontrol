<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Http\Controllers\MailModelsController;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    // */

    // use AuthenticatesUsers;

    // /**
    //  * Where to redirect users after login.
    //  *
    //  * @var string
    //  */
    // protected $redirectTo = RouteServiceProvider::HOME;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    // public function __construct()
    // {
        
    // }

    public function __construct()
    {
        // $this->mail_model = new MailModelsController() ;
    }

    public static function login(){

        if (Auth::check())
        {
            return redirect()->route('dashboard');
        }
        
        return view('auth.login');
    }

    public function authenticate(Request $request)
    {

        if (Auth::check())
        {
            return 'Usuario logado';
        }

        $request->validate([
            'email' => ['required'],
            'password' => ['required'],
        ]);

        $password = $request->password;
        $email = $request->email;

        $User = User::where('email', $email)->first();

        if(!$User)
            return abort(401 , 'Credenciais inválidas.');

        if($User->is_active == 3){
            
            // $this->mail_model->sendEmail($User->user_email,$User->id_user, 5, $data = array());

            return abort(404 , 'Usuario bloqueado por excesso de tentativas.');

        }

        if($User->is_active == 0){
            
            // $this->mail_model->sendEmail($User->user_email,$User->id_user, 5, $data = array());

            return abort(404 , 'Usuario bloqueado por excesso de tentativas.');
        }

        if (Auth::attempt(['email' => $email, 'password' => $password, 'deleted_at' => null])) {
            // resetando as tentativas.
            $User->user_attempts = 0;
            $User->save();

            return 'Sucesso!';
        }
        
        // aumentando o numero de tentativas
        $User->user_attempts = $User->user_attempts + 1;


        if($User->user_attempts >= 5)
        {
            $User->is_active = 3;
            $token_gerado = strtoupper(substr(bin2hex(random_bytes(16)), 1));
            $User->user_verify_token = $token_gerado;
            $User->save();
            
            // $this->mail_model->sendEmail($User->user_email,$User->id_user, 5, $data = array());

            return abort(404 , 'Usuario bloqueado por excesso de tentativas. Foi enviado uma e-mail de recuperação de senha para reaver seu acessso!');
        }

        $User->save();

            return abort(404 , 'Credenciais inválidas. Tentativas: '. $User->user_attempts . ' de 5');
    }

    public function logout(Request $request){
        Auth::logout();
 
        $request->session()->invalidate();
     
        $request->session()->regenerateToken();
     
        return redirect('/login');
    }
}
