<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/marketing-tour-layout.php';

if (!isPlatformHost()) {
    http_response_code(404);
    exit('Page not found.');
}

marketingTourHeader(
    'Staff: Delete a Client Signup',
    'Watch Staff remove a client and confirm deletion. Deleted signups are removed from client records, not retained as completed clients.',
    'videos'
);
?>
<main>
    <section class="max-w-6xl mx-auto px-6 py-16">
        <a href="/how-to-videos" class="font-semibold text-highlight hover:underline">&larr; All how-to videos</a>
        <p class="mt-7 text-sm font-semibold text-highlight">Portal | Staff client deletion</p>
        <h1 class="mt-2 text-3xl font-bold lg:text-4xl">Delete a signup instead of recording completion.</h1>
        <p class="mt-4 max-w-4xl text-copy">Taylor, signed in as Staff, removes Jamie's signup and confirms the irreversible deletion. Jamie leaves the waitlist, and the signup record is deleted. Deleted signups are not tracked as completed-client records. For a client you have served, use Mark as completed to retain the record instead.</p>
        <p class="mt-4 text-sm text-muted">About 24 seconds &middot; Silent video with on-screen explanations and English captions</p>
        <p id="deleteClientDemoNotice" class="mt-5 rounded-2xl border border-line bg-surface p-4 text-sm text-copy">This demonstration uses copies of the actual ClientQ portal screens and deletion handler with a temporary, isolated database and fictional Northside Barber clients. The record-check overlay is an explanatory annotation, not an application report screen. No real client is deleted and no real email or SMS is sent.</p>

        <figure class="mt-8">
            <div class="overflow-hidden rounded-2xl border-4 border-heading bg-heading shadow-xl">
                <video controls playsinline preload="metadata" poster="/assets/videos/portal-delete-client-poster.jpg"
                    aria-label="Staff removes Jamie, confirms deletion, and explains that deleted signups are not tracked as completed clients"
                    aria-describedby="deleteClientDemoNotice" class="block aspect-[1440/900] w-full bg-white">
                    <source src="/assets/videos/portal-delete-client.mp4" type="video/mp4">
                    <track kind="captions" src="/assets/videos/portal-delete-client.vtt" srclang="en" label="English steps" default>
                    <p>Your browser cannot play this video. <a href="/assets/videos/portal-delete-client.mp4">Download the staff deletion demo</a> or use the written walkthrough.</p>
                </video>
            </div>
            <figcaption class="mt-4 text-center text-sm text-muted">Deleted signups are not kept as completed-client records.</figcaption>
            <a href="/assets/videos/portal-delete-client.mp4" download class="mt-3 block text-center text-sm font-semibold text-highlight hover:underline">Download the staff deletion video</a>
        </figure>

        <h2 class="mt-10 text-xl font-bold">Step-by-step walkthrough</h2>
        <ol class="mt-4 list-decimal space-y-3 pl-6 text-copy">
            <li>Open <strong class="text-heading">Waitlist</strong> and find a client assigned to you.</li>
            <li>Click <strong class="text-heading">Remove</strong> on that client's row.</li>
            <li>Review the named client and the warning that deletion cannot be undone. Confirm with <strong class="text-heading">Remove</strong>, or choose Cancel to keep the signup.</li>
            <li>See the removal message and refreshed queue. The signup is deleted, rather than retained as a completed-client record.</li>
        </ol>
        <p class="mt-5 text-copy">Staff can remove their own waiting clients; Owners and Managers can remove any waiting client. Application logs may still record the removal action, but those logs are not a retained client signup or completed-client record.</p>
        <div class="mt-8 flex flex-wrap gap-3">
            <a href="/how-to-add-staff" class="marketing-metal rounded-full bg-action px-5 py-3 font-semibold text-white hover:bg-actionHover">Next video: add a staff user &rarr;</a>
            <a href="/how-to-complete-client" class="rounded-full border border-line bg-surface px-5 py-3 font-semibold text-highlight hover:bg-raised">Compare client completion</a>
        </div>
    </section>
</main>
<?php marketingTourFooter(); ?>
