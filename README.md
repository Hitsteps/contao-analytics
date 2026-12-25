# Hitsteps Analytics for Contao

Watch live visitors, page activity and heatmaps for your Contao website. Hitsteps Analytics adds your Hitsteps tracking code to your public pages, so there is no layout or template to edit.

![Hitsteps live visitors and visitor journey, example data](https://raw.githubusercontent.com/Hitsteps/contao-analytics/main/docs/images/live-visitors.png)

![Hitsteps click heatmap on a page, example data](https://raw.githubusercontent.com/Hitsteps/contao-analytics/main/docs/images/click-heatmap.png)

See each step for Contao, including how to check your first visit, in the [Contao install guide](https://www.hitsteps.com/plugin/?type=contao).

## Get your tracking code

[Create your Hitsteps account](https://www.hitsteps.com/register.php?utm_source=contao&utm_medium=plugin&utm_campaign=contao_bundle), then add your website. Choose a plan and confirm a card to start your 7-day trial. Billing starts after the trial unless you cancel before it ends.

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

1. If your account is awaiting trial activation, open Setup, find **Plugin or site builder** and select **Copy API key**. Use only the first 32 characters of the copied key. If your dashboard is available, open your site settings and find the **Tracking Code** section. Use only the first 32 characters following `code=` in the tracking snippet. Add it to `config/config.yaml` of your website (create the file if it does not exist yet):

```yaml
hitsteps:
    code: 'YOUR_SITE_CODE'
```

If you prefer to keep the code out of your repository, set it in `.env.local` (or in your server environment) instead:

```dotenv
HITSTEPS_CODE=YOUR_SITE_CODE
```

2. Rebuild the application cache, in the Contao Manager (System maintenance) or with `vendor/bin/contao-console cache:clear`.
3. Open a public page of your website in a private window. If your account is awaiting trial activation and you are within seven days of signing up, return to **Setup → Verify installation**. Wait for **First visit recorded**. A message that the code was found means the script was detected; it is still waiting for a recorded visit. If that seven-day window has passed, activate your trial, then open a fresh visit to your website and check it in the Hitsteps dashboard. If your dashboard is already available, watch for your visit there.

## What it adds

One script tag, placed before the closing `</head>` of your front end pages:

```html
<script data-cfasync="false" src="https://hitsteps.dev/code?code=YOUR_CODE" async></script>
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
