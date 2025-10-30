<?php

namespace App\Http\Controllers\User\Auth;

use App\Models\User;
use App\Lib\Intended;
use App\Constants\Status;
use App\Models\UserLogin;
use Illuminate\Http\Request;
use App\Models\UserPortfolio;
use App\Models\KycVerification;
use App\Models\AdminNotification;
use App\Http\Controllers\Controller;
use App\Models\ServiceProviderVideo;
use Illuminate\Support\Facades\Hash;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;
use Illuminate\Foundation\Auth\RegistersUsers;

class RegisterController extends Controller
{

    use RegistersUsers;

    public function __construct()
    {
        parent::__construct();
    }

    public function showRegistrationForm()
    {
        $pageTitle = "Register";
        Intended::identifyRoute();
        return view('Template::user.auth.register', compact('pageTitle'));
    }


    protected function validator(array $data)
    {

        $passwordValidation = Password::min(6);

        if (gs('secure_password')) {
            $passwordValidation = $passwordValidation->mixedCase()->numbers()->symbols()->uncompromised();
        }

        $agree = 'nullable';
        if (gs('agree')) {
            $agree = 'required';
        }

        $validate     = Validator::make($data, [
            'firstname' => 'required',
            'lastname'  => 'required',
            'video' => 'required|file|mimetypes:video/*',
            'email'     => 'required|string|email|unique:users',
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png',
            'document_type' => 'required',
            'document_number' => 'required',
            'document_front' => 'required|image',
            'document_back' => 'required|image',
            'password'  => ['required', 'confirmed', $passwordValidation],
            'captcha'   => 'sometimes|required',
            'agree'     => $agree
        ], [
            'firstname.required' => 'The first name field is required',
            'lastname.required' => 'The last name field is required'
        ]);

        return $validate;
    }

    public function register(Request $request)
    {
        if (!gs('registration')) {
            $notify[] = ['error', 'Registration not allowed'];
            return back()->withNotify($notify);
        }
        $this->validator($request->all())->validate();

        $request->session()->regenerateToken();

        if (!verifyCaptcha()) {
            $notify[] = ['error', 'Invalid captcha provided'];
            return back()->withNotify($notify);
        }



        event(new Registered($user = $this->create($request->all())));

        $this->guard()->login($user);

        return $this->registered($request, $user)
            ?: redirect($this->redirectPath());
    }



    protected function create(array $data)
    {
        //User Create
        $user            = new User();
        $user->email     = strtolower($data['email']);
        $user->firstname = $data['firstname'];
        $user->lastname  = $data['lastname'];
        $user->password  = Hash::make($data['password']);
        $user->kv = gs('kv') ? Status::NO : Status::YES;
        $user->ev = gs('ev') ? Status::NO : Status::YES;
        $user->sv = gs('sv') ? Status::NO : Status::YES;
        $user->ts = Status::DISABLE;
        $user->tv = Status::ENABLE;
        $user->save();

        //STORE VIDEO DURING SIGNUP

        if (request()->hasFile('video')) {
            //upload video file to storage
            $video = request()->file('video');
            $videoName = time() . '_' . $video->getClientOriginalName();
            $path = $video->storeAs('provider_videos', $videoName, 'public');

            //create record in service_provider_videos table
            ServiceProviderVideo::create([
                'user_id' => $user->id,
                'video_path' => $path,
                'status' => 'pending', // optional
            ]);
        }

        // handle image upload
        if (request()->hasFile('image')) {
            $imageName = time() . '.' . request()->image->extension();
            $path_img = getFilePath('userPortfolio');
            // create folder if missing
            if (!file_exists($path_img)) {
                mkdir($path_img, 0777, true);
            }
            request()->image->move($path_img, $imageName);
            UserPortfolio::create([
                'user_id' => $user->id,
                'image' => $imageName,
                'title' => $data['title'], // optional
                'description' => $data['description'], // optional
            ]);
        }

        // handle Kyc_Documents
        if (request()->hasFile('document_front') && request()->hasFile('document_back')) {
            // FRONT FILE
            $frontFile = request()->file('document_front');
            $frontName = time() . '_front.' . $frontFile->extension();
            $frontPath = $frontFile->storeAs('kyc_documents', $frontName, 'public');
            // BACK FILE
            $backFile = request()->file('document_back');
            $backName = time() . '_back.' . $backFile->extension();
            $backPath = $backFile->storeAs('kyc_documents', $backName, 'public');

            // Save into DB
            KycVerification::create([
                'user_id' =>  $user->id,
                'document_type' => request()->document_type,
                'document_number' => request()->document_number,
                'document_front' => $frontPath,
                'document_back' => $backPath,
                'status' => Status::KYC_PENDING
            ]);
        }

        $adminNotification            = new AdminNotification();
        $adminNotification->user_id   = $user->id;
        $adminNotification->title     = 'New member registered';
        $adminNotification->click_url = urlPath('admin.users.detail', $user->id);
        $adminNotification->save();


        //Login Log Create
        $ip        = getRealIP();
        $exist     = UserLogin::where('user_ip', $ip)->first();
        $userLogin = new UserLogin();

        if ($exist) {
            $userLogin->longitude    = $exist->longitude;
            $userLogin->latitude     = $exist->latitude;
            $userLogin->city         = $exist->city;
            $userLogin->country_code = $exist->country_code;
            $userLogin->country      = $exist->country;
        } else {
            $info                    = json_decode(json_encode(getIpInfo()), true);
            $userLogin->longitude    = @implode(',', $info['long']);
            $userLogin->latitude     = @implode(',', $info['lat']);
            $userLogin->city         = @implode(',', $info['city']);
            $userLogin->country_code = @implode(',', $info['code']);
            $userLogin->country      = @implode(',', $info['country']);
        }

        $userAgent          = osBrowser();
        $userLogin->user_id = $user->id;
        $userLogin->user_ip = $ip;

        $userLogin->browser = @$userAgent['browser'];
        $userLogin->os      = @$userAgent['os_platform'];
        $userLogin->save();


        return $user;
    }

    public function checkUser(Request $request)
    {
        $exist['data'] = false;
        $exist['type'] = null;
        if ($request->email) {
            $exist['data'] = User::where('email', $request->email)->exists();
            $exist['type'] = 'email';
            $exist['field'] = 'Email';
        }
        if ($request->mobile) {
            $exist['data'] = User::where('mobile', $request->mobile)->where('dial_code', $request->mobile_code)->exists();
            $exist['type'] = 'mobile';
            $exist['field'] = 'Mobile';
        }
        if ($request->username) {
            $exist['data'] = User::where('username', $request->username)->exists();
            $exist['type'] = 'username';
            $exist['field'] = 'Username';
        }
        return response($exist);
    }

    public function registered()
    {
        return to_route('user.home');
    }
}
