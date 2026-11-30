<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View|JsonResponse
    {
        if ($request->ajax()) {
            $users = User::select('users.*');

            if ($request->input('trashed')) {
                $users->onlyTrashed();
            }

            $startDate = $request->input('start_date') ?? $request->input('end_date');

            $endDate = $request->input('end_date') ?? $request->input('start_date');

            if ($startDate && $endDate) {
                $users->createdBetween($startDate, $endDate);
            }

            return DataTables::eloquent($users)
                ->addColumn('actions', function ($user) {
                    return view('backend.users.table.actions', compact('user'));
                })
                ->make(true);
        }

        return view('backend.users.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('backend.users.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'confirmed', Password::defaults()],
        ]);

        $data['password'] = Hash::make($data['password']);

        User::create($data);

        return redirect()->route('backend.users.index')
            ->withSuccess(__('User added successfully!'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user): View
    {
        return view('backend.users.edit', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $user->id . ',id'],
            'password' => ['nullable', 'string', 'confirmed', Password::defaults()],
        ]);

        if (empty($data['password'])) {
            unset($data['password']);
        } else {
            $data['password'] = Hash::make($data['password']);
        }

        $user->update($data);

        return redirect()->route('backend.users.index')
            ->withSuccess(__('User updated successfully!'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user): bool
    {
        return $user->delete();
    }

    /**
     * Restore the specified resource from storage.
     */
    public function restore(User $user): bool
    {
        return $user->restore();
    }

    /**
     * Force delete the specified resource from storage.
     */
    public function forceDelete(User $user): bool
    {
        return $user->forceDelete();
    }
}
