<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Response;
use Illuminate\View\View;

class WeddingController extends Controller
{
    public function index(): View
    {
        $tz  = config('wedding.timezone');
        $at  = Carbon::parse(config('wedding.date'), $tz);

        $deadline = config('wedding.rsvp.deadline');
        $closeAt  = $deadline ? Carbon::parse($deadline, $tz)->endOfDay() : $at;

        $couple = config('wedding.couple');

        return view('wedding', [
            'w'          => config('wedding'),
            'weddingAt'  => $at,
            'rsvpClosed' => now($tz)->greaterThan($closeAt),
            'groomName'  => $couple['groom']['first'] ?: $couple['groom']['surname'],
            'brideName'  => $couple['bride']['first'] ?: $couple['bride']['surname'],
        ]);
    }

    /** "Add to calendar" (.ics) */
    public function calendar(): Response
    {
        $tz    = config('wedding.timezone');
        $start = Carbon::parse(config('wedding.date'), $tz);
        $end   = $start->copy()->addHours(8);
        $c     = config('wedding.couple');
        $title = ($c['groom']['first'] ?: $c['groom']['surname']).' & '.($c['bride']['first'] ?: $c['bride']['surname']).' Wedding';
        $cer   = config('wedding.ceremony');
        $loc   = $cer['venue'].', '.$cer['address'];

        $esc = fn ($s) => addcslashes($s, ",;\\");

        $ics = implode("\r\n", [
            'BEGIN:VCALENDAR',
            'VERSION:2.0',
            'PRODID:-//Wedding RSVP//EN',
            'BEGIN:VEVENT',
            'UID:'.md5($title.$start).'@wedding',
            'DTSTAMP:'.now('UTC')->format('Ymd\THis\Z'),
            'DTSTART:'.$start->copy()->utc()->format('Ymd\THis\Z'),
            'DTEND:'.$end->copy()->utc()->format('Ymd\THis\Z'),
            'SUMMARY:'.$esc($title),
            'LOCATION:'.$esc($loc),
            'DESCRIPTION:'.$esc('Reception to follow at '.config('wedding.reception.venue').', '.config('wedding.reception.address')),
            'END:VEVENT',
            'END:VCALENDAR',
        ])."\r\n";

        return response($ics, 200, [
            'Content-Type'        => 'text/calendar; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="wedding.ics"',
        ]);
    }
}
