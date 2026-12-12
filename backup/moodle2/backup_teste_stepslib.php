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
 * Backup structure step for mod_teste.
 *
 * @package    mod_teste
 * @copyright  2026 Eduardo Kraus <kraus@eduardokraus.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

/**
 * Defines the complete mod_teste structure for Moodle 2 backup.
 *
 * @package    mod_teste
 * @copyright  2026 Eduardo Kraus <kraus@eduardokraus.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class backup_teste_activity_structure_step extends backup_activity_structure_step {
    /**
     * Define the XML structure of the teste backup.
     *
     * @return backup_nested_element
     */
    protected function define_structure(): backup_nested_element {
        $activity = new backup_nested_element('teste', ['id'], [
            'name',
            'intro',
            'introformat',
            'timecreated',
            'timemodified',
        ]);

        $activity->set_source_table('teste', ['id' => backup::VAR_ACTIVITYID]);
        $activity->annotate_files('mod_teste', 'intro', null);

        return $this->prepare_activity_structure($activity);
    }
}