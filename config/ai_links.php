<?php

/*
|--------------------------------------------------------------------------
| Site-guide link map (single source of truth)
|--------------------------------------------------------------------------
|
| The AI site guide answers in chat bubbles, so it must point visitors at our own
| pages with short, safe links instead of typing a page name in plain text or
| pasting a full URL. Both sides of that contract read this file:
|
|   - OpenRouterService::siteGuideChat() renders the map into the system prompt, so
|     the model writes [Contact page](/contact-us) rather than inventing a path.
|   - the chat widget (resources/views/site/partials/_site-ai-assistant.blade.php)
|     builds its same-origin link allowlist from it, and uses the aliases to
|     auto-link a page name the model left unlinked.
|
| Only public, parameter-free GET pages belong here. ai_page_links() drops any entry
| whose route does not exist or whose middleware stack requires a login, so adding a
| page before the route exists is harmless: it simply never becomes linkable.
|
| path    - the exact site path the browser will navigate to
| label   - the text used when the model (or the fallback) creates the link
| aliases - lowercase plain-text phrases that identify the page, longest first;
|           the first unlinked occurrence in an answer becomes the link
|
*/

return [

    'pages' => [
        'home' => [
            'path' => '/',
            'label' => 'Home',
            'aliases' => ['home page'],
        ],
        'listings' => [
            'path' => '/listings',
            'label' => 'Browse all cars',
            'aliases' => ['all cars page', 'listings page', 'our listings page', 'our listings'],
        ],
        'how_to_buy' => [
            'path' => '/how-to-buy',
            'label' => 'How to buy',
            'aliases' => ['how to buy page', 'how-to-buy page', 'how to buy guide', 'how to buy'],
        ],
        'faq' => [
            'path' => '/faq',
            'label' => 'FAQs',
            'aliases' => ['faq page', 'faqs page', 'frequently asked questions page', 'frequently asked questions', 'faq'],
        ],
        'contact_us' => [
            'path' => '/contact-us',
            'label' => 'Contact page',
            'aliases' => ['contact us page', 'contact page', 'support page', 'contact form', 'contact us'],
        ],
        'about_us' => [
            'path' => '/about-us',
            'label' => 'About us',
            'aliases' => ['about us page', 'about page', 'about us'],
        ],
        'blogs' => [
            'path' => '/blogs',
            'label' => 'Blog',
            'aliases' => ['blogs page', 'blog page', 'our blogs', 'our blog'],
        ],
        'auction' => [
            'path' => '/auction',
            'label' => 'Auction',
            'aliases' => ['auction page', 'auction list'],
        ],
        'fraud' => [
            'path' => '/fraud',
            'label' => 'Fraud awareness',
            'aliases' => ['fraud page', 'fraud awareness page', 'scam page'],
        ],
        'terms' => [
            'path' => '/terms',
            'label' => 'Terms',
            'aliases' => ['terms page', 'terms and conditions page', 'terms and conditions'],
        ],
        'privacy_policy' => [
            'path' => '/privacy_policy',
            'label' => 'Privacy policy',
            'aliases' => ['privacy policy page', 'privacy page', 'privacy policy'],
        ],
        'site_map' => [
            'path' => '/site-map',
            'label' => 'Site map',
            'aliases' => ['site map page', 'sitemap page', 'site map'],
        ],
    ],

    /*
    | Vehicle detail pages are dynamic, so they stay pattern-based rather than listed:
    | stocks.id is a UUID, and the guide only ever receives these paths from our own
    | matched-vehicle block, never from the model's imagination.
    */
    'detail_pattern' => '/^\/details\/[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/i',

];
