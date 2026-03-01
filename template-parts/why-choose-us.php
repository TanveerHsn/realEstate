<?php
/**
 * Template Part: Why Choose Us
 */
$stats = [
    [ 'number' => '15+',   'label' => 'Years in Dubai Market',      'desc' => 'Established 2008, growing stronger every year' ],
    [ 'number' => '2,500', 'label' => 'Properties Transacted',      'desc' => 'Across all property types and price points' ],
    [ 'number' => 'AED 8B+','label' => 'Transaction Value',         'desc' => 'Total value of properties sold since inception' ],
    [ 'number' => '98%',   'label' => 'Client Satisfaction Rate',   'desc' => 'Based on post-transaction surveys' ],
];

$reasons = [
    [
        'icon'  => '<svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>',
        'title' => 'RERA Licensed Experts',
        'desc'  => 'Every agent is fully licensed under Dubai\'s Real Estate Regulatory Agency (RERA), ensuring legally compliant, professional service.',
    ],
    [
        'icon'  => '<svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 014 10 15.3 15.3 0 01-4 10 15.3 15.3 0 01-4-10 15.3 15.3 0 014-10z"/></svg>',
        'title' => 'Deep Market Knowledge',
        'desc'  => 'We track every micro-market in Dubai. From price per sqft in JVC to ROI yields in Business Bay — our insights are unmatched.',
    ],
    [
        'icon'  => '<svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87"/><path d="M16 3.13a4 4 0 010 7.75"/></svg>',
        'title' => 'Dedicated Personal Agent',
        'desc'  => 'You\'ll have a single point of contact from initial search through to key handover — no call centres, no runaround.',
    ],
    [
        'icon'  => '<svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>',
        'title' => 'Transparent Transactions',
        'desc'  => 'No hidden fees. We walk you through every cost — DLD fees, agency commission, maintenance, service charges — before you commit.',
    ],
    [
        'icon'  => '<svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>',
        'title' => 'Investment Advisory',
        'desc'  => 'Our analysts provide ROI projections, rental yield analysis, and capital growth forecasts for informed investment decisions.',
    ],
    [
        'icon'  => '<svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/></svg>',
        'title' => 'Multilingual Team',
        'desc'  => 'We serve clients in 12+ languages including Arabic, English, Russian, Chinese, Hindi, Urdu, French, and German.',
    ],
];
?>

<section class="section section--why-us" id="whyChooseUs">
    <div class="container">

        <!-- Stats Banner -->
        <div class="stats-banner" data-aos="fade-up">
            <?php foreach ( $stats as $i => $stat ) : ?>
                <div class="stats-banner__item">
                    <div class="stats-banner__num"><?php echo esc_html( $stat['number'] ); ?></div>
                    <div class="stats-banner__label"><?php echo esc_html( $stat['label'] ); ?></div>
                    <div class="stats-banner__desc"><?php echo esc_html( $stat['desc'] ); ?></div>
                </div>
                <?php if ( $i < count( $stats ) - 1 ) : ?>
                    <div class="stats-banner__divider" aria-hidden="true"></div>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>

        <!-- Section Header -->
        <div class="section-header section-header--center" data-aos="fade-up">
            <span class="section-eyebrow">Why UrbanNest</span>
            <h2 class="section-title">Your Trusted Partner in Dubai Real Estate</h2>
            <p class="section-subtitle">We've built our reputation on trust, expertise, and delivering exceptional results for buyers, sellers, and investors across Dubai.</p>
        </div>

        <!-- Reasons Grid -->
        <div class="why-us-grid">
            <?php foreach ( $reasons as $i => $reason ) : ?>
                <div class="why-us-card" data-aos="fade-up" data-aos-delay="<?php echo esc_attr( ( $i % 3 ) * 100 ); ?>">
                    <div class="why-us-card__icon">
                        <?php echo $reason['icon']; // Trusted SVG ?>
                    </div>
                    <h3 class="why-us-card__title"><?php echo esc_html( $reason['title'] ); ?></h3>
                    <p class="why-us-card__desc"><?php echo esc_html( $reason['desc'] ); ?></p>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Trust Badges -->
        <div class="trust-badges" data-aos="fade-up">
            <div class="trust-badge">
                <div class="trust-badge__icon">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><polyline points="9,12 11,14 15,10"/></svg>
                </div>
                <div class="trust-badge__text">
                    <strong>RERA</strong>
                    <span>Licensed Agency</span>
                </div>
            </div>
            <div class="trust-badge">
                <div class="trust-badge__icon">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="2" y="3" width="20" height="14" rx="2" ry="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>
                </div>
                <div class="trust-badge__text">
                    <strong>DLD</strong>
                    <span>Certified Partner</span>
                </div>
            </div>
            <div class="trust-badge">
                <div class="trust-badge__icon">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="8" r="6"/><path d="M15.477 12.89L17 22l-5-3-5 3 1.523-9.11"/></svg>
                </div>
                <div class="trust-badge__text">
                    <strong>Award</strong>
                    <span>Best Agency 2024</span>
                </div>
            </div>
            <div class="trust-badge">
                <div class="trust-badge__icon">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                </div>
                <div class="trust-badge__text">
                    <strong>4.9 / 5.0</strong>
                    <span>Google Rating (1,200+ reviews)</span>
                </div>
            </div>
            <div class="trust-badge">
                <div class="trust-badge__icon">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M18 8h1a4 4 0 010 8h-1"/><path d="M2 8h16v9a4 4 0 01-4 4H6a4 4 0 01-4-4V8z"/><line x1="6" y1="1" x2="6" y2="4"/><line x1="10" y1="1" x2="10" y2="4"/><line x1="14" y1="1" x2="14" y2="4"/></svg>
                </div>
                <div class="trust-badge__text">
                    <strong>Emaar</strong>
                    <span>Preferred Partner</span>
                </div>
            </div>
        </div>

    </div>
</section>
