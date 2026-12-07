<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/marketing-tour-layout.php';

if (!isPlatformHost()) {
    http_response_code(404);
    exit('Page not found.');
}

marketingTourHeader(
    'Owner / Admin: Update Business Branding',
    'Watch an Owner upload a business logo, save primary and accent colors, and preview the branding shared by the portal and public waitlist.',
    'videos'
);
?>
<main>
    <section class="max-w-6xl mx-auto px-6 py-16">
        <a href="/how-to-videos" class="font-semibold text-highlight hover:underline">&larr; All how-to videos</a>
        <p class="mt-7 text-sm font-semibold text-highlight">Portal | Owner / business admin</p>
        <h1 class="mt-2 text-3xl font-bold lg:text-4xl">Make the waitlist and portal look like your business.</h1>
        <p class="mt-4 max-w-4xl text-copy">Alex opens Business, uploads Northside Barber's fictional logo, then updates Primary and Accent colors separately. After the settings reload, the saved branding appears in the portal header and on the public waitlist.</p>
        <p class="mt-4 text-sm text-muted">About 36 seconds &middot; Silent video with centered explanation pauses and English captions</p>
        <p id="brandingDemoNotice" class="mt-5 rounded-2xl border border-line bg-surface p-4 text-sm text-copy">This demonstration uses copies of ClientQ's actual Business screen and branding handlers with a temporary, isolated database and upload directory. The business, account, and logo are fictional. No real tenant branding is changed. The centered panel is a video explanation, not another portal screen.</p>

        <figure class="mt-8">
            <div class="overflow-hidden rounded-2xl border-4 border-heading bg-heading shadow-xl">
                <video controls playsinline preload="metadata" poster="/assets/videos/portal-business-branding-poster.jpg"
                    aria-label="Owner uploads a business logo, saves colors, and previews the branded portal and public waitlist"
                    aria-describedby="brandingDemoNotice" class="block aspect-[1440/900] w-full bg-white">
                    <source src="/assets/videos/portal-business-branding.mp4" type="video/mp4">
                    <track kind="captions" src="/assets/videos/portal-business-branding.vtt" srclang="en" label="English steps" default>
                    <p>Your browser cannot play this video. <a href="/assets/videos/portal-business-branding.mp4">Download the business-branding demo</a> or use the written walkthrough.</p>
                </video>
            </div>
            <figcaption class="mt-4 text-center text-sm text-muted">Owner-only branding &middot; One saved logo and color theme across the waitlist and portal</figcaption>
            <a href="/assets/videos/portal-business-branding.mp4" download class="mt-3 block text-center text-sm font-semibold text-highlight hover:underline">Download the business-branding video</a>
        </figure>

        <h2 class="mt-10 text-xl font-bold">Step-by-step walkthrough</h2>
        <ol class="mt-4 list-decimal space-y-3 pl-6 text-copy">
            <li>Sign in as an Owner/business admin and open <strong class="text-heading">Business</strong>. Scroll to the logo and color settings.</li>
            <li>Choose a PNG, JPEG, or WebP logo no larger than 2 MB. ClientQ previews the image and suggests colors from the logo.</li>
            <li>Click <strong class="text-heading">Upload Logo</strong> to save the logo and selected colors.</li>
            <li>To update colors independently, choose <strong class="text-heading">Primary</strong> and <strong class="text-heading">Accent</strong>, then click <strong class="text-heading">Save colors</strong>. You do not need to upload the logo again.</li>
            <li>Check the saved settings after the page reloads, then open the public waitlist to see the same business branding.</li>
        </ol>
        <p class="mt-5 text-copy">Light colors are adjusted for readable text. Business settings are available to Owners, not Managers or Staff. These branding updates do not change daily waitlist hours, staff availability, or appointment schedules.</p>
        <div class="mt-8 flex flex-wrap gap-3">
            <a href="/how-to-staff-availability" class="marketing-metal rounded-full bg-action px-5 py-3 font-semibold text-white hover:bg-actionHover">Next video: staff availability</a>
            <a href="/how-to-videos" class="rounded-full border border-line bg-surface px-5 py-3 font-semibold text-highlight hover:bg-raised">All how-to videos</a>
            <a href="/portal-business-screen" class="rounded-full border border-line bg-surface px-5 py-3 font-semibold text-highlight hover:bg-raised">Business settings product tour</a>
        </div>
    </section>
</main>
<?php marketingTourFooter(); ?>
