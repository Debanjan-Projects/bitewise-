<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\AccessRequest;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(Request $request): View
    {
        $selectedRole = $request->query('role', 'seeker');
        return view('auth.register', compact('selectedRole'));
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $role = $request->input('role', 'seeker');
        if (!in_array($role, ['seeker', 'contributor'])) {
            $role = 'seeker';
        }

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role' => ['nullable', 'string', 'in:seeker,contributor'],
            'specialty' => ['nullable', 'string', 'max:255'],
            'bio' => ['nullable', 'string', 'max:1000'],
            'profile_image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,gif', 'max:3072'],
        ]);

        $profileImagePath = null;
        if ($request->hasFile('profile_image')) {
            $file = $request->file('profile_image');
            $extension = $file->getClientOriginalExtension() ?: 'jpg';
            $filename = time() . '_' . uniqid() . '.' . $extension;
            $destinationDir = public_path('uploads/avatars');
            if (!file_exists($destinationDir)) {
                @mkdir($destinationDir, 0777, true);
            }
            $targetPath = $destinationDir . DIRECTORY_SEPARATOR . $filename;
            file_put_contents($targetPath, file_get_contents($file->getRealPath()));
            $profileImagePath = 'uploads/avatars/' . $filename;
        }

        if ($role === 'contributor') {
            // Contributor Access Request (SRS Section 3.2 - FR-REG-1, FR-REG-3)
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => 'contributor',
                'status' => 'pending',
                'specialty' => $request->specialty,
                'bio' => $request->bio,
                'profile_image' => $profileImagePath,
            ]);

            AccessRequest::create([
                'user_id' => $user->id,
                'submitted_at' => now(),
                'status' => 'pending',
            ]);

            event(new Registered($user));

            return redirect()->route('login', ['portal' => 'contributor'])->with('status_info', [
                'type' => 'pending_submitted',
                'title' => 'Access Request Submitted!',
                'message' => 'Your Contributor application has been received and is currently pending Admin review (FR-REG-3). Once approved, you can log in with your email and password.',
                'email' => $user->email,
            ]);
        }

        // Seeker Instant Registration (SRS Section 3.8 - FR-SEEK-1)
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'seeker',
            'status' => 'approved',
            'profile_image' => $profileImagePath,
        ]);

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('dashboard', absolute: false))->with('success', 'Welcome to BiteWise! Explore delicious recipes and healthy diet plans.');
    }
}
