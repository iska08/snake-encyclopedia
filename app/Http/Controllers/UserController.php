<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class UserController extends Controller
{
    /**
     * Menampilkan daftar user.
     */
    public function index(): View
    {
        $users = User::latest()->paginate(10);

        return view('users', compact('users'));
    }

    /**
     * Menampilkan detail user.
     */
    public function show(User $user): View
    {
        return view('users-show', compact('user'));
    }

    /**
     * Menyimpan user ke database (AJAX).
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'username' => 'required|string|max:255|unique:users',
                'email' => 'required|string|email|max:255|unique:users',
                'role' => 'required|in:admin,editor,contributor',
                'password' => 'required|string|min:8',
            ]);

            $validated['password'] = Hash::make($validated['password']);

            $user = User::create($validated);

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'User berhasil ditambahkan.',
                    'data' => $user,
                ]);
            }

            return redirect()->route('users.index')->with('success', 'User berhasil ditambahkan.');
        } catch (ValidationException $e) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal.',
                    'errors' => $e->errors(),
                ], 422);
            }
            throw $e;
        } catch (\Exception $e) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Terjadi kesalahan: '.$e->getMessage(),
                ], 500);
            }
            throw $e;
        }
    }

    /**
     * Memperbarui user di database (AJAX).
     */
    public function update(Request $request, User $user)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'username' => 'required|string|max:255|unique:users,username,'.$user->id,
                'email' => 'required|string|email|max:255|unique:users,email,'.$user->id,
                'role' => 'required|in:admin,editor,contributor',
                'password' => 'nullable|string|min:8',
            ]);

            if ($request->filled('password')) {
                $validated['password'] = Hash::make($validated['password']);
            } else {
                unset($validated['password']);
            }

            $user->update($validated);
            $user->refresh();

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Data user berhasil diperbarui.',
                    'data' => $user,
                ]);
            }

            return redirect()->route('users.index')->with('success', 'Data user berhasil diperbarui.');
        } catch (ValidationException $e) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal.',
                    'errors' => $e->errors(),
                ], 422);
            }
            throw $e;
        } catch (\Exception $e) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Terjadi kesalahan: '.$e->getMessage(),
                ], 500);
            }
            throw $e;
        }
    }

    /**
     * Menghapus user dari database (AJAX).
     */
    public function destroy(Request $request, User $user)
    {
        try {
            if ($user->id === auth()->id()) {
                if ($request->ajax() || $request->wantsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Anda tidak dapat menghapus akun sendiri.',
                    ], 422);
                }

                return redirect()->route('users.index')->with('error', 'Anda tidak dapat menghapus akun sendiri.');
            }

            $id = $user->id;
            $user->delete();

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'User berhasil dihapus.',
                    'id' => $id,
                ]);
            }

            return redirect()->route('users.index')->with('success', 'User berhasil dihapus.');
        } catch (\Exception $e) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Terjadi kesalahan: '.$e->getMessage(),
                ], 500);
            }
            throw $e;
        }
    }
}
