<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/marketing-tour-layout.php';

if (!isPlatformHost()) {
    http_response_code(404);
    exit('Page not found.');
}

marketingTourHeader(
    'Owner / Admin: Add a Staff User',
    'Watch a business Owner create a Staff account. Owners can also add another Owner/business admin or Manager through the access-level choices.',
    'videos'
);
?>
<main>
    <section class="max-w-6xl mx-auto px-6 py-16">
        <a href="/how-to-videos" class="font-semibold text-highlight hover:underline">&larr; All how-to videos</a>
        <p class="mt-7 text-sm font-semibold text-highlight">Portal | Owner / business admin</p>
        <h1 class="mt-2 text-3xl font-bold lg:text-4xl">Add a Staff user or another business admin.</h1>
        <p class="mt-4 max-w-4xl text-copy">Alex, signed in as the business Owner, opens Users, previews the Owner access option, then selects Staff and creates Jamie's account. An Owner can add another Owner/business admin, a Manager, or a Staff user. Managers can add Staff accounts only.</p>
        <p class="mt-4 text-sm text-muted">About 35 seconds &middot; Silent video with centered explanation pauses and English captions</p>
        <p id="addStaffDemoNotice" class="mt-5 rounded-2xl border border-line bg-surface p-4 text-sm text-copy">This demonstration uses copies of ClientQ's actual Users screen and account-creation handler with a temporary, isolated database. All Northside Barber accounts are fictional. Invitation delivery is simulated; no real email, SMS, or tenant account is created. &ldquo;Business admin&rdquo; means the tenant's Owner role, not ClientQ platform administration.</p>

        <figure class="mt-8">
            <div class="overflow-hidden rounded-2xl border-4 border-heading bg-heading shadow-xl">
                <video controls playsinline preload="metadata" poster="/assets/videos/portal-add-staff-poster.jpg"
                    aria-label="Business Owner previews admin and staff access choices, adds Jamie as Staff, and sees the new account"
                    aria-describedby="addStaffDemoNotice" class="block aspect-[1440/900] w-full bg-white">
                    <source src="/assets/videos/portal-add-staff.mp4?v=centered-pauses" type="video/mp4">
                    <track kind="captions" src="/assets/videos/portal-add-staff.vtt?v=centered-pauses" srclang="en" label="English steps" default>
                    <p>Your browser cannot play this video. <a href="/assets/videos/portal-add-staff.mp4?v=centered-pauses">Download the staff-creation demo</a> or use the written walkthrough.</p>
                </video>
            </div>
            <figcaption class="mt-4 text-center text-sm text-muted">Owners can add another Owner/business admin, Manager, or Staff user.</figcaption>
            <a href="/assets/videos/portal-add-staff.mp4?v=centered-pauses" download class="mt-3 block text-center text-sm font-semibold text-highlight hover:underline">Download the staff-creation video</a>
        </figure>

        <h2 class="mt-10 text-xl font-bold">Step-by-step walkthrough</h2>
        <ol class="mt-4 list-decimal space-y-3 pl-6 text-copy">
            <li>Sign in as an Owner/business admin and open <strong class="text-heading">Users</strong>.</li>
            <li>Review <strong class="text-heading">Access level</strong>. Choose Owner for another business admin, Manager for staff-account administration, or Staff for the smaller staff workspace. The video creates a Staff account.</li>
            <li>Enter the team member's first and last name, email, position, and optional profile details.</li>
            <li>Click <strong class="text-heading">Add User</strong>. ClientQ creates the account and emails a temporary-password invitation when delivery succeeds.</li>
            <li>Find the new user in the account list. Their first login requires choosing a new password.</li>
        </ol>
        <p class="mt-5 text-copy">Owner access includes Business and Invoices &amp; Payments. Managers can manage Staff accounts, but cannot assign Owner or Manager access or use owner-only business settings and billing. Adding active employees is subject to the business's plan limit. If invitation delivery fails, the account is not created.</p>
        <div class="mt-8 flex flex-wrap gap-3">
            <a href="/how-to-business-branding" class="marketing-metal rounded-full bg-action px-5 py-3 font-semibold text-white hover:bg-actionHover">Next video: business branding</a>
            <a href="/how-to-videos" class="rounded-full border border-line bg-surface px-5 py-3 font-semibold text-highlight hover:bg-raised">All how-to videos</a>
            <a href="/portal-users-screen" class="rounded-full border border-line bg-surface px-5 py-3 font-semibold text-highlight hover:bg-raised">Users &amp; access-level product tour</a>
        </div>
    </section>
</main>
<?php marketingTourFooter(); ?>
