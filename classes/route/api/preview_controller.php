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

namespace block_qrcode\route\api;

use block_qrcode\local\generator;
use block_qrcode\local\logo;
use core\context;
use core\exception\access_denied_exception;
use core\param;
use core\router\route;
use core\router\schema\objects\scalar_type;
use core\router\schema\objects\schema_object;
use core\router\schema\parameters\query_parameter;
use core\router\schema\response\content\json_media_type;
use core\router\schema\response\payload_response;
use core\router\schema\response\response;
use core\router\scope\scopeset;
use core_course\route\scope\course\content;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;

/**
 * REST API controller for the preview of a newly uploaded logo in a QR code.
 *
 * @package   block_qrcode
 * @copyright 2026 Tamaro Walter
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class preview_controller {
    /**
     * Returns the QR code for a URL with the logo in a draft area of the current user, or null if the draft is empty.
     *
     * @param ServerRequestInterface $request
     * @param ResponseInterface $response
     * @return payload_response
     */
    #[route(
        title: 'Preview a logo',
        description: 'Returns the QR code for a URL with the logo uploaded to a draft area of the current user.',
        path: '/preview',
        method: ['GET'],
        queryparams: [
            new query_parameter(name: 'url', type: param::URL, required: true),
            new query_parameter(name: 'draftitemid', type: param::INT, required: true),
            new query_parameter(name: 'sesskey', type: param::ALPHANUM, required: true),
        ],
        responses: [
            new response(
                statuscode: 200,
                description: 'OK',
                content: [
                    new json_media_type(schema: new schema_object(content: [
                        'svg' => new scalar_type(param::RAW, required: false),
                    ])),
                ],
            ),
        ],
    )]
    #[scopeset(new content\read())]
    public function preview(ServerRequestInterface $request, ResponseInterface $response): payload_response {
        global $USER;
        require_login();
        $params = $request->getQueryParams();
        if (!confirm_sesskey($params['sesskey'] ?? '')) {
            throw new access_denied_exception('invalidsesskey', 'error');
        }

        // Draft areas always belong to the current user, so no one can preview someone else's upload.
        $usercontext = context\user::instance($USER->id);
        $files = get_file_storage()->get_area_files($usercontext->id, 'user', 'draft', $params['draftitemid'], 'itemid', false);
        $file = reset($files);
        $svg = $file ? generator::svg($params['url'], new logo($file)) : null;
        return new payload_response(['svg' => $svg], $request, $response);
    }
}
