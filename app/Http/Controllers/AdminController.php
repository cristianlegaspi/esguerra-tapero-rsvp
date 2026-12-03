<?php

namespace App\Http\Controllers;

use App\Models\Rsvp;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function loginForm(): View
    {
        return view('admin.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $request->validate(['password' => ['required', 'string']]);

        $real = (string) config('wedding.admin_password');

        if ($real === '' || ! hash_equals($real, (string) $request->input('password'))) {
            return back()->withErrors(['password' => $real === ''
                ? 'Walang ADMIN_PASSWORD sa .env file.'
                : 'Maling password.']);
        }

        $request->session()->regenerate();
        $request->session()->put('is_admin', true);

        return redirect()->route('admin.index');
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->forget('is_admin');
        $request->session()->regenerate();

        return redirect()->route('admin.login');
    }

    public function index(): View
    {
        $rsvps = Rsvp::latest()->get();

        $stats = [
            'responses' => $rsvps->count(),
            'yes'       => $rsvps->where('attending', 'yes')->count(),
            'no'        => $rsvps->where('attending', 'no')->count(),
            'headcount' => (int) $rsvps->where('attending', 'yes')->sum('party_size'),
        ];

        return view('admin.index', compact('rsvps', 'stats'));
    }

    public function edit(Rsvp $rsvp): View
    {
        return view('admin.edit', compact('rsvp'));
    }

    public function update(Request $request, Rsvp $rsvp): RedirectResponse
    {
        $data = $request->validate([
            'name'          => ['required', 'string', 'max:255'],
            'email'         => ['nullable', 'email', 'max:255'],
            'attending'     => ['required', 'in:yes,no'],
            'party_size'    => ['nullable', 'required_if:attending,yes', 'integer', 'min:1', 'max:50'],
            'dietary_needs' => ['nullable', 'string', 'max:500'],
            'message'       => ['nullable', 'string', 'max:1000'],
        ]);

        if ($data['attending'] === 'no') {
            $data['party_size'] = null;
            $data['dietary_needs'] = null;
        }

        $rsvp->update($data);

        return redirect()->route('admin.index')->with('success', 'RSVP updated.');
    }

    public function destroy(Rsvp $rsvp): RedirectResponse
    {
        $rsvp->delete();

        return redirect()->route('admin.index')->with('success', 'RSVP deleted.');
    }

    public function export(): Response
    {
        $rows = [['Name', 'Email', 'Attending', 'Party size', 'Dietary needs', 'Message', 'Submitted']];

        foreach (Rsvp::orderBy('name')->get() as $r) {
            $rows[] = [$r->name, $r->email, $r->attending, $r->party_size, $r->dietary_needs, $r->message, $r->created_at];
        }

        $fh = fopen('php://temp', 'r+');
        fwrite($fh, "\xEF\xBB\xBF"); // UTF-8 BOM para tama sa Excel
        foreach ($rows as $row) {
            fputcsv($fh, $row);
        }
        rewind($fh);
        $csv = stream_get_contents($fh);
        fclose($fh);

        return response($csv, 200, [
            'Content-Type'        => 'text/csv; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="rsvps.csv"',
        ]);
    }
}
