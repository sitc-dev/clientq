<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/marketing-tour-layout.php';

if (!isPlatformHost()) {
    http_response_code(404);
    exit('Page not found.');
}

marketingTourHeader(
    'How to Delete Your Sign-Up',
    'Watch Jamie open the confirmation SMS link, verify the signup phone number, confirm self-deletion, and return to the waitlist.',
    'videos'
);
?>
<main>
    <section class="max-w-6xl mx-auto grid gap-10 px-6 py-16 lg:grid-cols-2 lg:items-start">
        <div>
            <a href="/how-to-videos" class="font-semibold text-highlight hover:underline">&larr; All how-to videos</a>
            <p class="mt-7 text-sm font-semibold text-highlight">Waitlist | Client self-deletion</p>
            <h1 class="mt-2 text-3xl font-bold lg:text-4xl">Delete your own signup from the confirmation text.</h1>
            <p class="mt-4 text-copy">Begin with Jamie's signup SMS and follow its deletion link. Watch Jamie verify the signup phone number, review the correct record, and confirm deletion. The video ends back on the waitlist without Jamie, with the bottom caption <strong class="text-heading">Jamie self-deleted</strong>.</p>
            <p class="mt-4 text-sm text-muted">About 40 seconds &middot; Silent video with centered explanation pauses and English step captions</p>
            <p id="selfDeletionDemoNotice" class="mt-5 rounded-2xl border border-line bg-surface p-4 text-sm text-copy">This is a scripted demonstration using ClientQ's deletion screens and fictional client records. Both text messages, the sender, deletion link, and verification code are simulated. No real SMS is sent or tenant record deleted. The phone messaging screen may look different on your device.</p>

            <h2 class="mt-8 text-xl font-bold">Step-by-step walkthrough</h2>
            <ol class="mt-4 list-decimal space-y-3 pl-6 text-copy">
                <li>Open your signup confirmation text and tap the <strong class="text-heading">Delete this sign-up</strong> link. Opening it alone does not delete anything.</li>
                <li>Enter the phone number used for that signup and tap <strong class="text-heading">Send Verification Code</strong>.</li>
                <li>Read the new six-digit code sent to your phone. This verification code is different from the original signup confirmation code.</li>
                <li>Enter the six-digit code and tap <strong class="text-heading">Verify Code</strong>, then <strong class="text-heading">Delete My Sign-Up</strong>.</li>
                <li>Review the name, original confirmation code, staff member, and signup time. Tap <strong class="text-heading">Confirm Deletion</strong> only if this is the record you want to permanently remove.</li>
                <li>Tap <strong class="text-heading">Back to Waitlist</strong> to see the queue without your deleted entry. Other signups using your phone number are not changed.</li>
            </ol>
            <p class="mt-6 text-sm font-semibold text-highlight">Deletion cannot be undone. Never share your verification code.</p>
            <a href="/how-to-signup" class="mt-8 inline-block rounded-full border border-line bg-surface px-5 py-3 font-semibold text-highlight hover:bg-raised">&larr; Watch client signup</a>
        </div>

        <figure class="mx-auto w-full max-w-sm">
            <div class="overflow-hidden rounded-[2rem] border-8 border-heading bg-heading shadow-xl">
                <video controls playsinline preload="metadata" poster="/assets/videos/mobile-waitlist-self-deletion-poster.jpg"
                    aria-label="Jamie verifies and self-deletes a fictional signup, then disappears from the waitlist"
                    aria-describedby="selfDeletionDemoNotice"
                    class="block aspect-[390/844] w-full bg-white">
                    <source src="/assets/videos/mobile-waitlist-self-deletion.mp4?v=centered-pauses" type="video/mp4">
                    <track kind="captions" src="/assets/videos/mobile-waitlist-self-deletion.vtt?v=centered-pauses" srclang="en" label="English steps" default>
                    <p>Your browser cannot play this video. <a href="/assets/videos/mobile-waitlist-self-deletion.mp4?v=centered-pauses">Download the self-deletion demo</a> or use the written walkthrough.</p>
                </video>
            </div>
            <figcaption class="mt-4 text-center text-sm text-muted">Jamie self-deleted &middot; Fictional demonstration</figcaption>
            <a href="/assets/videos/mobile-waitlist-self-deletion.mp4?v=centered-pauses" download class="mt-3 block text-center text-sm font-semibold text-highlight hover:underline">Download the self-deletion video</a>
        </figure>
    </section>
</main>
<?php marketingTourFooter(); ?>
