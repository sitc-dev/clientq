<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/marketing-tour-layout.php';

if (!isPlatformHost()) {
    http_response_code(404);
    exit('Page not found.');
}

$ownerTools = [
    ['href' => '/portal-waitlist-screen', 'title' => 'Run the daily queue', 'description' => 'Review waiting clients, staff assignments, contact details, and wait times. As an Owner, you can complete or remove any waiting entry.'],
    ['href' => '/portal-users-screen', 'title' => 'Invite and manage your team', 'description' => 'Create Owner, Manager, or Staff accounts, send email invitations, and edit or deactivate users as your team changes.'],
    ['href' => '/portal-business-screen', 'title' => 'Set your brand and business hours', 'description' => 'Upload your logo, choose Primary and Accent colors, and set date-specific waitlist opening hours or closed days.'],
    ['href' => '/portal-profile-screen', 'title' => 'Maintain your own profile', 'description' => 'Update your professional information, public photo, private contact details, login email, password, and personal waitlist availability.'],
    ['href' => '/portal-reservations-screen', 'title' => 'Manage your appointments', 'description' => 'On an appointment-enabled plan, set your own booking schedule and review or cancel your reservations. Each team member manages their own schedule.'],
    ['href' => '/portal-billing-screen', 'title' => 'Keep billing in reach', 'description' => 'Review business invoices and payment status, pay open invoices, and access your subscription provider\'s management tools. Billing is Owner-only.'],
];

marketingTourHeader(
    'Your Business Portal',
    'Learn how the ClientQ tenant portal helps business owners manage their waitlist, team, branding, availability, and billing.'
);
?>
<main>
    <section class="marketing-grid marketing-grid-right border-b border-line bg-gradient-to-br from-canvas via-surface to-raised">
        <div class="max-w-6xl mx-auto px-6 py-16 lg:py-24">
            <p class="font-semibold text-highlight">ClientQ for business owners</p>
            <h1 class="mt-3 max-w-4xl text-4xl font-bold leading-tight lg:text-6xl">Your business's behind-the-scenes workspace.</h1>
            <p class="mt-6 max-w-3xl text-xl text-copy">The ClientQ portal is the signed-in area where you and your team run your business's waitlist and manage the tools around it. Clients use your public waitlist; you use the portal to keep the queue moving, bring your team on board, and control your business settings and billing.</p>
            <p class="mt-4 max-w-3xl text-copy">Your business gets its own ClientQ address and branding. Owners, Managers, and Staff use the same portal, but their access levels determine which tools and actions are available.</p>
            <div class="mt-7 flex flex-wrap gap-3">
                <a href="/portal-waitlist-screen" class="marketing-metal rounded-full bg-action px-6 py-3 font-semibold text-white hover:bg-actionHover">Tour the portal screens</a>
                <a href="/pricing" class="marketing-metal rounded-full bg-steel px-6 py-3 font-semibold text-white hover:bg-steelHover">Compare plans</a>
            </div>
        </div>
    </section>

    <section class="max-w-6xl mx-auto px-6 py-16" aria-labelledby="publicAndPortalHeading">
        <h2 id="publicAndPortalHeading" class="text-3xl font-bold">One business address. Two different experiences.</h2>
        <div class="mt-8 grid gap-6 md:grid-cols-2">
            <article class="rounded-3xl border border-line bg-surface p-7 shadow-sm">
                <p class="text-sm font-semibold text-highlight">For your clients</p>
                <h3 class="mt-2 text-2xl font-bold">The public waitlist</h3>
                <p class="mt-3 text-copy">Clients see who is waiting, choose staff, sign up through your link or QR code, and browse public staff profiles. When appointments are enabled, they can book available times. They do not get your staff management or billing controls.</p>
                <a href="/waitlist-screen" class="mt-5 inline-block font-semibold text-highlight hover:underline">Explore the client waitlist &rarr;</a>
            </article>
            <article class="rounded-3xl border border-line bg-surface p-7 shadow-sm">
                <p class="text-sm font-semibold text-highlight">For you and your team</p>
                <h3 class="mt-2 text-2xl font-bold">The tenant portal</h3>
                <p class="mt-3 text-copy">Sign in with your own account to manage waiting clients and your personal profile and availability. As the business Owner, you also manage users, branding, business waitlist hours, and invoices. Your portal is for your business, not ClientQ platform administration.</p>
                <a href="/portal-waitlist-screen" class="mt-5 inline-block font-semibold text-highlight hover:underline">Explore the team workspace &rarr;</a>
            </article>
        </div>
    </section>

    <section class="max-w-6xl mx-auto px-6 pb-16" aria-labelledby="ownerToolsHeading">
        <p class="font-semibold text-highlight">What ownership puts in your hands</p>
        <h2 id="ownerToolsHeading" class="mt-2 text-3xl font-bold">Manage the service day and the people behind it.</h2>
        <div class="mt-8 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            <?php foreach ($ownerTools as $tool): ?>
            <article class="rounded-3xl border border-line bg-surface p-6 shadow-sm">
                <h3 class="text-xl font-bold"><?= htmlspecialchars($tool['title']) ?></h3>
                <p class="mt-3 text-copy"><?= htmlspecialchars($tool['description']) ?></p>
                <a href="<?= htmlspecialchars($tool['href']) ?>" class="mt-5 inline-block font-semibold text-highlight hover:underline">See how it works &rarr;</a>
            </article>
            <?php endforeach; ?>
        </div>
        <p class="mt-6 text-sm text-muted">Every plan includes the waitlist and team portal. Appointment scheduling is included with Select and Premier, or available on Essentials for +$5/month ($44/month total). Business waitlist hours, personal waitlist availability, and appointment schedules are separate controls.</p>
    </section>

    <section class="border-y border-line bg-surface" aria-labelledby="accessHeading">
        <div class="max-w-6xl mx-auto px-6 py-16">
            <h2 id="accessHeading" class="text-3xl font-bold">Delegate without handing over every control.</h2>
            <p class="mt-4 max-w-3xl text-copy">Each person signs in with their own email and password. You assign their access level when inviting them; new users receive a temporary password and must choose a new one at first login.</p>
            <div class="mt-8 grid gap-6 md:grid-cols-3">
                <article class="rounded-2xl border border-line p-6">
                    <h3 class="text-xl font-bold">Owner</h3>
                    <p class="mt-3 text-copy">Manage all user access levels and any waiting client, plus Owner-only Business Settings and Invoices &amp; Payments. Maintain your own profile and appointment schedule.</p>
                </article>
                <article class="rounded-2xl border border-line p-6">
                    <h3 class="text-xl font-bold">Manager</h3>
                    <p class="mt-3 text-copy">Manage Staff accounts and any waiting client, plus your own profile and schedule. No access to Business Settings or billing.</p>
                </article>
                <article class="rounded-2xl border border-line p-6">
                    <h3 class="text-xl font-bold">Staff</h3>
                    <p class="mt-3 text-copy">Maintain your own profile and schedule, complete your own or unassigned waiting clients, and remove only your own clients. No user management, Business Settings, or billing access.</p>
                </article>
            </div>
        </div>
    </section>

    <section class="max-w-6xl mx-auto px-6 py-16" aria-labelledby="gettingStartedHeading">
        <h2 id="gettingStartedHeading" class="text-3xl font-bold">From signup to your first service day.</h2>
        <ol class="mt-7 list-decimal space-y-4 pl-6 text-copy">
            <li>Choose a plan and complete business signup. After verified payment, ClientQ creates your business site and Owner account.</li>
            <li>Open <strong class="text-heading">/admin/login</strong> on your business's ClientQ address and sign in with your Owner email and password.</li>
            <li>Set your branding and waitlist hours in Business, invite your team in Users, and have each person maintain their own profile and availability.</li>
            <li>Share your public sign-up link or downloadable QR code, then open Waitlist in the portal to manage arrivals. If your plan includes appointments, each team member saves their schedule under Reservations.</li>
        </ol>
        <p class="mt-6 text-sm text-muted">Already have a ClientQ business? Use your business's address, not the main advertising site, to sign in to the portal.</p>
        <div class="mt-10 flex flex-wrap gap-3">
            <a href="/signup" class="marketing-metal rounded-full bg-action px-6 py-3 font-semibold text-white hover:bg-actionHover">Create your business portal</a>
            <a href="/product-tour" class="rounded-full border border-line bg-surface px-6 py-3 font-semibold text-highlight hover:bg-raised">View the full product tour</a>
        </div>
    </section>
</main>
<?php marketingTourFooter(); ?>
