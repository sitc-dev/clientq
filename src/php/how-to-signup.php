<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/marketing-tour-layout.php';

if (!isPlatformHost()) {
    http_response_code(404);
    exit('Page not found.');
}

marketingTourHeader(
    'How to Join the Waitlist',
    'Watch a client tap Sign Up, join the waitlist, and receive a simulated SMS with the confirmation code and self-deletion link.',
    'videos'
);
?>
<main>
    <section class="max-w-6xl mx-auto grid gap-10 px-6 py-16 lg:grid-cols-2 lg:items-start">
        <div>
            <a href="/how-to-videos" class="font-semibold text-highlight hover:underline">&larr; All how-to videos</a>
            <p class="mt-7 text-sm font-semibold text-highlight">Waitlist | Client signup</p>
            <h1 class="mt-2 text-3xl font-bold lg:text-4xl">Join the waitlist from your phone.</h1>
            <p class="mt-4 text-copy">From the business waitlist page, tap Sign Up and follow a client entering their details. See the automatic return to the Waitlist tab with a confirmation banner and the client's new queue entry. The demo then shows a simulated text notification and a phone-style SMS conversation with the matching confirmation code, self-deletion link, and STOP/HELP instructions.</p>
            <p class="mt-4 text-sm text-muted">About 45 seconds &middot; Silent video with centered explanation pauses and English step captions</p>
            <p id="mobileSignupDemoNotice" class="mt-5 rounded-2xl border border-line bg-surface p-4 text-sm text-copy">This scripted demonstration uses an isolated copy of the ClientQ waitlist screens with fictional Northside Barber client details and a fictional confirmation code. The SMS uses ClientQ's actual signup-message wording with a fictional sender and example deletion link. The notification and Messages screen are simulations, not ClientQ screens. No real tenant signup or SMS is created. Your business's branding, available staff, and phone messaging app may differ.</p>

            <h2 class="mt-8 text-xl font-bold">Step-by-step walkthrough</h2>
            <ol class="mt-4 list-decimal space-y-3 pl-6 text-copy">
                <li>Open your business's ClientQ waitlist page on your phone.</li>
                <li>Tap <strong class="text-heading">Sign Up</strong> and enter your name.</li>
                <li>Choose the number in your party, including yourself, and select a staff member.</li>
                <li>Review the text-message disclosure and enter your 10-digit phone number.</li>
                <li>Tap <strong class="text-heading">Submit</strong>. The page automatically returns to the <strong class="text-heading">Waitlist</strong> tab, shows a temporary confirmation banner, and lists your name in the queue. Keep your confirmation code.</li>
                <li>When text delivery succeeds, the confirmation text includes the same code, a link to delete the signup, and STOP/HELP instructions. The video shows this wording in a simulated phone conversation with a fictional deletion link, then returns to the waitlist.</li>
            </ol>
            <p class="mt-4 text-copy">The <strong class="text-heading">QR Code</strong> tab is only for sharing the waitlist page with other clients. You do not need to open that tab or scan a code to sign up once you are on the page.</p>
            <div class="mt-8 flex flex-wrap gap-3">
                <a href="/example-waitlist?tab=signup" class="marketing-metal rounded-full bg-action px-5 py-3 font-semibold text-white hover:bg-actionHover">Try the example signup</a>
                <a href="/how-to-self-deletion" class="rounded-full border border-line bg-surface px-5 py-3 font-semibold text-highlight hover:bg-raised">Next video: self-deletion &rarr;</a>
            </div>
        </div>

        <figure class="mx-auto w-full max-w-sm">
            <div class="overflow-hidden rounded-[2rem] border-8 border-heading bg-heading shadow-xl">
                <video controls playsinline preload="metadata" poster="/assets/videos/mobile-waitlist-signup-poster.jpg?v=direct-signup"
                    aria-label="Mobile signup demo with waitlist confirmation and simulated SMS with self-deletion link"
                    aria-describedby="mobileSignupDemoNotice"
                    class="block aspect-[390/844] w-full bg-white">
                    <source src="/assets/videos/mobile-waitlist-signup.mp4?v=direct-signup" type="video/mp4">
                    <track kind="captions" src="/assets/videos/mobile-waitlist-signup.vtt?v=direct-signup" srclang="en" label="English steps" default>
                    <p>Your browser cannot play this video. <a href="/assets/videos/mobile-waitlist-signup.mp4?v=direct-signup">Download the mobile signup demo</a> or use the written walkthrough.</p>
                </video>
            </div>
            <figcaption class="mt-4 text-center text-sm text-muted">Mobile signup demonstration &middot; Example data only</figcaption>
            <a href="/assets/videos/mobile-waitlist-signup.mp4?v=direct-signup" download class="mt-3 block text-center text-sm font-semibold text-highlight hover:underline">Download the video</a>
        </figure>
    </section>
</main>
<?php marketingTourFooter(); ?>
