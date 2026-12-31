<?php

/**
 * LanguageParser extension from PRTS Wiki
 *
 * @file
 * @ingroup Extensions
 * @author StarHeartHunt <starheart233@gmail.com>
 */

/**
 * It is assumed that the $wgLanguageTagLanguages is defined in LocalSettings.php, in a line before
 * this file is included with require.
 * This extension is used together with the LanguageSelector extension, ideally
 * $wgLanguageTagLanguages is identical with $wgLanguageSelectorLanguages.
 *
 * Since the tags are not accessible in the hooked render functions (no way to access that parameter
 * at runtime without altering the MediaWiki base code) render-functions for all language-tag's will
 * be created. First setting the hooks.
 */
use MediaWiki\Parser\Parser;

class LanguageParser {

	/**
	 * @param Parser $parser
	 */
	public static function onParserFirstCallInit( Parser $parser ) {
		global $wgLanguageTagLanguages;

		// Register Parser Function
		$parser->setFunctionHook( 'tsl', [ __CLASS__, 'LanguageTagRender' ] );
	}

	// Render the output of {{#tsl:}}.
	public static function LanguageTagRender( Parser $parser, $lang = '', $content = '' ) {
		// The input parameters are wikitext with templates expanded.
		// The output should be wikitext too.
		$output = self::languageTagCheck( $parser, $content, $lang );

		return $output;
	}

	/**
	 * This function is helpful in checking against the passed Language
	 *
	 * @param Parser $parser
	 * @param string $input
	 * @param string $lang
	 * @return array|string
	 */
	private static function languageTagCheck( Parser $parser, $input, $lang ) {
		$userLangCode = $parser->getOptions()->getUserLangObj()->getCode();

		if ( strpos( $userLangCode, 'zh' ) === false && $userLangCode != 'ja' && $lang === 'nozhja' ) {
			return [ $input, 'noparse' => false ];
		}

		if ( strpos( $userLangCode, 'zh' ) !== false && $lang == 'zh' ) {
			return [ $input, 'noparse' => false ];
		}

		if ( $userLangCode === $lang ) {
			// Match. The Language (set by LanguageSelector) is equal to the language tag.
			return [ $input, 'noparse' => false ];
		} else {
			// Otherwise we will return nothing.
			return '';
		}
	}
}
