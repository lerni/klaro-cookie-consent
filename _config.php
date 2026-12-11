<?php

use SilverStripe\Core\Convert;
use SilverStripe\SiteConfig\SiteConfig;
use SilverStripe\View\Parsers\ShortcodeParser;

ShortcodeParser::get('default')->register('ConsentLink', function ($arguments, $parser, $shortcode) {

    $siteConfig = SiteConfig::current_site_config();

    $Linkstring = '';


    if (empty($arguments['beforeText'])) {
        $beforeText = '';
    } else {
        $beforeText = $arguments['beforeText'];
    }

    if (empty($arguments['afterText'])) {
        $afterText = '';
    } else {
        $afterText = $arguments['afterText'];
    }

    if ($siteConfig->CookieIsActive) {
        // same (localised) label as the banner button, so it is maintained in one place
        $label = $siteConfig->ConsentNoticeLearnMore ?: _t('Kraftausdruck\KlaroCookie.ConsentNoticeLearnMore', 'Cookie settings');

        $Linkstring = sprintf(
            '%s<a href="#klaro" onClick="klaro.show();return false;">%s</a>%s',
            $beforeText,
            Convert::raw2xml($label),
            $afterText
        );
    }
    return $Linkstring;
});
