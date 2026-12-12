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
 * Main activity view page for mod_teste.
 *
 * @package    mod_teste
 * @copyright  2026 Eduardo Kraus <kraus@eduardokraus.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

declare(strict_types=1);

require_once(__DIR__ . '/../../config.php');

$id = optional_param('id', 0, PARAM_INT);
$instanceid = optional_param('teste', 0, PARAM_INT);

if ($id > 0) {
    $cm = get_coursemodule_from_id('teste', $id, 0, false, MUST_EXIST);
    $course = get_course((int) $cm->course);
    $service = \core\di::get(\mod_teste\service\instance_service::class);
    $instance = $service->get_record_by_id((int) $cm->instance);
} elseif ($instanceid > 0) {
    $service = \core\di::get(\mod_teste\service\instance_service::class);
    $instance = $service->get_record_by_id($instanceid);
    $course = get_course((int) $instance->course);
    $cm = get_coursemodule_from_instance('teste', (int) $instance->id, (int) $course->id, false, MUST_EXIST);
} else {
    throw new \moodle_exception('missingidandcmid', 'teste');
}

require_login($course, true, $cm);
$context = \context_module::instance($cm->id);
require_capability('mod/teste:view', $context);

$event = \mod_teste\event\course_module_viewed::create([
    'objectid' => (int) $instance->id,
    'context' => $context,
]);
$event->add_record_snapshot('course', $course);
$event->add_record_snapshot('teste', $instance);
$event->trigger();

$PAGE->set_url(new \moodle_url('/mod/teste/view.php', ['id' => $cm->id]));
$PAGE->set_context($context);
$PAGE->set_title(format_string($instance->name));
$PAGE->set_heading(format_string($course->fullname));

echo $OUTPUT->header();
$dto = \mod_teste\dto\instance_dto::from_record($instance);
$page = new \mod_teste\output\view_page($dto, $cm);
echo $OUTPUT->render($page);
echo $OUTPUT->footer();