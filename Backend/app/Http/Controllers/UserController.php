<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Models\Roles;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    private const ROLES = ['ADMIN', 'GERANT', 'CLIENT'];

    /** GET /api/users?role=CLIENT&statut=ACTIF&q=mballa */
    public function index(Request $request)
    {
        $users = User::query()
            ->with('roles')
            ->when($request->filled('role'), fn ($q) => $q->whereHas('roles', fn ($r) => $r->where('label', $request->role)))
            ->when($request->filled('statut'), fn ($q) => $q->where('statut_user', $request->statut))
            ->when($request->filled('q'), fn ($q) => $q->where(fn ($w) => $w
                ->where('nom_user', 'like', '%'.$request->q.'%')
                ->orWhere('email_user', 'like', '%'.$request->q.'%')))
            ->orderBy('nom_user')
            ->paginate(min($request->integer('per_page', 20), 100))
            ->withQueryString();

        return UserResource::collection($users);
    }

    public function show(User $user)
    {
        return new UserResource($user->load('roles'));
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->regles());

        $user = User::create($data); // password_user est haché par le cast « hashed »
        $this->synchroniserRoles($user, $data['roles'] ?? ['CLIENT']);

        return (new UserResource($user->load('roles')))->response()->setStatusCode(201);
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate($this->regles($user));
        if (empty($data['password_user'])) {
            unset($data['password_user']); // mot de passe inchangé
        }

        $user->update($data);
        if (isset($data['roles'])) {
            $this->synchroniserRoles($user, $data['roles']);
        }
        if ($user->statut_user === 'SUSPENDU') {
            $user->tokens()->delete(); // déconnecte immédiatement un compte suspendu (jetons Sanctum)
        }

        return new UserResource($user->load('roles'));
    }

    public function destroy(Request $request, User $user)
    {
        if ($request->user()?->is($user)) {
            return response()->json(['message' => 'Vous ne pouvez pas supprimer votre propre compte.'], 409);
        }
        if ($user->commandes()->exists()) {
            return response()->json(['message' => 'Ce compte a des commandes : suspendez-le au lieu de le supprimer.'], 409);
        }

        $user->delete();

        return response()->noContent();
    }

    private function regles(?User $user = null): array
    {
        $ignorer = fn (string $colonne) => Rule::unique('user', $colonne)->ignore($user?->id_user, 'id_user');

        return [
            'nom_user'      => ['required', 'string', 'max:128'],
            'prenom_user'   => ['nullable', 'string', 'max:128'],
            'email_user'    => ['required', 'email', 'max:50', $ignorer('email_user')],
            'phone_user'    => ['required', 'string', 'max:12', $ignorer('phone_user')],
            'sexe_user'     => ['required', Rule::in(['M', 'F'])],
            'login_user'    => ['required', 'string', 'max:50', $ignorer('login_user')],
            'password_user' => [$user ? 'nullable' : 'required', Password::min(8)],
            'statut_user'   => ['sometimes', Rule::in(['ACTIF', 'SUSPENDU'])],
            'roles'         => ['sometimes', 'array', 'min:1'],
            'roles.*'       => [Rule::in(self::ROLES)],
        ];
    }

    private function synchroniserRoles(User $user, array $libelles): void
    {
        $ids = Roles::whereIn('label_role', $libelles)->pluck('id_role');
        $user->roles()->sync($ids);
    }
}
