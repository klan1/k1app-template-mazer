<?php
/**
 * k1.app-template-mazer asset boot
 *
 * [Klan1-Developer IA] Added asset namespace registration and early boot.
 *
 * @license Apache-2.0
 */

\k1lib\html\asset_manager::register_namespace('mazer', dirname(__DIR__) . '/dist/assets/');
\k1lib\html\asset_manager::boot();
