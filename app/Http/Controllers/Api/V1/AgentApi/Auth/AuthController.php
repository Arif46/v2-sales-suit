<?php

namespace App\Http\Controllers\Api\V1\AgentApi\Auth;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;

class AuthController extends Controller{

	 /**
     * Create a new AuthController instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('api', ['except' => ['login']]);
        $this->guard = "api";
    }

    /**
     * Get a JWT token via given credentials.
     *
     * @param  \Illuminate\Http\Request  $request
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function login(Request $request)
    {
        $credentials = request(['email', 'password']);

        if (! $token = auth($this->guard)->attempt($credentials)) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        return $this->respondWithToken($token);
    }

    /**
     * Get the authenticated User
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function me()
    {
        $user_data = auth($this->guard)->user();
        if($user_data && $user_data->agent_info){
            if(file_exists( public_path().'/uploads/files/profile/'.$user_data->agent_info->profile_picture ) && $user_data->agent_info->profile_picture != null){
                $user_picture = asset('/uploads/files/profile').'/'.$user_data->agent_info->profile_picture;
            }else{
                $user_picture = no_img_new();
            }
        }else{
            $user_picture = no_img_new();
        }
        $user= array(
            'name' =>$user_data->name,
            'email' =>$user_data->email,
            'status' =>$user_data->status,
            'active_status' =>$user_data->active_status,
            'type' =>$user_data->type,
            'company_id' =>$user_data->company_id,
            'verified' =>$user_data->verified,
            'last_logged_timezone' =>$user_data->last_logged_timezone,
            'primary' =>$user_data->primary,
            'profile_picture' =>$user_picture
        );
        return response()->json([
            'user' => $user
        ]);
    }

    /**
     * Log the user out (Invalidate the token)
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function logout()
    {
        auth($this->guard)->logout();

        return response()->json(['message' => 'Successfully logged out']);
    }

    /**
     * Refresh a token.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function refresh()
    {
        if (! $token = auth($this->guard)->refresh()) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        return $this->respondWithToken($token);
    }

    /**
     * Get the token array structure.
     *
     * @param  string $token
     *
     * @return \Illuminate\Http\JsonResponse
     */
    protected function respondWithToken($token)
    {
        $user_data = auth($this->guard)->user();
        if($user_data && $user_data->agent_info){
            if(file_exists( public_path().'/uploads/files/profile/'.$user_data->agent_info->profile_picture ) && $user_data->agent_info->profile_picture != null){
                $user_picture = asset('/uploads/files/profile').'/'.$user_data->agent_info->profile_picture;
            }else{
                $user_picture = no_img_new();
            }
        }else{
            $user_picture = no_img_new();
        }
        $user= array(
            'name' =>$user_data->name,
            'email' =>$user_data->email,
            'status' =>$user_data->status,
            'active_status' =>$user_data->active_status,
            'type' =>$user_data->type,
            'company_id' =>$user_data->company_id,
            'verified' =>$user_data->verified,
            'last_logged_timezone' =>$user_data->last_logged_timezone,
            'primary' =>$user_data->primary,
            'profile_picture' =>$user_picture
        );
        return response()->json([
            'token' => $token,
            'token_type' => 'bearer',
            'expires_in' => auth($this->guard)->factory()->getTTL() * 60,
            'user' => $user
        ]);
    }

    /**
     * Get the guard to be used during authentication.
     *
     * @return \Illuminate\Contracts\Auth\Guard
     */
    public function guard()
    {
        return Auth::guard();
    }

}
