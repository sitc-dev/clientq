<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/marketing-tour-layout.php';

if (!isPlatformHost()) {
    http_response_code(404);
    exit('Page not found.');
}

$preview = <<<'HTML'
<div class="overflow-hidden rounded-2xl bg-white shadow-lg ring-1 ring-gray-200">
    <div class="bg-primary p-4 text-white"><p class="text-xs text-white/75">Your Business &middot; Owner</p><h2 class="font-bold">Business Settings</h2></div>
    <div class="space-y-4 p-4 text-sm">
        <div class="rounded-xl border p-3"><h3 class="font-bold">Daily waitlist hours</h3><p class="mt-2 text-gray-600">Selected date: 8:00 AM - 4:30 PM Eastern</p><p class="text-xs text-gray-500">Set opening and closing hours, or close the day.</p></div>
        <div class="rounded-xl border p-3"><h3 class="font-bold">Business logo</h3><div class="mt-3 rounded-lg bg-soft p-6 text-center font-black text-primary">YOUR BUSINESS</div><p class="mt-2 text-xs text-gray-500">PNG, JPEG, or WebP &middot; Up to 2 MB</p></div>
        <div><h3 class="font-bold">Business colors</h3><div class="mt-3 flex flex-wrap gap-3"><span class="rounded-lg bg-primary px-4 py-3 text-white">Primary</span><span class="rounded-lg bg-accent px-4 py-3 text-white">Accent</span></div></div>
        <p class="text-xs text-gray-500">Illustrative Owner-only preview. Branding applies to the waitlist and portal.</p>
    </div>
</div>
HTML;

marketingScreenPage(
    'Tenant portal | Owner-only business controls',
    'Business Settings',
    'Make the client waitlist and team portal feel like your business. Owners manage the logo, theme colors, and daily waitlist opening hours from one place.',
    [
        ['title' => 'Your logo across ClientQ', 'description' => 'Upload a PNG, JPEG, or WebP logo up to 2 MB. It appears on your public waitlist and business portal.'],
        ['title' => 'Two colors, a coordinated theme', 'description' => 'Choose Primary and Accent colors without replacing your logo. Logo uploads can suggest colors, and light colors are adjusted for readable text.'],
        ['title' => 'Date-specific business hours', 'description' => 'Set waitlist opening and closing times for a date or mark it closed. Unconfigured dates default to 8:00 AM-4:30 PM Eastern.'],
        ['title' => 'Separate business and staff availability', 'description' => 'Business waitlist hours are separate from each person\'s My Profile hours and appointment schedule. Managers and Staff cannot change Business Settings.'],
    ],
    [
        'Sign in as an Owner and open Business.',
        'Upload your business logo and review the suggested theme.',
        'Save your Primary and Accent colors and configure daily waitlist hours.',
        'Review the matching branding on your public waitlist and team portal.',
    ],
    $preview,
    ['href' => '/portal-users-screen', 'label' => 'Users'],
    ['href' => '/portal-billing-screen', 'label' => 'Invoices & payments']
);
