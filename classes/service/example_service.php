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
 * Domain service for mod_teste.
 *
 * @package    mod_teste
 * @copyright  2026 Eduardo Kraus <kraus@eduardokraus.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

declare(strict_types=1);

namespace mod_teste\service;

use mod_teste\dto\summary_dto;

defined('MOODLE_INTERNAL') || die();

/**
 * Domain service — single source of truth for business logic and Moodle API calls.
 *
 * Resolve via `\core\di::get(example_service::class)` from entrypoints or API handlers.
 *
 * @package    mod_teste
 * @copyright  2026 Eduardo Kraus <kraus@eduardokraus.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class example_service {
    /**
     * Constructor.
     *
     * @param \moodle_database $db Injected Moodle database handle.
     */
    public function __construct(
        private readonly \moodle_database $db,
    ) {
    }

    /**
     * Build a summary snapshot for the requested user using Moodle's Enrolment API.
     *
     * @param int $userid Current user ID.
     * @return summary_dto
     */
    public function get_summary(int $userid): summary_dto {
        // Use Moodle's Enrolment API instead of querying {course} directly so active
        // enrolments and course visibility are respected consistently.
        $courses = enrol_get_all_users_courses($userid, true, 'id');

        return new summary_dto(
            userid: $userid,
            coursecount: count($courses),
            generatedat: time(),
        );
    }

    /**
     * Access the injected database handle for custom DML queries in subclasses/extensions.
     *
     * @return \moodle_database
     */
    protected function db(): \moodle_database {
        return $this->db;
    }
}