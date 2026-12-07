# Hitsteps Analytics for Contao

Watch live visitors, page activity and heatmaps for your Contao website. Hitsteps Analytics adds your Hitsteps tracking code to your public pages, so there is no layout or template to edit.

## Get your tracking code

[Create your free Hitsteps account](https://www.hitsteps.com/register.php?utm_source=contao&utm_medium=plugin&utm_campaign=contao_bundle), add your website and copy its tracking code.

## Requirements

- Contao 5.3 LTS, 5.7 LTS or 6.0
- PHP 8.1 or later (as your Contao version requires)

## Installation

**Contao Manager:** search for `hitsteps`, add *hitsteps/contao-analytics* and apply the changes.

**Composer:**

```bash
composer require hitsteps/contao-analytics
```

## Setup

1. Copy your site code: the 32 characters that follow `code=` in the tracking code, in the Tracking Code section of your Hitsteps site settings. Add it to `config/config.yaml` of your website (create the file if it does not exist yet):

```yaml
hitsteps:
    code: 'YOUR_SITE_CODE'
```

If you prefer to keep the code out of your repository, set it in `.env.local` (or in your server environment) instead:

```dotenv
HITSTEPS_CODE=YOUR_SITE_CODE
```

2. Rebuild the application cache, in the Contao Manager (System maintenance) or with `vendor/bin/contao-console cache:clear`.
3. Open your website in a private window and watch your visit arrive in the Hitsteps dashboard.

## What it adds

One script tag, placed before the closing `</head>` of your front end pages:

```html
<script src="https://hitsteps.dev/code?code=YOUR_CODE" async></script>
```

The back end, the front end preview, error pages, files and non-HTML responses are left as they are. Pages that already carry a Hitsteps tracking code keep exactly one copy.

If a code is missing or mistyped, your pages load as usual and the Contao system log tells you what to check.

If you use a Content Security Policy, allow `https://hitsteps.dev` for scripts, images and connections.

Your consent popup, masking and privacy choices stay in your Hitsteps site settings. Mention Hitsteps in your privacy policy.

## Switching it off and removing it

To pause tracking:

```yaml
hitsteps:
    enabled: false
```

To remove it, delete the `hitsteps:` block from your configuration, then remove the package in the Contao Manager or run `composer remove hitsteps/contao-analytics`.

After changing the settings, rebuild the application cache so cached pages follow at once.

## Support

support@hitsteps.com
