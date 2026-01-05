<?php
namespace App\Http\Controllers\API;

use Illuminate\Http\Request;
use App\Http\Controllers\API\BaseController as BaseController;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\JsonResponse;

class RegisterController extends BaseController
{
    public function signup(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:50',
            'email'    => 'required|email',
            'password' => 'required|string|min:6|max:20',
        ]);

        $existingUser = User::where('email', $request->email)->first();

        if ($existingUser) {
            if (is_null($existingUser->email_verified_at)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Your account already exists but is not verified. Please verify your email.',
                    'user_id' => $existingUser->id
                ], 409); // Conflict
            }

            return response()->json([
                'success' => false,
                'message' => 'Your account is already verified. Please login.',
            ], 409);
        }

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => bcrypt($request->password),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Account created successfully! Please verify your email.',
            'user_id' => $user->id,
        ], 201);
    }

    // 🔹 Verify API (Get user info before confirming)
   public function verify(Request $request)
{
    $id = $request->query('id');

    $user = User::find($id);

    if (!$user) {
        return response()->json([
            'success' => false,
            'message' => 'User not found'
        ], 404);
    }

    // Generate verify link
    $verifyLink = url('/api/verify-confirm?id=' . $user->id);

    return response()->json([
        'success' => true,
        'message' => 'User retrieved successfully.',
        'data' => [
            'id'                => $user->id,
            'name'              => $user->name,
            'email'             => $user->email,
            'email_verified_at' => $user->email_verified_at ? $user->email_verified_at->format('Y-m-d H:i:s') : null,
            'verify_link'       => $verifyLink
        ]
    ]);
}

    // 🔹 Verify Confirm API
    public function verifyConfirm(Request $request)
    {
        $request->validate([
            'id' => 'required|integer|exists:users,id',
        ]);

        $user = User::findOrFail($request->id);

        if (!is_null($user->email_verified_at)) {
            return response()->json([
                'success' => false,
                'message' => 'Account already verified.',
            ], 400);
        }

        $user->email_verified_at = now();
        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'Account verified successfully! Please login now.',
        ], 200);
    }

    public function login(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'email' => 'required|email',
                'password' => 'required|string',
            ]);

            if ($validator->fails()) {
                return $this->sendError('Validation Error', $validator->errors(), 422);
            }

            $user = User::where('email', $request->email)->first();

            if (!$user || !Hash::check($request->password, $user->password)) {
                return $this->sendError('Unauthorised', ['error' => 'Invalid credentials'], 401);
            }

            // Check if email is verified
            if (is_null($user->email_verified_at)) {
                return $this->sendError('Unauthorised', [
                    'error' => 'Your email is not verified. Please verify your account first.'
                ], 403);
            }

            // Create Sanctum token
            $token = $user->createToken('MyApp')->plainTextToken;

            return $this->sendResponse([
                'user' => $user,
                'token' => $token
            ], 'User login successfully.');

        } catch (\Exception $e) {
            return $this->handleException($e);
        }
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Successfully logged out'
        ]);
    }
}