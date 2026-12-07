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
 * Read-only view of a user's APOA membership preferences.
 *
 * Users see their own; anyone who can edit the user's profile (e.g. admins) can view another user's.
 *
 * @package    auth_apoa
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once(__DIR__ . '/../../config.php');
require_once(__DIR__ . '/lib.php');

$userid = optional_param('id', 0, PARAM_INT);

require_login(null, false);
if (isguestuser()) {
    throw new \moodle_exception('noguest');
}

if (!$userid) {
    $userid = $USER->id;
}
$user = core_user::get_user($userid, '*', MUST_EXIST);
$usercontext = \context_user::instance($user->id);
if ($user->id != $USER->id) {
    require_capability('moodle/user:editprofile', $usercontext);
}

$PAGE->set_context($usercontext);
$PAGE->set_url(new moodle_url('/auth/apoa/preferences.php', $user->id != $USER->id ? ['id' => $user->id] : []));
$PAGE->set_pagelayout('admin');

$preferencesurl = new moodle_url('/user/preferences.php', $user->id != $USER->id ? ['userid' => $user->id] : []);
$title = get_string('apoapreferences', 'auth_apoa');

// Which best describes you?
$categorypreference = get_user_preferences('auth_apoa_category_preference', null, $user);
if ($categorypreference && ($key = array_search($categorypreference, PREFERABLE_MEMBERSHIP_CATEGORIES)) !== false) {
    $categoryvalue = get_string('categorypreference_' . $key, 'auth_apoa');
} else {
    $categoryvalue = $categorypreference ? s($categorypreference) : get_string('preferencenotset', 'auth_apoa');
}

// Consent to share their name with their national association (value is the time it was given).
$consent = get_user_preferences('auth_apoa_federation_consent', null, $user);
$consentvalue = $consent
    ? get_string('federationconsentgiven', 'auth_apoa', userdate($consent))
    : get_string('federationconsentnotgiven', 'auth_apoa');

$table = new html_table();
$table->attributes['class'] = 'generaltable';
$table->data = [
    [get_string('categorypreference', 'auth_apoa'), $categoryvalue],
    [get_string('federationconsentpreference', 'auth_apoa'), $consentvalue],
];

$PAGE->set_title($title);
$PAGE->set_heading(fullname($user));
$PAGE->navbar->add(get_string('preferences'), $preferencesurl);
$PAGE->navbar->add($title);

echo $OUTPUT->header();
echo $OUTPUT->heading($title);
echo html_writer::tag('p', get_string('apoapreferences_desc', 'auth_apoa'));
echo html_writer::table($table);
echo $OUTPUT->single_button($preferencesurl, get_string('back'), 'get');
echo $OUTPUT->footer();
