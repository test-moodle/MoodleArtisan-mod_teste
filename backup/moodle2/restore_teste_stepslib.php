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
 * Restore structure step for mod_teste.
 *
 * @package    mod_teste
 * @copyright  2026 Eduardo Kraus <kraus@eduardokraus.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

/**
 * Structure step to restore a mod_teste activity.
 *
 * @package    mod_teste
 * @copyright  2026 Eduardo Kraus <kraus@eduardokraus.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class restore_teste_activity_structure_step extends restore_activity_structure_step {
    /**
     * Define restore XML paths.
     *
     * @return array<int, restore_path_element>
     */
    protected function define_structure(): array {
        $paths = [
            new restore_path_element('teste', '/activity/teste'),
        ];

        return $this->prepare_activity_structure($paths);
    }

    /**
     * Process a single teste record during restore.
     *
     * @param array<string, mixed> $data Parsed XML data.
     */
    protected function process_teste(array $data): void {
        global $DB;

        $record = (object) $data;
        $record->course = $this->get_courseid();
        $record->timecreated = $record->timecreated ?? time();
        $record->timemodified = $record->timemodified ?? time();

        $newitemid = $DB->insert_record('teste', $record);
        $this->apply_activity_instance($newitemid);
    }

    /**
     * Restore related files after execution.
     */
    protected function after_execute(): void {
        $this->add_related_files('mod_teste', 'intro', null);
    }
}