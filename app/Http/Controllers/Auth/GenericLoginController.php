<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Http\Request;
use App\Actions\Auth\GenericLogin;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\GenericLoginRequest;

class GenericLoginController extends Controller
{
  public function sendOtp(GenericLoginRequest $request, GenericLogin $genericLogin)
  {
    $genericLogin->execute($request);
    return response()->success(['message' => 'OTP sent successfully.']);
  }


  public function confirmOtp(GenericLoginRequest $request, GenericLogin $genericLogin)
  {
    $response = $genericLogin->confirmOtp($request);
    return response()->success($response);
  }
}
