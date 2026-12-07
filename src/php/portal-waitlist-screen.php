<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/marketing-tour-layout.php';

if (!isPlatformHost()) {
    http_response_code(404);
    exit('Page not found.');
}

$preview = <<<'HTML'
<div class="overflow-hidden rounded-2xl bg-white shadow-lg ring-1 ring-gray-200">
    <div class="bg-primary p-4 text-white">
        <p class="text-xs text-white/75">Your Business &middot; Owner</p>
        <h2 class="font-bold">Waitlist</h2>
    </div>
    <div class="space-y-4 p-4 text-sm">
        <p class="text-gray-500">2 clients waiting</p>
        <div class="rounded-xl border p-4">
            <div class="flex justify-between gap-3"><strong>1. Jordan</strong><span class="font-mono">08:14</span></div>
            <p class="mt-2 text-gray-600">Staff: Taylor &middot; Party: 2</p>
            <p class="text-gray-500">Phone: (555) 555-0123 &middot; Code: AB12</p>
            <div class="mt-3 flex flex-wrap gap-2 text-xs font-semibold">
                <span class="rounded-lg bg-accent px-3 py-2 text-white">Mark as completed</span>
                <span class="rounded-lg bg-red-50 px-3 py-2 text-red-700">Remove</span>
            </div>
        </div>
        <div class="rounded-xl border p-4"><strong>2. Morgan</strong><p class="mt-2 text-gray-600">First available staff &middot; Party: 1 &middot; 04:27</p></div>
        <p class="text-xs text-gray-500">Illustrative portal preview &mdash; no live client data.</p>
    </div>
</div>
HTML;

marketingScreenPage(
    'Tenant portal | Owner, Manager, and Staff',
    'Portal Waitlist',
    'Turn the public queue into an actionable workspace. Your team sees waiting clients and visit details, with completion and removal controls matched to each person\'s access level.',
    [
        ['title' => 'Visit details in one place', 'description' => 'See client order, assigned staff, phone number, party size, elapsed wait time, and confirmation code.'],
        ['title' => 'Mark visits as completed', 'description' => 'Owners and Managers can complete any waiting client. Staff can complete their own or unassigned clients.'],
        ['title' => 'Controlled removal', 'description' => 'Owners and Managers can remove any waiting client; Staff can remove only their own. Permanent removal requires confirmation.'],
        ['title' => 'A queue that stays current', 'description' => 'The portal refreshes automatically. Completed and removed entries leave the public waitlist, keeping the team and client views aligned.'],
    ],
    [
        'Sign in at /admin/login on your business\'s ClientQ address.',
        'Open Waitlist to review the current queue and each client\'s details.',
        'Mark a visit as completed when service is finished, or confirm removal when an entry must be deleted.',
        'Continue with the updated queue while clients follow the public waitlist or Galley View.',
    ],
    $preview,
    ['href' => '/business-portal', 'label' => 'Portal overview'],
    ['href' => '/portal-profile-screen', 'label' => 'My Profile']
);
