<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/marketing-tour-layout.php';

if (!isPlatformHost()) {
    http_response_code(404);
    exit('Page not found.');
}

marketingTourHeader(
    'Mark a Client as Completed',
    'Watch Staff complete a waiting client. ClientQ removes the client from the active queue while retaining the signup record, unlike deletion.',
    'videos'
);
?>
<main>
    <section class="max-w-6xl mx-auto px-6 py-16">
        <a href="/how-to-videos" class="font-semibold text-highlight hover:underline">&larr; All how-to videos</a>
        <p class="mt-7 text-sm font-semibold text-highlight">Portal | Staff client completion</p>
        <h1 class="mt-2 text-3xl font-bold lg:text-4xl">Complete a client without deleting the record.</h1>
        <p class="mt-4 max-w-4xl text-copy">Taylor, signed in as Staff, marks Jamie as completed after service. Jamie disappears from the active waitlist, but ClientQ keeps the signup record with its waiting status turned off. Completion retains a record of the client; it is not the same as deleting the signup.</p>
        <p class="mt-4 text-sm text-muted">About 21 seconds &middot; Silent video with on-screen explanations and English captions</p>
        <p id="completeClientDemoNotice" class="mt-5 rounded-2xl border border-line bg-surface p-4 text-sm text-copy">This demonstration uses copies of the actual ClientQ portal screens and completion handler with a temporary, isolated database and fictional Northside Barber clients. The record-check overlay is an explanatory annotation, not a ClientQ completed-history or reporting screen. No real tenant, client, email, or SMS is affected.</p>

        <figure class="mt-8">
            <div class="overflow-hidden rounded-2xl border-4 border-heading bg-heading shadow-xl">
                <video controls playsinline preload="metadata" poster="/assets/videos/portal-complete-client-poster.jpg"
                    aria-label="Staff marks Jamie as completed and explains that ClientQ retains the signup record"
                    aria-describedby="completeClientDemoNotice" class="block aspect-[1440/900] w-full bg-white">
                    <source src="/assets/videos/portal-complete-client.mp4" type="video/mp4">
                    <track kind="captions" src="/assets/videos/portal-complete-client.vtt" srclang="en" label="English steps" default>
                    <p>Your browser cannot play this video. <a href="/assets/videos/portal-complete-client.mp4">Download the completion demo</a> or use the written walkthrough.</p>
                </video>
            </div>
            <figcaption class="mt-4 text-center text-sm text-muted">Completed clients leave the queue; their signup records are kept.</figcaption>
            <a href="/assets/videos/portal-complete-client.mp4" download class="mt-3 block text-center text-sm font-semibold text-highlight hover:underline">Download the completion video</a>
        </figure>

        <h2 class="mt-10 text-xl font-bold">Step-by-step walkthrough</h2>
        <ol class="mt-4 list-decimal space-y-3 pl-6 text-copy">
            <li>Open the signed-in <strong class="text-heading">Waitlist</strong> tab and find the client you have served.</li>
            <li>Click <strong class="text-heading">Mark as completed</strong> on the client's row.</li>
            <li>See the completion message and the refreshed waitlist without that client.</li>
            <li>Understand the distinction: completion keeps the client signup record as inactive; <strong class="text-heading">Remove</strong> deletes it instead.</li>
        </ol>
        <p class="mt-5 text-copy">Staff can complete clients assigned to them or to First available staff. Owners and Managers can complete any waiting client. Retaining the record does not add a separate Completed tab to the portal.</p>
        <div class="mt-8 flex flex-wrap gap-3">
            <a href="/how-to-delete-client" class="marketing-metal rounded-full bg-action px-5 py-3 font-semibold text-white hover:bg-actionHover">Next video: delete a client &rarr;</a>
            <a href="/how-to-videos" class="rounded-full border border-line bg-surface px-5 py-3 font-semibold text-highlight hover:bg-raised">All how-to videos</a>
        </div>
    </section>
</main>
<?php marketingTourFooter(); ?>
