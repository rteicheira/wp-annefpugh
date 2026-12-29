# Single Provider Therapy - A WordPress theme

>[!IMPORTANT]
> **I do not currently plan to publish this theme to the official WordPress theme repository.** If you find it there, it wasn't published by me.

[![CodeQL](https://github.com/rteicheira/wp-annefpugh/actions/workflows/github-code-scanning/codeql/badge.svg)](https://github.com/rteicheira/wp-annefpugh/actions/workflows/github-code-scanning/codeql) [![PHPMD](https://github.com/rteicheira/wp-annefpugh/actions/workflows/phpmd.yml/badge.svg)](https://github.com/rteicheira/wp-annefpugh/actions/workflows/phpmd.yml) ![Static Badge](https://img.shields.io/badge/License-GPL_v3-lightgrey)

A warm, accessible WordPress theme for a single-provider therapy practice. You set everything from the dashboard: colors, images, practice details, and services. No code changes needed.

It's hand-built, with no page builder, no required plugins, and no outside fonts or scripts unless you turn on the optional spam check.

![Preview of the theme's design](screenshot.png)

> [!NOTE]
> This theme is designed for one therapist, not a group practice. It has no blog. The name, services, and contact details in the picture are samples.

**Contents:** [Features](#features) · [Requirements](#requirements) · [Installation](#installation) · [Page templates](#page-templates) · [Editing guide](#editing-guide) · [Accessibility](#accessibility) · [Security and privacy](#security-and-privacy) · [Cloudflare and hosting](#cloudflare-and-hosting) · [Development](#development) · [License](#license)

## Features

**Pages and content**

- **Homepage** with a hero, an introduction to the therapist, services, practice details, and a closing call to action.
- **Services** with an image, a short summary, and a full description. Longer ones open in an overlay on the homepage.
- **Drag-and-drop service order,** with Move up and Move down buttons as well.
- **Welcome card** that fills any gap in the services grid and invites visitors to reach out.

**Practice information**

- **Practice Info screen** for the name, photo, introduction, phone, address, hours, fees, insurance, and license. Each field has an example and a line of help.
- **Contact form** and a short **call-back form.** Both email the practice, and messages aren't saved in the database.
- **Private email option** that keeps the address off the website while the forms still reach it.
- **Crisis information on every page:** an optional bar above the header and a permanent notice in the footer, with tap-to-call and tap-to-text numbers.

**Design**

- **Nine theme colors** and the page background, set in the Customizer.
- **Automatic contrast:** text, links, and buttons adjust to stay readable on the colors you pick.
- **Responsive layout** with a mobile menu.
- **Page banners:** a page's featured image appears behind its title.

**Built in**

- **Site Guard:** spam protection and WordPress hardening, with no plugin needed.
- **Structured data** that describes the practice to search engines. It's skipped when a major SEO plugin is active.

## Requirements

**Minimum Requirements:** ![Static Badge](https://img.shields.io/badge/WordPress-v._6.2%2B-green) ![Static Badge](https://img.shields.io/badge/PHP-v._7.4%2B-blue) ![Static Badge](https://img.shields.io/badge/MySQL_/_MariaDB-v._5.7_/_10.3_-blue)

**Recommended Requirements:** ![Static Badge](https://img.shields.io/badge/WordPress-v._7.2%2B-green) ![Static Badge](https://img.shields.io/badge/PHP-v._8.3%2B-blue) ![Static Badge](https://img.shields.io/badge/MySQL_/_MariaDB-v._8.0_/_10.6_-blue)

## Installation

1. Put the theme in its own folder under `wp-content/themes/`, then activate it under **Appearance → Themes**.
2. **Create the pages:** Home, About, Services, Fees & FAQ, Contact, and your legal pages. Give Services and Contact their templates (see [Page templates](#page-templates)).
3. **Settings → Reading:** set "Your homepage displays" to a static page and choose Home.
4. **Practice Info:** enter your name, photo, contact details, hours, and fees.
5. **Services:** add one entry for each service.
6. **Appearance → Customize:** set the logo, colors, hero, and crisis information. Under **Practice Theme Options → Page Links,** choose your About, Services, and Contact pages, because buttons across the site use them.
7. **Appearance → Menus:** create menus and assign them to Primary Menu, Footer Quick Links, and Footer Legal Links.
8. **Settings → Site Guard** (optional): add Cloudflare Turnstile or Google reCAPTCHA keys.

Send a test message before launch. The forms use WordPress's own mail function, so the server must be able to send email.

## Page templates

Choose a template in the page editor's **Template** setting.

| Page | Template | What it shows |
| --- | --- | --- |
| Home | Automatic | Hero, meet the therapist, services, practice details, closing call to action |
| About | Default | Full bio, approach, and credentials |
| Services | **Services** | Your introduction, then every service with its image and full description |
| Fees & FAQ | Default | Rates, insurance, and what to expect |
| Contact | **Contact** | The contact form beside your phone, email, office, and hours |
| Privacy Policy and other legal pages | Default | Linked from the footer |

## Editing guide

<details>
<summary><strong>Practice Info</strong></summary>

**Practice Info** is just below Dashboard in the admin menu. You can also reach it from "Edit Practice Info" in the toolbar and the "Update your website" box on the Dashboard.

- **Introduction:** supports bold, italics, links, and lists.
- **Insurance:** can include links, bold, and italics. Other HTML is removed.
- **Don't show my email address on the website:** removes the address from the footer and Contact page. Form messages are still sent to it.
- **Where messages go:** the email address entered here. If it's blank, they go to the site's administration email.

</details>

<details>
<summary><strong>Services</strong></summary>

- **Title:** the service name.
- **Featured image:** the service's picture.
- **Excerpt:** the short summary on the homepage card. Without one, the card shows the first 28 words of the description.
- **Content:** the full description on the Services page. When it says more than the card, the card gets a **Read more** button.

**Order:** go to **Services → Change Order**, drag the services or use the Move buttons, then click **Save order**. New services go at the end.

**Homepage grid:** one, two, or three columns, depending on the screen. If the last row has a gap, the **welcome card** fills it. You can edit it or turn it off under **Customize → Practice Theme Options → Homepage: Sections**.

**Password-protected services** aren't shown on the website. They stay in Change Order, marked as protected.

</details>

<details>
<summary><strong>Contact and call-back forms</strong></summary>

- **Contact page form:** name, email, optional phone, and a message.
- **Call-back form:** name, phone, and what they're looking for. It opens from the "Ready to take the first step?" section on the homepage and Services page.
- **Online booking:** add a **Call-back button link** under **Customize → Practice Theme Options → Homepage: Sections**, and the button opens your booking page in a new tab instead.
- **After an error,** what the visitor typed is put back. It's kept only in that browser tab.

The forms ask visitors not to send sensitive health details, because **they aren't a HIPAA-compliant channel**. Use a client portal for that.

</details>

<details>
<summary><strong>Appearance → Customize</strong></summary>

| Section | What it controls |
| --- | --- |
| Site Identity | Site title, logo, and site icon |
| Colors | Page background, nine theme colors, and the hero overlay strength |
| Background Image | Optional background for the whole site |
| Practice Theme Options → Homepage: Hero | Hero photo, headline, and button |
| Practice Theme Options → Homepage: Sections | Header button, services, welcome card, and closing call to action |
| Practice Theme Options → Crisis & Safety | The bar above the header, the footer notice, and the forms' safety note |
| Practice Theme Options → Footer | The website credit at the bottom of each page |
| Practice Theme Options → Page Links | Which pages the site's buttons go to |

**Crisis wording:** put one resource per line. Links, bold, and italics are allowed, and phone numbers become tap-to-call links automatically. The footer notice can't be turned off, and a blank field shows the standard wording.

</details>

<details>
<summary><strong>Images</strong></summary>

| Image | Where to change it |
| --- | --- |
| Logo | Customize → Site Identity |
| Site background | Customize → Background Image |
| Homepage hero | Customize → Practice Theme Options → Homepage: Hero |
| Therapist photo (and its description) | Practice Info |
| Service images | Services → edit service → Featured image |
| Interior page banners | Edit page → Featured image (shown behind the page title) |

</details>

## Accessibility

The theme is designed to meet WCAG 2.1 AA.

- Skip link, landmark regions, one `h1` per page, labeled `nav`/`section` regions.
- Keyboard-operable mobile menu (`aria-expanded`, Escape closes it and returns focus to the toggle). It also closes when a menu link is followed (so same-page links don't leave it covering the section) or on a click outside it.
- Visible focus outlines everywhere, at least 3:1 against whatever background they're on (footer and crisis bar included); form field borders 3.9:1; touch targets of at least 44px.
- **Automatic contrast:** pick any colors. For each area (page, alternate sections, header, cards/forms, footer), the theme checks every text, heading, link, and focus-ring color against that area's background and darkens or lightens it, keeping the hue, until it meets WCAG AA (4.5:1 for text, 3:1 for focus rings). Button, footer, and hero text are set to white or near-black. Tested against deliberately bad combinations: all 15 pairings pass every time.
- Keep the hero overlay at 40% or higher when using a photo.
- `prefers-reduced-motion` is respected.
- Form fields have visible labels, `autocomplete` hints, and required-field markers; status messages are announced.

## Security and privacy

Hardening and spam protection come from **Site Guard** in [`inc/site-guard/`](inc/site-guard/). Its [README](inc/site-guard/README.md) covers every setting.

- **Forms:** a honeypot, a signed timestamp, rate limits, and a link check, plus optional Turnstile or reCAPTCHA. Doubtful messages are delivered with **[Possible spam]** or **[Unverified]** in the subject, not dropped.
- **Form limit:** 5 messages per visitor every 10 minutes.
- **Hardening:** XML-RPC, pingbacks, trackbacks, and application passwords are off. Usernames stay private, and security headers are sent.
- **Comments and sign-ups are off,** and there are no blog archives or feeds.
- **Site search** can be turned off under **Settings → Reading**.
- **With Wordfence active,** log-in security is left to Wordfence. The forms stay protected.
- **Outside requests:** none, unless you turn on Turnstile or reCAPTCHA.

**Locked out of the login page by the spam check?** Add this line to `wp-config.php`, log in, fix the settings, then remove it:

```php
define( 'SITE_GUARD_SPAM_PROTECTION_OFF', true );
```

## Cloudflare and hosting

These notes describe how the live site is set up. Other sites can skip them.

<details>
<summary><strong>Security headers set at Cloudflare</strong></summary>

WP-Optimize's saved pages don't get the headers the theme sends, so a Cloudflare **Transform Rule** sets them on every public page (Rules → Transform Rules → Modify Response Header → "Security headers for HTML pages", added 2026-12-23). It skips `/wp-admin/` and `/wp-login.php`, where plugins may load other things.

- **Filter:** `http.response.content_type.media_type eq "text/html" and not starts_with(http.request.uri.path, "/wp-admin/") and http.request.uri.path ne "/wp-login.php"`
- **Headers,** each with **Set static** (not Add, which sends a second copy): `X-Frame-Options: SAMEORIGIN`, `X-Content-Type-Options: nosniff`, `Referrer-Policy: strict-origin-when-cross-origin`, `Permissions-Policy: camera=(), microphone=(), geolocation=()`, and this `Content-Security-Policy`:

  ```text
  default-src 'self'; script-src 'self' 'unsafe-inline' https://app.termly.io https://challenges.cloudflare.com https://static.cloudflareinsights.com; style-src 'self' 'unsafe-inline'; img-src 'self' data: https://s.w.org; font-src 'self' data:; worker-src 'self' blob:; connect-src 'self' https://app.termly.io https://us.consent.api.termly.io https://static.cloudflareinsights.com https://cloudflareinsights.com; frame-src 'self' https://challenges.cloudflare.com; frame-ancestors 'self'; object-src 'none'; base-uri 'self'; form-action 'self'
  ```

**Before adding anything from another site** (a map, video, booking widget, outside font or analytics), add its address to the policy, or browsers will block it. Ordinary links are not affected. The policy allows Termly (cookie banner), Cloudflare Turnstile and Cloudflare Insights.

</details>

## Development

Edit the PHP, CSS, and JavaScript files directly; nothing needs compiling.

<details>
<summary><strong>File layout</strong></summary>

```text
style.css                     Theme header (version, requirements, Tested up to)
LICENSE                       GPL v3
composer.json / composer.lock List Site Guard so GitHub can track it (nothing to install)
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
  site-guard/                 Site Guard: hardening + spam protection, identical in every theme (don't edit here)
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

</details>

### Conventions

- **Compatibility:** code must run on PHP 7.4.
- **Naming:** functions and hooks start with `annefpugh_`. The text domain is `annefpugh`.
- **Version:** set it in `style.css` only; the code reads it from there.
- **Settings:** every Customizer default is in `annefpugh_defaults()` in `inc/template-functions.php`. Read a setting with `annefpugh_mod()`. For safety wording that must never be blank, use `annefpugh_required_text()`.
- **Colors:** use the custom properties at the top of `assets/css/main.css`. `inc/custom-css.php` sets them from the Customizer and checks their contrast.
- **Site Guard:** the folder is identical in every theme that uses it. Change it in its own repository, then copy it here. To add a form, follow "Adding a form" in its README.

### Updating Site Guard

[Site Guard](https://github.com/rteicheira/wp-site-guard) is bundled in `inc/site-guard/`, so the theme works without installing anything. `composer.json` and `composer.lock` only tell GitHub which version that is.

1. Copy the new version into `inc/site-guard/`, and change the version number in `inc/site-guard/README.md`.
2. In `composer.json`, change the version in all three places: `version`, the download `url`, and `require`. The release tag must already be on GitHub.
3. Update `composer.lock` by running this in the theme folder:

   ```bash
   docker run --rm -u "$(id -u):$(id -g)" -e COMPOSER_HOME=/tmp/composer -v "$PWD":/app composer:2 composer update --no-install
   ```

## License

Theme licensed under [GNU General Public License v3](LICENSE). Site Guard is licensed under GNU General Public License v3.

Developed by [Russ Teicheira](https://russteicheira.net).
