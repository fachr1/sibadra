<?php

namespace App\Http\Controllers;
use App\Models\UnitBlud;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class DataUserController extends Controller
{

    private function ensureSuperuser(): void
    {
        abort_unless(
            auth()->check() && strcasecmp((string) auth()->user()->role, 'Superuser') === 0,
            403,
            'Akses ditolak. Hanya Superuser.'
        );
    }

    public function index()
    {
        $user = auth()->user();

        $unitBludOptions = UnitBlud::orderBy('nama')->pluck('nama');
        $query = User::query()
            ->whereRaw('LOWER(role) <> ?', ['superuser']);

        if (strcasecmp((string) $user->role, 'Superuser') !== 0) {
            $query->where('upt', $user->upt);
        }

        $data_user = $query->get();

        return view('data-user', compact('data_user', 'unitBludOptions'));
    }

    public function store(Request $request)
    {
        $this->ensureSuperuser();

        $validated = $request->validateWithBag('createUser', [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'nip' => ['required', 'string', 'max:255', 'unique:users,nip'],
            'role' => ['required', 'string', 'max:255'],
            'upt' => ['required', 'string', 'exists:unit_bluds,nama'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'nip' => $validated['nip'],
            'role' => $validated['role'],
            'upt' => $validated['upt'],
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()->route('data-user.index')->with('success', 'User berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $this->ensureSuperuser();

        $user = User::findOrFail($id);

        $validated = $request->validateWithBag('updateUser', [
            'name' => ['required', 'string', 'max:255'],
            'nip' => ['required', 'string', 'max:255'],
            'role' => ['required', 'string', 'max:255'],
            'upt' => ['required', 'string', 'exists:unit_bluds,nama'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'edit_id' => ['nullable'],
        ]);

        $payload = [
            'name' => $validated['name'],
            'nip' => $validated['nip'],
            'role' => $validated['role'],
            'upt' => $validated['upt'],
            'email' => $validated['email'],
        ];

        if (!empty($validated['password'])) {
            $payload['password'] = Hash::make($validated['password']);
        }

        $user->update($payload);

        return redirect()->route('data-user.index')->with('success', 'User berhasil diupdate.');
    }

    public function destroy($id)
    {
        $this->ensureSuperuser();

        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('data-user.index')->with('success', 'User berhasil dihapus.');
    }

}