<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/marketing-tour-layout.php';

if (!isPlatformHost()) {
    http_response_code(404);
    exit('Page not found.');
}

$preview = <<<'HTML'
<div class="overflow-hidden rounded-2xl bg-white shadow-lg ring-1 ring-gray-200">
    <div class="bg-primary p-4 text-white"><p class="text-xs text-white/75">Your Business &middot; Staff</p><h2 class="font-bold">My Profile</h2></div>
    <div class="space-y-4 p-4 text-sm">
        <div class="flex items-center gap-3"><span class="flex h-14 w-14 items-center justify-center rounded-full bg-soft font-bold text-primary">TC</span><div><strong>Taylor Casey</strong><p class="text-gray-500">Stylist &middot; Staff access</p></div></div>
        <div class="rounded-xl border p-3"><h3 class="font-semibold">Experience</h3><p class="mt-1 text-gray-600">Cuts, styling, and color services.</p></div>
        <div class="rounded-xl border p-3"><h3 class="font-semibold">My waitlist hours</h3><p class="mt-1 text-gray-600">Selected date: 9:00 AM - 4:30 PM Eastern</p><p class="text-xs text-gray-500">Set date-specific hours or mark a day off.</p></div>
        <div class="rounded-xl border p-3"><h3 class="font-semibold">My Contact Details</h3><p class="mt-1 text-gray-500">Private address and phone &middot; Login email</p></div>
        <span class="inline-block rounded-lg bg-accent px-4 py-2 font-semibold text-white">Save Profile</span>
        <p class="text-xs text-gray-500">Illustrative portal preview &mdash; no live staff data.</p>
    </div>
</div>
HTML;

marketingScreenPage(
    'Tenant portal | Your personal workspace',
    'My Profile',
    'Every team member maintains their own profile, contact details, and waitlist availability. Public professional information stays separate from private address and phone details.',
    [
        ['title' => 'Introduce yourself to clients', 'description' => 'Maintain your display name, position, experience, additional information, and public profile photo. Each person uploads their own photo.'],
        ['title' => 'Keep private details private', 'description' => 'Update your address, city, state, ZIP code, and phone without displaying them on your public staff profile.'],
        ['title' => 'Manage your login', 'description' => 'Update your login email or change your password. Changing the email signs out your other sessions. Your access level is displayed, not self-assigned.'],
        ['title' => 'Set daily waitlist availability', 'description' => 'Choose hours for specific dates or mark days off. These hours are independent of the appointment schedule managed under Reservations.'],
    ],
    [
        'Open My Profile after signing in to your business portal.',
        'Update your public professional information and upload your own profile photo.',
        'Maintain private contact details and set your date-specific waitlist availability.',
        'Save your changes; clients can review your public information from Staff Profiles.',
    ],
    $preview,
    ['href' => '/portal-waitlist-screen', 'label' => 'Portal waitlist'],
    ['href' => '/portal-reservations-screen', 'label' => 'Reservations']
);
