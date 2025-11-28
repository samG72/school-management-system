<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Hash;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Exception;

class AuthController extends Controller
{
    use ApiResponseTrait, ValidatesRequests;
    
    public function register(Request $request) : Response
    {
        $rules = [
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8'],
            'role'     => ['required', 'string', 'exists:roles,name'],
        ];
        $this->validate($request, $rules);
        $data = $request->only(['name', 'email', 'password', 'role']);

        try {
            $user = User::create([
                'name'     => $data['name'],
                'email'    => $data['email'],
                'password' => Hash::make($data['password']),
            ]);

            $role = Role::where('name', $data['role'])->first();
            if ($role) {
                $user->roles()->syncWithoutDetaching([$role->id]);
            }

            return $this->responseArray($user,__('messages.20011'),20011);
        } catch (Exception $e) {
            // Log + return generic error JSON
            Log::error('User registration failed: ' . $e->getMessage());
            return $this->responseErrorInternal(__('messages.30001'),30001);
        }
    }

    public function login(Request $request) : Response
    {
        $rules = [
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
        ];
        $this->validate($request, $rules);

        try {
            // Extract credentials
            $credentials = $request->only('email', 'password');

            // Laravel Auth attempt
            if (!Auth::attempt($credentials)) {
                return $this->responseErrorUnauthorized(__('messages.30006'), 30006);
            }

            /** @var \App\Models\User $user */
            $user = Auth::user();

            // Create Sanctum token
            $token = $user->createToken('spa-token')->plainTextToken;

            return $this->responseArray([
                'user'  => $user,
                'token' => $token,
            ], __('messages.20021'), 20021);

        } catch (Exception $e) {

            // Log with full context
            Log::channel('daily_userlogin')->error('Login exception', [
                'error'   => $e->getMessage(),
                'trace'   => $e->getTraceAsString(),
                'email'   => $request->email ?? null,
                'ip'      => $request->ip(),
                'agent'   => $request->header('User-Agent'),
            ]);

            return $this->responseErrorInternal(__('messages.30001'), 30001);
        }
    }

    public function me(Request $request) : Response
    {
        return $this->responseArray($request->user(),__('messages.20013'),20013);
    }

    public function logout(Request $request): Response
    {
        try {
            $user = $request->user();

            // In case route is hit without auth middleware
            if (! $user) {
                return $this->responseErrorUnauthorized(__('messages.30006'), 30006);
            }

            $token = $user->currentAccessToken();

            if ($token) {
                $token->delete();
            }

            return $this->responseSuccess(__('messages.20006'), 20006);

        } catch (Exception $e) {
            // If you have logging logic/trait, you can plug it here
            Log::error('User logout failed', [
                'message' => $e->getMessage(),
                'user_id' => optional($request->user())->id,
                'ip'      => $request->ip(),
            ]);

            return $this->responseErrorInternal(__('messages.30001'), 30001);
        }
    }
}
