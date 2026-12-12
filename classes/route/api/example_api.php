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
 * Activity-scoped REST v2 API controller for mod_teste.
 *
 * @package    mod_teste
 * @copyright  2026 Eduardo Kraus <kraus@eduardokraus.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

declare(strict_types=1);

namespace mod_teste\route\api;

use core\exception\access_denied_exception;
use core\router\parameters\path_coursemodule;
use core\router\require_login;
use core\router\route;
use core\router\schema\response\payload_response;
use core\router\scope\unscoped_resource;
use mod_teste\service\example_service;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;

defined('MOODLE_INTERNAL') || die();

/**
 * Activity-scoped REST v2 API controller for mod_teste.
 *
 * Resolves the course module from {cm}, validates course/module login, and
 * checks mod/teste:view in the activity module context.
 *
 * @package    mod_teste
 * @copyright  2026 Eduardo Kraus <kraus@eduardokraus.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class example_api {
    /**
     * Return summary data authorised in the activity module context.
     *
     * For internal browser fetch() calls keep #[unscoped_resource].
     * When exposing this route to third-party OAuth2 clients, replace #[unscoped_resource]
     * with #[scopeset(new \mod_teste\route\scope\read())].
     *
     * @param ServerRequestInterface $request PSR-7 request.
     * @param ResponseInterface $response PSR-7 response.
     * @param \stdClass $cmdata Course module record resolved by path_coursemodule.
     * @return payload_response
     */
    #[route(
        path: '/instances/{cm}/summary',
        method: ['GET'],
        title: 'Get Teste activity summary',
        description: 'Return enrolled course summary counts scoped to a specific Teste activity instance.',
        pathtypes: [
            new path_coursemodule(name: 'cm'),
        ],
        requirelogin: new require_login(
            requirelogin: true,
            autologinguest: false,
            courseattributename: 'course',
        ),
    )]
    #[unscoped_resource]
    public function get_summary(
        ServerRequestInterface $request,
        ResponseInterface $response,
        \stdClass $cmdata,
    ): payload_response {
        global $USER;

        $cm = get_coursemodule_from_id('teste', (int) $cmdata->id, 0, false, MUST_EXIST);
        $course = get_course((int) $cm->course);
        require_login($course, true, $cm);

        $context = \context_module::instance($cm->id);
        if (!has_capability('mod/teste:view', $context)) {
            throw new access_denied_exception(
                'nopermissions',
                'error',
                '',
                get_capability_string('mod/teste:view'),
            );
        }

        $service = \core\di::get(example_service::class);
        $summary = $service->get_summary((int) $USER->id);

        return new payload_response(
            payload: [
                'success' => true,
                'cmid' => (int) $cm->id,
                'data' => $summary->to_array(),
            ],
            request: $request,
            response: $response,
        );
    }
}