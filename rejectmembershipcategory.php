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
 * Lets a national association reject a federation membership request from the link in its confirmation email.
 *
 * Opening the link only shows a confirmation; the request is rejected when the button is pressed (a POST),
 * so mail scanners that open links cannot reject requests.
 *
 * @package    auth_apoa
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require(__DIR__ . '/../../config.php');
require_once($CFG->dirroot . '/user/profile/lib.php');
require_once($CFG->dirroot . '/auth/apoa/lib.php');

$data = required_param('data', PARAM_RAW);  // Formatted as: secret/requestid.

[$secret, $requestid] = array_pad(explode('/', $data, 2), 2, '');
$secret = clean_param($secret, PARAM_ALPHANUM);
$requestid = clean_param($requestid, PARAM_INT);

$url = new moodle_url('/auth/apoa/rejectmembershipcategory.php', ['data' => $data]);
$PAGE->set_url($url);
$PAGE->set_context(context_system::instance());
$PAGE->set_pagelayout('base');
$PAGE->set_title(get_string('federationreject', 'auth_apoa'));
$PAGE->set_heading($SITE->fullname);

$request = auth_apoa_get_pending_request($requestid, $secret);

if (!$request) {
    echo $OUTPUT->header();
    // Fill most of the screen so the footer is not halfway up the page.
    echo html_writer::start_div('d-flex flex-column justify-content-center py-5', ['style' => 'min-height: 60vh;']);
    echo $OUTPUT->notification(get_string('federationrejectnotfound', 'auth_apoa'), 'info');
    echo html_writer::end_div();
    echo $OUTPUT->footer();
    exit;
}

$member = core_user::get_user($request->userid, '*', MUST_EXIST);

if (data_submitted() && confirm_sesskey()) {
    reject_membership_category($requestid, $secret);
    echo $OUTPUT->header();
    // Fill most of the screen so the footer is not halfway up the page.
    echo html_writer::start_div('d-flex flex-column justify-content-center py-5', ['style' => 'min-height: 60vh;']);
    echo $OUTPUT->notification(get_string('federationrejected', 'auth_apoa', fullname($member)), 'success');
    echo html_writer::end_div();
    echo $OUTPUT->footer();
    exit;
}

// Work out the association's display name from the request.
$federationname = $request->extradata;
foreach (auth_apoa_federation_types() as $type => $info) {
    if ($info['category'] === $request->newcategory) {
        $federationname = get_auth_plugin('apoa')->get_federation_name(auth_apoa_federation_key($request->extradata), $type);
        break;
    }
}

$a = (object)['fullname' => s(fullname($member)), 'federationname' => s($federationname)];
$rejectbutton = new single_button(new moodle_url($url, ['sesskey' => sesskey()]),
    get_string('federationemailrejectbutton', 'auth_apoa'), 'post', single_button::BUTTON_DANGER);

echo $OUTPUT->header();

// Fill most of the screen so the footer is not halfway up the page.

echo html_writer::start_div('d-flex flex-column justify-content-center py-5', ['style' => 'min-height: 60vh;']);
echo $OUTPUT->heading(get_string('federationreject', 'auth_apoa'));
echo html_writer::div(format_text(get_string('federationrejectconfirm', 'auth_apoa', $a), FORMAT_MOODLE), 'mb-3');
echo $OUTPUT->render($rejectbutton);
echo html_writer::end_div();
echo $OUTPUT->footer();
