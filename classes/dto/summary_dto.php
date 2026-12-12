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
 * Immutable summary DTO for mod_teste.
 *
 * @package    mod_teste
 * @copyright  2026 Eduardo Kraus <kraus@eduardokraus.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

declare(strict_types=1);

namespace mod_teste\dto;

defined('MOODLE_INTERNAL') || die();

/**
 * Immutable summary DTO passed from services to presenters and API handlers.
 *
 * @package    mod_teste
 * @copyright  2026 Eduardo Kraus <kraus@eduardokraus.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final readonly class summary_dto {
    /**
     * Constructor.
     *
     * @param int $userid Current user ID.
     * @param int $coursecount Enrolled active course count for the user.
     * @param int $generatedat Unix timestamp when the summary was produced.
     */
    public function __construct(
        public int $userid,
        public int $coursecount,
        public int $generatedat,
    ) {
    }

    /**
     * Export as a plain array for Mustache templates or JSON envelopes.
     *
     * @return array{userid: int, coursecount: int, generatedat: int}
     */
    public function to_array(): array {
        return [
            'userid' => $this->userid,
            'coursecount' => $this->coursecount,
            'generatedat' => $this->generatedat,
        ];
    }
}