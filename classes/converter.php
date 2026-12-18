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

namespace fileconverter_gotenbergpdf;

use core_files\conversion;
use GuzzleHttp\Exception\GuzzleException;

/**
 * Converts documents to PDF with a Gotenberg server (POST /forms/libreoffice/convert, multipart field "files").
 *
 * @package    fileconverter_gotenbergpdf
 * @copyright  2026 DevLMS
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class converter implements \core_files\converter_interface {
    /** @var string[] Formats Gotenberg's LibreOffice route reads that Moodle asks for. */
    public const FROM = ['doc', 'docx', 'odt', 'rtf', 'txt', 'xls', 'xlsx', 'ods', 'ppt', 'pptx', 'odp'];

    /** @var \core\http_client HTTP client. */
    protected \core\http_client $client;

    /**
     * Gotenberg normally runs next to Moodle on a private address and port, which Moodle's outgoing-request
     * security blocks. The address is set by an administrator, so, like core's Solr engine and Python ML backend,
     * this client skips that check.
     *
     * @param \core\http_client|null $client a client to use instead (tests)
     */
    public function __construct(?\core\http_client $client = null) {
        $this->client = $client ?? new \core\http_client(['ignoresecurity' => true]);
    }

    /**
     * The server is configured.
     *
     * @return bool
     */
    public static function are_requirements_met() {
        return trim((string)get_config('fileconverter_gotenbergpdf', 'url')) !== '';
    }

    /**
     * Office formats to PDF only.
     *
     * @param string $from
     * @param string $to
     * @return bool
     */
    public static function supports($from, $to) {
        return $to === 'pdf' && in_array($from, self::FROM, true);
    }

    /**
     * For the admin page.
     *
     * @return string
     */
    public function get_supported_conversions() {
        return implode(', ', self::FROM);
    }

    /**
     * Send the file, store the PDF that comes back. Core saves the conversion after this returns.
     *
     * @param conversion $conversion
     * @return $this
     */
    public function start_document_conversion(conversion $conversion) {
        $file = $conversion->get_sourcefile();
        $url = rtrim((string)get_config('fileconverter_gotenbergpdf', 'url'), '/') . '/forms/libreoffice/convert';
        $options = [
            'multipart' => [['name' => 'files', 'contents' => $file->get_content(), 'filename' => $file->get_filename()]],
            'timeout' => max(10, (int)get_config('fileconverter_gotenbergpdf', 'timeout') ?: 120),
            'http_errors' => false,
        ];
        $user = (string)get_config('fileconverter_gotenbergpdf', 'username');
        if ($user !== '') {
            $options['auth'] = [$user, (string)get_config('fileconverter_gotenbergpdf', 'password')];
        }
        try {
            $response = $this->client->post($url, $options);
        } catch (GuzzleException $e) {
            $conversion->set('status', conversion::STATUS_FAILED);
            return $this;
        }
        $pdf = (string)$response->getBody();
        if ($response->getStatusCode() !== 200 || !str_starts_with($pdf, '%PDF')) {
            $conversion->set('status', conversion::STATUS_FAILED);
            return $this;
        }
        $conversion->store_destfile_from_string($pdf);
        $conversion->set('status', conversion::STATUS_COMPLETE);
        return $this;
    }

    /**
     * Conversions finish in start_document_conversion.
     *
     * @param conversion $conversion
     * @return $this
     */
    public function poll_conversion_status(conversion $conversion) {
        return $this;
    }
}
