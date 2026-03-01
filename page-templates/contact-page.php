<?php
/**
 * Template Name: Contact Page
 * Contact page with map, inquiry form, WhatsApp integration, and office details.
 */
get_header();
the_post();
?>

<main id="main-content" role="main">

    <!-- Page Hero -->
    <div class="page-hero">
        <div class="container page-hero__inner">
            <span class="section-eyebrow page-hero__eyebrow">Get In Touch</span>
            <h1 class="page-hero__title">Contact UrbanNest Realty</h1>
            <p class="page-hero__subtitle">Our team of RERA-licensed experts is ready to help — whether you're buying, selling, renting, or investing in Dubai real estate.</p>
        </div>
    </div>

    <section class="contact-page section">
        <div class="container">
            <div class="contact-layout">

                <!-- ===== LEFT: Info + Map ===== -->
                <div class="contact-info">
                    <span class="section-eyebrow">Our Office</span>
                    <h2>We'd Love to Hear From You</h2>
                    <p class="contact-info__lead">
                        Whether you have a quick question or need a comprehensive property consultation, our multilingual team is available 6 days a week to assist you in over 12 languages.
                    </p>

                    <div class="contact-details">

                        <div class="contact-detail-item">
                            <div class="contact-detail-icon">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
                            </div>
                            <div>
                                <h4>Office Address</h4>
                                <p>Office 2204, Burlington Tower<br>Business Bay, Dubai, UAE<br>P.O. Box 123456</p>
                            </div>
                        </div>

                        <div class="contact-detail-item">
                            <div class="contact-detail-icon">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 013.27 8.81a19.79 19.79 0 01-3-8.59A2 2 0 012.24 0h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L6.09 7.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 14.92z"/></svg>
                            </div>
                            <div>
                                <h4>Phone &amp; WhatsApp</h4>
                                <p><a href="tel:+97142567890">+971 4 256 7890</a> (Landline)</p>
                                <p><a href="tel:+971542567890">+971 54 256 7890</a> (Mobile / WhatsApp)</p>
                            </div>
                        </div>

                        <div class="contact-detail-item">
                            <div class="contact-detail-icon">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                            </div>
                            <div>
                                <h4>Email</h4>
                                <p><a href="mailto:info@urbannestrealty.ae">info@urbannestrealty.ae</a> — General</p>
                                <p><a href="mailto:sales@urbannestrealty.ae">sales@urbannestrealty.ae</a> — Sales</p>
                                <p><a href="mailto:leasing@urbannestrealty.ae">leasing@urbannestrealty.ae</a> — Rentals</p>
                            </div>
                        </div>

                        <div class="contact-detail-item">
                            <div class="contact-detail-icon">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                            </div>
                            <div>
                                <h4>Working Hours</h4>
                                <p>Monday – Saturday: 9:00 AM – 7:00 PM</p>
                                <p>Sunday: 10:00 AM – 4:00 PM (by appointment)</p>
                            </div>
                        </div>

                    </div>

                    <!-- WhatsApp Card -->
                    <div class="whatsapp-contact-card">
                        <div class="whatsapp-contact-card__icon">
                            <svg width="26" height="26" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
                        </div>
                        <div>
                            <h4>Prefer to chat?</h4>
                            <p>Message us on WhatsApp — we respond within minutes.</p>
                        </div>
                        <a href="https://wa.me/971542567890?text=Hello%2C%20I%20would%20like%20to%20enquire%20about%20a%20property."
                           class="btn btn--whatsapp btn--sm"
                           target="_blank" rel="noopener">
                           Chat Now
                        </a>
                    </div>

                    <!-- Map -->
                    <div class="contact-map-embed" style="margin-top:2rem;">
                        <iframe
                            title="UrbanNest Realty Office Location"
                            src="https://maps.google.com/maps?q=Burlington+Tower+Business+Bay+Dubai&z=15&output=embed"
                            allowfullscreen
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade">
                        </iframe>
                    </div>

                    <!-- Social / Review Platforms -->
                    <div style="margin-top:1.5rem;">
                        <p style="font-size:.8rem;font-weight:600;text-transform:uppercase;letter-spacing:.08em;color:var(--color-gray-600);margin-bottom:.875rem;">Find Us Online</p>
                        <div style="display:flex;gap:.75rem;flex-wrap:wrap;">
                            <a href="#" target="_blank" rel="noopener" class="btn btn--outline btn--sm">Google Reviews</a>
                            <a href="#" target="_blank" rel="noopener" class="btn btn--outline btn--sm">Property Finder</a>
                            <a href="#" target="_blank" rel="noopener" class="btn btn--outline btn--sm">Bayut</a>
                            <a href="#" target="_blank" rel="noopener" class="btn btn--outline btn--sm">Dubizzle</a>
                        </div>
                    </div>

                </div>

                <!-- ===== RIGHT: Contact Form ===== -->
                <div>
                    <div class="contact-form-card">
                        <h3>Send Us a Message</h3>
                        <p>Fill in the form below and one of our property consultants will contact you within 60 minutes during business hours.</p>

                        <form id="contactForm" class="contact-form" novalidate>
                            <?php wp_nonce_field( 'urbannest_nonce', 'contact_nonce' ); ?>

                            <?php
                            $prefill_property = isset( $_GET['property'] ) ? absint( $_GET['property'] ) : 0;
                            $prefill_title    = $prefill_property ? get_the_title( $prefill_property ) : '';
                            $prefill_action   = sanitize_text_field( $_GET['action'] ?? '' );
                            $prefill_subject  = '';
                            if ( $prefill_action === 'viewing' )      $prefill_subject = 'Book a Property Viewing';
                            if ( $prefill_action === 'consultation' ) $prefill_subject = 'Free Property Consultation';
                            ?>

                            <div class="form-row">
                                <div class="form-field">
                                    <label class="form-label" for="cf_name">Full Name *</label>
                                    <input type="text" id="cf_name" name="name" class="form-input" required placeholder="Your full name">
                                </div>
                                <div class="form-field">
                                    <label class="form-label" for="cf_email">Email Address *</label>
                                    <input type="email" id="cf_email" name="email" class="form-input" required placeholder="your@email.com">
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-field">
                                    <label class="form-label" for="cf_phone">Phone / WhatsApp *</label>
                                    <input type="tel" id="cf_phone" name="phone" class="form-input" placeholder="+971 50 000 0000">
                                </div>
                                <div class="form-field">
                                    <label class="form-label" for="cf_nationality">Nationality</label>
                                    <input type="text" id="cf_nationality" name="nationality" class="form-input" placeholder="e.g. British">
                                </div>
                            </div>

                            <div class="form-field">
                                <label class="form-label" for="cf_subject">Subject / Enquiry Type *</label>
                                <select id="cf_subject" name="subject" class="form-select" required>
                                    <option value="">Select an option…</option>
                                    <option value="Book a Property Viewing"    <?php selected($prefill_subject, 'Book a Property Viewing'); ?>>Book a Property Viewing</option>
                                    <option value="Free Property Consultation" <?php selected($prefill_subject, 'Free Property Consultation'); ?>>Free Consultation</option>
                                    <option value="Buying Inquiry">Buying Inquiry</option>
                                    <option value="Selling My Property">Selling My Property</option>
                                    <option value="Rental Inquiry">Rental Inquiry</option>
                                    <option value="Off-Plan Investment">Off-Plan Investment</option>
                                    <option value="Commercial Property">Commercial Property</option>
                                    <option value="Property Valuation">Free Property Valuation</option>
                                    <option value="Mortgage Inquiry">Mortgage Inquiry</option>
                                    <option value="General Inquiry">General Inquiry</option>
                                </select>
                            </div>

                            <?php if ( $prefill_property ) : ?>
                                <div class="form-field">
                                    <label class="form-label" for="cf_property_ref">Property Reference</label>
                                    <input type="text" id="cf_property_ref" name="property_ref"
                                           class="form-input"
                                           value="<?php echo esc_attr( $prefill_title ); ?>"
                                           readonly style="background:var(--color-gray-100);">
                                </div>
                            <?php endif; ?>

                            <div class="form-row">
                                <div class="form-field">
                                    <label class="form-label" for="cf_budget">Budget Range</label>
                                    <select id="cf_budget" name="budget" class="form-select">
                                        <option value="">Select budget…</option>
                                        <option>Under AED 500K</option>
                                        <option>AED 500K – 1M</option>
                                        <option>AED 1M – 3M</option>
                                        <option>AED 3M – 7M</option>
                                        <option>AED 7M – 15M</option>
                                        <option>Above AED 15M</option>
                                    </select>
                                </div>
                                <div class="form-field">
                                    <label class="form-label" for="cf_timeline">Timeline</label>
                                    <select id="cf_timeline" name="timeline" class="form-select">
                                        <option value="">When are you looking?</option>
                                        <option>Immediately</option>
                                        <option>Within 1 Month</option>
                                        <option>1 – 3 Months</option>
                                        <option>3 – 6 Months</option>
                                        <option>More Than 6 Months</option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-field">
                                <label class="form-label" for="cf_message">Message *</label>
                                <textarea id="cf_message" name="message" class="form-textarea" required
                                          placeholder="Tell us about your requirements — preferred area, property type, number of bedrooms, and any other details that will help us find the perfect match for you…"></textarea>
                            </div>

                            <div class="form-field">
                                <label style="display:flex;align-items:flex-start;gap:.75rem;cursor:pointer;font-size:.8125rem;color:var(--color-gray-600);">
                                    <input type="checkbox" required style="accent-color:var(--color-gold-dark);margin-top:2px;flex-shrink:0;">
                                    I agree to the <a href="<?php echo esc_url( home_url('/privacy-policy') ); ?>" style="color:var(--color-gold-dark);">Privacy Policy</a> and consent to UrbanNest Realty contacting me regarding my enquiry.
                                </label>
                            </div>

                            <button type="submit" class="btn btn--gold btn--full btn--lg form-submit" id="contactSubmitBtn">
                                <span class="btn-text">Send Message</span>
                                <span class="btn-loading" hidden>
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="spin"><polyline points="23 4 23 10 17 10"/><path d="M20.49 15a9 9 0 11-2.12-9.36L23 10"/></svg>
                                    Sending…
                                </span>
                            </button>

                            <div class="form-message" id="contactFormMessage" hidden></div>

                        </form>
                    </div>

                    <!-- Response Time Promise -->
                    <div style="display:flex;flex-wrap:wrap;gap:1rem;margin-top:1.5rem;">
                        <div style="flex:1;min-width:160px;background:var(--color-off-white);border:1px solid var(--color-gray-200);border-radius:var(--radius-md);padding:1rem;text-align:center;">
                            <div style="font-size:1.5rem;font-weight:800;font-family:var(--font-heading);color:var(--color-gold-dark);">60 min</div>
                            <div style="font-size:.75rem;color:var(--color-gray-600);">Average Response Time</div>
                        </div>
                        <div style="flex:1;min-width:160px;background:var(--color-off-white);border:1px solid var(--color-gray-200);border-radius:var(--radius-md);padding:1rem;text-align:center;">
                            <div style="font-size:1.5rem;font-weight:800;font-family:var(--font-heading);color:var(--color-gold-dark);">12+</div>
                            <div style="font-size:.75rem;color:var(--color-gray-600);">Languages Spoken</div>
                        </div>
                        <div style="flex:1;min-width:160px;background:var(--color-off-white);border:1px solid var(--color-gray-200);border-radius:var(--radius-md);padding:1rem;text-align:center;">
                            <div style="font-size:1.5rem;font-weight:800;font-family:var(--font-heading);color:var(--color-gold-dark);">100%</div>
                            <div style="font-size:.75rem;color:var(--color-gray-600);">Free Consultation</div>
                        </div>
                    </div>

                </div>

            </div><!-- .contact-layout -->
        </div><!-- .container -->
    </section>

</main>

<?php get_footer(); ?>
