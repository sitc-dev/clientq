<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/marketing-tour-layout.php';

if (!isPlatformHost()) {
    http_response_code(404);
    exit('Page not found.');
}

marketingTourHeader(
    'Staff: Set Daily Waitlist Availability',
    'Watch Staff save personal daily waitlist start and end times, verify persistence after reloading, and mark another workday off.',
    'videos'
);
?>
<main>
    <section class="max-w-6xl mx-auto px-6 py-16">
        <a href="/how-to-videos" class="font-semibold text-highlight hover:underline">&larr; All how-to videos</a>
        <p class="mt-7 text-sm font-semibold text-highlight">Portal | Staff</p>
        <h1 class="mt-2 text-3xl font-bold lg:text-4xl">Set your daily waitlist availability.</h1>
        <p class="mt-4 max-w-4xl text-copy">Taylor opens My Profile, chooses a future workday, and saves a 9:00 AM-5:00 PM workday in Eastern time. The video verifies those times after reloading, then saves a different workday as a day off.</p>
        <p class="mt-4 text-sm text-muted">About 31 seconds &middot; Silent video with centered explanation pauses and English captions</p>
        <p id="availabilityDemoNotice" class="mt-5 rounded-2xl border border-line bg-surface p-4 text-sm text-copy">This demonstration uses copies of ClientQ's actual My Profile screen and daily-hours handler with a temporary, isolated database. All accounts and schedules are fictional; no real staff availability is changed. The centered panel is a video explanation, not another portal screen.</p>

        <figure class="mt-8">
            <div class="overflow-hidden rounded-2xl border-4 border-heading bg-heading shadow-xl">
                <video controls playsinline preload="metadata" poster="/assets/videos/portal-staff-availability-poster.jpg?v=matching-colors"
                    aria-label="Staff sets personal start and end times, checks the saved workday, and marks another day off"
                    aria-describedby="availabilityDemoNotice" class="block aspect-[1440/900] w-full bg-white">
                    <source src="/assets/videos/portal-staff-availability.mp4?v=matching-colors" type="video/mp4">
                    <track kind="captions" src="/assets/videos/portal-staff-availability.vtt" srclang="en" label="English steps" default>
                    <p>Your browser cannot play this video. <a href="/assets/videos/portal-staff-availability.mp4?v=matching-colors">Download the staff-availability demo</a> or use the written walkthrough.</p>
                </video>
            </div>
            <figcaption class="mt-4 text-center text-sm text-muted">Personal daily waitlist availability &middot; Eastern time &middot; Appointment schedules are separate</figcaption>
            <a href="/assets/videos/portal-staff-availability.mp4?v=matching-colors" download class="mt-3 block text-center text-sm font-semibold text-highlight hover:underline">Download the staff-availability video</a>
        </figure>

        <h2 class="mt-10 text-xl font-bold">Step-by-step walkthrough</h2>
        <ol class="mt-4 list-decimal space-y-3 pl-6 text-copy">
            <li>Sign in with your Staff account and open <strong class="text-heading">My Profile</strong>.</li>
            <li>Under <strong class="text-heading">My daily waitlist availability</strong>, choose today or a future workday.</li>
            <li>Set <strong class="text-heading">I start at</strong> and <strong class="text-heading">I finish at</strong> in Eastern time. The end must be after the start.</li>
            <li>Click <strong class="text-heading">Save my availability</strong>. Reload and select the same workday to check the saved values.</li>
            <li>For a day off, choose that workday, check <strong class="text-heading">I am not working this day</strong>, and save again.</li>
        </ol>
        <p class="mt-5 text-copy">Each workday has separate settings and defaults to 8:00 AM-4:30 PM until changed. Clients may join before your start time with a notice; off-duty and finished staff are hidden from signup. Staff can save only their own availability. Business daily waitlist hours are Owner-managed, and appointment schedules are configured separately in Reservations.</p>
        <div class="mt-8 flex flex-wrap gap-3">
            <a href="/how-to-waitlist-hours" class="marketing-metal rounded-full bg-action px-5 py-3 font-semibold text-white hover:bg-actionHover">Next video: business waitlist hours</a>
            <a href="/how-to-videos" class="rounded-full border border-line bg-surface px-5 py-3 font-semibold text-highlight hover:bg-raised">All how-to videos</a>
            <a href="/portal-profile-screen" class="rounded-full border border-line bg-surface px-5 py-3 font-semibold text-highlight hover:bg-raised">My Profile product tour</a>
        </div>
    </section>
</main>
<?php marketingTourFooter(); ?>
