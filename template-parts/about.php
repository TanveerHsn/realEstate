<?php
/**
 * Template Part: About Company Section
 */
$team_members = [
    [
        'name'       => 'Khalid Al Mansoori',
        'role'       => 'Founder & CEO',
        'experience' => '20 Years Experience',
        'langs'      => 'Arabic · English · French',
        'image'      => URBANNEST_URI . '/assets/images/team/team-1.jpg',
        'bio'        => 'Khalid founded UrbanNest Realty in 2008 after a decade at Dubai\'s top property developers. He has overseen transactions exceeding AED 3 billion.',
        'linkedin'   => '#',
    ],
    [
        'name'       => 'Sophie Laurent',
        'role'       => 'Director of Luxury Sales',
        'experience' => '14 Years Experience',
        'langs'      => 'English · French · Arabic',
        'image'      => URBANNEST_URI . '/assets/images/team/team-2.jpg',
        'bio'        => 'Sophie specialises in the ultra-prime segment — Palm Jumeirah, Downtown penthouses, and Jumeirah Bay Island. Consistently ranked #1 agent.',
        'linkedin'   => '#',
    ],
    [
        'name'       => 'Arjun Mehta',
        'role'       => 'Head of Investments',
        'experience' => '11 Years Experience',
        'langs'      => 'English · Hindi · Urdu',
        'image'      => URBANNEST_URI . '/assets/images/team/team-3.jpg',
        'bio'        => 'Arjun guides institutional and HNW investors through Dubai\'s off-plan market, providing in-depth ROI modelling and market intelligence.',
        'linkedin'   => '#',
    ],
    [
        'name'       => 'Natalia Ivanova',
        'role'       => 'Senior Property Consultant',
        'experience' => '8 Years Experience',
        'langs'      => 'Russian · English · Arabic',
        'image'      => URBANNEST_URI . '/assets/images/team/team-4.jpg',
        'bio'        => 'Natalia is the go-to consultant for Eastern European and CIS clients investing in Dubai, with a deep network in the Emaar and Damac portfolios.',
        'linkedin'   => '#',
    ],
];
?>

<section class="section section--about" id="about">
    <div class="container">
        <div class="about-grid">

            <!-- Left: Images Collage -->
            <div class="about-images" data-aos="fade-right">
                <div class="about-images__main">
                    <img src="<?php echo esc_url( URBANNEST_URI . '/assets/images/about-main.jpg' ); ?>"
                         alt="UrbanNest Realty Dubai Office"
                         width="540" height="640"
                         loading="lazy">
                </div>
                <div class="about-images__accent">
                    <img src="<?php echo esc_url( URBANNEST_URI . '/assets/images/about-accent.jpg' ); ?>"
                         alt="Dubai Skyline"
                         width="280" height="220"
                         loading="lazy">
                    <div class="about-images__award-badge">
                        <div class="award-badge__icon">🏆</div>
                        <div class="award-badge__text">
                            <strong>Best Luxury Agency</strong>
                            <span>Dubai Property Awards 2024</span>
                        </div>
                    </div>
                </div>
                <div class="about-images__experience-badge">
                    <span class="exp-badge__number">15</span>
                    <span class="exp-badge__text">Years of Excellence</span>
                </div>
            </div>

            <!-- Right: Content -->
            <div class="about-content" data-aos="fade-left">
                <span class="section-eyebrow">About UrbanNest Realty</span>
                <h2 class="section-title">Dubai's Premier Luxury Real Estate Agency</h2>

                <p class="about-content__lead">
                    Founded in 2008, UrbanNest Realty has grown from a boutique agency to one of Dubai's most respected real estate firms — with a team of 60+ RERA-licensed professionals serving clients from over 45 countries.
                </p>
                <p class="about-content__body">
                    We believe every property transaction is more than a financial decision — it's about finding the perfect place to live, work, and grow. Our approach combines cutting-edge market data with genuinely personal service, guiding you from first viewing to key handover with total confidence.
                </p>
                <p class="about-content__body">
                    As Emaar's Preferred Partner and Damac's Platinum Partner, we provide exclusive access to off-plan inventory before public launch — giving our investors a significant competitive edge in Dubai's dynamic market.
                </p>

                <!-- Key Points -->
                <ul class="about-content__points">
                    <li>
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                        Exclusive pre-launch access to off-plan projects
                    </li>
                    <li>
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                        Free mortgage advisory and DLD fee calculation
                    </li>
                    <li>
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                        Post-sale property management and rental services
                    </li>
                    <li>
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                        60+ multilingual agents available 7 days a week
                    </li>
                    <li>
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                        International referral network across 20+ countries
                    </li>
                </ul>

                <div class="about-content__ctas">
                    <a href="<?php echo esc_url( home_url( '/about' ) ); ?>" class="btn btn--gold btn--lg">
                        Our Full Story
                    </a>
                    <a href="<?php echo esc_url( home_url( '/contact' ) ); ?>" class="btn btn--outline btn--lg">
                        Meet the Team
                    </a>
                </div>
            </div>

        </div>

        <!-- Team Section -->
        <div class="team-section" id="teamSection">
            <div class="section-header" data-aos="fade-up">
                <span class="section-eyebrow">Our Experts</span>
                <h2 class="section-title">Meet the Leadership Team</h2>
            </div>

            <div class="team-grid">
                <?php foreach ( $team_members as $i => $member ) : ?>
                    <div class="team-card" data-aos="fade-up" data-aos-delay="<?php echo esc_attr( $i * 100 ); ?>">
                        <div class="team-card__image-wrap">
                            <img src="<?php echo esc_url( $member['image'] ); ?>"
                                 alt="<?php echo esc_attr( $member['name'] ); ?>"
                                 width="360" height="420"
                                 loading="lazy"
                                 class="team-card__img">
                            <div class="team-card__overlay">
                                <p class="team-card__bio"><?php echo esc_html( $member['bio'] ); ?></p>
                                <a href="<?php echo esc_url( $member['linkedin'] ); ?>" class="team-card__linkedin" target="_blank" rel="noopener" aria-label="LinkedIn">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M16 8a6 6 0 016 6v7h-4v-7a2 2 0 00-2-2 2 2 0 00-2 2v7h-4v-7a6 6 0 016-6z"/><rect x="2" y="9" width="4" height="12"/><circle cx="4" cy="4" r="2"/></svg>
                                    LinkedIn
                                </a>
                            </div>
                        </div>
                        <div class="team-card__body">
                            <h4 class="team-card__name"><?php echo esc_html( $member['name'] ); ?></h4>
                            <p class="team-card__role"><?php echo esc_html( $member['role'] ); ?></p>
                            <p class="team-card__exp"><?php echo esc_html( $member['experience'] ); ?></p>
                            <p class="team-card__langs">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 014 10 15.3 15.3 0 01-4 10 15.3 15.3 0 01-4-10 15.3 15.3 0 014-10z"/></svg>
                                <?php echo esc_html( $member['langs'] ); ?>
                            </p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

    </div>
</section>
