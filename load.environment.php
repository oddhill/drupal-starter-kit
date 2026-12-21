<?php

/**
 * @file
 * Loads the project's .env file into the environment.
 *
 * This file is included by Composer's autoloader (see "autoload.files" in
 * composer.json), so it runs before Drupal's Symfony Runtime is constructed.
 * That matters: since Drupal 11.4, DrupalRuntime defaults APP_ENV to 'prod'
 * when it is not already set, and an immutable Dotenv loader never overwrites
 * an existing variable. Loading here makes .env values visible to the runtime.
 *
 * The "unsafe" loader is used because the project reads its configuration
 * through getenv(), which requires putenv() to be called.
 *
 * Variables already set by the server (e.g. Platform.sh, nginx, Apache) still
 * take precedence over values in .env. When there is no .env file, as on
 * Platform.sh, this does nothing.
 */

use Dotenv\Dotenv;

Dotenv::createImmutable(__DIR__)->safeLoad();
