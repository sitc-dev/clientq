<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/marketing-tour-layout.php';

if (!isPlatformHost()) {
    http_response_code(404);
    exit('Page not found.');
}

marketingTourHeader(
    'Portal Staff Login and Tab Tour',
    'Watch a staff member sign in and scroll through Waitlist, the full My Profile form, and Reservations, with captions comparing Staff and Owner access.',
    'videos'
);
?>
<main>
    <section class="max-w-6xl mx-auto px-6 py-16">
        <a href="/how-to-videos" class="font-semibold text-highlight hover:underline">&larr; All how-to videos</a>
        <p class="mt-7 text-sm font-semibold text-highlight">Portal | Staff</p>
        <h1 class="mt-2 text-3xl font-bold lg:text-4xl">Sign in as Staff and explore the tabs.</h1>
        <p class="mt-4 max-w-4xl text-copy">Follow a staff member signing in, then opening and scrolling through Waitlist, My Profile, and Reservations. My Profile includes name, address, phone, email, and Change Password fields below the initial view. The bottom captions highlight that Staff has fewer tabs than the owner / business admin. This video previews the full screens without editing fields or demonstrating their functionality.</p>
        <p class="mt-4 text-sm text-muted">About 45 seconds &middot; Silent video with centered explanation pauses and English caption track</p>
        <p id="staffPortalDemoNotice" class="mt-5 rounded-2xl border border-line bg-surface p-4 text-sm text-copy">Recorded using isolated copies of ClientQ's portal screens with a fictional Northside Barber staff account and read-only demonstration data. No real account is signed into or changed. Branding and plan-dependent features may differ for your business.</p>

        <figure class="mt-8">
            <div class="overflow-hidden rounded-2xl border-4 border-heading bg-heading shadow-xl">
                <video controls playsinline preload="metadata" poster="/assets/videos/portal-staff-tour-poster.jpg?v=scroll-tabs"
                    aria-label="Staff login and scrolling three-tab portal overview including profile, contact, and password fields"
                    aria-describedby="staffPortalDemoNotice" class="block aspect-[1440/900] w-full bg-white">
                    <source src="/assets/videos/portal-staff-tour.mp4?v=centered-pauses" type="video/mp4">
                    <track kind="captions" src="/assets/videos/portal-staff-tour.vtt?v=centered-pauses" srclang="en" label="English role tour" default>
                    <p>Your browser cannot play this video. <a href="/assets/videos/portal-staff-tour.mp4?v=centered-pauses">Download the staff portal tour</a> or use the written walkthrough.</p>
                </video>
            </div>
            <figcaption class="mt-4 text-center text-sm text-muted">Staff &middot; Three workspace tabs &middot; Fictional navigation demonstration</figcaption>
            <a href="/assets/videos/portal-staff-tour.mp4?v=centered-pauses" download class="mt-3 block text-center text-sm font-semibold text-highlight hover:underline">Download the staff portal video</a>
        </figure>

        <div class="mt-10 grid gap-8 lg:grid-cols-2">
            <div>
                <h2 class="text-xl font-bold">Tabs shown in the video</h2>
                <ol class="mt-4 list-decimal space-y-3 pl-6 text-copy">
                    <li>Sign in with the staff member's personal account.</li>
                    <li><strong class="text-heading">Waitlist:</strong> scroll through the queue visible to Staff.</li>
                    <li><strong class="text-heading">My Profile:</strong> scroll from daily availability and photo upload through name and experience, private address and phone, login email, and the complete Change Password form.</li>
                    <li><strong class="text-heading">Reservations:</strong> scroll through the staff member's own appointment schedule and reservations.</li>
                    <li>Return to Waitlist and compare the three staff workspace tabs with the owner's six.</li>
                </ol>
            </div>
            <div>
                <h2 class="text-xl font-bold">A smaller, role-specific workspace</h2>
                <p class="mt-4 text-copy">Staff does not have Users, Business, or Invoices &amp; Payments. Those additional owner tabs cover account management, business settings, and billing. Managers can also access Users; Business and Invoices &amp; Payments remain owner-only. Logout is an account action, not a workspace tab.</p>
                <p class="mt-4 text-copy">Reservations requires an appointment-enabled plan and shows the staff member's own schedule. No clients are completed or removed, and no profile, schedule, or reservation is changed in this tour.</p>
                <div class="mt-6 flex flex-wrap gap-3">
                    <a href="/how-to-complete-client" class="marketing-metal rounded-full bg-action px-5 py-3 font-semibold text-white hover:bg-actionHover">Next video: complete a client &rarr;</a>
                    <a href="/how-to-owner-portal" class="rounded-full border border-line bg-surface px-5 py-3 font-semibold text-highlight hover:bg-raised">Compare the owner portal</a>
                    <a href="/how-to-videos" class="rounded-full border border-line bg-surface px-5 py-3 font-semibold text-highlight hover:bg-raised">All how-to videos</a>
                </div>
            </div>
        </div>
    </section>
</main>
<?php marketingTourFooter(); ?>
