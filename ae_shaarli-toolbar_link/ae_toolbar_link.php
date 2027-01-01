<?php
/**
 * AE Toolbar Link plugin for Shaarli.
 *
 * Version 3.0.0
 *
 * Fabio Lichinchi (mukka) - https://alterego.cc/
 *
 * Configurable toolbar link plugin for Shaarli 0.16.x to 0.18.x.
 *
 * Adds one configurable link to Shaarli's top toolbar without editing Shaarli
 * core or theme files.
 *
 * Configure from:
 *   Tools -> Plugin administration -> ae_toolbar_link parameters
 *
 * Called custom_toolbar_link (Custom Toolbar Link) up to 2.2.0: its
 * CUSTOM_LINK_* settings are still read when the matching AE_TL_* setting has
 * never been saved.
 *
 * SPDX-License-Identifier: Unlicense
 */

function ae_toolbar_link_escape_attr($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

/** Settings as named up to 2.2.0, read only when the current name holds nothing. */
function ae_toolbar_link_legacy_key($key)
{
    return strpos($key, 'AE_TL_') === 0 ? 'CUSTOM_LINK_' . substr($key, 6) : null;
}

function ae_toolbar_link_conf($conf, $key, $default)
{
    try {
        if (is_object($conf) && method_exists($conf, 'get')) {
            foreach (array($key, ae_toolbar_link_legacy_key($key)) as $name) {
                if ($name === null) {
                    continue;
                }

                $value = $conf->get('plugins.' . $name, null);

                if ($value !== null && $value !== '') {
                    return $value;
                }
            }
        }
    } catch (Exception $e) {
        return $default;
    } catch (Throwable $e) {
        return $default;
    }

    return $default;
}

/** Every setting of the plugin, in the order of the parameter form. */
function ae_toolbar_link_keys()
{
    return array('TEXT', 'URL', 'TOOLTIP', 'POSITION', 'STYLE', 'WEIGHT', 'ITALIC', 'UNDERLINE', 'CASE', 'SIZE', 'TARGET');
}

/**
 * Settings saved under the names used up to 2.2.0 are taken over here, in
 * memory, so the parameter form shows them; Shaarli writes them under the new
 * names the next time the configuration is saved.
 */
function ae_toolbar_link_init($conf)
{
    try {
        if (!is_object($conf) || !method_exists($conf, 'get') || !method_exists($conf, 'set')) {
            return array();
        }

        foreach (ae_toolbar_link_keys() as $key) {
            $stored = $conf->get('plugins.AE_TL_' . $key, null);

            if ($stored !== null && $stored !== '') {
                continue;
            }

            $legacy = $conf->get('plugins.CUSTOM_LINK_' . $key, null);

            if (is_scalar($legacy) && $legacy !== '') {
                $conf->set('plugins.AE_TL_' . $key, (string) $legacy);
            }
        }
    } catch (Exception $e) {
        return array();
    } catch (Throwable $e) {
        return array();
    }

    return array();
}

function ae_toolbar_link_allow($value, array $allowed, $default)
{
    $value = strtolower(trim((string) $value));
    return in_array($value, $allowed, true) ? $value : $default;
}

function ae_toolbar_link_allowed_position($position)
{
    return ae_toolbar_link_allow(
        $position,
        array(
            'before-home',
            'after-home',
            'before-shaare',
            'after-shaare',
            'before-tools',
            'after-tools',
            'main-first',
            'main-last',
            'right-first',
            'right-last',
            'center',
            'native',
        ),
        'before-home'
    );
}

function ae_toolbar_link_allowed_style($style)
{
    return ae_toolbar_link_allow(
        $style,
        array(
            'theme',
            'auto',
            'white',
            'bold-white',
            'black',
            'dark',
            'light',
            'muted-light',
            'muted-dark',
            'blue',
            'cyan',
            'green',
            'yellow',
            'orange',
            'red',
            'purple',
            'button',
            'button-light',
            'button-dark',
        ),
        'theme'
    );
}

function ae_toolbar_link_allowed_target($target)
{
    return ae_toolbar_link_allow(
        $target,
        array(
            'same',
            'new',
        ),
        'same'
    );
}

function ae_toolbar_link_allowed_weight($weight)
{
    return ae_toolbar_link_allow(
        $weight,
        array(
            'theme',
            'normal',
            'bold',
            'lighter',
            'bolder',
            '100',
            '200',
            '300',
            '400',
            '500',
            '600',
            '700',
            '800',
            '900',
        ),
        'theme'
    );
}

function ae_toolbar_link_allowed_italic($italic)
{
    return ae_toolbar_link_allow(
        $italic,
        array(
            'theme',
            'normal',
            'italic',
        ),
        'theme'
    );
}

function ae_toolbar_link_allowed_underline($underline)
{
    return ae_toolbar_link_allow(
        $underline,
        array(
            'theme',
            'none',
            'hover',
            'always',
        ),
        'theme'
    );
}

function ae_toolbar_link_allowed_case($case)
{
    return ae_toolbar_link_allow(
        $case,
        array(
            'theme',
            'normal',
            'uppercase',
            'lowercase',
            'capitalize',
        ),
        'theme'
    );
}

function ae_toolbar_link_allowed_size($size)
{
    return ae_toolbar_link_allow(
        $size,
        array(
            'theme',
            'small',
            'normal',
            'large',
        ),
        'theme'
    );
}

/**
 * Validate/sanitise parameters when saved in Shaarli's plugin admin.
 *
 * @param array $data POST data.
 * @return array Sanitised POST data.
 */
function hook_ae_toolbar_link_save_plugin_parameters($data)
{
    if (isset($data['AE_TL_TEXT'])) {
        $data['AE_TL_TEXT'] = trim((string) $data['AE_TL_TEXT']);
    }

    if (isset($data['AE_TL_TOOLTIP'])) {
        $data['AE_TL_TOOLTIP'] = trim((string) $data['AE_TL_TOOLTIP']);
    }

    if (isset($data['AE_TL_URL'])) {
        $data['AE_TL_URL'] = trim((string) $data['AE_TL_URL']);

        // Keep absolute http(s), mailto, tel, root-relative and Shaarli-relative URLs.
        if (
            $data['AE_TL_URL'] !== ''
            && !preg_match('~^(https?://|mailto:|tel:|/|\./|\../)~i', $data['AE_TL_URL'])
        ) {
            $data['AE_TL_URL'] = 'https://' . $data['AE_TL_URL'];
        }
    }

    if (isset($data['AE_TL_POSITION'])) {
        $data['AE_TL_POSITION'] = ae_toolbar_link_allowed_position($data['AE_TL_POSITION']);
    }

    if (isset($data['AE_TL_STYLE'])) {
        $data['AE_TL_STYLE'] = ae_toolbar_link_allowed_style($data['AE_TL_STYLE']);
    }

    if (isset($data['AE_TL_TARGET'])) {
        $data['AE_TL_TARGET'] = ae_toolbar_link_allowed_target($data['AE_TL_TARGET']);
    }

    if (isset($data['AE_TL_WEIGHT'])) {
        $data['AE_TL_WEIGHT'] = ae_toolbar_link_allowed_weight($data['AE_TL_WEIGHT']);
    }

    if (isset($data['AE_TL_ITALIC'])) {
        $data['AE_TL_ITALIC'] = ae_toolbar_link_allowed_italic($data['AE_TL_ITALIC']);
    }

    if (isset($data['AE_TL_UNDERLINE'])) {
        $data['AE_TL_UNDERLINE'] = ae_toolbar_link_allowed_underline($data['AE_TL_UNDERLINE']);
    }

    if (isset($data['AE_TL_CASE'])) {
        $data['AE_TL_CASE'] = ae_toolbar_link_allowed_case($data['AE_TL_CASE']);
    }

    if (isset($data['AE_TL_SIZE'])) {
        $data['AE_TL_SIZE'] = ae_toolbar_link_allowed_size($data['AE_TL_SIZE']);
    }

    return $data;
}

/**
 * Add the structured toolbar item.
 *
 * Shaarli v0.16.x templates expect buttons_toolbar items as arrays:
 * [
 *   'attr' => ['href' => '...', 'title' => '...'],
 *   'html' => 'Visible label'
 * ]
 *
 * @param array $data Template data.
 * @param mixed $conf Config manager.
 * @return array
 */
function hook_ae_toolbar_link_render_header($data, $conf)
{
    if (!isset($data['buttons_toolbar']) || !is_array($data['buttons_toolbar'])) {
        $data['buttons_toolbar'] = array();
    }

    $text = ae_toolbar_link_conf($conf, 'AE_TL_TEXT', '← Alterego.cc');
    $url = ae_toolbar_link_conf($conf, 'AE_TL_URL', 'https://alterego.cc/');
    $tooltip = ae_toolbar_link_conf($conf, 'AE_TL_TOOLTIP', '');
    $position = ae_toolbar_link_allowed_position(ae_toolbar_link_conf($conf, 'AE_TL_POSITION', 'before-home'));
    $style = ae_toolbar_link_allowed_style(ae_toolbar_link_conf($conf, 'AE_TL_STYLE', 'auto'));
    $target = ae_toolbar_link_allowed_target(ae_toolbar_link_conf($conf, 'AE_TL_TARGET', 'same'));

    $weight = ae_toolbar_link_allowed_weight(ae_toolbar_link_conf($conf, 'AE_TL_WEIGHT', 'theme'));
    $italic = ae_toolbar_link_allowed_italic(ae_toolbar_link_conf($conf, 'AE_TL_ITALIC', 'theme'));
    $underline = ae_toolbar_link_allowed_underline(ae_toolbar_link_conf($conf, 'AE_TL_UNDERLINE', 'theme'));
    $case = ae_toolbar_link_allowed_case(ae_toolbar_link_conf($conf, 'AE_TL_CASE', 'theme'));
    $size = ae_toolbar_link_allowed_size(ae_toolbar_link_conf($conf, 'AE_TL_SIZE', 'theme'));

    // If no custom tooltip is provided, use the visible text as the browser tooltip.
    $title = trim((string) $tooltip) !== '' ? $tooltip : $text;

    $classes = array(
        'ae-toolbar-link',
        'ae-toolbar-link-style-' . $style,
        'ae-toolbar-link-weight-' . $weight,
        'ae-toolbar-link-italic-' . $italic,
        'ae-toolbar-link-underline-' . $underline,
        'ae-toolbar-link-case-' . $case,
        'ae-toolbar-link-size-' . $size,
    );

    $attr = array(
        'href' => ae_toolbar_link_escape_attr($url),
        'title' => ae_toolbar_link_escape_attr($title),
        'id' => 'ae-toolbar-link',
        'class' => implode(' ', array_map('ae_toolbar_link_escape_attr', $classes)),
        'data-ae-toolbar-position' => ae_toolbar_link_escape_attr($position),
        'data-ae-toolbar-style' => ae_toolbar_link_escape_attr($style),
        'data-ae-toolbar-weight' => ae_toolbar_link_escape_attr($weight),
        'data-ae-toolbar-italic' => ae_toolbar_link_escape_attr($italic),
        'data-ae-toolbar-underline' => ae_toolbar_link_escape_attr($underline),
        'data-ae-toolbar-case' => ae_toolbar_link_escape_attr($case),
        'data-ae-toolbar-size' => ae_toolbar_link_escape_attr($size),
        'rel' => $target === 'new' ? 'noopener noreferrer' : 'noopener',
    );

    if ($target === 'new') {
        $attr['target'] = '_blank';
    }

    $button = array(
        // Top-level class exists only to trigger Shaarli default template class handling.
        'class' => 'ae-toolbar-link',
        'attr' => $attr,
        // Plugin admin text is plain text, not HTML.
        'html' => htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8'),
    );

    $data['buttons_toolbar'][] = $button;

    return $data;
}

function hook_ae_toolbar_link_render_includes($data, $conf)
{
    if (!isset($data['css_files']) || !is_array($data['css_files'])) {
        $data['css_files'] = array();
    }

    $data['css_files'][] = 'plugins/ae_toolbar_link/ae_toolbar_link_300.css';

    return $data;
}

function hook_ae_toolbar_link_render_footer($data, $conf)
{
    if (!isset($data['js_files']) || !is_array($data['js_files'])) {
        $data['js_files'] = array();
    }

    $data['js_files'][] = 'plugins/ae_toolbar_link/ae_toolbar_link_300.js';

    return $data;
}

/**
 * One line on the Tools page for the signed-in owner, as the other AE plugins have.
 *
 * @param array $data Template data.
 * @param mixed $conf Config manager.
 * @return array
 */
function hook_ae_toolbar_link_render_tools($data, $conf)
{
    if (empty($data['_LOGGEDIN_'])) {
        return $data;
    }

    $base = rtrim(isset($data['_BASE_PATH_']) ? (string) $data['_BASE_PATH_'] : '', '/');
    $text = ae_toolbar_link_conf($conf, 'AE_TL_TEXT', '← Alterego.cc');
    $url = ae_toolbar_link_conf($conf, 'AE_TL_URL', 'https://alterego.cc/');

    if (!isset($data['tools_plugin']) || !is_array($data['tools_plugin'])) {
        $data['tools_plugin'] = array();
    }

    $data['tools_plugin'][] = '<a href="'
        . htmlspecialchars($base . '/admin/plugins', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')
        . '">AE Toolbar Link — '
        . htmlspecialchars((string) $text . ' → ' . (string) $url, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')
        . '</a>';

    return $data;
}
