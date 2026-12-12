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
 * List all mod_teste instances in a course.
 *
 * @package    mod_teste
 * @copyright  2026 Eduardo Kraus <kraus@eduardokraus.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

declare(strict_types=1);

require_once(__DIR__ . '/../../config.php');

$courseid = required_param('id', PARAM_INT);
$course = get_course($courseid);

require_course_login($course);
$coursecontext = \context_course::instance($course->id);

$PAGE->set_url(new \moodle_url('/mod/teste/index.php', ['id' => $course->id]));
$PAGE->set_context($coursecontext);
$PAGE->set_title(format_string($course->fullname));
$PAGE->set_heading(format_string($course->fullname));

$instances = get_all_instances_in_course('teste', $course);
$usesections = course_format_uses_sections($course->format);
$items = [];
foreach ($instances as $instance) {
    $items[] = [
        'section' => $usesections ? get_section_name($course, $instance->section) : '',
        'name' => format_string($instance->name),
        'url' => (new \moodle_url('/mod/teste/view.php', ['id' => $instance->coursemodule]))->out(false),
    ];
}

echo $OUTPUT->header();
echo $OUTPUT->heading(get_string('modulenameplural', 'teste'));
$page = new \mod_teste\output\index_page($items, $usesections);
echo $OUTPUT->render($page);
echo $OUTPUT->footer();