<?php
/**
 * Template Part: Call-to-Action Section
 */
?>

<section class="section section--cta" id="ctaSection">
    <!-- Background with parallax overlay -->
    <div class="cta__bg" aria-hidden="true">
        <div class="cta__overlay"></div>
    </div>

    <div class="container cta__inner">

        <div class="cta__content" data-aos="fade-up">
            <span class="section-eyebrow section-eyebrow--light">Ready to Begin?</span>
            <h2 class="cta__title">Find Your Dream Dubai Property Today</h2>
            <p class="cta__subtitle">
                Whether you're buying your first home, upgrading to a luxury villa, or building an investment portfolio — our team is ready to guide you every step of the way.
            </p>

            <div class="cta__actions">
                <!-- Book a Viewing -->
                <a href="<?php echo esc_url( home_url( '/contact/?action=viewing' ) ); ?>" class="btn btn--gold btn--xl cta__btn">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                    Book a Free Viewing
                </a>

                <!-- Get Consultation -->
                <a href="<?php echo esc_url( home_url( '/contact/?action=consultation' ) ); ?>" class="btn btn--white-outline btn--xl cta__btn">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/></svg>
                    Get Free Consultation
                </a>

                <!-- WhatsApp -->
                <a href="https://wa.me/971542567890?text=Hello%2C%20I%20would%20like%20a%20free%20consultation%20about%20Dubai%20real%20estate."
                   class="btn btn--whatsapp btn--xl cta__btn"
                   target="_blank"
                   rel="noopener">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
                    WhatsApp Us Now
                </a>
            </div>

            <div class="cta__assurances">
                <span class="cta__assurance">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                    No obligation
                </span>
                <span class="cta__assurance">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                    Free consultation
                </span>
                <span class="cta__assurance">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                    Response within 1 hour
                </span>
                <span class="cta__assurance">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                    Available in 12 languages
                </span>
            </div>
        </div>

        <!-- Quick Inquiry Form -->
        <div class="cta__form-wrap" data-aos="fade-left" data-aos-delay="200">
            <div class="quick-inquiry-form">
                <h3 class="quick-inquiry-form__title">Quick Enquiry</h3>
                <p class="quick-inquiry-form__subtitle">Leave your details and we'll call you back within 60 minutes.</p>

                <form id="quickInquiryForm" class="quick-form" novalidate>
                    <?php wp_nonce_field( 'urbannest_nonce', 'quick_nonce' ); ?>

                    <div class="quick-form__field">
                        <label for="qi_name" class="sr-only">Your Full Name</label>
                        <input type="text" id="qi_name" name="name" placeholder="Your Full Name *" required class="quick-form__input">
                    </div>

                    <div class="quick-form__row">
                        <div class="quick-form__field">
                            <label for="qi_email" class="sr-only">Email Address</label>
                            <input type="email" id="qi_email" name="email" placeholder="Email Address *" required class="quick-form__input">
                        </div>
                        <div class="quick-form__field">
                            <label for="qi_phone" class="sr-only">Phone / WhatsApp</label>
                            <input type="tel" id="qi_phone" name="phone" placeholder="Phone / WhatsApp *" class="quick-form__input">
                        </div>
                    </div>

                    <div class="quick-form__field">
                        <label for="qi_interest" class="sr-only">I am interested in</label>
                        <select id="qi_interest" name="subject" class="quick-form__select">
                            <option value="">I am interested in…</option>
                            <option value="Buying a Property">Buying a Property</option>
                            <option value="Selling a Property">Selling a Property</option>
                            <option value="Renting a Property">Renting a Property</option>
                            <option value="Off-Plan Investment">Off-Plan Investment</option>
                            <option value="Commercial Property">Commercial Property</option>
                            <option value="Property Valuation">Free Property Valuation</option>
                        </select>
                    </div>

                    <div class="quick-form__field">
                        <label for="qi_budget" class="sr-only">Budget Range</label>
                        <select id="qi_budget" name="budget" class="quick-form__select">
                            <option value="">Budget Range</option>
                            <option value="Under AED 500K">Under AED 500K</option>
                            <option value="AED 500K - 1M">AED 500K – 1M</option>
                            <option value="AED 1M - 3M">AED 1M – 3M</option>
                            <option value="AED 3M - 7M">AED 3M – 7M</option>
                            <option value="AED 7M - 15M">AED 7M – 15M</option>
                            <option value="Above AED 15M">Above AED 15M</option>
                        </select>
                    </div>

                    <div class="quick-form__field">
                        <label for="qi_message" class="sr-only">Message</label>
                        <textarea id="qi_message" name="message" placeholder="Tell us more about your requirements (optional)…" class="quick-form__textarea" rows="3"></textarea>
                    </div>

                    <button type="submit" class="btn btn--gold btn--full quick-form__submit" id="quickInquirySubmit">
                        <span class="btn-text">Send Enquiry</span>
                        <span class="btn-loading" hidden>
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="spin"><polyline points="23 4 23 10 17 10"/><path d="M20.49 15a9 9 0 11-2.12-9.36L23 10"/></svg>
                            Sending…
                        </span>
                    </button>

                    <div class="quick-form__message" id="quickFormMessage" hidden></div>

                    <p class="quick-form__privacy">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0110 0v4"/></svg>
                        Your information is 100% confidential and never shared with third parties.
                    </p>
                </form>
            </div>
        </div>

    </div>
</section>
