<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/marketing-tour-layout.php';

if (!isPlatformHost()) {
    http_response_code(404);
    exit('Page not found.');
}

$preview = <<<'HTML'
<div class="overflow-hidden rounded-2xl bg-white shadow-lg ring-1 ring-gray-200">
    <div class="bg-primary p-4 text-white"><p class="text-xs text-white/75">Your Business &middot; Owner</p><h2 class="font-bold">Users</h2></div>
    <div class="space-y-4 p-4 text-sm">
        <div class="rounded-xl border p-3"><h3 class="font-bold">Add User</h3><dl class="mt-2 space-y-2"><div><dt class="text-xs text-gray-500">Name</dt><dd>Alex Morgan</dd></div><div><dt class="text-xs text-gray-500">Login email</dt><dd>alex@example.com</dd></div><div><dt class="text-xs text-gray-500">Access level</dt><dd>Manager</dd></div></dl><p class="mt-3 text-xs text-gray-500">Temporary password emailed. New password required at first login.</p></div>
        <div class="divide-y rounded-xl border"><div class="flex justify-between gap-3 p-3"><strong>Taylor</strong><span>Owner &middot; Active</span></div><div class="flex justify-between gap-3 p-3"><strong>Alex</strong><span>Manager &middot; Active</span></div><div class="flex justify-between gap-3 p-3"><strong>Casey</strong><span>Staff &middot; Active</span></div></div>
        <p class="text-xs text-gray-500">Illustrative Owner view. Managers manage Staff accounts only.</p>
    </div>
</div>
HTML;

marketingScreenPage(
    'Tenant portal | Owner and Manager tools',
    'Users & Access Levels',
    'Invite your team and give each person the right access. Owners manage Owner, Manager, and Staff accounts; Managers can invite, edit, and deactivate Staff accounts only.',
    [
        ['title' => 'Email-based onboarding', 'description' => 'Enter the new user\'s email and access level. ClientQ emails a temporary password that must be replaced at first login.'],
        ['title' => 'Role-aware management', 'description' => 'Owners can manage all three access levels. Managers manage Staff only, while Business Settings and Invoices & Payments remain Owner-only.'],
        ['title' => 'Maintain active accounts', 'description' => 'Edit or deactivate users as your team changes. Role changes invalidate existing sessions so old permissions cannot be reused.'],
        ['title' => 'Owner and plan safeguards', 'description' => 'You cannot deactivate yourself or remove the last active Owner. Active Managers and additional Owners count toward the employee limit; one active Owner is exempt.'],
    ],
    [
        'An Owner or Manager opens Users in the business portal.',
        'Enter the team member\'s details and select an access level you are allowed to assign.',
        'The new user receives an email invitation and chooses a new password at first login.',
        'Maintain the account or deactivate it when the person no longer needs access.',
    ],
    $preview,
    ['href' => '/portal-reservations-screen', 'label' => 'Reservations'],
    ['href' => '/portal-business-screen', 'label' => 'Business settings']
);
