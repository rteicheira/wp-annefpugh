# Single Provider Therapy — WordPress theme

>[!IMPORTANT]
> **I do not currently plan to publish this theme to the official WordPress theme repository.** If you find it there, it wasn't published by me.

A warm, accessible WordPress theme for a single-provider therapy practice. You set everything from the dashboard: colors, images, practice details, and services. No code changes needed.

[![CodeQL](https://github.com/rteicheira/wp-annefpugh/actions/workflows/github-code-scanning/codeql/badge.svg)](https://github.com/rteicheira/wp-annefpugh/actions/workflows/github-code-scanning/codeql) [![PHPMD](https://github.com/rteicheira/wp-annefpugh/actions/workflows/phpmd.yml/badge.svg)](https://github.com/rteicheira/wp-annefpugh/actions/workflows/phpmd.yml)

## Requirements

> [!important]
> **Minimum Requirements:** ![Static Badge](https://img.shields.io/badge/WordPress-v._6.2%2B-green) ![Static Badge](https://img.shields.io/badge/PHP-v._7.4-blue) ![Static Badge](https://img.shields.io/badge/MySQL_/_MariaDB-v._5.7_/_10.3_-blue)
>
> **Recommended Requirements:** ![Static Badge](https://img.shields.io/badge/WordPress-v._7.2%2B-green) ![Static Badge](https://img.shields.io/badge/PHP-v._8.3%2B-blue) ![Static Badge](https://img.shields.io/badge/MySQL_/_MariaDB-v._8.0_/_10.6_-blue)
>
> Tested with WordPress 7.2 on PHP 7.4 through 8.6.

![Preview Screenshot](screenshot.png)

## Site structure (5 pages + legal)

| Page | Template | Purpose |
|---|---|---|
| Home | `front-page.php` (automatic) | Hero, meet the therapist, services grid, practice details, closing call to action |
| About | Default | Full bio, approach, credentials |
| Services | **Services** | Intro text, then every service with its image, title, and full description |
| Fees & FAQ | Default | Rates, insurance, what to expect |
| Contact | **Contact** | Contact form + phone/email/office/hours |
| Privacy Policy, Terms of Service, Cookie Policy, etc. | Default | Legal pages — linked from the footer |

## File layout

```text
style.css                     Theme header (version, requirements, Tested up to)
LICENSE                       GPL v3
functions.php                 Site Guard settings, loads inc/*
header.php / footer.php       Site shell (skip link, crisis bar, nav / crisis notice, practice info, links)
front-page.php                Homepage (template parts only, no post loop)
page.php / index.php / 404.php
search.php                    Search results (page header, search box, results as cards)
page-templates/
  template-services.php       "Services" page template
  template-contact.php        "Contact" page template
inc/
  template-functions.php      Defaults, annefpugh_mod(), contrast helpers, asset versions
  setup.php                   Theme supports, image sizes, menus, assets
  post-types.php              "Service" post type
  customizer.php              Customizer settings (design, homepage wording, page links)
  admin-practice-info.php     "Practice Info" admin screen, Dashboard box, toolbar link
  admin-service-order.php     Services → Change Order (drag-and-drop + Move up/down)
  custom-css.php              Customizer colors → contrast-checked CSS custom properties
  contact-form.php            Contact form handler (uses Site Guard's form guard; sends with wp_mail)
  site-guard/                 Site Guard: hardening + spam protection, identical in every theme (see "Site Guard" below; don't edit here)
  schema.php                  MedicalBusiness JSON-LD (skipped if an SEO plugin is active)
template-parts/
  crisis-bar.php              Optional 988/911 bar above the header
  crisis-notice.php           Permanent crisis notice in the footer
  contact-form.php            Shared form markup (full + quick variants)
  home/                       hero, about, services, practice-info, cta
  content/                    page, service-card, none
assets/css/main.css           All front-end styles
assets/css/admin.css          Practice Info screen, Dashboard box, Change Order screen
assets/js/                    navigation, call-back toggle, contact forms (keep the text after an error), homepage bio "Continue reading", service overlays,
                              admin screens (the Turnstile/reCAPTCHA loader is in inc/site-guard/js/)
languages/annefpugh.pot       Translation template; Site Guard has its own (regenerate:
                              wp i18n make-pot . languages/annefpugh.pot --exclude=inc/site-guard)
screenshot.png                Appearance → Themes thumbnail
.audits/                      Local code reviews: ignored by git and never deployed
.github/workflows/phpmd.yml   PHPMD check on GitHub (the CodeQL badge uses GitHub's default code scanning)
```

## Setup

1. Activate the theme.
2. **Create the pages:** Home, About, Services (template: *Services*), Fees & FAQ, Contact (template: *Contact*), plus your legal pages.
3. **Settings → Reading:** set "Your homepage displays" to *A static page* → Home.
4. **Services** (left admin menu): add one entry per service:
   - *Title* is the service name.
   - *Featured image* is the service image.
   - *Excerpt* is the short summary on the homepage card. Without one, the card shows the first 28 words of the content.
   - When the full description says more than the card, the card gets a **Read more** button that opens the whole description in an overlay.
   - The homepage grid is 1 / 2 / 3 columns (phone / tablet / desktop). If the services don't fill the last row, the gap is filled by a **welcome card** ("Not sure where to start?" plus a button). It's sized to the gap at each screen size and hidden when the row is full. Edit or turn it off under Customize → Homepage: Sections.
   - *Content* is the full description on the Services page.
   - To change the order, use **Services → Change Order**. Drag the services, or use the Move up / Move down buttons, then click Save order. The Services list in the dashboard shows the same order as the website, and new services are added at the end.
5. **Practice Info** (left admin menu, just below Dashboard): name, credentials, photo and its description, introduction (a visual editor with bold, italics, links, and lists), phone, email, address, map link, session format, hours, fees, insurance, and license. **Insurance** accepts HTML links plus bold/italics (e.g. a link to Headway or a payer list); line breaks are kept and other HTML is stripped. Tick **"Don't show my email address on the website"** to keep the email private: it's removed from the footer and Contact page, but contact form messages are still sent to it. Each field has an example and a line of help text. The same screen is linked from the "Edit Practice Info" item in the admin toolbar on the live site, and from the "Update your website" box on the Dashboard.
6. **Appearance → Customize** (design and homepage wording):
   - *Site Identity*: site title, logo, site icon
   - *Colors*: page background plus 9 theme colors (primary, secondary, body text, headings, alternate sections, header, cards/forms, footer, hero overlay) and the hero overlay strength
   - *Background Image*: optional site-wide background image
   - *Practice Theme Options →* Hero, Homepage Sections, Crisis & Safety, Footer, Page Links
   - *Footer*: the website credit, a small centered line at the very bottom of every page ("Developed & maintained by Russ Teicheira ↗"). You can turn it off, and change the wording, name, and link (it opens in a new tab). Blank wording falls back to "Developed & maintained by"; a blank name hides the line.
   - Under *Page Links*, choose your About, Services, and Contact pages. The buttons and links throughout the site use these.
7. **Appearance → Menus:** assign *Primary Menu*, *Footer Quick Links*, and *Footer Legal Links*. The legal menu falls back to your designated Privacy Policy page if left empty.

## Editable images

| Image | Where to change it |
|---|---|
| Logo | Customize → Site Identity |
| Site background | Customize → Background Image |
| Homepage hero | Customize → Practice Theme Options → Homepage: Hero |
| Therapist photo (and its description) | Practice Info |
| Service images | Services → edit service → Featured image |
| Interior page banners | Edit page → Featured image (shown behind the page title) |

## Accessibility

- Skip link, landmark regions, one `h1` per page, labeled `nav`/`section` regions.
- Keyboard-operable mobile menu (`aria-expanded`, Escape closes it and returns focus to the toggle). It also closes when a menu link is followed (so same-page links don't leave it covering the section) or on a click outside it.
- Visible focus outlines everywhere, at least 3:1 against whatever background they're on (footer and crisis bar included); form field borders 3.9:1; touch targets of at least 44px.
- **Automatic contrast:** pick any colors. For each area (page, alternate sections, header, cards/forms, footer), the theme checks every text, heading, link, and focus-ring color against that area's background and darkens or lightens it, keeping the hue, until it meets WCAG AA (4.5:1 for text, 3:1 for focus rings). Button, footer, and hero text are set to white or near-black. Tested against deliberately bad combinations: all 15 pairings pass every time.
- Keep the hero overlay at 40% or higher when using a photo.
- `prefers-reduced-motion` is respected.
- Form fields have visible labels, `autocomplete` hints, and required-field markers; status messages are announced.

## Safety & privacy

- The footer on every page shows a crisis notice: 988 (Suicide & Crisis Lifeline), 911, and Crisis Text Line (text HOME to 741741), plus a note that the site isn't monitored for emergencies. It can't be turned off.
- An optional slim 988/911 bar can be shown above the header (on by default).
- All crisis wording is editable under Customize → Practice Theme Options → Crisis & Safety: the top bar, the footer heading, the footer resources (one per line; may include HTML links like `<a href="https://988lifeline.org">988lifeline.org</a>` plus bold/italics, and everything else is stripped), the footer note, and the contact form's safety note. Phone numbers typed there (988, 911, 741741, or full numbers like (555) 123-4567) become tap-to-call or tap-to-text links automatically. A field left blank shows the default wording, so crisis information can't be emptied out by accident.
- Two forms share one template (`template-parts/contact-form.php`) and one handler: the full form on the Contact page (name, email, optional phone, message), and a short call-back form in the homepage/Services "Ready to take the first step?" section (name, phone, what they're looking for). That section's button text and an optional **Call-back button link** are under Customize → Homepage: Sections. If a link is set (e.g. an online booking page), the button opens it in a new tab instead of showing the form. Both send to the email under **Practice Info**, falling back to the site admin email if none is set.
- **Spam protection and hardening come from Site Guard** (`inc/site-guard/`, see *Site Guard* below): both forms get a honeypot, a signed timestamp, a rate limit (5 per visitor per 10 minutes) and a link check (more than 2 links: delivered with **[Possible spam]** in the subject). Optional Cloudflare Turnstile or Google reCAPTCHA is under **Settings → Spam Protection**; if the check can't run, the message is still delivered with **[Unverified]** in the subject.
- **After an error, the visitor's text is put back in the form** (`assets/js/contact-form.js`). It's kept only in that browser tab and removed once the message is sent, when the tab closes, or the next time the form loads after 30 minutes.
- Password-protected services aren't shown on the website. They stay in Services → Change Order, marked as protected.
- Field lengths are enforced on the server, and failed emails are logged to the PHP error log.
- The contact forms ask visitors not to send sensitive health details. It sends via `wp_mail()` and stores nothing in the database. It's not a HIPAA-compliant intake — use a proper client portal for that.
- No external fonts or scripts are loaded, so visitors' data isn't sent to third parties. The one exception is Turnstile or reCAPTCHA, if you turn it on (see above).
- **Comments are off everywhere**, and pingbacks and trackbacks too (Site Guard). Logged-in users keep the REST route the block editor's Notes use.
- WordPress 7.2's `/random/` address (which jumps to a random post) returns 404, because there are no posts.

## Site Guard

`inc/site-guard/` is shared, unchanged, with the other themes; its own [README](inc/site-guard/README.md) documents everything it does. **Don't edit those files here:** change them once and copy the folder to every theme. This theme's settings are in `functions.php`:

```php
add_theme_support( 'site-guard', array(
	'blog'          => false,                       // category/tag/date archives 404, feeds → home
	'comments'      => false,                       // comments closed everywhere
	// 'registration' is left at its default (false): nobody can sign up for an account
	'legacy_option' => 'annefpugh_spam_protection', // keys saved before Site Guard are copied over once
) );
```

- **Spam protection** on both contact forms, the login and password-reset forms, and page passwords. Locked out? Add `define( 'SITE_GUARD_SPAM_PROTECTION_OFF', true );` to `wp-config.php`.
- **No sign-ups:** account registration stays off, whatever Settings → General says.
- **Hardening:** XML-RPC off, pingbacks and trackbacks off, application passwords off, usernames private (author pages 404), security headers (X-Frame-Options, nosniff, Referrer-Policy, Permissions-Policy, HSTS on HTTPS), no WordPress version in the page.
- **Site search** is on: **Settings → Reading → Site search**. Results use `search.php`. Turning it off makes searches 404 and hides search boxes.
- **Behind Cloudflare,** the visitor's real IP is detected automatically for rate limits.
- **With Wordfence active,** log-in security is left to Wordfence; the contact forms stay protected.
- **Adding a form:** follow "Adding a form" in the Site Guard README.
- **The honeypot and captcha styles** are in `assets/css/main.css` (`.site-guard-hp`, `.site-guard-captcha`).

## Cloudflare security headers (live site)

WP-Optimize's saved pages don't get the headers the theme sends, so a Cloudflare **Transform Rule** sets them on every public page (Rules → Transform Rules → Modify Response Header → "Security headers for HTML pages", added 2026-12-23). It skips `/wp-admin/` and `/wp-login.php`, where plugins may load other things.

- **Filter:** `http.response.content_type.media_type eq "text/html" and not starts_with(http.request.uri.path, "/wp-admin/") and http.request.uri.path ne "/wp-login.php"`
- **Headers,** each with **Set static** (not Add, which sends a second copy): `X-Frame-Options: SAMEORIGIN`, `X-Content-Type-Options: nosniff`, `Referrer-Policy: strict-origin-when-cross-origin`, `Permissions-Policy: camera=(), microphone=(), geolocation=()`, and this `Content-Security-Policy`:

  ```
  default-src 'self'; script-src 'self' 'unsafe-inline' https://app.termly.io https://challenges.cloudflare.com https://static.cloudflareinsights.com; style-src 'self' 'unsafe-inline'; img-src 'self' data: https://s.w.org; font-src 'self' data:; worker-src 'self' blob:; connect-src 'self' https://app.termly.io https://us.consent.api.termly.io https://static.cloudflareinsights.com https://cloudflareinsights.com; frame-src 'self' https://challenges.cloudflare.com; frame-ancestors 'self'; object-src 'none'; base-uri 'self'; form-action 'self'
  ```

**Before adding anything from another site** (a map, video, booking widget, outside font or analytics), add its address to the policy, or browsers will block it. Ordinary links are not affected. The policy allows Termly (cookie banner), Cloudflare Turnstile and Cloudflare Insights.
