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
 * Activity module callbacks for mod_teste.
 *
 * @package    mod_teste
 * @copyright  2026 Eduardo Kraus <kraus@eduardokraus.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

/**
 * Declare features supported by mod_teste.
 *
 * @param string $feature FEATURE_xx constant.
 * @return mixed True if supported, false if explicitly unsupported, null if unknown.
 */
function teste_supports(string $feature): mixed {
    return match ($feature) {
        FEATURE_MOD_INTRO => true,
        FEATURE_SHOW_DESCRIPTION => true,
        FEATURE_BACKUP_MOODLE2 => true,
        FEATURE_MOD_PURPOSE => MOD_PURPOSE_CONTENT,
        default => null,
    };
}

/**
 * Create a new mod_teste activity instance.
 *
 * @param \stdClass $data Form data from mod_form.
 * @param \mod_teste_mod_form|null $mform Optional form instance.
 * @return int New instance ID.
 */
function teste_add_instance(\stdClass $data, ?\mod_teste_mod_form $mform = null): int {
    $service = \core\di::get(\mod_teste\service\instance_service::class);
    return $service->create($data);
}

/**
 * Update an existing mod_teste activity instance.
 *
 * @param \stdClass $data Form data from mod_form.
 * @param \mod_teste_mod_form|null $mform Optional form instance.
 * @return bool
 */
function teste_update_instance(\stdClass $data, ?\mod_teste_mod_form $mform = null): bool {
    $service = \core\di::get(\mod_teste\service\instance_service::class);
    return $service->update($data);
}

/**
 * Delete a mod_teste activity instance.
 *
 * @param int $id Instance ID.
 * @return bool
 */
function teste_delete_instance(int $id): bool {
    $service = \core\di::get(\mod_teste\service\instance_service::class);
    return $service->delete($id);
}
