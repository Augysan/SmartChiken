<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use PHPOpenSourceSaver\JWTAuth\Exceptions\JWTException;

class JwtAuthController extends Controller
{
    /**
     * POST /api/jwt/login
     */
    public function login(Request $request)
    {
        $data = $request->validate([
            'identifiant' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where('email_user', $data['identifiant'])
            ->orWhere('login_user', $data['identifiant'])
            ->first();

        if (! $user || ! Hash::check($data['password'], $user->password_user)) {
            return response()->json([
                'message' => 'Identifiant ou mot de passe incorrect.',
            ], 401);
        }

        if ($user->statut_user === 'SUSPENDU') {
            return response()->json([
                'message' => 'Ce compte est suspendu. Contactez l\'administrateur.',
            ], 403);
        }

        return $this->reponseAvecJeton(
            auth('api')->login($user),
            $user
        );
    }

    /**
     * GET /api/jwt/me
     */
    public function me()
    {
        return new UserResource(
            auth('api')->user()->load('roles')
        );
    }

    /**
     * POST /api/jwt/refresh
     */
    public function refresh()
    {
        try {
            $jeton = auth('api')->refresh();
        } catch (JWTException) {
            return response()->json([
                'message' => 'Jeton invalide ou trop ancien : reconnectez-vous.',
            ], 401);
        }

        return $this->reponseAvecJeton(
            $jeton,
            auth('api')->setToken($jeton)->user()
        );
    }

    /**
     * POST /api/jwt/logout
     */
    public function logout()
    {
        auth('api')->logout();

        return response()->json([
            'message' => 'Déconnexion réussie.',
        ]);
    }

    /**
     * Construction de la réponse contenant le JWT et les informations utilisateur.
     */
    private function reponseAvecJeton(string $jeton, User $user)
    {
        return response()->json([
            'token' => $jeton,
            'type' => 'Bearer',
            'expires_in' => auth('api')->factory()->getTTL() * 60,
            'user' => new UserResource($user->load('roles')),
        ]);
    }
}
     