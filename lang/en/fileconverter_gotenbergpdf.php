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
 * Language strings.
 *
 * @package    fileconverter_gotenbergpdf
 * @copyright  2026 DevLMS
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['password'] = 'Basic authentication password';
$string['password_desc'] = 'Only if your Gotenberg server has basic authentication turned on.';
$string['pluginname'] = 'Gotenberg';
$string['privacy:metadata'] = 'Documents to convert are sent to the Gotenberg server set by the administrator.';
$string['privacy:metadata:gotenberg'] = 'Documents are sent to your own Gotenberg server to be converted to PDF.';
$string['privacy:metadata:gotenberg:file'] = 'The content of the document being converted';
$string['timeout'] = 'Timeout (seconds)';
$string['timeout_desc'] = 'How long to wait for one conversion.';
$string['url'] = 'Gotenberg URL';
$string['url_desc'] = 'The address of your Gotenberg server, for example http://gotenberg:3000. Run it with: docker run --rm -p 3000:3000 gotenberg/gotenberg:8';
$string['username'] = 'Basic authentication username';
$string['username_desc'] = 'Only if your Gotenberg server has basic authentication turned on.';
