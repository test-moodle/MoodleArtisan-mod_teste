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
 * Backup task definition for mod_teste.
 *
 * @package    mod_teste
 * @copyright  2026 Eduardo Kraus <kraus@eduardokraus.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

require_once($CFG->dirroot . '/mod/teste/backup/moodle2/backup_teste_stepslib.php');

/**
 * Provides all settings and steps to perform a complete backup of mod_teste.
 *
 * @package    mod_teste
 * @copyright  2026 Eduardo Kraus <kraus@eduardokraus.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class backup_teste_activity_task extends backup_activity_task {
    /**
     * Define particular settings this activity can have.
     */
    protected function define_my_settings(): void {
        // No module-specific settings yet.
    }

    /**
     * Define backup steps for mod_teste.
     */
    protected function define_my_steps(): void {
        $this->add_step(new backup_teste_activity_structure_step('teste_structure', 'teste.xml'));
    }

    /**
     * Encode content links for portable backups.
     *
     * @param string $content HTML text to encode.
     * @return string
     */
    public static function encode_content_links($content): string {
        global $CFG;

        $base = preg_quote($CFG->wwwroot, '/');
        $search = '/(' . $base . '\/mod\/teste\/index.php\?id\=)([0-9]+)/';
        $content = (string) preg_replace($search, '$@TESTEINDEX*$2@$', $content);

        $search = '/(' . $base . '\/mod\/teste\/view.php\?id\=)([0-9]+)/';
        $content = (string) preg_replace($search, '$@TESTEVIEWBYID*$2@$', $content);

        return $content;
    }
}