<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/marketing-tour-layout.php';

if (!isPlatformHost()) {
    http_response_code(404);
    exit('Page not found.');
}

$videos = [
    [
        'id' => 'mobile-signup',
        'category' => 'Waitlist',
        'width' => 390,
        'height' => 844,
        'href' => '/how-to-signup',
        'title' => 'Join the waitlist from your phone',
        'description' => 'Tap Sign Up, enter your details, and see the waitlist confirmation and simulated signup text.',
        'poster' => '/assets/videos/mobile-waitlist-signup-poster.jpg?v=direct-signup',
        'alt' => 'Opening waitlist with Jordan and Morgan before Jamie signs up',
        'duration' => '45 seconds',
    ],
    [
        'id' => 'self-deletion',
        'category' => 'Waitlist',
        'width' => 390,
        'height' => 844,
        'href' => '/how-to-self-deletion',
        'title' => 'Delete your own signup',
        'description' => 'Follow Jamie from the SMS deletion link through phone verification to a waitlist without Jamie.',
        'poster' => '/assets/videos/mobile-waitlist-self-deletion-poster.jpg',
        'alt' => 'Opening confirmation text with Jamie\'s signup code and self-deletion link',
        'duration' => '40 seconds',
    ],
    [
        'id' => 'staff-profiles',
        'category' => 'Waitlist',
        'width' => 390,
        'height' => 844,
        'href' => '/how-to-staff-profiles',
        'title' => 'Read staff profiles from the waitlist',
        'description' => 'Tap See Staff Profiles, read Taylor\'s details, compare Alex\'s profile, and return to the same waitlist without signing up.',
        'poster' => '/assets/videos/mobile-staff-profiles-poster.jpg',
        'alt' => 'Opening Northside Barber waitlist with the See Staff Profiles button before viewing any profiles',
        'duration' => '30 seconds',
    ],
    [
        'id' => 'owner-portal',
        'category' => 'Portal',
        'width' => 1440,
        'height' => 900,
        'href' => '/how-to-owner-portal',
        'title' => 'Owner / admin: sign in and explore the tabs',
        'description' => 'Scroll through all six owner tabs, including the full My Profile form, user management, business settings, and billing.',
        'poster' => '/assets/videos/portal-owner-tour-poster.jpg?v=scroll-tabs',
        'alt' => 'Opening Northside Barber owner login screen before sign-in',
        'duration' => '72 seconds',
    ],
    [
        'id' => 'staff-portal',
        'category' => 'Portal',
        'width' => 1440,
        'height' => 900,
        'href' => '/how-to-staff-portal',
        'title' => 'Staff: sign in and explore the tabs',
        'description' => 'Scroll through Waitlist, the full My Profile form, and Reservations. Staff has fewer tabs than the owner.',
        'poster' => '/assets/videos/portal-staff-tour-poster.jpg?v=scroll-tabs',
        'alt' => 'Opening Northside Barber staff login screen before sign-in',
        'duration' => '45 seconds',
    ],
    [
        'id' => 'complete-client',
        'category' => 'Portal',
        'width' => 1440,
        'height' => 900,
        'href' => '/how-to-complete-client',
        'title' => 'Staff: mark a client as completed',
        'description' => 'Complete Jamie after service. Jamie leaves the active waitlist, but ClientQ keeps the completed signup record.',
        'poster' => '/assets/videos/portal-complete-client-poster.jpg',
        'alt' => 'Staff waitlist with Jamie still waiting before being marked as completed',
        'duration' => '21 seconds',
    ],
    [
        'id' => 'delete-client',
        'category' => 'Portal',
        'width' => 1440,
        'height' => 900,
        'href' => '/how-to-delete-client',
        'title' => 'Staff: delete a client signup',
        'description' => 'Remove Jamie and confirm deletion. The signup is deleted, not tracked as a completed-client record.',
        'poster' => '/assets/videos/portal-delete-client-poster.jpg',
        'alt' => 'Staff waitlist with Jamie still waiting before removal and deletion confirmation',
        'duration' => '24 seconds',
    ],
    [
        'id' => 'add-staff',
        'category' => 'Portal',
        'width' => 1440,
        'height' => 900,
        'href' => '/how-to-add-staff',
        'title' => 'Owner / admin: add a new staff user',
        'description' => 'Create a Staff account and preview the access choices. An Owner can also add another Owner/business admin or a Manager.',
        'poster' => '/assets/videos/portal-add-staff-poster.jpg',
        'alt' => 'Owner Users tab with an empty Add User form before adding Jamie',
        'duration' => '35 seconds',
    ],
    [
        'id' => 'business-branding',
        'category' => 'Portal',
        'width' => 1440,
        'height' => 900,
        'href' => '/how-to-business-branding',
        'title' => 'Owner / admin: update business branding',
        'description' => 'Upload a business logo, save primary and accent colors, and see the same branding on the portal and public waitlist.',
        'poster' => '/assets/videos/portal-business-branding-poster.jpg',
        'alt' => 'Opening Owner Business settings before uploading a logo and changing business colors',
        'duration' => '36 seconds',
    ],
    [
        'id' => 'staff-availability',
        'category' => 'Portal',
        'width' => 1440,
        'height' => 900,
        'href' => '/how-to-staff-availability',
        'title' => 'Staff: set daily waitlist availability',
        'description' => 'Save personal start and end times, verify them after reloading, and mark a different workday off. Appointment schedules are separate.',
        'poster' => '/assets/videos/portal-staff-availability-poster.jpg?v=matching-colors',
        'alt' => 'Opening Staff My Profile with daily waitlist availability before changing any workday',
        'duration' => '31 seconds',
    ],
    [
        'id' => 'waitlist-hours',
        'category' => 'Portal',
        'width' => 1440,
        'height' => 900,
        'href' => '/how-to-waitlist-hours',
        'title' => 'Owner / admin: set waitlist opening and closing hours',
        'description' => 'Choose a workday, save business waitlist opening and closing times in Eastern time, and verify the saved hours after reloading.',
        'poster' => '/assets/videos/portal-waitlist-hours-poster.jpg',
        'alt' => 'Opening Owner Business settings with daily waitlist hours before changing opening and closing times',
        'duration' => '27 seconds',
    ],
];

marketingTourHeader(
    'How-to Videos',
    'Browse ClientQ Waitlist and Portal how-to videos: signup, self-deletion, staff profiles, role tours, client completion, deletion, user creation, business branding, staff availability, and business waitlist hours.',
    'videos'
);
?>
<main>
    <section class="marketing-grid marketing-grid-right border-b border-line bg-gradient-to-br from-canvas via-surface to-raised">
        <div class="max-w-6xl mx-auto px-6 py-16 lg:py-20">
            <p class="font-semibold text-highlight">ClientQ how-to videos</p>
            <h1 class="mt-3 text-4xl font-bold leading-tight lg:text-5xl">See ClientQ in action.</h1>
            <p class="mt-5 max-w-3xl text-xl text-copy">Choose a Waitlist or Portal video to open its walkthrough and player. Each demonstration uses fictional accounts and client details, with English captions and no real email, SMS, or tenant changes. Explore public signup, self-deletion, and staff profiles, then watch the portal role tours and focused demonstrations of client completion, deletion, adding a team member, business branding, staff availability, and business waitlist hours.</p>
            <p class="mt-4 max-w-3xl text-copy">Centered explanation panels appear during pauses, leaving clicks, forms, and other actions uncovered. Each player starts paused with a poster showing where its video begins.</p>
        </div>
    </section>

    <div aria-label="How-to video library" class="max-w-6xl mx-auto space-y-12 px-6 py-16">
        <?php foreach (['Waitlist', 'Portal'] as $category): ?>
        <section aria-labelledby="<?= strtolower($category) ?>-videos">
            <h2 id="<?= strtolower($category) ?>-videos" class="text-3xl font-bold"><?= htmlspecialchars($category) ?> videos</h2>
            <div class="mt-6 grid gap-8 md:grid-cols-2">
        <?php foreach ($videos as $video):
            if ($video['category'] !== $category) {
                continue;
            }
        ?>
        <a id="<?= htmlspecialchars($video['id']) ?>" href="<?= htmlspecialchars($video['href']) ?>"
            class="group scroll-mt-28 overflow-hidden rounded-3xl border border-line bg-surface shadow-sm transition hover:border-steel hover:shadow-lg">
            <div class="relative flex h-72 items-center justify-center border-b border-line bg-raised p-4">
                <img src="<?= htmlspecialchars($video['poster']) ?>" alt="<?= htmlspecialchars($video['alt']) ?>"
                    width="<?= $video['width'] ?>" height="<?= $video['height'] ?>" class="h-full w-auto max-w-full rounded-xl border border-line object-contain" loading="lazy">
                <span aria-hidden="true" class="marketing-metal absolute bottom-4 right-4 flex h-12 w-12 items-center justify-center rounded-full bg-action text-white shadow-lg">
                    <svg viewBox="0 0 24 24" class="h-6 w-6" fill="currentColor"><path d="M8 5v14l11-7z"/></svg>
                </span>
            </div>
            <div class="p-6">
                <p class="text-sm font-semibold text-highlight"><?= htmlspecialchars($video['category']) ?> | How-to video &middot; About <?= htmlspecialchars($video['duration']) ?></p>
                <h3 class="mt-2 text-2xl font-bold"><?= htmlspecialchars($video['title']) ?></h3>
                <p class="mt-3 text-copy"><?= htmlspecialchars($video['description']) ?></p>
                <span class="mt-5 inline-block font-semibold text-highlight group-hover:underline">Watch video &amp; walkthrough &rarr;</span>
            </div>
        </a>
        <?php endforeach; ?>
            </div>
        </section>
        <?php endforeach; ?>
    </div>
</main>
<?php marketingTourFooter(); ?>
