<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
  public function register(RegisterRequest $request): JsonResponse
  {
    $user = User::create($request->validated());

    return $this->tokenResponse($user, 201);
  }

  public function login(LoginRequest $request): JsonResponse
  {
    $user = User::where('email', $request->validated('email'))->first();

    if (!$user || !Hash::check($request->validated('password'), $user->password)) {
      throw ValidationException::withMessages([
        'email' => ['These credentials do not match our records.']
      ]);
    }

    return $this->tokenResponse($user);
  }

  public function me(Request $request): UserResource
  {
    return new UserResource($request->user());
  }

  public function logout(Request $request): Response
  {
    $request->user()->currentAccessToken()->delete();

    return response()->noContent();
  }

  private function tokenResponse(User $user, int $status = 200): JsonResponse
  {

    return response()->json([
      'user' => new UserResource($user),
      'token' => $user->createToken('spa')->plainTextToken
    ], $status);
  }
}
