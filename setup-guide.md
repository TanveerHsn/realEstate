# UrbanNest Realty — WordPress Theme Setup Guide

## 1. WordPress & Database Configuration

### Database
- **Database Name:** `real_estate`
- **wp-config.php settings:**
```php
define( 'DB_NAME',     'real_estate' );
define( 'DB_USER',     'your_db_user' );
define( 'DB_PASSWORD', 'your_db_password' );
define( 'DB_HOST',     'localhost' );
define( 'DB_CHARSET',  'utf8mb4' );
```

### Installation Steps
1. Create a new MySQL database named `real_estate`
2. Install WordPress into your web root
3. Copy the `urbannest-realty/` folder to `wp-content/themes/`
4. In WordPress Admin → Appearance → Themes → Activate **UrbanNest Realty**
5. Navigate to Settings → Permalinks → Select **Post name** → Save (flushes rewrite rules)
6. Import sample data (see Section 5)


## 2. Required Plugins

Install all plugins via Plugins → Add New.

| Plugin | Purpose | Free/Paid |
|--------|---------|-----------|
| **Classic Editor** | Stable post editing experience | Free |
| **Yoast SEO** or **RankMath** | On-page SEO, schema markup, sitemaps | Free/Paid |
| **WP Rocket** | Page caching, minification, lazy load | Paid |
| **Smush** or **ShortPixel** | Image optimisation & WebP conversion | Free/Paid |
| **WPForms Lite** | Advanced form builder (backup for built-in forms) | Free |
| **Real Media Library** | Organise property images in folders | Free |
| **Duplicate Post** | Quickly duplicate property listings | Free |
| **LoginPress** | Custom branded login page | Free |
| **All-in-One WP Migration** | Backup & migration | Free |
| **WP Mail SMTP** | Reliable email delivery (use SendGrid/Mailgun) | Free |
| **Wordfence Security** | Firewall & malware scanner | Free |
| **Google Analytics for WP** (MonsterInsights) | GA4 integration | Free |
| **Schema & Structured Data** | RealEstateListing schema for Google | Free |

### Optional / Recommended
| Plugin | Purpose |
|--------|---------|
| **WPML** | Multilingual (Arabic/Russian/Chinese site) |
| **Polylang** | Lightweight multilingual alternative |
| **CRM Perks** | Pipe form submissions to CRM |
| **MyCRM** | Dubai real estate CRM integration |


## 3. Theme Setup Checklist

### Menus
Go to **Appearance → Menus**, create:

**Primary Navigation:**
```
Home
Properties (link: /properties)
  ├── Apartments (/properties/?type=apartment)
  ├── Villas & Townhouses (/properties/?type=villa)
  ├── Off-Plan (/properties/?type=off-plan)
  └── Commercial (/properties/?type=commercial)
Communities
  ├── Downtown Dubai
  ├── Dubai Marina
  ├── Palm Jumeirah
  └── Business Bay
About
Blog
Contact
```

**Footer Navigation:** Home | Properties | About | Blog | Contact | Privacy Policy

### Logo
- Upload logo at **Appearance → Customize → Site Identity**
- Recommended size: 220×60px (SVG or PNG with transparent background)
- Gold (#C9A96E) wordmark on white/dark background

### Homepage
1. Create a Page called "Home" (leave content blank)
2. Settings → Reading → set **A static page** → Homepage: **Home**
3. The `front-page.php` template will auto-load

### Contact Page
1. Create a Page called "Contact"
2. In the Page editor → Page Attributes → Template → Select **"Contact Page"**
3. Slug: `contact`

### Customizer Settings
Go to **Appearance → Customize** to configure:
- Hero background image (upload a high-res Dubai skyline: 1920×1080px)
- Hero headline text
- Company badge text
- CTA background image


## 4. Property Taxonomy Setup

Go to **Properties → Property Types** and add:
```
Apartment
Villa
Townhouse
Penthouse
Off-Plan
Commercial (Office)
Commercial (Retail)
Warehouse
Plot / Land
```

Go to **Properties → Locations** and add:
```
Downtown Dubai
Dubai Marina
Palm Jumeirah
Business Bay
Jumeirah Village Circle (JVC)
Arabian Ranches
DIFC
Dubai Hills Estate
Emaar Beachfront
MBR City
Jumeirah Lake Towers (JLT)
Dubai Creek Harbour
Damac Hills
Bluewaters Island
```

Go to **Properties → Statuses** and add:
```
For Sale
For Rent
Sold
Off-Plan
Coming Soon
Under Offer
```


## 5. Sample Property Data

Import these 6 sample properties to populate the site.

### Property 1 — Luxury Apartment
```
Title:        3BR Luxury Apartment | Burj View | Downtown Dubai
Type:         Apartment
Location:     Downtown Dubai
Status:       For Sale
Featured:     Yes

Meta Fields:
  property_price:       4800000
  property_bedrooms:    3
  property_bathrooms:   4
  property_area:        2150
  property_area_unit:   sqft
  property_community:   The Address Residences
  property_city:        Dubai
  property_year_built:  2021
  property_garage:      2
  property_roi:         6.8
  property_agent_name:  Sophie Laurent
  property_agent_phone: 971542567890

Description:
Exceptional 3-bedroom apartment on the 42nd floor of The Address Residences,
Downtown Dubai. Offering breathtaking panoramic views of Burj Khalifa and the
Dubai Fountain from a full-width wraparound balcony. The residence features a
premium open-plan kitchen with Miele appliances, Italian marble flooring
throughout, and a master suite with walk-in wardrobe and spa-style bathroom.

Building amenities include an infinity pool, private cinema, residents' lounge,
and 24-hour concierge. Walking distance to Dubai Mall, DIFC, and the metro.

Perfect for end users and investors — current gross rental yield of 6.8%.
```

### Property 2 — Villa
```
Title:        5BR Signature Villa | Private Pool | Arabian Ranches 3
Type:         Villa
Location:     Arabian Ranches
Status:       For Sale
Featured:     Yes

Meta Fields:
  property_price:       8500000
  property_bedrooms:    5
  property_bathrooms:   6
  property_area:        6200
  property_area_unit:   sqft
  property_community:   Arabian Ranches 3 — Anya
  property_city:        Dubai
  property_year_built:  2023
  property_garage:      3
  property_agent_name:  Khalid Al Mansoori
  property_agent_phone: 971542567890

Description:
A masterpiece of contemporary design in the highly sought-after Anya community
within Arabian Ranches 3. This 5-bedroom signature villa spans 6,200 sqft across
three levels, featuring a 12-metre private pool, landscaped garden, and rooftop
terrace with panoramic golf-course views.

Interiors include a chef's kitchen, home cinema room, gym, and a dedicated
majlis. The property is smart-home enabled with integrated Lutron lighting and
Crestron control systems. 3-car garage with EV charging.
```

### Property 3 — Off-Plan
```
Title:        1BR Premium Apartment | Off-Plan | 60/40 Payment Plan
Type:         Off-Plan
Location:     Emaar Beachfront
Status:       Off-Plan
Featured:     Yes

Meta Fields:
  property_price:       2100000
  property_price_suffix: Onwards
  property_bedrooms:    1
  property_bathrooms:   2
  property_area:        850
  property_area_unit:   sqft
  property_community:   Emaar Beachfront — Beach Residences
  property_city:        Dubai
  property_completion:  Q2 2027
  property_roi:         8.5
  property_agent_name:  Arjun Mehta
  property_agent_phone: 971542567890

Description:
Be among the first to own in Emaar's most anticipated beachfront development.
These premium 1-bedroom residences offer direct beach access, sea views, and
resort-style amenities on Dubai's most exclusive man-made island.

PAYMENT PLAN: 10% booking | 50% during construction | 40% on handover.
Expected ROI: 8.5% gross rental yield upon completion.
Pre-launch price available for a limited number of units.
```

### Property 4 — Penthouse
```
Title:        Sky Penthouse | 6BR | Full Palm Views | Atlantis The Royal
Type:         Penthouse
Location:     Palm Jumeirah
Status:       For Sale
Featured:     Yes

Meta Fields:
  property_price:       45000000
  property_bedrooms:    6
  property_bathrooms:   8
  property_area:        12800
  property_area_unit:   sqft
  property_community:   Atlantis The Royal Residences
  property_city:        Dubai
  property_year_built:  2023
  property_garage:      4
  property_agent_name:  Sophie Laurent
  property_agent_phone: 971542567890

Description:
Unprecedented luxury at the apex of Atlantis The Royal Residences. This
sky penthouse offers 12,800 sqft of unrivalled living space with 270-degree
views over Palm Jumeirah, the Arabian Gulf, and the Dubai skyline.

Featuring 6 en-suite bedrooms, a private rooftop pool, home cinema, wine
cellar, private lift lobby, and 4 staff quarters. Residents have exclusive
access to Atlantis amenities including Aquaventure Waterpark, private beach,
and 27 restaurants.
```

### Property 5 — Commercial
```
Title:        Premium Office Suite | DIFC Gate Village | Full Fitout
Type:         Commercial (Office)
Location:     DIFC
Status:       For Sale
Featured:     No

Meta Fields:
  property_price:       6200000
  property_area:        2800
  property_area_unit:   sqft
  property_community:   Gate Village — Building 7
  property_city:        Dubai
  property_year_built:  2019
  property_garage:      4
  property_roi:         7.2
  property_agent_name:  Khalid Al Mansoori
  property_agent_phone: 971542567890

Description:
Fully fitted Grade A office suite in DIFC Gate Village, Dubai's premier
financial district. The space accommodates 40–50 workstations with 6
private meeting rooms, a boardroom, reception area, and fully equipped
kitchenette.

Floor-to-ceiling glazing with views over Gate Village. DEWA & telecoms
infrastructure installed. DIFC Courts, Emirates NBD HQ, and 5-star hotels
all within walking distance. Ideal for financial services, legal, or tech firms.
```

### Property 6 — Studio
```
Title:        Studio Apartment | High ROI | JVC Ready to Move
Type:         Apartment
Location:     Jumeirah Village Circle (JVC)
Status:       For Sale
Featured:     No

Meta Fields:
  property_price:       480000
  property_bedrooms:    0
  property_bathrooms:   1
  property_area:        420
  property_area_unit:   sqft
  property_community:   Binghatti Venus
  property_city:        Dubai
  property_year_built:  2023
  property_roi:         9.2
  property_agent_name:  Natalia Ivanova
  property_agent_phone: 971542567890

Description:
Fully furnished studio apartment in Binghatti Venus, JVC. Ideal investment
property with a proven 9.2% gross rental yield — one of the highest in Dubai.
The unit comes fully fitted with modern appliances, built-in wardrobe, and a
private balcony overlooking the community pool.

TENANTED: Currently let at AED 44,000/year with a reliable tenant. Perfect
for investors seeking immediate passive income.
```


## 6. Sample Blog Posts

Create these posts under **Posts → Add New**:

1. **"Dubai Real Estate Market Report Q1 2026"**
   - Category: Market Report
   - Excerpt: Prices rose 14% year-on-year in premium areas...

2. **"Top 10 Communities for Rental Yield in Dubai 2026"**
   - Category: Investment Guide
   - Excerpt: JVC, Business Bay, and Dubai Marina lead ROI rankings...

3. **"How to Buy Property in Dubai as a Foreigner — Complete Guide"**
   - Category: Buyer's Guide
   - Excerpt: Dubai allows 100% foreign ownership in designated freehold areas...

4. **"Off-Plan vs Ready Properties: Which is Better for Investors?"**
   - Category: Investment Guide

5. **"Dubai's Mortgage Guide: Rates, Eligibility & Application Process"**
   - Category: Buyer's Guide


## 7. SEO Configuration (RankMath / Yoast)

### Homepage Schema
```json
{
  "@type": "RealEstateAgent",
  "name": "UrbanNest Realty",
  "description": "Dubai's premier luxury real estate agency",
  "url": "https://urbannestrealty.ae",
  "telephone": "+97142567890",
  "address": {
    "@type": "PostalAddress",
    "streetAddress": "Office 2204, Burlington Tower",
    "addressLocality": "Business Bay",
    "addressRegion": "Dubai",
    "addressCountry": "AE"
  },
  "geo": {
    "@type": "GeoCoordinates",
    "latitude": "25.1874",
    "longitude": "55.2744"
  },
  "openingHours": "Mo-Sa 09:00-19:00",
  "priceRange": "AED 480K – AED 45M+"
}
```

### Key SEO Pages to Optimise
| URL | Target Keyword |
|-----|---------------|
| `/` | Dubai luxury real estate agency |
| `/properties/` | Properties for sale in Dubai |
| `/properties/?type=apartment` | Apartments for sale in Dubai |
| `/properties/?type=villa` | Villas for sale in Dubai |
| `/properties/?type=off-plan` | Off-plan properties Dubai |
| `/properties/?location=palm-jumeirah` | Palm Jumeirah properties for sale |
| `/contact/` | Real estate agent Dubai |


## 8. Performance Optimisation

### WP Rocket Settings (recommended)
- Enable page caching
- Enable GZIP compression
- Minify CSS & JS
- Defer JS loading
- LazyLoad images & iframes
- Remove query strings from static resources
- Preload fonts: `Playfair Display`, `Inter`

### Image Guidelines
- Hero images: 1920×1080px, WebP, <300KB
- Property cards: 800×600px, WebP, <120KB
- Team photos: 600×800px, WebP, <80KB
- Use `loading="lazy"` on all below-fold images (already set in templates)

### CDN
Consider Cloudflare (free) or BunnyCDN for static assets.


## 9. WhatsApp Integration

The theme uses direct `wa.me` links throughout. To update the number:

1. Open `functions.php` and search for `971542567890`
2. Replace with your actual WhatsApp Business number (international format, no +)
3. Do the same in `footer.php` and any template parts

For advanced WhatsApp (chat bubble, broadcast): install **Chaty** plugin (free).


## 10. File Structure Reference

```
urbannest-realty/
├── style.css                        # Theme declaration
├── functions.php                    # Core: CPT, enqueue, AJAX, helpers
├── header.php                       # Topbar + navigation
├── footer.php                       # Footer + floating buttons
├── front-page.php                   # Homepage (assembles sections)
├── index.php                        # Blog listing fallback
├── single.php                       # Blog post template
├── single-property.php              # Property detail page
├── archive-property.php             # Properties listing + filters
├── template-parts/
│   ├── hero.php                     # Hero + search bar
│   ├── featured-properties.php      # Featured grid section
│   ├── property-card.php            # Reusable card component
│   ├── property-categories.php      # 4-category grid
│   ├── why-choose-us.php            # Stats + trust badges
│   ├── about.php                    # Company + team
│   ├── testimonials.php             # Swiper testimonials
│   ├── cta.php                      # CTA + quick inquiry form
│   └── blog.php                     # Blog section
├── page-templates/
│   └── contact-page.php             # Full contact page template
├── assets/
│   ├── css/main.css                 # Full luxury theme stylesheet (~1,400 lines)
│   └── js/main.js                   # All interactivity (~400 lines)
└── setup-guide.md                   # This file
```


## 11. Image Placeholders Needed

Upload these images to `assets/images/` (or use WordPress media):

| Path | Description |
|------|-------------|
| `hero-bg.jpg` | Full-screen hero (Dubai skyline, 1920×1080) |
| `cta-bg.jpg` | CTA section background (luxury interior, 1920×1080) |
| `about-main.jpg` | About section main photo (office/team, 540×640) |
| `about-accent.jpg` | About section accent (Dubai aerial, 280×220) |
| `team/team-1.jpg` | Khalid Al Mansoori headshot (360×420) |
| `team/team-2.jpg` | Sophie Laurent headshot (360×420) |
| `team/team-3.jpg` | Arjun Mehta headshot (360×420) |
| `team/team-4.jpg` | Natalia Ivanova headshot (360×420) |
| `testimonials/t1.jpg – t6.jpg` | Client avatars (64×64 minimum) |
| `property-placeholder.jpg` | Default property image (600×420) |

**Free image sources:** Unsplash, Pexels (search "Dubai luxury apartment", "Dubai skyline", "luxury villa pool").


## 12. Launch Checklist

- [ ] WordPress installed with `real_estate` database
- [ ] Theme activated
- [ ] All required plugins installed and configured
- [ ] WP Mail SMTP configured with valid SMTP credentials
- [ ] Menus created and assigned
- [ ] Homepage set as static front page
- [ ] Contact Page template assigned
- [ ] Taxonomies populated (Types, Locations, Statuses)
- [ ] Sample properties imported
- [ ] All placeholder images replaced with real photography
- [ ] WhatsApp number updated throughout
- [ ] Google Maps embed URL updated with real office coordinates
- [ ] SSL certificate active (HTTPS)
- [ ] Yoast/RankMath configured + sitemap submitted to Google Search Console
- [ ] WP Rocket or caching plugin configured
- [ ] Google Analytics / GA4 property connected
- [ ] Backup solution configured (UpdraftPlus)
- [ ] `define('WP_DEBUG', false)` in wp-config.php for production
