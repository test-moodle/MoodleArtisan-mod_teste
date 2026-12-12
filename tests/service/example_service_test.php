<?php
// This file is part of Moodle - http://moodle.org/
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
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Unit tests for mod_teste\service\example_service.
 *
 * @package    mod_teste
 * @copyright  2026 Eduardo Kraus <kraus@eduardokraus.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

declare(strict_types=1);

namespace mod_teste\service;

use PHPUnit\Framework\Attributes\CoversClass;

defined('MOODLE_INTERNAL') || die();

/**
 * Unit tests for example_service.
 *
 * @package    mod_teste
 * @copyright  2026 Eduardo Kraus <kraus@eduardokraus.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[CoversClass(example_service::class)]
final class example_service_test extends \advanced_testcase {
    /**
     * Verify get_summary() counts only courses in which the user is actively enrolled.
     */
    public function test_get_summary_returns_enrolled_course_count(): void {
        $this->resetAfterTest();

        $generator = $this->getDataGenerator();
        $user = $generator->create_user();
        $enrolledcourse = $generator->create_course();
        $generator->create_course(); // Unenrolled course must not be counted.
        $generator->enrol_user($user->id, $enrolledcourse->id);

        $service = \core\di::get(example_service::class);
        $summary = $service->get_summary((int) $user->id);

        $this->assertSame((int) $user->id, $summary->userid);
        $this->assertSame(1, $summary->coursecount);
        $this->assertGreaterThan(0, $summary->generatedat);
    }
}