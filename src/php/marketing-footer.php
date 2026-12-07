<?php

function marketingFooter(): void
{
    $productMenus = [
        'Waitlist' => [
            ['href' => '/waitlist-screen', 'label' => 'Live waitlist'],
            ['href' => '/sign-in-screen', 'label' => 'Client sign-in'],
            ['href' => '/staff-profiles-screen', 'label' => 'Staff profiles'],
            ['href' => '/team-dashboard-screen', 'label' => 'Galley View'],
            ['href' => '/example-waitlist', 'label' => 'Example waitlist'],
            ['href' => '/example-waitlist?tab=signup', 'label' => 'Example client sign up'],
        ],
        'Portal' => [
            ['href' => '/business-portal', 'label' => 'Portal overview'],
            ['href' => '/portal-waitlist-screen', 'label' => 'Portal waitlist'],
            ['href' => '/portal-profile-screen', 'label' => 'My Profile'],
            ['href' => '/portal-reservations-screen', 'label' => 'Reservations'],
            ['href' => '/portal-users-screen', 'label' => 'Users & access levels'],
            ['href' => '/portal-business-screen', 'label' => 'Business settings'],
            ['href' => '/portal-billing-screen', 'label' => 'Invoices & payments'],
        ],
    ];
    ?>
    <footer class="marketing-grid marketing-grid-right border-t border-line bg-raised text-copy">
        <div class="mx-auto grid max-w-6xl gap-10 px-6 py-12 sm:grid-cols-2 lg:grid-cols-5">
            <div>
                <a href="/" aria-label="ClientQ home" class="inline-block">
                    <img src="/assets/clientq-logo-marketing.svg" alt="ClientQ" class="h-10 w-auto">
                </a>
                <p class="mt-4 max-w-xs text-sm leading-6 text-muted">
                    A branded waitlist and team portal for service businesses, bringing queues, profiles, availability, and owner tools together.
                </p>
            </div>

            <?php foreach ($productMenus as $label => $links): ?>
            <nav aria-label="<?= htmlspecialchars($label) ?> links">
                <h2 class="font-bold text-heading"><?= htmlspecialchars($label) ?></h2>
                <ul class="mt-4 space-y-3 text-sm">
                    <?php foreach ($links as $link): ?>
                        <li><a href="<?= htmlspecialchars($link['href']) ?>" class="hover:text-highlight"><?= htmlspecialchars($link['label']) ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </nav>
            <?php endforeach; ?>

            <nav aria-label="ClientQ links">
                <h2 class="font-bold text-heading">ClientQ</h2>
                <ul class="mt-4 space-y-3 text-sm">
                    <li><a href="/" class="hover:text-highlight">Home</a></li>
                    <li><a href="/product-tour" class="hover:text-highlight">Product tour</a></li>
                    <li><a href="/how-to-videos" class="hover:text-highlight">How-to videos</a></li>
                    <li><a href="/pricing" class="hover:text-highlight">Pricing</a></li>
                    <li><a href="/signup" class="hover:text-highlight">Business sign up</a></li>
                </ul>
            </nav>

            <nav aria-label="Legal links">
                <h2 class="font-bold text-heading">Legal</h2>
                <ul class="mt-4 space-y-3 text-sm">
                    <li><a href="/privacy" class="hover:text-highlight">Privacy Statement</a></li>
                    <li><a href="/terms" class="hover:text-highlight">Terms &amp; Conditions</a></li>
                </ul>
            </nav>
        </div>

        <div class="border-t border-line">
            <div class="mx-auto flex max-w-6xl flex-col gap-2 px-6 py-6 text-xs text-muted sm:flex-row sm:items-center sm:justify-between">
                <p>&copy; <?= date('Y') ?> ClientQ. All rights reserved.</p>
                <p>Transactional messages are sent only with the recipient's consent.</p>
            </div>
        </div>
    </footer>
    <?php
}
