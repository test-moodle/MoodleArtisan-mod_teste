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
 * Activity instance lifecycle tests for mod_teste.
 *
 * @package    mod_teste
 * @copyright  2026 Eduardo Kraus <kraus@eduardokraus.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

declare(strict_types=1);

namespace mod_teste;

defined('MOODLE_INTERNAL') || die();

/**
 * Verify create, update, and delete callbacks for mod_teste.
 *
 * @package    mod_teste
 * @copyright  2026 Eduardo Kraus <kraus@eduardokraus.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class instance_lifecycle_test extends \advanced_testcase {
    /**
     * Verify an activity instance can be created and deleted cleanly.
     */
    public function test_create_and_delete_instance(): void {
        global $DB;

        $this->resetAfterTest();
        $course = $this->getDataGenerator()->create_course();
        $instance = $this->getDataGenerator()->create_module('teste', [
            'course' => $course->id,
            'name' => 'Test Teste',
        ]);

        $this->assertTrue($DB->record_exists('teste', ['id' => $instance->id]));
        $this->assertTrue(teste_delete_instance((int) $instance->id));
        $this->assertFalse($DB->record_exists('teste', ['id' => $instance->id]));
    }
}