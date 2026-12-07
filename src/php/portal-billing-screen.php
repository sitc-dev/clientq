<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/marketing-tour-layout.php';

if (!isPlatformHost()) {
    http_response_code(404);
    exit('Page not found.');
}

$preview = <<<'HTML'
<div class="overflow-hidden rounded-2xl bg-white shadow-lg ring-1 ring-gray-200">
    <div class="bg-primary p-4 text-white"><p class="text-xs text-white/75">Your Business &middot; Owner</p><h2 class="font-bold">Invoices &amp; Payments</h2></div>
    <div class="space-y-4 p-4 text-sm">
        <p class="text-gray-600">Appointment scheduling: Included in your plan.</p>
        <div class="rounded-xl border p-3"><h3 class="font-bold">Card monthly subscription</h3><p class="mt-2">USD 64.00/month</p><span class="mt-3 inline-block font-semibold text-accent">Manage card or cancel subscription</span></div>
        <div class="rounded-xl border p-3"><h3 class="font-bold">Business invoices</h3><p class="mt-2 text-gray-600">Separate from monthly subscription charges.</p><div class="mt-3 flex flex-wrap justify-between gap-2 border-t pt-3"><strong>Example invoice</strong><span class="rounded-full bg-green-100 px-3 py-1 text-xs text-green-800">Paid</span></div></div>
        <p class="text-xs text-gray-500">Illustrative card-subscriber preview &mdash; no live billing data.</p>
    </div>
</div>
HTML;

marketingScreenPage(
    'Tenant portal | Owner-only billing',
    'Invoices & Payments',
    'Owners can review appointment entitlement, manage their monthly subscription through its payment provider, and view separate business invoices. Managers and Staff do not have billing access.',
    [
        ['title' => 'Clear invoice details', 'description' => 'See invoice numbers, descriptions, due dates, amounts, and payment status. Business invoices are separate from recurring subscription charges.'],
        ['title' => 'Pay open invoices', 'description' => 'Open an invoice payment in hosted checkout. ClientQ updates payment status only after the payment is verified, not just because the browser returns.'],
        ['title' => 'Provider-managed subscriptions', 'description' => 'Card subscribers can open subscription management to update payment details or cancel. PayPal subscribers follow the link to manage or cancel in PayPal.'],
        ['title' => 'Saved subscription cards', 'description' => 'Card-subscribed Owners can add replacement cards, choose the default, or remove non-default cards in My Profile. Full card numbers and security codes stay with the payment provider.'],
    ],
    [
        'Sign in as an Owner and open Invoices & Payments.',
        'Review your appointment entitlement and monthly subscription information.',
        'Use your provider\'s management tools for the subscription, or pay a separate open business invoice.',
        'Return to the portal to review verified invoice status; manage saved subscription cards from My Profile when available.',
    ],
    $preview,
    ['href' => '/portal-business-screen', 'label' => 'Business settings'],
    ['href' => '/product-tour', 'label' => 'Tour overview']
);
