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
 * Activity instance persistence service for mod_teste.
 *
 * @package    mod_teste
 * @copyright  2026 Eduardo Kraus <kraus@eduardokraus.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

declare(strict_types=1);

namespace mod_teste\service;

use mod_teste\dto\instance_dto;

defined('MOODLE_INTERNAL') || die();

/**
 * Persistence and domain service for mod_teste activity instances.
 *
 * @package    mod_teste
 * @copyright  2026 Eduardo Kraus <kraus@eduardokraus.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class instance_service {
    private const string TABLE = 'teste';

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
     * Insert a new activity instance record.
     *
     * @param \stdClass $data Form data from mod_form.
     * @return int New record ID.
     */
    public function create(\stdClass $data): int {
        $now = time();
        $record = clone $data;
        $record->timecreated = $now;
        $record->timemodified = $now;

        return (int) $this->db->insert_record(self::TABLE, $record);
    }

    /**
     * Update an existing activity instance record.
     *
     * @param \stdClass $data Form data from mod_form (with ->instance set).
     * @return bool
     */
    public function update(\stdClass $data): bool {
        $record = clone $data;
        $record->id = (int) $data->instance;
        $record->timemodified = time();

        return $this->db->update_record(self::TABLE, $record);
    }

    /**
     * Delete an activity instance record by ID.
     *
     * @param int $id Instance primary key.
     * @return bool
     */
    public function delete(int $id): bool {
        if (!$this->db->record_exists(self::TABLE, ['id' => $id])) {
            return false;
        }

        return $this->db->delete_records(self::TABLE, ['id' => $id]);
    }

    /**
     * Fetch the raw instance record by ID.
     *
     * @param int $id Instance primary key.
     * @return \stdClass
     */
    public function get_record_by_id(int $id): \stdClass {
        return $this->db->get_record(self::TABLE, ['id' => $id], '*', MUST_EXIST);
    }

    /**
     * Fetch an instance DTO by ID.
     *
     * @param int $id Instance primary key.
     * @return instance_dto
     */
    public function get_by_id(int $id): instance_dto {
        return instance_dto::from_record($this->get_record_by_id($id));
    }
}