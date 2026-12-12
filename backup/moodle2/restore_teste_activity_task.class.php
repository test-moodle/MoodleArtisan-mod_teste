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
 * Restore task definition for mod_teste.
 *
 * @package    mod_teste
 * @copyright  2026 Eduardo Kraus <kraus@eduardokraus.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

require_once($CFG->dirroot . '/mod/teste/backup/moodle2/restore_teste_stepslib.php');

/**
 * Provides all settings and steps to perform a complete restore of mod_teste.
 *
 * @package    mod_teste
 * @copyright  2026 Eduardo Kraus <kraus@eduardokraus.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class restore_teste_activity_task extends restore_activity_task {
    /**
     * Define particular settings this activity can have.
     */
    protected function define_my_settings(): void {
        // No module-specific settings yet.
    }

    /**
     * Define restore steps for mod_teste.
     */
    protected function define_my_steps(): void {
        $this->add_step(new restore_teste_activity_structure_step('teste_structure', 'teste.xml'));
    }

    /**
     * Define contents in the activity that must be processed by the link decoder.
     *
     * @return array<int, restore_decode_content>
     */
    public static function define_decode_contents(): array {
        return [
            new restore_decode_content('teste', ['intro'], 'teste'),
        ];
    }

    /**
     * Define decoding rules for links belonging to mod_teste.
     *
     * @return array<int, restore_decode_rule>
     */
    public static function define_decode_rules(): array {
        return [
            new restore_decode_rule('TESTEVIEWBYID', '/mod/teste/view.php?id=$1', 'course_module'),
            new restore_decode_rule('TESTEINDEX', '/mod/teste/index.php?id=$1', 'course'),
        ];
    }
}