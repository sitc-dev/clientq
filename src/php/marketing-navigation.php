<?php

function marketingProductTourSubmenus(): void
{
    $submenus = [
        'Waitlist' => [
            ['href' => '/waitlist-screen', 'label' => 'Live waitlist'],
            ['href' => '/sign-in-screen', 'label' => 'Client sign-in'],
            ['href' => '/staff-profiles-screen', 'label' => 'Staff profiles'],
            ['href' => '/team-dashboard-screen', 'label' => 'Galley View'],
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
    foreach ($submenus as $label => $links):
        ?>
        <details>
            <summary class="cursor-pointer rounded-lg px-4 py-2.5 marker:text-highlight hover:bg-raised hover:text-highlight"><?= htmlspecialchars($label) ?></summary>
            <div class="ml-4 border-l border-line">
                <?php foreach ($links as $link): ?>
                    <a href="<?= htmlspecialchars($link['href']) ?>" class="block rounded-lg px-4 py-2.5 hover:bg-raised hover:text-highlight"><?= htmlspecialchars($link['label']) ?></a>
                <?php endforeach; ?>
            </div>
        </details>
        <?php
    endforeach;
}

function marketingProductTourMenu(string $tone = 'dark', bool $active = false): void
{
    $linkClass = $active
        ? 'text-highlight'
        : 'text-copy hover:text-highlight';
    $buttonClass = $active
        ? 'text-highlight'
        : 'text-muted hover:text-highlight';
    ?>
    <div class="group relative flex items-center">
        <a href="/product-tour" class="<?= $linkClass ?>">Product tour</a>
        <button type="button"
            class="<?= $buttonClass ?> ml-1 rounded p-1"
            aria-label="Show Product Tour pages"
            aria-haspopup="true">
            <svg class="h-3.5 w-3.5 transition-transform group-hover:rotate-180 group-focus-within:rotate-180"
                viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                <path fill-rule="evenodd" d="M5.22 7.22a.75.75 0 011.06 0L10 10.94l3.72-3.72a.75.75 0 111.06 1.06l-4.25 4.25a.75.75 0 01-1.06 0L5.22 8.28a.75.75 0 010-1.06z" clip-rule="evenodd"/>
            </svg>
        </button>
        <div class="absolute left-0 top-full z-50 hidden w-56 pt-3 group-hover:block group-focus-within:block">
            <div class="max-h-[calc(100dvh-10rem)] overflow-y-auto rounded-2xl border border-line bg-surface py-2 text-sm font-semibold text-copy shadow-xl">
                <a href="/product-tour" class="block px-4 py-2.5 hover:bg-raised hover:text-highlight">Tour overview</a>
                <?php marketingProductTourSubmenus(); ?>
            </div>
        </div>
    </div>
    <?php
}

function marketingMobileMenu(string $active = ''): void
{
    ?>
    <button id="mobileMenuButton" type="button"
        class="inline-flex h-11 w-11 items-center justify-center border border-line text-copy hover:text-highlight md:hidden"
        aria-controls="mobileMenu" aria-expanded="false" aria-label="Open navigation menu">
        <svg id="mobileMenuOpenIcon" class="h-6 w-6" viewBox="0 0 24 24" fill="none"
            stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
            <path d="M4 7h16M4 12h16M4 17h16"/>
        </svg>
        <svg id="mobileMenuCloseIcon" class="hidden h-6 w-6" viewBox="0 0 24 24" fill="none"
            stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
            <path d="M6 6l12 12M18 6L6 18"/>
        </svg>
    </button>
    <div id="mobileMenu"
        class="absolute inset-x-6 top-full z-50 hidden max-h-[calc(100dvh-6rem)] overflow-y-auto rounded-2xl border border-line bg-surface p-3 text-sm font-semibold text-copy shadow-xl md:hidden">
        <details class="group">
            <summary class="flex cursor-pointer list-none items-center justify-between rounded-xl px-4 py-3 hover:bg-raised hover:text-highlight <?= $active === 'tour' ? 'text-highlight' : '' ?>">
                <span>Product tour</span>
                <svg class="h-4 w-4 transition-transform group-open:rotate-180" viewBox="0 0 20 20"
                    fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd"
                        d="M5.22 7.22a.75.75 0 011.06 0L10 10.94l3.72-3.72a.75.75 0 111.06 1.06l-4.25 4.25a.75.75 0 01-1.06 0L5.22 8.28a.75.75 0 010-1.06z"
                        clip-rule="evenodd"/>
                </svg>
            </summary>
            <div class="ml-4 border-l border-line pl-3">
                <a href="/product-tour" class="block rounded-lg px-3 py-2.5 hover:bg-raised hover:text-highlight">Tour overview</a>
                <?php marketingProductTourSubmenus(); ?>
            </div>
        </details>
        <a href="/how-to-videos" class="block rounded-xl px-4 py-3 hover:bg-raised hover:text-highlight <?= $active === 'videos' ? 'text-highlight' : '' ?>">How-to videos</a>
        <a href="/pricing" class="block rounded-xl px-4 py-3 hover:bg-raised hover:text-highlight <?= $active === 'pricing' ? 'text-highlight' : '' ?>">View pricing</a>
        <a href="/signup" class="marketing-metal mt-2 block rounded-xl bg-action px-4 py-3 text-center text-white hover:bg-actionHover">Sign up</a>
    </div>
    <script>
        (() => {
            const button = document.getElementById('mobileMenuButton');
            const menu = document.getElementById('mobileMenu');
            const openIcon = document.getElementById('mobileMenuOpenIcon');
            const closeIcon = document.getElementById('mobileMenuCloseIcon');

            function setMenuOpen(open) {
                button.setAttribute('aria-expanded', open ? 'true' : 'false');
                button.setAttribute('aria-label', open ? 'Close navigation menu' : 'Open navigation menu');
                menu.classList.toggle('hidden', !open);
                openIcon.classList.toggle('hidden', open);
                closeIcon.classList.toggle('hidden', !open);
            }

            button.addEventListener('click', () => {
                setMenuOpen(button.getAttribute('aria-expanded') !== 'true');
            });
            menu.addEventListener('click', event => {
                if (event.target.closest('a')) setMenuOpen(false);
            });
            document.addEventListener('click', event => {
                if (!button.contains(event.target) && !menu.contains(event.target)) setMenuOpen(false);
            });
            document.addEventListener('keydown', event => {
                if (event.key === 'Escape' && button.getAttribute('aria-expanded') === 'true') {
                    setMenuOpen(false);
                    button.focus();
                }
            });
            window.matchMedia('(min-width: 768px)').addEventListener('change', event => {
                if (event.matches) setMenuOpen(false);
            });
        })();
    </script>
    <?php
}
