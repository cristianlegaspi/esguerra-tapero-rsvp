<?php

namespace App\Http\Controllers;

use App\Models\Rsvp;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class RsvpController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        // Honeypot: tao lang ang hindi maglalagay dito
        if ($request->filled('website')) {
            return redirect()->to(route('home').'#rsvp')->with('rsvp_done', 'yes');
        }

        $tz       = config('wedding.timezone');
        $deadline = config('wedding.rsvp.deadline');
        $closeAt  = $deadline
            ? Carbon::parse($deadline, $tz)->endOfDay()
            : Carbon::parse(config('wedding.date'), $tz);

        if (now($tz)->greaterThan($closeAt)) {
            return redirect()->to(route('home').'#rsvp')->withErrors(['name' => 'Sorry, RSVP is already closed.']);
        }

        $max = (int) config('wedding.rsvp.max_party');

        $data = $request->validate([
            'name'          => ['required', 'string', 'max:255'],
            'email'         => ['nullable', 'email', 'max:255'],
            'attending'     => ['required', 'in:yes,no'],
            'party_size'    => ['nullable', 'required_if:attending,yes', 'integer', 'min:1', 'max:'.$max],
            'dietary_needs' => ['nullable', 'string', 'max:500'],
            'message'       => ['nullable', 'string', 'max:1000'],
        ]);

        if ($data['attending'] === 'no') {
            $data['party_size'] = null;
            $data['dietary_needs'] = null;
        }

        Rsvp::create($data);

        return redirect()->to(route('home').'#rsvp')->with('rsvp_done', $data['attending']);
    }
}
