<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<?php global $coffinSetting; ?>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <?php wp_head(); ?>
    <?php
    $favicon = $coffinSetting->get_setting('favicon')
        ? $coffinSetting->get_setting('favicon')
        : get_template_directory_uri() . '/build/images/favicon.png';
    ?>
    <link rel="icon" href="<?php echo esc_url($favicon); ?>">
</head>

<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>
    <?php if ($coffinSetting->get_setting('darkmode')) : ?>
        <script>
            (function () {
                try {
                    window.DEFAULT_THEME = "auto";
                    var theme = localStorage.getItem("theme");
                    if (theme == null) {
                        theme = window.DEFAULT_THEME;
                        localStorage.setItem("theme", theme);
                    }
                    if (theme === "dark") {
                        document.body.classList.add("dark");
                    } else if (theme === "auto") {
                        document.body.classList.add("auto");
                    }
                } catch (e) {
                    document.body.classList.add("auto");
                }
            })();
        </script>
    <?php endif; ?>

    <header class="metabar">
        <div class="layoutSingleColumn--wide metabar--inner">
            <a href="<?php echo esc_url(home_url('/')); ?>" class="cBrand u-flex">
                <?php if ($coffinSetting->get_setting('logo')) : ?>
                    <img class="logo logo--rounded" src="<?php echo esc_url($coffinSetting->get_setting('logo')); ?>" alt="<?php echo esc_attr(get_bloginfo('name')); ?>" width="38" height="38" />
                <?php else : ?>
                    <span class="logo"><?php bloginfo('name'); ?></span>
                <?php endif; ?>
            </a>

            <?php if (has_nav_menu('coffin')) : ?>
                <nav class="cNav" aria-label="<?php esc_attr_e('Primary Menu', 'Coffin'); ?>">
                    <?php
                    wp_nav_menu([
                        'theme_location' => 'coffin',
                        'menu_class'     => 'subnav-ul',
                        'container'      => false,
                        'depth'          => 2,
                    ]);
                    ?>
                </nav>
            <?php endif; ?>

            <div class="cHeader--actions">
                <div class="cHeader--search">
                    <?php get_search_form(); ?>
                </div>
                <div class="cMobile--actions">
                    <button type="button" class="cIconBtn cSearchToggle" aria-label="<?php esc_attr_e('Open search', 'Coffin'); ?>" aria-controls="cMobileDrawer">
                        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="11" cy="11" r="7"></circle>
                            <path d="M21 21l-4.35-4.35"></path>
                        </svg>
                    </button>
                    <button type="button" class="cIconBtn cMenuToggle" aria-expanded="false" aria-controls="cMobileDrawer" aria-label="<?php esc_attr_e('Toggle menu', 'Coffin'); ?>">
                        <span class="cMenuToggle--bars" aria-hidden="true">
                            <span></span>
                            <span></span>
                        </span>
                    </button>
                </div>
            </div>
        </div>
    </header>

    <div class="cDrawer--scrim" id="cDrawerScrim" aria-hidden="true"></div>
    <aside class="cDrawer" id="cMobileDrawer" aria-hidden="true" aria-label="<?php esc_attr_e('Mobile Menu', 'Coffin'); ?>">
        <div class="cDrawer--header">
            <a href="<?php echo esc_url(home_url('/')); ?>" class="cBrand u-flex">
                <?php if ($coffinSetting->get_setting('logo')) : ?>
                    <img class="logo logo--rounded" src="<?php echo esc_url($coffinSetting->get_setting('logo')); ?>" alt="<?php echo esc_attr(get_bloginfo('name')); ?>" width="32" height="32" />
                <?php else : ?>
                    <span class="logo"><?php bloginfo('name'); ?></span>
                <?php endif; ?>
            </a>
            <button type="button" class="cIconBtn cDrawer--close" aria-label="<?php esc_attr_e('Close menu', 'Coffin'); ?>">
                <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M18 6L6 18"></path>
                    <path d="M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        <div class="cDrawer--search">
            <?php get_search_form(); ?>
        </div>

        <?php if (has_nav_menu('coffin')) : ?>
            <nav class="cDrawer--nav" aria-label="<?php esc_attr_e('Primary Menu', 'Coffin'); ?>">
                <?php
                wp_nav_menu([
                    'theme_location' => 'coffin',
                    'menu_class'     => 'cDrawer--menu',
                    'container'      => false,
                    'depth'          => 2,
                ]);
                ?>
            </nav>
        <?php endif; ?>

        <?php if ($coffinSetting->get_setting('darkmode')) : ?>
            <div class="cDrawer--footer">
                <div class="cDrawer--themeLabel"><?php esc_html_e('Appearance', 'Coffin'); ?></div>
                <div class="cThemeSwitcher cThemeSwitcher--inline" role="group" aria-label="<?php esc_attr_e('Theme mode', 'Coffin'); ?>">
                    <button type="button" data-action-value="light" aria-label="<?php esc_attr_e('Light theme', 'Coffin'); ?>">
                        <svg fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" viewBox="0 0 24 24" width="16" height="16" aria-hidden="true">
                            <circle cx="12" cy="12" r="5"></circle>
                            <path d="M12 1v2M12 21v2M4.22 4.22l1.42 1.42M18.36 18.36l1.42 1.42M1 12h2M21 12h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42"></path>
                        </svg>
                        <span><?php esc_html_e('Light', 'Coffin'); ?></span>
                    </button>
                    <button type="button" data-action-value="dark" aria-label="<?php esc_attr_e('Dark theme', 'Coffin'); ?>">
                        <svg fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" viewBox="0 0 24 24" width="16" height="16" aria-hidden="true">
                            <path d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z"></path>
                        </svg>
                        <span><?php esc_html_e('Dark', 'Coffin'); ?></span>
                    </button>
                    <button type="button" data-action-value="auto" aria-label="<?php esc_attr_e('System theme', 'Coffin'); ?>">
                        <svg fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" viewBox="0 0 24 24" width="16" height="16" aria-hidden="true">
                            <rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect>
                            <path d="M8 21h8M12 17v4"></path>
                        </svg>
                        <span><?php esc_html_e('Auto', 'Coffin'); ?></span>
                    </button>
                </div>
            </div>
        <?php endif; ?>
    </aside>
