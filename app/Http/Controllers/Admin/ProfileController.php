<?php

namespace App\Http\Controllers\Admin;

use App\Class\ActivityLog;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Spatie\Activitylog\Models\Activity;

class ProfileController extends Controller
{
    protected $logger;

    public function __construct()
    {
        $this->logger = new ActivityLog();
    }

    public function index()
    {

        $user = Auth::user();

        $activities = Activity::query()
            ->where(function ($query) use ($user) {
                $query->where(function ($query) use ($user) {
                    $query->where('causer_type', get_class($user))
                        ->where('causer_id', $user->id);
                })->orWhere(function ($query) use ($user) {
                    $query->where('subject_type', get_class($user))
                        ->where('subject_id', $user->id);
                });
            })
            ->latest('created_at')
            ->limit(10)
            ->get();

        $notifications = collect();

        if ($user) {
            $notifications = $user->unreadNotifications()
                ->latest()
                ->limit(5)
                ->get();
        }

        return view('admin.profile.index', compact('user', 'activities', 'notifications'));
    }

    public function edit()
    {
        $user = Auth::user();

        return view('admin.profile.edit.index', compact('user'));
    }

    public function update(Request $request)
    {
        $authUser = Auth::user();
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $authUser->id,
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
        ]);

        $user = User::find($authUser->id)->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);
        
        $this->logger->log('user', $user, 'Actualizou o Perfil do Utilizador', [
            'campos_alterados' => $this->logger->getChangedProperties($user),
        ]);

        return redirect()->back()->with('success', 'Profile updated successfully.');
    }
}
