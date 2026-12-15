<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ContactInboxController extends Controller
{
    public function create()
    {
        if (session()->boolean('contact_inbox_authenticated')) {
            return redirect()->route('messages.index');
        }

        return view('messages.login');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'password' => ['required', 'string', 'max:255'],
        ]);

        $password = config('services.contact_inbox.password');

        if (!is_string($password) || $password === '') {
            abort(503, 'Contact inbox access is not configured.');
        }

        if (!hash_equals($password, $validated['password'])) {
            return back()->withErrors([
                'password' => 'The password is incorrect.',
            ]);
        }

        $request->session()->regenerate();
        $request->session()->put('contact_inbox_authenticated', true);

        return redirect()->route('messages.index');
    }

    public function index()
    {
        if (!session()->boolean('contact_inbox_authenticated')) {
            return redirect()->route('messages.login');
        }

        $messages = DB::table('contacts')
            ->orderByDesc('created_at')
            ->paginate(20);

        DB::table('contacts')
            ->whereIn('id', $messages->getCollection()->pluck('id'))
            ->where('read', false)
            ->update(['read' => true]);

        return view('messages.index', compact('messages'));
    }

    public function destroy(Request $request)
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('messages.login');
    }
}
