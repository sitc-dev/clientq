<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/marketing-tour-layout.php';

if (!isPlatformHost()) {
    http_response_code(404);
    exit('Page not found.');
}

marketingTourHeader(
    'How to Read Staff Profiles',
    'Watch a client tap See Staff Profiles, read a staff member\'s details, compare another profile, and return to the waitlist without signing up.',
    'videos'
);
?>
<main>
    <section class="max-w-6xl mx-auto grid gap-10 px-6 py-16 lg:grid-cols-2 lg:items-start">
        <div>
            <a href="/how-to-videos" class="font-semibold text-highlight hover:underline">&larr; All how-to videos</a>
            <p class="mt-7 text-sm font-semibold text-highlight">Waitlist | Staff profiles</p>
            <h1 class="mt-2 text-3xl font-bold lg:text-4xl">Get to know the team from the waitlist.</h1>
            <p class="mt-4 text-copy">Tap <strong class="text-heading">See Staff Profiles</strong> on the business waitlist, then open Taylor's profile to read the name, nickname, position, experience, and additional information. Open Alex's profile to compare details: Taylor's profile closes automatically. The video ends back on the same waitlist without creating a signup.</p>
            <p class="mt-4 text-sm text-muted">About 30 seconds &middot; Silent video with a centered explanation pause and English step captions</p>
            <p id="staffProfilesDemoNotice" class="mt-5 rounded-2xl border border-line bg-surface p-4 text-sm text-copy">This scripted demonstration uses an isolated copy of ClientQ's public waitlist and staff-profile screens with fictional Northside Barber staff and clients. No real tenant records are read or changed, and no login, signup, email, or SMS is created. Your business's branding and staff details may differ.</p>

            <h2 class="mt-8 text-xl font-bold">Step-by-step walkthrough</h2>
            <ol class="mt-4 list-decimal space-y-3 pl-6 text-copy">
                <li>Open your business's ClientQ waitlist page.</li>
                <li>Tap <strong class="text-heading">See Staff Profiles</strong> below the client list. You do not need to sign in.</li>
                <li>Tap a staff member's name or arrow to expand their profile. Read their name, nickname when provided, position, experience, and any additional information.</li>
                <li>Tap another staff member to compare profiles. Only one profile is open at a time; tapping the open profile again closes it.</li>
                <li>Tap <strong class="text-heading">Back to Client List View</strong> to return to the waitlist.</li>
            </ol>
            <p class="mt-4 text-copy">Reading profiles is optional and does not add you to the queue. Use the <strong class="text-heading">Sign Up</strong> tab when you are ready to join.</p>
            <div class="mt-8 flex flex-wrap gap-3">
                <a href="/staff-profiles-screen" class="rounded-full border border-line bg-surface px-5 py-3 font-semibold text-highlight hover:bg-raised">Explore the staff-profiles tour</a>
                <a href="/how-to-signup" class="rounded-full border border-line bg-surface px-5 py-3 font-semibold text-highlight hover:bg-raised">Watch client signup &rarr;</a>
            </div>
        </div>

        <figure class="mx-auto w-full max-w-sm">
            <div class="overflow-hidden rounded-[2rem] border-8 border-heading bg-heading shadow-xl">
                <video controls playsinline preload="metadata" poster="/assets/videos/mobile-staff-profiles-poster.jpg"
                    aria-label="Client taps See Staff Profiles, reads Taylor and Alex's fictional profiles, and returns to the waitlist"
                    aria-describedby="staffProfilesDemoNotice"
                    class="block aspect-[390/844] w-full bg-white">
                    <source src="/assets/videos/mobile-staff-profiles.mp4" type="video/mp4">
                    <track kind="captions" src="/assets/videos/mobile-staff-profiles.vtt" srclang="en" label="English steps" default>
                    <p>Your browser cannot play this video. <a href="/assets/videos/mobile-staff-profiles.mp4">Download the staff-profiles demo</a> or use the written walkthrough.</p>
                </video>
            </div>
            <figcaption class="mt-4 text-center text-sm text-muted">Public staff-profiles demonstration &middot; Fictional data only</figcaption>
            <a href="/assets/videos/mobile-staff-profiles.mp4" download class="mt-3 block text-center text-sm font-semibold text-highlight hover:underline">Download the staff-profiles video</a>
        </figure>
    </section>
</main>
<?php marketingTourFooter(); ?>
