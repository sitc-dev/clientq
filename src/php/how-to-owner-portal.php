<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/marketing-tour-layout.php';

if (!isPlatformHost()) {
    http_response_code(404);
    exit('Page not found.');
}

marketingTourHeader(
    'Portal Owner Login and Tab Tour',
    'Watch a business owner sign in and scroll through all six ClientQ portal tabs, including the full My Profile form and owner-only business and billing screens.',
    'videos'
);
?>
<main>
    <section class="max-w-6xl mx-auto px-6 py-16">
        <a href="/how-to-videos" class="font-semibold text-highlight hover:underline">&larr; All how-to videos</a>
        <p class="mt-7 text-sm font-semibold text-highlight">Portal | Owner / business admin</p>
        <h1 class="mt-2 text-3xl font-bold lg:text-4xl">Sign in as the owner and explore the tabs.</h1>
        <p class="mt-4 max-w-4xl text-copy">Follow a business owner signing in, then opening and scrolling through Waitlist, My Profile, Reservations, Users, Business, and Invoices &amp; Payments. My Profile includes the name, address, phone, email, and Change Password fields below the initial view. This is a navigation and scrolling overview only: no client actions, profile edits, scheduling changes, user management, settings changes, or payments are demonstrated.</p>
        <p class="mt-4 text-sm text-muted">About 72 seconds &middot; Silent video with centered explanation pauses and English caption track</p>
        <p id="ownerPortalDemoNotice" class="mt-5 rounded-2xl border border-line bg-surface p-4 text-sm text-copy">Recorded using isolated copies of ClientQ's portal screens with fictional Northside Barber accounts and read-only demonstration data. No real account is signed into or changed. &ldquo;Business admin&rdquo; here means the tenant's Owner role, not ClientQ platform administration. Branding and plan-dependent features may differ for your business.</p>

        <figure class="mt-8">
            <div class="overflow-hidden rounded-2xl border-4 border-heading bg-heading shadow-xl">
                <video controls playsinline preload="metadata" poster="/assets/videos/portal-owner-tour-poster.jpg?v=scroll-tabs"
                    aria-label="Owner login and scrolling six-tab portal overview including profile, contact, and password fields"
                    aria-describedby="ownerPortalDemoNotice" class="block aspect-[1440/900] w-full bg-white">
                    <source src="/assets/videos/portal-owner-tour.mp4?v=centered-pauses" type="video/mp4">
                    <track kind="captions" src="/assets/videos/portal-owner-tour.vtt?v=centered-pauses" srclang="en" label="English role tour" default>
                    <p>Your browser cannot play this video. <a href="/assets/videos/portal-owner-tour.mp4?v=centered-pauses">Download the owner portal tour</a> or use the written walkthrough.</p>
                </video>
            </div>
            <figcaption class="mt-4 text-center text-sm text-muted">Owner / business admin &middot; Six workspace tabs &middot; Fictional navigation demonstration</figcaption>
            <a href="/assets/videos/portal-owner-tour.mp4?v=centered-pauses" download class="mt-3 block text-center text-sm font-semibold text-highlight hover:underline">Download the owner portal video</a>
        </figure>

        <div class="mt-10 grid gap-8 lg:grid-cols-2">
            <div>
                <h2 class="text-xl font-bold">Tabs shown in the video</h2>
                <ol class="mt-4 list-decimal space-y-3 pl-6 text-copy">
                    <li>Sign in with the owner's personal account.</li>
                    <li><strong class="text-heading">Waitlist:</strong> scroll through the signed-in queue.</li>
                    <li><strong class="text-heading">My Profile:</strong> scroll from daily availability and photo upload through name and experience, private address and phone, login email, and the complete Change Password form.</li>
                    <li><strong class="text-heading">Reservations:</strong> scroll through the owner's own appointment schedule and reservations.</li>
                    <li><strong class="text-heading">Users:</strong> scroll from the account form to existing staff accounts and access levels.</li>
                    <li><strong class="text-heading">Business:</strong> scroll through daily waitlist hours, the logo preview, and business colors.</li>
                    <li><strong class="text-heading">Invoices &amp; Payments:</strong> scroll from subscription billing through the invoice list.</li>
                </ol>
            </div>
            <div>
                <h2 class="text-xl font-bold">What the owner has that Staff does not</h2>
                <p class="mt-4 text-copy">Staff shares Waitlist, My Profile, and Reservations. Owners also have Users, Business, and Invoices &amp; Payments. Managers can access Users too, but Business and Invoices &amp; Payments are owner-only. Logout is an account action, not one of the six workspace tabs.</p>
                <p class="mt-4 text-copy">Reservations requires an appointment-enabled plan. Each person's Reservations tab is their own schedule, not an owner-wide calendar. The video opens and scrolls through each tab; it does not use the controls within them.</p>
                <div class="mt-6 flex flex-wrap gap-3">
                    <a href="/how-to-staff-portal" class="marketing-metal rounded-full bg-action px-5 py-3 font-semibold text-white hover:bg-actionHover">Next video: staff portal &rarr;</a>
                    <a href="/business-portal" class="rounded-full border border-line bg-surface px-5 py-3 font-semibold text-highlight hover:bg-raised">Portal overview</a>
                </div>
            </div>
        </div>
    </section>
</main>
<?php marketingTourFooter(); ?>
