<?php
/**
 * Plugin Name: Piktaro: CLP Hazard Labels for WooCommerce
 * Plugin URI: https://hollaby.com/piktaro/
 * Description: Shows the CLP hazard pictograms, signal word and statements of hazardous products on their product page, in the language of the shop.
 * Version: 0.1.0
 * Requires at least: 7.0
 * Requires PHP: 7.4
 * Requires Plugins: woocommerce
 * WC requires at least: 11.2
 * WC tested up to: 11.3
 * Author: Hollaby
 * Author URI: https://hollaby.com/
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: piktaro
 * Domain Path: /core/languages
 *
 * Source file of the plugin: tools/woo-build.ts renames the namespace of the shared core
 * (Cfb\Clp) for this plugin, embeds the core, its loader and the rule bundle, and
 * zips the result (docs/03-woocommerce.md 3.9).
 *
 * @package Cfb\Clp
 */

defined( 'ABSPATH' ) || exit;

require __DIR__ . '/core/autoload.php';

\Cfb\Clp\Plugin::boot(
	array(
		'file'       => __FILE__,
		'obligation' => 'clp',
		'prefix'     => 'cfb_clp',
		'name'       => 'Piktaro',
		'clp'        => true,
		'site'       => 'https://hollaby.com/piktaro/',
		'help'       => array(
			'en' => 'https://hollaby.com/piktaro/en/help/',
			'de' => 'https://hollaby.com/piktaro/de/help/',
		),
		'bundle'     => __DIR__ . '/rules/rules.bundle.json',
	)
);
