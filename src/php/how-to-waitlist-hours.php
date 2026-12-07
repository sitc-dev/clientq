<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/marketing-tour-layout.php';

if (!isPlatformHost()) {
    http_response_code(404);
    exit('Page not found.');
}

marketingTourHeader(
    'Owner / Admin: Set Waitlist Hours',
    'Watch an Owner set daily waitlist opening and closing times in Eastern time, save the workday, and verify the hours after reloading.',
    'videos'
);
?>
<main>
    <section class="max-w-6xl mx-auto px-6 py-16">
        <a href="/how-to-videos" class="font-semibold text-highlight hover:underline">&larr; All how-to videos</a>
        <p class="mt-7 text-sm font-semibold text-highlight">Portal | Owner / business admin</p>
        <h1 class="mt-2 text-3xl font-bold lg:text-4xl">Set when clients can join your waitlist.</h1>
        <p class="mt-4 max-w-4xl text-copy">Alex opens Business, chooses a future workday, and sets the waitlist to open at 9:00 AM and close at 6:00 PM Eastern time. After saving, Alex reloads the page and selects the same workday to verify the saved hours.</p>
        <p class="mt-4 text-sm text-muted">About 27 seconds &middot; Silent video with centered explanation pauses and English captions</p>
        <p id="waitlistHoursDemoNotice" class="mt-5 rounded-2xl border border-line bg-surface p-4 text-sm text-copy">This demonstration uses copies of ClientQ's actual Business screen and daily-hours handler with a temporary, isolated database. The account and business hours are fictional; no real tenant schedule is changed. The centered panel is a video explanation, not another portal screen. &ldquo;Business admin&rdquo; means the tenant's Owner role, not ClientQ platform administration.</p>

        <figure class="mt-8">
            <div class="overflow-hidden rounded-2xl border-4 border-heading bg-heading shadow-xl">
                <video controls playsinline preload="metadata" poster="/assets/videos/portal-waitlist-hours-poster.jpg"
                    aria-label="Owner sets waitlist opening and closing times, saves, and verifies the workday after reloading"
                    aria-describedby="waitlistHoursDemoNotice" class="block aspect-[1440/900] w-full bg-white">
                    <source src="/assets/videos/portal-waitlist-hours.mp4" type="video/mp4">
                    <track kind="captions" src="/assets/videos/portal-waitlist-hours.vtt" srclang="en" label="English steps" default>
                    <p>Your browser cannot play this video. <a href="/assets/videos/portal-waitlist-hours.mp4">Download the waitlist-hours demo</a> or use the written walkthrough.</p>
                </video>
            </div>
            <figcaption class="mt-4 text-center text-sm text-muted">Owner-only daily waitlist hours &middot; Eastern time &middot; The existing queue remains visible</figcaption>
            <a href="/assets/videos/portal-waitlist-hours.mp4" download class="mt-3 block text-center text-sm font-semibold text-highlight hover:underline">Download the waitlist-hours video</a>
        </figure>

        <h2 class="mt-10 text-xl font-bold">Step-by-step walkthrough</h2>
        <ol class="mt-4 list-decimal space-y-3 pl-6 text-copy">
            <li>Sign in as an Owner/business admin and open <strong class="text-heading">Business</strong>.</li>
            <li>Under <strong class="text-heading">Daily waitlist hours</strong>, choose today or a future <strong class="text-heading">Workday</strong>.</li>
            <li>Set <strong class="text-heading">Waitlist opens</strong> and <strong class="text-heading">Waitlist closes</strong> in Eastern time. Closing must be after opening on the same day.</li>
            <li>Click <strong class="text-heading">Save waitlist hours</strong> and look for <strong class="text-heading">Daily hours saved.</strong></li>
            <li>Reload Business and select that workday again to check the saved opening and closing times.</li>
        </ol>
        <p class="mt-5 text-copy">These settings apply to one workday, not a recurring weekly schedule. Each day defaults to 8:00 AM-4:30 PM until changed. Outside the business's signup window, the existing queue remains visible; changing hours does not clear it. New signups also depend on staff availability. Personal daily availability and appointment schedules are separate.</p>
        <p class="mt-4 text-copy">Only Owners/business admins can change business waitlist hours; Managers and Staff cannot. To close the waitlist for an entire workday, use <strong class="text-heading">Close the waitlist for this day</strong> and save. That optional setting is not demonstrated in this video.</p>
        <div class="mt-8 flex flex-wrap gap-3">
            <a href="/how-to-videos" class="marketing-metal rounded-full bg-action px-5 py-3 font-semibold text-white hover:bg-actionHover">All how-to videos</a>
            <a href="/portal-business-screen" class="rounded-full border border-line bg-surface px-5 py-3 font-semibold text-highlight hover:bg-raised">Business settings product tour</a>
            <a href="/how-to-staff-availability" class="rounded-full border border-line bg-surface px-5 py-3 font-semibold text-highlight hover:bg-raised">Staff availability video</a>
        </div>
    </section>
</main>
<?php marketingTourFooter(); ?>
