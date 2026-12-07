<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/marketing-tour-layout.php';

if (!isPlatformHost()) {
    http_response_code(404);
    exit('Page not found.');
}

$preview = <<<'HTML'
<div class="overflow-hidden rounded-2xl bg-white shadow-lg ring-1 ring-gray-200">
    <div class="bg-primary p-4 text-white"><p class="text-xs text-white/75">Your Business &middot; Staff</p><h2 class="font-bold">My Appointment Schedule</h2></div>
    <div class="space-y-4 p-4 text-sm">
        <h3 class="font-bold">My availability</h3>
        <p class="rounded-lg bg-soft p-3 text-primary">Working days: Monday - Friday</p>
        <div class="grid grid-cols-2 gap-3"><div class="rounded-lg border p-3"><strong class="block text-xs">Opening time</strong>9:00 AM</div><div class="rounded-lg border p-3"><strong class="block text-xs">Closing time</strong>4:30 PM</div></div>
        <p class="text-gray-600">Booking window: 14 days ahead &middot; Eastern time</p>
        <span class="inline-block rounded-lg bg-accent px-4 py-2 font-semibold text-white">Save My Schedule</span>
        <div class="rounded-xl border p-3"><h3 class="font-bold">My reservations</h3><p class="mt-2">Jordan &middot; 10:00 - 10:45 AM Eastern</p><p class="text-gray-500">Party: 1 &middot; Code: CD34</p><span class="mt-3 inline-block rounded-lg bg-red-50 px-3 py-2 text-xs font-semibold text-red-700">Cancel Reservation</span></div>
        <p class="text-xs text-gray-500">Illustrative preview. Appointment-enabled plan required for new bookings.</p>
    </div>
</div>
HTML;

marketingScreenPage(
    'Tenant portal | Appointment scheduling',
    'Reservations',
    'Each team member controls their own appointment availability and reservations. Scheduling is included with Select and Premier, or available on Essentials for an additional $5/month ($44/month total).',
    [
        ['title' => 'Your own booking schedule', 'description' => 'Choose working days, opening and closing times, and a booking window from 1 to 90 days ahead. No appointments become available until you save a schedule.'],
        ['title' => 'Client booking from your site', 'description' => 'Clients choose a staff member and available time from the public sign-up page. Each party member reserves 45 minutes; all dates and times are Eastern.'],
        ['title' => 'Date-based reservation view', 'description' => 'Choose a date to see your reservations, including the client, time range, phone, party size, and confirmation code.'],
        ['title' => 'Clear cancellation controls', 'description' => 'Cancel your reservation after confirmation to release its slots. Changing working hours does not cancel existing bookings; unchecking all working days stops new bookings.'],
    ],
    [
        'Open Reservations on a plan with appointment scheduling enabled.',
        'Save your working days, appointment hours, and booking window.',
        'Clients book the available times through your business\'s public sign-up page.',
        'Review your reservations by date and cancel a booking when necessary.',
    ],
    $preview,
    ['href' => '/portal-profile-screen', 'label' => 'My Profile'],
    ['href' => '/portal-users-screen', 'label' => 'Users']
);
