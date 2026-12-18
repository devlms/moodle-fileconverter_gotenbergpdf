<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

/**
 * Settings.
 *
 * @package    fileconverter_gotenbergpdf
 * @copyright  2026 DevLMS
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

if ($hassiteconfig) {
    $settings->add(new admin_setting_configtext(
        'fileconverter_gotenbergpdf/url',
        get_string('url', 'fileconverter_gotenbergpdf'),
        get_string('url_desc', 'fileconverter_gotenbergpdf'),
        '',
        PARAM_URL
    ));
    $settings->add(new admin_setting_configtext(
        'fileconverter_gotenbergpdf/timeout',
        get_string('timeout', 'fileconverter_gotenbergpdf'),
        get_string('timeout_desc', 'fileconverter_gotenbergpdf'),
        120,
        PARAM_INT
    ));
    $settings->add(new admin_setting_configtext(
        'fileconverter_gotenbergpdf/username',
        get_string('username', 'fileconverter_gotenbergpdf'),
        get_string('username_desc', 'fileconverter_gotenbergpdf'),
        '',
        PARAM_RAW_TRIMMED
    ));
    $settings->add(new admin_setting_configpasswordunmask(
        'fileconverter_gotenbergpdf/password',
        get_string('password', 'fileconverter_gotenbergpdf'),
        get_string('password_desc', 'fileconverter_gotenbergpdf'),
        ''
    ));
}
