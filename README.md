# AE Toolbar Link for Shaarli

![Version](https://img.shields.io/badge/version-3.0.0-blue)
![Shaarli](https://img.shields.io/badge/Shaarli-0.16.x%20%E2%80%93%200.18.x-orange)
![License](https://img.shields.io/badge/license-Unlicense-green)
![Platform](https://img.shields.io/badge/platform-Web-lightgrey)

A configurable toolbar navigation plugin for **Shaarli v0.16.x to v0.18.x**, allowing you to add a custom link to your Shaarli toolbar without modifying core files or theme templates.

Customise the link text, destination, tooltip, position, appearance and navigation behaviour directly from Shaarli's administration interface.

Whether you want to provide a convenient way back to your main website, integrate your bookmark collection with your blog or link to another online service, AE Toolbar Link gives you complete control over how your custom navigation link appears and behaves.

Developed by **Fabio Lichinchi (mukka)**.

🌐 [Official Project Page](https://alterego.cc/wp/software/ae_shaarli-url_extern/) · [Releases](https://github.com/mukkino/ae_shaarli-toolbar_link/releases) · [Report an Issue](https://github.com/mukkino/ae_shaarli-toolbar_link/issues)

---

## ✨ Features

- Add a custom navigation link to Shaarli's top toolbar.
- Customise the visible link text, destination URL and tooltip.
- Choose from 12 semantic positioning options.
- Choose from 19 predefined colour and appearance presets.
- Automatically adjust text colour according to the toolbar background.
- Inherit the active Shaarli theme's styling.
- Customise font weight, size, style, decoration and capitalisation.
- Open links in the current tab or a new tab.
- Support absolute URLs and relative paths.
- Support email addresses and telephone links.
- Automatically fall back to alternative positions when navigation elements are unavailable.
- Preserve native toolbar placement when JavaScript is disabled.
- Retain configuration settings from previous versions.
- Display the current plugin configuration summary on the Shaarli Tools page.
- Configure everything directly through Shaarli's administration interface.
- Avoid modifications to Shaarli core files and theme templates.

## 📋 Requirements and Compatibility

| **Component** | **Requirement** |
| --- | --- |
| Shaarli | v0.16.x, v0.17.x and v0.18.x |
| Verified environment | Shaarli v0.18.0 with PHP 8.3.38 |
| Verified theme | Default |
| JavaScript | Required for custom positioning and automatic contrast |
| Supported protocols | HTTP, HTTPS, mailto and tel |
| Relative paths | Supported |
| Plugin directory | `ae_toolbar_link` |
| Main plugin file | `ae_toolbar_link.php` |

The plugin uses Shaarli's native plugin system to insert the navigation link into the toolbar.

Custom positioning and automatic colour adjustment are performed within the browser after the page has loaded.

Without JavaScript, the link remains available in Shaarli's native plugin toolbar position.

## 📦 Installation

1. Download the [latest release](https://github.com/mukkino/ae_shaarli-toolbar_link/releases/latest).
2. Extract the release archive:

   ```
   ae_shaarli-toolbar_link-3.0.0.zip
   ```

3. Rename the extracted release folder from:

   ```
   ae_shaarli-toolbar_link-3.0.0
   ```

   To:

   ```
   ae_toolbar_link
   ```

4. Upload the renamed folder into your Shaarli `plugins/` directory.

   The resulting directory should be:

   ```
   /public_html/shaarli/plugins/ae_toolbar_link/
   ```

5. Verify that the main plugin file is located at:

   ```
   /public_html/shaarli/plugins/ae_toolbar_link/ae_toolbar_link.php
   ```

6. Navigate to **Tools → Plugin administration**.
7. Enable `ae_toolbar_link`.
8. Save the enabled-plugin list.
9. Configure your preferred link settings.
10. Reload the page.

> [!IMPORTANT]
> The versioned release folder is intended for distribution only. Rename it to `ae_toolbar_link` before uploading and ensure there are no unnecessary nested directories.

The CSS and JavaScript filenames include version-specific suffixes to ensure browsers request the current resources following an upgrade.

```
ae_toolbar_link_300.css
ae_toolbar_link_300.js
```

## 🔄 Upgrading from Previous Versions

Starting with v3.0.0, the plugin adopts a new naming convention consistent with the other AE plugins for Shaarli.

Previously distributed as **Custom Toolbar Link**, the plugin retains its existing functionality, positioning options, appearance presets and configuration values.

### Naming changes

| **Previous versions** | **v3.0.0 onwards** |
| --- | --- |
| `custom_toolbar_link` | `ae_toolbar_link` |
| `custom_toolbar_link.php` | `ae_toolbar_link.php` |
| `CUSTOM_LINK_TEXT` | `AE_TL_TEXT` |
| `CUSTOM_LINK_URL` | `AE_TL_URL` |
| `CUSTOM_LINK_TOOLTIP` | `AE_TL_TOOLTIP` |
| `CUSTOM_LINK_POSITION` | `AE_TL_POSITION` |
| `CUSTOM_LINK_STYLE` | `AE_TL_STYLE` |
| `CUSTOM_LINK_WEIGHT` | `AE_TL_WEIGHT` |
| `CUSTOM_LINK_ITALIC` | `AE_TL_ITALIC` |
| `CUSTOM_LINK_UNDERLINE` | `AE_TL_UNDERLINE` |
| `CUSTOM_LINK_CASE` | `AE_TL_CASE` |
| `CUSTOM_LINK_SIZE` | `AE_TL_SIZE` |
| `CUSTOM_LINK_TARGET` | `AE_TL_TARGET` |

### Upgrade procedure

1. Upload the new `ae_toolbar_link` folder following the installation instructions above.
2. Navigate to **Tools → Plugin administration**.
3. Enable `ae_toolbar_link`.
4. Disable the previous `custom_toolbar_link` plugin.
5. Save both changes together.
6. Open the new plugin parameters and save the configuration once.
7. Verify that your existing toolbar link appears correctly.
8. Remove the previous plugin directory:

   ```
   /public_html/shaarli/plugins/custom_toolbar_link/
   ```

### Automatic configuration migration

Existing configuration settings are preserved during the upgrade.

Whenever an `AE_TL_*` parameter is missing or empty, the plugin automatically reads its corresponding non-empty legacy `CUSTOM_LINK_*` value.

The administration interface displays the existing values under their new parameter names. Saving the configuration stores them using the new naming convention.

Legacy configuration entries can remain in the configuration file. A non-empty legacy value may still be used if its corresponding new parameter is subsequently cleared.

> [!TIP]
> There is no need to manually re-enter your existing link text, destination URL, positioning preferences or appearance settings.

> [!CAUTION]
> Do not leave both `custom_toolbar_link` and `ae_toolbar_link` enabled simultaneously. Both plugins would attempt to add a navigation link to the same toolbar.

### Prepared upgrade bundle

If you are using a prepared upgrade bundle containing the migrated configuration, the new plugin is already enabled and your existing settings have been transferred.

You only need to verify the toolbar and remove the previous `plugins/custom_toolbar_link/` directory.

## ⚙️ Configuration

All plugin settings are available under:

**Tools → Plugin administration → ae_toolbar_link parameters**

### Configuration overview

| **Parameter** | **Default** | **Description** |
| --- | --- | --- |
| `AE_TL_TEXT` | `← Alterego.cc` | Visible link text |
| `AE_TL_URL` | `https://alterego.cc/` | Destination URL |
| `AE_TL_TOOLTIP` | Empty | Tooltip displayed on hover |
| `AE_TL_POSITION` | `before-home` | Toolbar positioning |
| `AE_TL_STYLE` | `auto` | Colour and appearance preset |
| `AE_TL_WEIGHT` | `theme` | Font weight |
| `AE_TL_ITALIC` | `theme` | Font style |
| `AE_TL_UNDERLINE` | `theme` | Underline behaviour |
| `AE_TL_CASE` | `theme` | Text capitalisation |
| `AE_TL_SIZE` | `theme` | Text size |
| `AE_TL_TARGET` | `same` | Link opening behaviour |

These defaults apply when no current or legacy configuration value is available.

### `AE_TL_TEXT`

Defines the visible text displayed in the toolbar.

**Examples:**

```
← Alterego.cc
```

```
← Main Website
```

```
Back to Blog
```

```
Documentation
```

```
Dashboard
```

**Default value:** `← Alterego.cc`

The link text supports Unicode characters, allowing you to include arrows and other symbols directly within the navigation label.

> [!TIP]
> Keep the link text reasonably short to maintain a clean toolbar layout, particularly on mobile devices and smaller screens.

### `AE_TL_URL`

Defines the destination of the custom toolbar link.

Absolute URLs, relative paths, email addresses and telephone links are supported.

#### Supported URL formats

| **Example** | **Description** |
| --- | --- |
| `https://alterego.cc/` | Absolute HTTPS URL |
| `http://example.org/` | Absolute HTTP URL |
| `example.org` | Domain automatically prefixed with HTTPS |
| `example.org/docs/` | Domain and path automatically prefixed with HTTPS |
| `/wp/` | Path relative to the website root |
| `/dashboard/` | Local dashboard |
| `./admin/tools` | Path relative to the current location |
| `../` | Parent directory |
| `mailto:info@example.org` | Email address |
| `tel:+442079460123` | Telephone number |

**Default value:** `https://alterego.cc/`

When saving a destination without a recognised protocol or relative path prefix, the plugin automatically adds `https://`.

For example:

```
example.org
```

Becomes:

```
https://example.org
```

> [!TIP]
> When linking to another application hosted on the same domain, a root-relative path such as `/wp/` can simplify future domain migrations.

### `AE_TL_TOOLTIP`

Defines the tooltip displayed when the mouse pointer hovers over the toolbar link.

Useful for providing additional context without increasing the visible length of the navigation label.

**Examples:**

```
Return to Alterego.cc
```

```
Visit our main website
```

```
Open the documentation portal
```

```
Return to the administration dashboard
```

**Default value:** Empty

When no tooltip is configured and no legacy tooltip is available, the plugin automatically reuses the visible link text.

### `AE_TL_POSITION`

Controls where the custom link appears within Shaarli's toolbar.

The plugin supports semantic positioning, allowing navigation elements to be used as reference points without requiring manual template modifications.

| **Value** | **Behaviour** |
| --- | --- |
| `before-home` | Position before the Home link |
| `after-home` | Position after the Home link |
| `before-shaare` | Position before the Shaare link |
| `after-shaare` | Position after the Shaare link |
| `before-tools` | Position before the Tools link |
| `after-tools` | Position after the Tools link |
| `main-first` | Beginning of the main navigation area |
| `main-last` | End of the main navigation area |
| `right-first` | Beginning of the right-hand navigation area |
| `right-last` | End of the right-hand navigation area |
| `center` | Centre of the toolbar |
| `native` | Original Shaarli plugin toolbar position |

**Default value:** `before-home`

#### Home-relative positioning

```
AE_TL_POSITION: before-home
```

Places the custom link immediately before Shaarli's Home navigation item.

Particularly useful when Shaarli is part of a larger website and visitors need a convenient way to return to the main site.

#### Main navigation positioning

```
AE_TL_POSITION: main-first
```

Places the custom link at the beginning of the main navigation area.

Alternatively:

```
AE_TL_POSITION: main-last
```

Places it at the end of the main navigation area.

#### Right-hand positioning

```
AE_TL_POSITION: right-last
```

Places the custom link at the end of the right-hand navigation area.

Useful for documentation portals, dashboards and additional services.

#### Native positioning

```
AE_TL_POSITION: native
```

Preserves the position originally assigned by Shaarli's plugin system.

This option is particularly useful when working with customised or third-party themes.

> [!TIP]
> For predictable positioning across authenticated and anonymous sessions, consider using `before-home`, `after-home`, `main-first` or `main-last`.

### `AE_TL_STYLE`

Controls the colour and visual appearance of the toolbar link.

The plugin includes 19 predefined appearance presets.

| **Value** | **Description** |
| --- | --- |
| `theme` | Inherit the active Shaarli theme's styling |
| `auto` | Automatically select black or white text |
| `white` | White text |
| `bold-white` | Bold white text |
| `black` | Black text |
| `dark` | Dark text |
| `light` | Light text |
| `muted-light` | Subtle light text |
| `muted-dark` | Subtle dark text |
| `blue` | Blue text |
| `cyan` | Cyan text |
| `green` | Green text |
| `yellow` | Yellow text |
| `orange` | Orange text |
| `red` | Red text |
| `purple` | Purple text |
| `button` | Button appearance |
| `button-light` | Light button appearance |
| `button-dark` | Dark button appearance |

**Default value:** `auto`

#### Theme mode

```
AE_TL_STYLE: theme
```

Inherits the appearance of the active Shaarli theme with minimal styling overrides.

Recommended when the custom navigation link should visually integrate with existing toolbar items.

#### Automatic contrast mode

```
AE_TL_STYLE: auto
```

Analyses the visible background colour and calculates its relative luminance.

The plugin then selects an appropriate text colour to improve readability.

| **Background** | **Selected text colour** |
| --- | --- |
| Dark | White |
| Light | Black |

This option is particularly useful when changing themes or customising toolbar background colours.

#### Button mode

```
AE_TL_STYLE: button
```

Displays the navigation link using a button-style appearance.

Alternative presets are also available:

```
AE_TL_STYLE: button-light
```

```
AE_TL_STYLE: button-dark
```

Useful when the custom link should stand out from the surrounding navigation elements.

> [!NOTE]
> Automatic contrast detection relies on the background colour reported by the browser. Themes using gradients, background images or complex transparency may benefit from a manually selected colour preset.

### `AE_TL_WEIGHT`

Controls the font weight of the navigation link.

| **Value** | **Behaviour** |
| --- | --- |
| `theme` | Inherit the theme's font weight |
| `normal` | Normal font weight |
| `bold` | Bold text |
| `lighter` | Lighter than the inherited weight |
| `bolder` | Heavier than the inherited weight |
| `100` | Thin |
| `200` | Extra light |
| `300` | Light |
| `400` | Regular |
| `500` | Medium |
| `600` | Semi-bold |
| `700` | Bold |
| `800` | Extra bold |
| `900` | Black or heavy |

**Default value:** `theme`

**Example:**

```
AE_TL_WEIGHT: bold
```

The actual appearance of numeric font weights depends on the fonts available within the active theme and browser.

### `AE_TL_ITALIC`

Controls whether the navigation link is displayed using italic text.

| **Value** | **Behaviour** |
| --- | --- |
| `theme` | Inherit the theme's font style |
| `normal` | Standard text |
| `italic` | Italic text |

**Default value:** `theme`

**Example:**

```
AE_TL_ITALIC: italic
```

### `AE_TL_UNDERLINE`

Controls the underline behaviour of the navigation link.

| **Value** | **Behaviour** |
| --- | --- |
| `theme` | Inherit the theme's underline behaviour |
| `none` | Never underline the link |
| `hover` | Underline when hovering over the link |
| `always` | Always underline the link |

**Default value:** `theme`

**Example:**

```
AE_TL_UNDERLINE: hover
```

### `AE_TL_CASE`

Controls the capitalisation of the visible link text.

| **Value** | **Behaviour** | **Example** |
| --- | --- | --- |
| `theme` | Inherit the theme's behaviour | Theme-dependent |
| `normal` | Preserve the original text | Main website |
| `uppercase` | Convert to uppercase | MAIN WEBSITE |
| `lowercase` | Convert to lowercase | main website |
| `capitalize` | Capitalise individual words | Main Website |

**Default value:** `theme`

**Example:**

```
AE_TL_CASE: uppercase
```

### `AE_TL_SIZE`

Controls the size of the navigation link text.

| **Value** | **Behaviour** |
| --- | --- |
| `theme` | Inherit the theme's text size |
| `small` | Smaller text |
| `normal` | Standard text size |
| `large` | Larger text |

**Default value:** `theme`

**Example:**

```
AE_TL_SIZE: large
```

### `AE_TL_TARGET`

Controls how the destination opens when the navigation link is selected.

| **Value** | **Behaviour** |
| --- | --- |
| `same` | Open in the current browser tab |
| `new` | Open in a new browser tab or window |

**Default value:** `same`

#### Same-tab navigation

```
AE_TL_TARGET: same
```

Recommended when the destination is part of the same website or navigation experience.

#### New-tab navigation

```
AE_TL_TARGET: new
```

Useful when linking to external websites, documentation portals or applications while keeping the current Shaarli session open.

When opening a destination in a new tab, the plugin uses the following HTML attributes:

```html
target="_blank" rel="noopener noreferrer"
```

Browser preferences ultimately determine whether the destination opens in a new tab or window.

## 🔀 Automatic Position Fallbacks

Some Shaarli navigation elements are only available to authenticated users.

For example, the Shaare and Tools navigation items may be unavailable when a visitor accesses a public bookmark collection.

AE Toolbar Link automatically selects an alternative position when the requested navigation element cannot be found.

| **Requested position** | **Fallback position** |
| --- | --- |
| `before-home` | `main-first` |
| `after-home` | `main-first` |
| `before-shaare` | `main-last` |
| `after-shaare` | `main-last` |
| `before-tools` | `main-last` |
| `after-tools` | `main-last` |
| `right-first` | `main-last` |
| `right-last` | `main-last` |

Consider the following configuration:

```
AE_TL_TEXT: Documentation
AE_TL_URL: https://docs.example.org/
AE_TL_POSITION: after-tools
```

The resulting behaviour will be:

| **Session** | **Position** |
| --- | --- |
| Authenticated user with Tools available | Immediately after Tools |
| Anonymous visitor without Tools | End of the main navigation area |
| JavaScript disabled | Native Shaarli plugin position |

If the requested placement cannot otherwise be applied, the plugin attempts to position the link at the beginning of the main navigation area.

> [!IMPORTANT]
> Positioning a link next to an authenticated navigation element does not restrict its visibility. Any private destination must enforce its own authentication and access controls.

## 🎨 Recommended Appearance Settings

The following combinations provide useful starting points for different toolbar designs.

| **Toolbar appearance** | **Style** | **Weight** | **Underline** |
| --- | --- | --- | --- |
| Native Shaarli appearance | `theme` | `theme` | `theme` |
| Automatic contrast | `auto` | `theme` | `theme` |
| Dark toolbar | `white` | `bold` | `none` |
| Light toolbar | `black` | `bold` | `none` |
| Subtle dark toolbar link | `muted-light` | `normal` | `hover` |
| Subtle light toolbar link | `muted-dark` | `normal` | `hover` |
| Highlighted navigation | `yellow` | `bold` | `hover` |
| Button-style navigation | `button` | `bold` | `none` |

The individual formatting parameters allow you to customise the selected preset without editing CSS files.

## 💡 Configuration Examples

### 1. Return to the main website

Recommended for Shaarli installations integrated into a larger website.

```
AE_TL_TEXT: ← Main Website
AE_TL_URL: https://example.org/
AE_TL_TOOLTIP: Return to the main website
AE_TL_POSITION: before-home
AE_TL_STYLE: auto
AE_TL_WEIGHT: bold
AE_TL_ITALIC: normal
AE_TL_UNDERLINE: none
AE_TL_CASE: normal
AE_TL_SIZE: theme
AE_TL_TARGET: same
```

### 2. Integrate with the existing Shaarli theme

Preserve the appearance of the surrounding navigation elements.

```
AE_TL_TEXT: ← Alterego.cc
AE_TL_URL: https://alterego.cc/
AE_TL_TOOLTIP: Return to Alterego.cc
AE_TL_POSITION: main-first
AE_TL_STYLE: theme
AE_TL_WEIGHT: theme
AE_TL_ITALIC: theme
AE_TL_UNDERLINE: theme
AE_TL_CASE: theme
AE_TL_SIZE: theme
AE_TL_TARGET: same
```

### 3. Add a prominent link to a dark toolbar

Useful for green, blue, black and other dark toolbar backgrounds.

```
AE_TL_TEXT: ← Alterego.cc
AE_TL_URL: https://alterego.cc/
AE_TL_TOOLTIP: Return to Alterego.cc
AE_TL_POSITION: before-home
AE_TL_STYLE: white
AE_TL_WEIGHT: bold
AE_TL_ITALIC: normal
AE_TL_UNDERLINE: none
AE_TL_CASE: normal
AE_TL_SIZE: theme
AE_TL_TARGET: same
```

### 4. Link to a locally hosted WordPress blog

Use a relative destination within the same domain.

```
AE_TL_TEXT: Blog
AE_TL_URL: /wp/
AE_TL_TOOLTIP: Read our latest articles
AE_TL_POSITION: after-home
AE_TL_STYLE: theme
AE_TL_WEIGHT: normal
AE_TL_ITALIC: normal
AE_TL_UNDERLINE: hover
AE_TL_CASE: normal
AE_TL_SIZE: theme
AE_TL_TARGET: same
```

### 5. Open documentation in a new tab

Keep the current Shaarli session available while browsing documentation.

```
AE_TL_TEXT: Documentation
AE_TL_URL: https://docs.example.org/
AE_TL_TOOLTIP: Open the documentation portal
AE_TL_POSITION: right-last
AE_TL_STYLE: button-light
AE_TL_WEIGHT: bold
AE_TL_ITALIC: normal
AE_TL_UNDERLINE: none
AE_TL_CASE: normal
AE_TL_SIZE: theme
AE_TL_TARGET: new
```

### 6. Add a dashboard button

Useful for self-hosted services and personal application dashboards.

```
AE_TL_TEXT: Dashboard
AE_TL_URL: https://dashboard.example.org/
AE_TL_TOOLTIP: Open the application dashboard
AE_TL_POSITION: right-first
AE_TL_STYLE: button-dark
AE_TL_WEIGHT: bold
AE_TL_ITALIC: normal
AE_TL_UNDERLINE: none
AE_TL_CASE: uppercase
AE_TL_SIZE: small
AE_TL_TARGET: new
```

### 7. Create a subtle secondary navigation link

Useful when the custom link should remain accessible without drawing excessive attention.

```
AE_TL_TEXT: About
AE_TL_URL: /about/
AE_TL_TOOLTIP: About this bookmark collection
AE_TL_POSITION: main-last
AE_TL_STYLE: muted-light
AE_TL_WEIGHT: normal
AE_TL_ITALIC: italic
AE_TL_UNDERLINE: hover
AE_TL_CASE: normal
AE_TL_SIZE: small
AE_TL_TARGET: same
```

### 8. Preserve native toolbar positioning

Recommended when working with customised themes or alternative toolbar layouts.

```
AE_TL_TEXT: Main Website
AE_TL_URL: https://example.org/
AE_TL_TOOLTIP: Visit our main website
AE_TL_POSITION: native
AE_TL_STYLE: theme
AE_TL_WEIGHT: theme
AE_TL_ITALIC: theme
AE_TL_UNDERLINE: theme
AE_TL_CASE: theme
AE_TL_SIZE: theme
AE_TL_TARGET: same
```

## 🧩 Shaarli Tools Integration

Starting with v3.0.0, AE Toolbar Link displays a configuration summary on Shaarli's Tools page.

The summary is available to the authenticated owner and includes the current navigation link text and destination.

**Example:**

```
AE Toolbar Link — ← Alterego.cc → https://alterego.cc/
```

This provides a convenient way to verify the active configuration without opening the plugin administration interface.

## ⚠️ Behaviour and Limitations

- One custom toolbar link is supported per installation.
- JavaScript is required for custom positioning and automatic contrast detection.
- Without JavaScript, the link remains available in its native Shaarli toolbar position.
- Navigation elements may vary between authenticated and anonymous sessions.
- Positioning does not control link visibility or destination access permissions.
- Custom themes with significantly different toolbar structures may affect positioning.
- The plugin recognises the Vintage theme's title, although formal validation has been performed against the default theme.
- Available font weights depend on the fonts provided by the active theme.
- Browser preferences may affect new-tab behaviour.
- Other link-management plugins may influence how the destination opens.
- Automatic contrast detection may be affected by complex background styles.

## 🛠️ Troubleshooting

### The plugin does not appear in Plugin administration

- Verify that the plugin directory is named `ae_toolbar_link`.
- Check that the main PHP file is named `ae_toolbar_link.php`.
- Ensure that the release archive has been extracted correctly.
- Check for unnecessary nested directories.
- Verify that the plugin files are readable by the web server.

### The custom toolbar link does not appear

- Confirm that the plugin is enabled.
- Verify that the enabled-plugin list has been saved.
- Check the configured link text and destination URL.
- Verify the plugin summary on the Tools page.
- Check whether the active theme supports Shaarli's toolbar plugin hooks.
- Test the plugin using Shaarli's default theme.

### The toolbar link appears twice

- Verify that the previous `custom_toolbar_link` plugin has been disabled.
- Check for manually added links in your theme templates.
- Check whether another toolbar customisation plugin is active.
- Save the enabled-plugin list and reload the page.

### The link appears in the wrong position

- Verify the configured `AE_TL_POSITION` value.
- Confirm that JavaScript is enabled.
- Check whether the requested navigation element is available.
- Test the behaviour while signed in and signed out.
- Verify that `ae_toolbar_link_300.js` is being loaded.
- Check for JavaScript errors in the browser console.

### The link changes position when signing out

Some Shaarli navigation elements are only available to authenticated users.

If your selected position depends on Shaare or Tools, the plugin may automatically select an alternative position when those elements are unavailable.

Consider using:

```
AE_TL_POSITION: main-first
```

Or:

```
AE_TL_POSITION: main-last
```

### The link is difficult to read

- Try setting `AE_TL_STYLE` to `auto`.
- Use `white` or `bold-white` for dark toolbar backgrounds.
- Use `black` or `dark` for light toolbar backgrounds.
- Check whether the active theme overrides the plugin's CSS.
- Consider using a button-style preset.
- Verify that `ae_toolbar_link_300.css` is being loaded.

### Formatting changes have no visible effect

- Verify that the relevant parameter is set to a value other than `theme`.
- Check whether the selected font supports the requested weight.
- Review any custom CSS rules applied by the active theme.
- Perform a hard refresh in your browser.

### The link unexpectedly opens in a new tab

- Verify that `AE_TL_TARGET` is set to `same`.
- Check whether another external-link management plugin is active.
- Review browser extensions that modify link behaviour.
- Check any configured external-link exceptions.

### A relative URL opens the wrong destination

- Verify that the path begins with `/`, `./` or `../`.
- Check the current Shaarli page URL.
- Use a root-relative path for destinations that must remain consistent across different pages.
- Consider using an absolute URL when linking to a separate application.

### Configuration changes do not appear to take effect

- Save the plugin configuration again.
- Confirm that you are editing the new `AE_TL_*` parameters.
- Review any existing legacy `CUSTOM_LINK_*` values.
- Perform a hard refresh in your browser.
- Check for conflicting plugins or custom theme scripts.
- Verify that the current CSS and JavaScript resources are being loaded.

```
ae_toolbar_link_300.css
ae_toolbar_link_300.js
```

### Previous settings appear to be missing

- Confirm that the previous `CUSTOM_LINK_*` configuration entries still exist.
- Verify that the new plugin has been installed correctly.
- Check whether the corresponding `AE_TL_*` parameters already contain values.
- Open the plugin parameters and review the imported settings.
- Save the configuration once to complete the migration.

## 🧪 Testing and Validation

Version 3.0.0 has been validated against a complete Shaarli installation using the following environment.

| **Component** | **Environment** |
| --- | --- |
| Shaarli | v0.18.0 |
| PHP | 8.3.38 |
| Operating system | Linux |
| Browser | Chromium |
| Browser automation | Playwright |
| Theme | Default |
| Desktop viewport | 1300 px |
| Mobile viewport | 390 px |

### Validation coverage

| **Test** | **Result** |
| --- | --- |
| All 12 positioning options | ✅ Passed |
| All 19 appearance presets | ✅ Passed |
| Font weight settings | ✅ Passed |
| Italic formatting | ✅ Passed |
| Underline behaviour | ✅ Passed |
| Text capitalisation | ✅ Passed |
| Text size settings | ✅ Passed |
| Same-tab and new-tab navigation | ✅ Passed |
| Migration of all 11 legacy parameters | ✅ Passed |
| Tools page integration | ✅ Passed |
| Plugin administration | ✅ Passed |
| Desktop layout comparison | ✅ Passed |
| Mobile layout comparison | ✅ Passed |
| JavaScript error checks | ✅ Passed |
| PHP error log checks | ✅ Passed |

### Visual regression testing

Version 3.0.0 was compared directly against Custom Toolbar Link v2.2.0 using identical configuration settings.

The comparison covered 19 configuration combinations at both desktop and mobile viewport sizes.

All tested combinations retained the same link position, dimensions, colours, background, typography, decoration and navigation behaviour.

Eighteen combinations produced pixel-identical toolbar screenshots at both viewport widths. The remaining combination exhibited a negligible single-pixel difference, also observed between repeated captures of an unchanged configuration.

### Validation limitations

The following environments have not been formally validated:

- Shaarli Vintage theme.
- Third-party and customised themes.
- Browsers other than Chromium.
- Live production hosting environments.

Additional validation information is available in [TESTING.md](TESTING.md).

## 🔌 Disabling and Uninstalling

### Temporarily restore native positioning

Set the following parameter:

```
AE_TL_POSITION: native
```

The custom link remains available in Shaarli's original plugin toolbar position.

### Restore native theme styling

Use the following configuration:

```
AE_TL_STYLE: theme
AE_TL_WEIGHT: theme
AE_TL_ITALIC: theme
AE_TL_UNDERLINE: theme
AE_TL_CASE: theme
AE_TL_SIZE: theme
```

This allows the active Shaarli theme to control the link's appearance.

### Disable the plugin

1. Navigate to **Tools → Plugin administration**.
2. Untick `ae_toolbar_link`.
3. Save the enabled-plugin list.

The custom navigation link will be removed and Shaarli's original toolbar will be restored.

### Uninstall the plugin

After disabling the plugin, remove the following directory:

```
/public_html/shaarli/plugins/ae_toolbar_link/
```

Existing `AE_TL_*` configuration entries remain inactive and can be retained for future installations.

No modifications to Shaarli core files or theme templates need to be reverted.

## 📝 Release Highlights

### v3.0.0 — 31 December 2026

This release brings Custom Toolbar Link into the AE family of Shaarli plugins, introduces a consistent naming convention and simplifies migration from previous installations while preserving existing functionality and appearance.

#### Added

- Automatic fallback to legacy configuration parameters.
- Automatic migration of all 11 existing configuration settings.
- Plugin configuration summary on the Shaarli Tools page.
- Version-specific CSS and JavaScript filenames for browser cache management.
- Plugin version information in the metadata file.
- Author and SPDX licence information.
- Dedicated changelog and validation documentation.
- Documented compatibility with Shaarli v0.16.x, v0.17.x and v0.18.x.

#### Changed

- Renamed the plugin from `custom_toolbar_link` to `ae_toolbar_link`.
- Migrated configuration parameters from `CUSTOM_LINK_*` to `AE_TL_*`.
- Standardised HTML, CSS and JavaScript naming using the `ae-toolbar-` prefix.
- Updated installation and upgrade procedures.
- Aligned plugin naming and packaging with the other AE plugins for Shaarli.
- Updated project documentation and licensing information.

#### Backwards Compatibility

- Existing configuration values remain available during migration.
- All 12 positioning options are retained.
- All 19 appearance presets are retained.
- Existing typography and formatting preferences are preserved.
- Existing link destinations and navigation preferences are retained.
- Visual regression testing confirms consistent rendering with v2.2.0 across the tested configurations.

### v2.2.0

The final release distributed under the Custom Toolbar Link name.

- Improved readability of colour and appearance presets.
- Introduced automatic text colour selection based on toolbar background luminance.
- Retained configurable semantic positioning.
- Retained advanced typography and formatting controls.
- Retained same-tab and new-tab navigation preferences.

The complete release history is available in [CHANGELOG.md](CHANGELOG.md).

## 🐛 Bug Reports and Feature Requests

Found a bug or have an idea for an improvement?

Please [open an issue](https://github.com/mukkino/ae_shaarli-toolbar_link/issues) and include the following information where applicable:

- Shaarli version
- Plugin version
- PHP version
- Browser and operating system
- Active Shaarli theme
- Relevant plugin configuration
- Selected toolbar position and appearance preset
- Whether the issue occurs while signed in or signed out
- Desktop or mobile viewport
- Steps to reproduce the issue
- Expected and actual behaviour
- Relevant browser console errors
- Screenshots where appropriate

Remove any sensitive information, private URLs or credentials before submitting your report.

## 🔗 Related Links

- [Official AE Toolbar Link Project Page](https://alterego.cc/wp/software/ae_shaarli-url_extern/)
- [Download the Latest Release](https://github.com/mukkino/ae_shaarli-toolbar_link/releases/latest)
- [GitHub Repository](https://github.com/mukkino/ae_shaarli-toolbar_link)
- [Release History](CHANGELOG.md)
- [Testing and Validation](TESTING.md)
- [Shaarli Documentation](https://shaarli.readthedocs.io/)
- [Shaarli on GitHub](https://github.com/shaarli/Shaarli)
- [AlterEgo.cc](https://alterego.cc/)

## 📄 License

This project is released under [The Unlicense](https://github.com/mukkino/ae_shaarli-toolbar_link/blob/main/LICENSE).

Free to use, modify, distribute and integrate into your own projects.

---

**AE Toolbar Link for Shaarli**  
Developed by [Fabio Lichinchi (mukka)](https://github.com/mukkino)  
[AlterEgo.cc](https://alterego.cc/wp/software/ae_shaarli-url_extern/) · 2026
