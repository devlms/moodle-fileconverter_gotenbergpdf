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
use GuzzleHttp\Psr7\Response;

#[\PHPUnit\Framework\Attributes\CoversClass(\fileconverter_gotenbergpdf\converter::class)]
/**
 * Tests for the Gotenberg document converter.
 *
 * @package    fileconverter_gotenbergpdf
 * @copyright  2026 DevLMS
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \fileconverter_gotenbergpdf\converter
 */
final class converter_test extends \advanced_testcase {
    /**
     * A conversion of a small .docx to pdf.
     *
     * @return conversion
     */
    private function conversion(): conversion {
        static $item = 0;
        $fs = get_file_storage();
        $file = $fs->create_file_from_string(['contextid' => \context_system::instance()->id, 'component' => 'test',
            'filearea' => 'test', 'itemid' => ++$item, 'filepath' => '/', 'filename' => 'essay.docx'], 'fake docx bytes');
        $conversion = new conversion(0, (object)['targetformat' => 'pdf']);
        $conversion->set_sourcefile($file);
        $conversion->create();
        return $conversion;
    }

    public function test_requirements_and_supported_formats(): void {
        $this->resetAfterTest();
        $this->assertFalse(converter::are_requirements_met());
        set_config('url', 'http://gotenberg:3000', 'fileconverter_gotenbergpdf');
        $this->assertTrue(converter::are_requirements_met());
        $this->assertTrue(converter::supports('docx', 'pdf'));
        $this->assertTrue(converter::supports('odt', 'pdf'));
        $this->assertFalse(converter::supports('pdf', 'docx'));
        $this->assertFalse(converter::supports('exe', 'pdf'));
    }

    public function test_successful_conversion_stores_the_pdf(): void {
        $this->resetAfterTest();
        set_config('url', 'http://gotenberg:3000/', 'fileconverter_gotenbergpdf');
        $history = [];
        ['mock' => $mock, 'client' => $client] = $this->get_mocked_http_client($history);
        $mock->append(new Response(200, ['Content-Type' => 'application/pdf'], '%PDF-1.7 fake'));

        $conversion = $this->conversion();
        (new converter($client))->start_document_conversion($conversion);

        $this->assertEquals(conversion::STATUS_COMPLETE, $conversion->get('status'));
        $this->assertSame('%PDF-1.7 fake', $conversion->get_destfile()->get_content());
        $request = $history[0]['request'];
        $this->assertSame('POST', $request->getMethod());
        $this->assertSame('http://gotenberg:3000/forms/libreoffice/convert', (string)$request->getUri());
        $body = (string)$request->getBody();
        $this->assertStringContainsString('name="files"; filename="essay.docx"', $body);
    }

    public function test_server_error_or_non_pdf_answer_fails(): void {
        $this->resetAfterTest();
        set_config('url', 'http://gotenberg:3000', 'fileconverter_gotenbergpdf');
        ['mock' => $mock, 'client' => $client] = $this->get_mocked_http_client();
        $mock->append(new Response(500, [], 'LibreOffice failed'));
        $mock->append(new Response(200, ['Content-Type' => 'text/html'], '<html>proxy login</html>'));

        $first = $this->conversion();
        (new converter($client))->start_document_conversion($first);
        $this->assertEquals(conversion::STATUS_FAILED, $first->get('status'));

        $second = $this->conversion();
        (new converter($client))->start_document_conversion($second);
        $this->assertEquals(conversion::STATUS_FAILED, $second->get('status'));
    }
}
