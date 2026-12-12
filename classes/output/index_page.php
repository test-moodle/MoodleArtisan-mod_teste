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
 * Activity index listing presenter for mod_teste.
 *
 * @package    mod_teste
 * @copyright  2026 Eduardo Kraus <kraus@eduardokraus.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

declare(strict_types=1);

namespace mod_teste\output;

use core\output\renderable;
use core\output\renderer_base;
use core\output\templatable;

defined('MOODLE_INTERNAL') || die();

/**
 * Presenter for listing all Teste instances inside a course.
 *
 * @package    mod_teste
 * @copyright  2026 Eduardo Kraus <kraus@eduardokraus.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class index_page implements renderable, templatable {
    /**
     * Constructor.
     *
     * @param array<int, array{section: string, name: string, url: string}> $items Prepared rows.
     * @param bool $usesections Whether course format uses sections.
     */
    public function __construct(
        private readonly array $items,
        private readonly bool $usesections,
    ) {
    }

    /**
     * Export data for templates/index_page.mustache.
     *
     * @param renderer_base $output Core renderer.
     * @return array<string, mixed>
     */
    public function export_for_template(renderer_base $output): array {
        return $this->to_template_context();
    }

    /**
     * Build template context array for templates/index_page.mustache.
     *
     * @return array<string, mixed>
     */
    public function to_template_context(): array {
        return [
            'hasitems' => !empty($this->items),
            'usesections' => $this->usesections,
            'items' => array_values($this->items),
        ];
    }
}