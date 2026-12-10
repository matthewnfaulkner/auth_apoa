<?php
// This file is part of Moodle - https://moodle.org/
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
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

/**
 * Authentication class for apoa is defined here.
 *
 * @package     auth_apoa
 * @copyright   2022 Matthew<you@example.com>
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

require_once($CFG->dirroot . '/message/lib.php');
require_once($CFG->dirroot. '/user/profile/lib.php');

define('MEMBERSHIP_APPROVED', 2);
define('MEMBERSHIP_DENIED', 0);
define('MEMBERSHIP_AMENDED', 1);

define('FEDERATION_ACTIVE', 0);
define('FEDERATION_LAPSED', 1);
define('FEDERATION_INACTIVE', 2);

/**
 * Federation types. Both work the same way; they differ only in the membership category,
 * the profile field holding the organisation, the prefix of their settings and their cohort.
 *
 * Settings are auth_apoa/<prefix><setting><key>, e.g. federationemailaustralia or
 * affiliatefederationemailfemecot, where <key> is the formatted option (see auth_apoa_federation_key()).
 *
 * @return array type => [category, profilefield, prefix, cohortid]
 */
function auth_apoa_federation_types() {
    return [
        'federation' => [
            'category' => 'Federation Fellow',
            'profilefield' => 'federation',
            'prefix' => 'federation',
            'cohortid' => 22,
        ],
        'affiliatefederation' => [
            'category' => 'Affiliate Federation Fellow',
            'profilefield' => 'association',
            'prefix' => 'affiliatefederation',
            'cohortid' => 29,
        ],
    ];
}

/**
 * Default membership number codes for federations (ISO country codes), by federation key.
 * Used as setting defaults; each can be changed on the Federation settings page.
 *
 * @return string[]
 */
function auth_apoa_default_federation_codes() {
    return [
        'australia' => 'AU', 'bangladesh' => 'BD', 'brunei' => 'BN', 'cambodia' => 'KH', 'china' => 'CN',
        'hongkong' => 'HK', 'india' => 'IN', 'indonesia' => 'ID', 'japan' => 'JP', 'kazakhstan' => 'KZ',
        'korea' => 'KR', 'malaysia' => 'MY', 'myanmar' => 'MM', 'nepal' => 'NP', 'newzealand' => 'NZ',
        'oman' => 'OM', 'pakistan' => 'PK', 'philippines' => 'PH', 'saudiarabia' => 'SA', 'singapore' => 'SG',
        'srilanka' => 'LK', 'taiwan' => 'TW', 'thailand' => 'TH', 'trkiye' => 'TR', 'uae' => 'AE',
        'vietnam' => 'VN',
    ];
}

/**
 * Code added after the membership number prefix for federation and affiliate federation members,
 * e.g. "AU" so FM becomes FMAU. Empty for other categories or when no code is set.
 *
 * @param int $userid
 * @param string|null $category membership category; looked up from the profile if null
 * @return string
 */
function auth_apoa_membership_number_code($userid, $category = null) {
    global $CFG;
    require_once($CFG->dirroot . '/user/profile/lib.php');

    $profile = profile_user_record($userid, false);
    if ($category === null) {
        $category = $profile->membership_category ?? '';
    }
    foreach (auth_apoa_federation_types() as $typeinfo) {
        if ($category == $typeinfo['category']) {
            $key = auth_apoa_federation_key($profile->{$typeinfo['profilefield']} ?? '');
            if ($key === '') {
                return '';
            }
            return strtoupper(trim((string)get_config('auth_apoa', $typeinfo['prefix'] . 'code' . $key)));
        }
    }
    return '';
}

/**
 * Settings key for a federation option, e.g. "Hong Kong" => "hongkong".
 *
 * @param string $option
 * @return string
 */
function auth_apoa_federation_key($option) {
    return strtolower(preg_replace('/[^A-Za-z]/', '', (string)$option));
}

/**
 * The organisations of a federation type, from its profile field menu options.
 *
 * @param string $type key of auth_apoa_federation_types()
 * @return string[] key => option
 */
function auth_apoa_federation_options($type) {
    global $DB;

    $types = auth_apoa_federation_types();
    $options = [];
    $field = $DB->get_record('user_info_field', ['shortname' => $types[$type]['profilefield']], 'param1');
    if ($field) {
        foreach (explode("\n", $field->param1) as $option) {
            $option = trim($option);
            if ($option === '' || $option === 'None') {
                continue;
            }
            $options[auth_apoa_federation_key($option)] = $option;
        }
    }
    return $options;
}

// Categories a user can choose as their preference when purchasing a subscription.
define('PREFERABLE_MEMBERSHIP_CATEGORIES', array(
    'fellow' => 'Fellow',
    'seniorfellow' => 'Senior Fellow',
    'associatefellow' => 'Associate Fellow',
    'affiliatefellow' => 'Affiliate Fellow',
));
use core\event\notification_sent;
use core_course\task\content_notification_task;
use \core_message\api as api;
use core_message\output\preferences\notification_list;
use \moodle_url as moodle_url;
use \core_user as core_user;
use PHP_CodeSniffer\Reports\Notifysend;

function is_federation_pending(){
    global $USER;

    $cache = \cache::make('auth_apoa', 'is_federation_pending_cache');
    
    $cachekey = "u_$USER->id";
    if ($data = $cache->get($cachekey)){
        return $data['federation_pending'];
    }
    else{
        if($profile = profile_user_record($USER->id)){
            $federationpending = $profile->federation_pending == 1 ? True : False;
            if($federationpending){
                $cache->set($cachekey, array('federation_pending' => $federationpending));
            }
            return $federationpending;
        }
        
    }
}

function is_membership_category_approved(){
    global $USER;

    $cache = \cache::make('auth_apoa', 'membership_category_approved_cache');

    $cachekey = "u_$USER->id";
    if ($data = $cache->get($cachekey)){
        return $data;
    }
    else{
        if($profile = profile_user_record($USER->id)){
            $membership_category_approved = $profile->membership_category_approved;
            $membership_category = $profile->membership_category;
            $federation = $profile->federation;
            $membershipfields = array('membership_category_approved' => $membership_category_approved,
                    'membership_category' => $membership_category,
                    'federation' => $federation,
                    'association' => $profile->association ?? '');
            $cache->set($cachekey, $membershipfields);
            return $membershipfields;
        }
        
    }
}

function country_to_federation($country){
    $mapping = array('australia' => 'Australia',
        'bangladesh' => 'Bangladesh',
        'brunei' => 'Brunei',
        'cambodia' => 'Cambodia',
        'china' => 'China',
        'hongkong' => 'HongKong',
        'india' => 'India',
        'indonesia' => 'Indonesia',
        'japan' => 'Japan',
        'korea' => 'Korea',
        'malaysia' => 'Malaysia',
        'myanmar' => 'Myanmar',
        'nepal' => 'Nepal',
        'newzealand' => 'New Zealand',
        'oman' => 'Oman',
        'pioa' => 'Pacific Islands',
        'pakistan' => 'Pakistan',
        'philippines' => 'Philippines',
        'saudiarabia' => 'SaudiArabia',
        'singapore' => 'Singapore',
        'srilanka' => 'SriLanka',
        'taiwan' => 'Taiwan',
        'thailand' => 'Thailand',
        'türkiye' => 'türkiye',
        'uae' => 'UAE',
        'vietnam' => 'Vietnam');

    return $mapping[$country];
}

function send_welcome_message($to){
    global $CFG;

    $supportuser = core_user::get_support_user();
    $supportlink = new moodle_url($CFG->wwwroot . '/user/contactsitesupport.php');
    $message = get_string('welcomemessage', 'auth_apoa', ['firstname' => $to->firstname, 'supportlink' => $supportlink->out()]);
    api::add_contact($to->id, $supportuser->id);
    $conversation = api::create_conversation(
        api::MESSAGE_CONVERSATION_TYPE_INDIVIDUAL,
        [
            $supportuser->id,
            $to->id
        ]
    );

    api::set_favourite_conversation($conversation->id, $to->id);
    message_post_message($supportuser, $to, $message, FORMAT_HTML);
}


function auth_apoa_user_created($event){
    return;
    $data = $event->get_data();
    $userid = $data['relateduserid'];
    $user = core_user::get_user($userid);
    send_welcome_message($user);
}

function validate_existing_email($email, $path){
    global $DB;

    if($path == 1){
        if($authrecord =  $DB->get_record('auth_apoa', array('email' => $email))){
                if($authrecord->membership_category == 'Federation' || $authrecord->membership_category == 'Federation Fellow'){
                    if(country_to_federation($authrecord->country)){
                        $authrecord->membership_category = 'Federation Fellow';
                    }
                    else{
                        $authrecord->membership_category = 'Affiliate Federation Fellow';
                    }
                }
                if($authrecord->membership_category == 'Paramedical / Affiliate Member'){
                    $authrecord->membership_category = 'Affiliate Member';
                }
                return $authrecord;
            };
    }
    if($path == 2) {
        if($authrecord =  $DB->get_record('auth_apoa_federation_members', array('email' => $email))){
            $authrecord->membership_category = 'Federation Fellow';
            $authrecord->country = $authrecord->federation;
            $authrecord->id = 0;
            return $authrecord;
        };
    }
    return false;
}

function membership_category_class($membership_category){

    $cleancategory = str_replace(' ', '', strtolower($membership_category));

    $classname = "auth_apoa\\membershipcategory\\$cleancategory";

    if(class_exists($classname)){
        return new $classname();
    }else{
        return new \auth_apoa\membershipcategory\noapprovalrequired($membership_category);
    }

    return false;
}


/**
 * Add nodes to myprofile page.
 *
 * @param \core_user\output\myprofile\tree $tree Tree object
 * @param stdClass $user user object
 * @param bool $iscurrentuser
 * @param stdClass $course Course object
 * @return bool
 */
function auth_apoa_myprofile_navigation(core_user\output\myprofile\tree $tree, $user, $iscurrentuser, $course) {
    global $USER;

    if($USER->id != $user->id){
        return;
    }
    $params = [
        'userid' => $user->id
    ];
    if ($course) {
        $params['course'] = $course->id;
    }
    $url = new moodle_url('/auth/apoa/updatemembershipcategory.php', $params);
    $node = new core_user\output\myprofile\node('contact', 'changemembershipcategory',
        get_string('changemembershipcategory', 'auth_apoa'), null, $url);
    $tree->add_node($node);
}

function update_membership_category($formdata){
    profile_save_data($formdata);
}

function get_active_approval_requests($userid){
    global $DB;

    return $DB->get_records('auth_apoa_membershipchanges', array('userid' => $userid, 'approved' => null), 'timecreated DESC', '*');
}

function get_approval_requests($userid){
    global $DB;

    return $DB->get_records('auth_apoa_membershipchanges', array('userid' => $userid), 'approved DESC, timecreated DESC', '*');
}

function approve_membership_category($requestid, $secret){
    global $DB;

    if($requestrecord = $DB->get_record('auth_apoa_membershipchanges', array('id' => $requestid, 'secret' => $secret, 'approved' => null))){
        $user = \core_user::get_user($requestrecord->userid);
        $user->profile_field_membership_category_approved = 1;
        profile_save_data($user);   
        $requestrecord->approved = 1;
        $DB->update_record('auth_apoa_membershipchanges', $requestrecord);
        auth_apoa_notify_membership_category_processed($user->id,
            ['category' => $requestrecord->newcategory], MEMBERSHIP_APPROVED);
        return $user->id;
    }
    return 0;
}

/**
 * Get a pending membership change request by id and secret, as used in the national association's email links.
 *
 * @param int $requestid
 * @param string $secret
 * @return stdClass|false
 */
function auth_apoa_get_pending_request($requestid, $secret) {
    global $DB;

    if (empty($requestid) || empty($secret)) {
        return false;
    }
    return $DB->get_record('auth_apoa_membershipchanges',
        ['id' => $requestid, 'secret' => $secret, 'approved' => null]);
}

/**
 * Reject a pending membership change request from the national association's email link.
 *
 * Does the same as denying it on the membership change requests page: the member's previous
 * category is restored and they are notified.
 *
 * @param int $requestid
 * @param string $secret
 * @return int the member's user id, or 0 if there is no such pending request
 */
function reject_membership_category($requestid, $secret) {
    global $DB;

    if (!$request = auth_apoa_get_pending_request($requestid, $secret)) {
        return 0;
    }

    $reason = get_string('federationrejectedreason', 'auth_apoa');

    $user = get_complete_user_data('id', $request->userid);
    $user->profile_field_membership_category          = $request->previouscategory;
    $user->profile_field_membership_category_approved = $request->previouslyapproved;
    profile_save_data($user);

    $request->approved = 0;
    $request->amendmentcomments = get_string('federationrejectedcomment', 'auth_apoa');
    $DB->update_record('auth_apoa_membershipchanges', $request);

    auth_apoa_notify_membership_category_processed($user->id, [
        'category' => $request->newcategory,
        'oldcategory' => $request->previouscategory,
        'reason' => $reason,
    ], MEMBERSHIP_DENIED);

    return $user->id;
}

/**
 * Notify membership approvers that a new approval request is waiting.
 *
 * Recipients are users with tool/apoausers:approvemembershipchanges in the system context;
 * if nobody has it, site admins are notified instead.
 *
 * @param stdClass $user the member who made the request
 * @param stdClass $request the auth_apoa_membershipchanges record
 * @param bool $federationemailed whether the national association was emailed to confirm
 * @return void
 */
function auth_apoa_notify_new_approval_request($user, $request, $federationemailed = false) {
    $capability = 'tool/apoausers:approvemembershipchanges';
    $recipients = [];
    if (get_capability_info($capability)) {
        $recipients = get_users_by_capability(context_system::instance(), $capability, 'u.*');
    }
    if (empty($recipients)) {
        $recipients = get_admins();
    }

    $url = new moodle_url('/admin/tool/apoausers/membershipcategoryrequests.php');
    $a = new stdClass();
    $a->fullname = fullname($user);
    $a->email = $user->email;
    $a->category = $request->newcategory;
    $a->extradata = $request->extradata ?? '';
    if (!empty($request->amendmentcomments)) {
        $a->status = $request->amendmentcomments;
    } else {
        $a->status = $federationemailed
            ? get_string('pendingfederationapproval', 'auth_apoa')
            : get_string('pendingapoaapproval', 'auth_apoa');
    }
    $a->url = $url->out(false);

    foreach ($recipients as $recipient) {
        $message = new \core\message\message();
        $message->courseid          = SITEID;
        $message->component         = 'auth_apoa';
        $message->name              = 'new_approval_request';
        $message->userfrom          = core_user::get_noreply_user();
        $message->userto            = $recipient;
        $message->subject           = get_string('newapprovalrequestsubject', 'auth_apoa', $a);
        $message->fullmessagehtml   = get_string('newapprovalrequestbody', 'auth_apoa', $a);
        $message->fullmessage       = html_to_text($message->fullmessagehtml);
        $message->fullmessageformat = FORMAT_HTML;
        $message->smallmessage      = $message->subject;
        $message->notification      = 1;
        $message->contexturl        = $a->url;
        $message->contexturlname    = get_string('membershipchangerequests', 'auth_apoa');
        message_send($message);
    }
}

/**
 * Send a message from one user to another. Will be delivered according to the message recipients messaging preferences
 *
 * @param object $userfrom the message sender
 * @param object $userto the message recipient
 * @param string $message the message
 * @param int $format message format such as FORMAT_PLAIN or FORMAT_HTML
 * @return int|false the ID of the new message or false
 */
function auth_apoa_notify_membership_category_processed($userto, $resultdata, $result) {
    global $PAGE;

    $eventdata = new \core\message\message();
    $eventdata->courseid         = 1;
    $eventdata->component        = 'auth_apoa';
    $eventdata->name             = 'membership_change_notification';
    // Callers pass a user id; message_send() accepts either, but we need the record for the user's language below.
    if (!is_object($userto)) {
        $userto = core_user::get_user($userto, '*', MUST_EXIST);
    }
    $eventdata->userto           = $userto;
    $eventdata->userfrom         = core_user::get_support_user();
    $message = '';

    $resulttostring = (object)$resultdata;
    $resulttostring->profileurl = (new moodle_url('/user/profile.php', ['id' => $userto->id]))->out(false);
    $resulttostring->updateurl = (new moodle_url('/auth/apoa/updatemembershipcategory.php'))->out(false);
    
    switch($result){
        case MEMBERSHIP_DENIED:
            $eventdata->subject = get_string('membershipcategorydeniedsubject', 'auth_apoa');
            $message = get_string('membershipcategorydenied', 'auth_apoa', $resulttostring);
            break;
        case MEMBERSHIP_APPROVED:
            $eventdata->subject = get_string('membershipcategoryapprovedsubject', 'auth_apoa');
            $message = get_string('membershipcategoryapproved', 'auth_apoa', $resulttostring);
            break;
        case MEMBERSHIP_AMENDED:
            $eventdata->subject = get_string('membershipcategoryamendedsubject', 'auth_apoa');
            $message = get_string('membershipcategoryamended', 'auth_apoa', $resulttostring);
            break;
        default:
            throw new \moodle_exception('invalidcategoryprocess', 'auth_apoa');
    }

    $format = FORMAT_HTML;
    if ($format == FORMAT_HTML) {
        $eventdata->fullmessagehtml  = $message;
        //some message processors may revert to sending plain text even if html is supplied
        //so we keep both plain and html versions if we're intending to send html
        $eventdata->fullmessage = html_to_text($eventdata->fullmessagehtml);
    } else {
        $eventdata->fullmessage      = $message;
        $eventdata->fullmessagehtml  = '';
    }

    $eventdata->fullmessageformat = $format;
    $eventdata->smallmessage     = $message;//store the message unfiltered. Clean up on output.
    $eventdata->timecreated     = time();
    $eventdata->notification    = 1;
    // User image.e.
    $eventdata->customdata = [
        'actionbuttons' => [
            'send' => get_string_manager()->get_string('send', 'message', null, $eventdata->userto->lang),
        ],
    ];
    return message_send($eventdata);
}





function send_accept_trigger(){


    global $CFG;
    $email = optional_param('email', '', PARAM_EMAIL);
    $method = optional_param('method', 'decline', PARAM_ALPHA);
    $category = optional_param('category', 'all', PARAM_ALPHA);
    $fromsender = optional_param('fromsender', TRUE, PARAM_BOOL);


    if(!$email) {
        return;
    }

    if($method == "accept"){
        $accpetedevent =  auth_apoa\event\auth_apoa_invite_accepted::create(array(
            'context' => \context_system::instance(),
            'other' => array('email' => $email, 'category' => $category, 'fromsender' => $fromsender)
        ));

        $accpetedevent->trigger();
    }

    if($fromsender){
        return;
    }

    $apiUrl = 'https://script.google.com/macros/s/AKfycbwC_N2685Gq3tSAczXNfl-CavOajaLiDZPHJmaj9dMAVVZemlNY44KbejSP6ybZZsVUGw/exec?token=AKfycbwjvoPMS7phLJxkqWs5E7IWIMa71nL3Mv1g3F7tb_v58SqPRsJLxVVWdtt8yfpXAz0UZw&method=' . $method;

    $token = "AKfycbwjvoPMS7phLJxkqWs5E7IWIMa71nL3Mv1g3F7tb_v58SqPRsJLxVVWdtt8yfpXAz0UZw";    

    $data = array('method' => $method, 'email' => $email, 'token' => $token);

    $json = json_encode($data);

    $apiHeaders = [
        'Accept: application/json',
    ];

        $options = [
            'http' => [
                'header' => implode("\r\n", $apiHeaders),
                'method' => 'POST',
                'content' => $json
            ],
        ];

        $context = stream_context_create($options);

        $response = file_get_contents($apiUrl, false, $context);

        if ($response === false) {
            // Handle error, e.g., connection error or invalid response
            return false;
        } else {
            // Process the API response
            $response = json_decode($response, true);
            return $response['data'];
        }
    
}

/**
 * Set the current user up as a (affiliate) federation member and create their approval request.
 *
 * The request auto-approves if they are on the federation members list; otherwise it is left
 * pending and the organisation's contact (and the copy address) is emailed if one is set.
 *
 * @param string $type key of auth_apoa_federation_types()
 * @param string $value the organisation chosen (profile field option)
 * @param bool $consent whether they consented to their name being shared
 */
function auth_apoa_join_federation($type, $value, $consent) {
    global $USER;

    $types = auth_apoa_federation_types();
    $category = $types[$type]['category'];
    $profilefield = $types[$type]['profilefield'];

    $previous = profile_user_record($USER->id, false);

    profile_save_custom_fields($USER->id, array(
        'membership_category' => $category,
        $profilefield => $value,
        'membership_category_approved' => 0,
        'membership_expires' => 0
    ));

    // Record consent to share their name with the national association (time given).
    if ($consent) {
        set_user_preference('auth_apoa_federation_consent', time());
    }

    $request = new stdClass();
    $request->{'profile_field_' . $profilefield} = $value;
    $request->previouscategory = $previous->membership_category ?? null;
    $request->previouslyapproved = $previous->membership_category_approved ?? 0;
    $categoryclass = membership_category_class($category);
    if ($categoryclass->add_approval_request($request, $USER)) {
        profile_save_custom_fields($USER->id, array('membership_category_approved' => 1));
    }
}

function process_subscriptions_form_1($formdata) {

    global $USER;

    if($formdata->alternative_membership) {
        if($formdata->alternative_membership_option == 'federation'){
            if($value = $formdata->alternative_membership_federation) {
                auth_apoa_join_federation('federation', $value, !empty($formdata->federation_consent));
                return false;
            }
        }
        else if ($formdata->alternative_membership_option == 'affiliatefederation') {
            if($value = $formdata->alternative_membership_associate) {
                auth_apoa_join_federation('affiliatefederation', $value, !empty($formdata->federation_consent));
                return false;
            }
        }
    }
    else{
        if($value = $formdata->chosen_subscription){
            local_subscriptions_add_subscription_to_cart($value, $USER->id);
            return true;
        }
    }
}

/**
 * Whether the user should be asked for their category preference.
 * Everyone is asked once, including approved and migrated members, so the answer is on record
 * if their category ever needs establishing. Trainee, Honorary and Life Fellows are not asked.
 */
function auth_apoa_needs_category_preference($userid) {
    if(get_user_preferences('auth_apoa_category_preference', null, $userid)) {
        return false;
    }
    $profile = profile_user_record($userid, false);
    return !in_array($profile->membership_category ?? '', array('Trainee Fellow', 'Honorary Fellow', 'Life Fellow'));
}

function process_subscriptions_form_2($formdata) {

    global $USER;

    foreach($formdata as $key => $value) {
        if(is_numeric($key) && $value){
            local_subscriptions_add_subscription_to_cart($value, $USER->id);
        }
        
    }
}


function auth_apoa_post_forgot_password_requests($data){
    global $DB;

    if(!$email = $data->email){
        return;
    }

    $sql = 'SELECT a.id
            FROM {auth_apoa} a LEFT JOIN {user} u ON a.email = u.email
            WHERE a.email = :email AND u.email IS NULL';
            
    $params = array(
        'email' => $email
    );

    if($DB->record_exists_sql($sql, $params)) {
        if($DB->record_exists('auth_apoa', array('email' => $email))){
            $userauth = get_auth_plugin('apoa');
            if (!$userauth->can_reset_password() or !is_enabled_auth('apoa')){
                throw new \moodle_exception('cannotmailconfirm');
            }
            redirect(new moodle_url('/login/signup.php', array('path' => 1, 'email'=> $email)), get_string('forgottenpasswordemailexists', 'auth_apoa'));
        }
    }
}

function auth_apoa_update_chapter_statuses($setting) {
    global $DB;

    $allcountries = array_merge(
                get_string_manager()->get_list_of_countries(true));
    
    $configchapters = get_config('auth_apoa', 'chapters');

    $selectedcountries = array_flip(explode(",", $configchapters));

    foreach($allcountries as $key => $country) {
        $cohortexists = cohort_get_cohorts(context_system::instance()->id, 0, 25, "$country Chapter Members");

        $ischapter = array_key_exists($key, $selectedcountries);
        if($ischapter && $cohortexists['totalcohorts'] === 0){
            //cohort should exist but doesnt
            $cohort = new stdClass();
            $cohort->name = "$country Chapter Members";
            $cohort->idnumber = "$country Chapter Members";
            $cohort->contextid = 1;
            $cohort->visible = 1;
            $cohort->description = get_string('chaptercohortdescription', 'auth_apoa', $country);
            $cohort->descriptionformat = 1;
            $cohortid = cohort_add_cohort($cohort);

            $ruledata = new stdClass();
            $ruledata->id = 0;
            $ruledata->name = "$country Chapter Members";
            $ruledata->description = "";
            $ruledata->cohortid = $cohortid;
            $ruledata->conditionjson = create_chapter_dynamic_cohort_rules($key);
            $ruledata->isconditionschanged = 1;
            $ruledata->bulkprocessing = 1;
            $ruledata->realtime = 0;
            $ruledata->operator = 0;
            
            if($rule = \tool_dynamic_cohorts\rule_manager::process_form($ruledata)){
                if($rule->is_broken(true)) {
                    $rule->set('enabled', 1);
                    $rule->save();
                }
            }
        }
        else if (!$ischapter && $cohortexists['totalcohorts'] > 0) {
            //cohort should not exist
            if($cohortexists['totalcohorts'] > 1){
                throw new moodle_exception('More than one matching chapter cohort');
            }
            $cohort = reset($cohortexists['cohorts']);
            $rules = $DB->get_records('tool_dynamic_cohorts', array('cohortid' => $cohort->id));
            foreach($rules as $rule) {
                $rule = new \tool_dynamic_cohorts\rule($rule->id, $rule);
                \tool_dynamic_cohorts\rule_manager::delete_rule($rule);
            }
            \tool_dynamic_cohorts\cohort_manager::unmanage_cohort($cohort->id);
            cohort_delete_cohort($cohort);
        }
    }
}

function create_chapter_dynamic_cohort_rules($country) {
    // Create the first condition object
    $condition1 = new stdClass();
    $condition1->id = 0;
    $condition1->sortorder = 0;
    $condition1->classname = "tool_dynamic_cohorts\\local\\tool_dynamic_cohorts\\condition\\user_profile";

    // Config data for condition 1
    $configdata1 = new stdClass();
    $configdata1->profilefield = "country";
    $configdata1->country_operator = "3";
    $configdata1->country_value = $country;
    $condition1->configdata = json_encode($configdata1);

    $condition1->description = get_string(
        'condition:profile_field_description', 
        'tool_dynamic_cohort', 
        array(
            'field' => 'Country',
            'fieldoperator' => 'is equal to',
            'fieldvalue' => $country
        ));
    $condition1->name = get_string('condition:user_profile', 'tool_dynamic_cohorts');


    // Create the second condition object
    $condition2 = new stdClass();
    $condition2->id = 0;
    $condition2->sortorder = 1;
    $condition2->classname = "tool_dynamic_cohorts\\local\\tool_dynamic_cohorts\\condition\\user_custom_profile";

    // Config data for condition 2
    $configdata2 = new stdClass();
    $configdata2->profilefield = "profile_field_membership_category";
    $configdata2->profile_field_membership_category_operator = "8";
    $configdata2->profile_field_membership_category_value = "Federation Fellow";
    $configdata2->profile_field_membership_category_approved_operator = "3";
    $configdata2->profile_field_membership_category_approved_value = "0";
    $configdata2->include_missing_data = 0;
    $condition2->configdata = json_encode($configdata2);

    $condition2->description = get_string(
        'condition:profile_field_description', 
        'tool_dynamic_cohort', 
        array(
            'field' => 'Membership Category',
            'fieldoperator' => 'not equal to',
            'fieldvalue' => 'Federation Fellow'
        ));

    $condition2->name = get_string('condition:user_custom_profile', 'tool_dynamic_cohorts');

    // Create the second condition object
    $condition3 = new stdClass();
    $condition3->id = 0;
    $condition3->sortorder = 1;
    $condition3->classname = "tool_dynamic_cohorts\\local\\tool_dynamic_cohorts\\condition\\user_custom_profile";

    // Config data for condition 2
    $configdata3= new stdClass();
    $configdata3->profilefield = "profile_field_membership_category";
    $configdata3->profile_field_membership_category_operator = "8";
    $configdata3->profile_field_membership_category_value = "Affiliate Federation Fellow";
    $configdata3->profile_field_membership_category_approved_operator = "3";
    $configdata3->profile_field_membership_category_approved_value = "0";
    $configdata3->include_missing_data = 0;
    $condition3->configdata = json_encode($configdata3);

     $condition3->description = get_string(
        'condition:profile_field_description', 
        'tool_dynamic_cohort', 
        array(
            'field' => 'Membership Category',
            'fieldoperator' => 'not equal to',
            'fieldvalue' => 'Affiliate Federation Fellow'
        ));

    $condition3->name = get_string('condition:user_custom_profile', 'tool_dynamic_cohorts');


    // Create the fourth condition object
    $condition4 = new stdClass();
    $condition4->id = 0;
    $condition4->sortorder = 3;
    $condition4->classname = "tool_dynamic_cohorts\\local\\tool_dynamic_cohorts\\condition\\user_custom_profile";

    // Config data for condition 2
    $configdata4= new stdClass();
    $configdata4->profilefield = "profile_field_membership_category_approved";
    $configdata4->profile_field_membership_category_approved_operator = "3";
    $configdata4->profile_field_membership_category_approved_value = "1";
    $configdata4->include_missing_data = 0;
    $condition4->configdata = json_encode($configdata4);

     $condition4->description = get_string(
        'condition:profile_field_description', 
        'tool_dynamic_cohort', 
        array(
            'field' => 'Membership Category Approved',
            'fieldoperator' => 'is equal to',
            'fieldvalue' => 'Yes'
        ));

    $condition4->name = get_string('condition:user_custom_profile', 'tool_dynamic_cohorts');

    // Create the fourth condition object
    $condition5 = new stdClass();
    $condition5->id = 0;
    $condition5->sortorder = 3;
    $condition5->classname = "tool_dynamic_cohorts\\local\\tool_dynamic_cohorts\\condition\\user_custom_profile";

    // Config data for condition 2
    $configdata5= new stdClass();
    $configdata5->profilefield = "profile_field_hasactivesubscription";
    $configdata5->profile_field_hasactivesubscription_operator = "3";
    $configdata5->profile_field_hasactivesubscription_value = "1";
    $configdata5->include_missing_data = 0;
    $condition5->configdata = json_encode($configdata5);

     $condition5->description = get_string(
        'condition:profile_field_description', 
        'tool_dynamic_cohort', 
        array(
            'field' => 'Has Active Subscription',
            'fieldoperator' => 'is equal to',
            'fieldvalue' => 'Yes'
        ));

    $condition5->name = get_string('condition:user_custom_profile', 'tool_dynamic_cohorts');

    // Create an array of all conditions
    $conditions = [$condition1, $condition2, $condition3, $condition4, $condition5];

    // Convert to JSON
    $json = json_encode($conditions, JSON_UNESCAPED_SLASHES);

    return $json;
}


function auth_apoa_update_federation_statuses($setting) {
    $key = str_replace('s_auth_apoa_federationstatus', '', $setting);
    auth_apoa_update_federation_cohort_rules('federation', $key);
}

/**
 * Status setting callback for affiliate federations.
 *
 * @param string $setting full setting name, s_auth_apoa_affiliatefederationstatus<key>
 */
function auth_apoa_update_affiliate_federation_statuses($setting) {
    $key = str_replace('s_auth_apoa_affiliatefederationstatus', '', $setting);
    auth_apoa_update_federation_cohort_rules('affiliatefederation', $key);
}

/**
 * Add or remove the profile cohort rules for one (affiliate) federation, following its status:
 * active/lapsed members are added to the type's cohort, an inactive organisation's rules are removed.
 *
 * @param string $type key of auth_apoa_federation_types()
 * @param string $key formatted organisation key
 */
function auth_apoa_update_federation_cohort_rules($type, $key) {
    global $DB;

    $types = auth_apoa_federation_types();
    $typeinfo = $types[$type];

    $status = get_config('auth_apoa', $typeinfo['prefix'] . 'status' . $key);
    if ($type == 'federation') {
        $federation = country_to_federation($key);
    } else {
        $federation = auth_apoa_federation_options($type)[$key] ?? '';
    }

    if(!$federation) {
        return;
    }

    $lastruleorder = $DB->get_record_sql("SELECT MAX(sortorder) as total FROM {local_profilecohort}");
    $totalrules = $lastruleorder->total;

    $federationfield = profile_get_custom_field_data_by_shortname($typeinfo['profilefield']);
    $categoryfield =   profile_get_custom_field_data_by_shortname('membership_category');
    $approvedfield =   profile_get_custom_field_data_by_shortname('membership_category_approved');

    $matchvalue = $DB->sql_compare_text('matchvalue');
    $matchvalueplaceholder = $DB->sql_compare_text(':matchvalue');

    $rulessql = "SELECT * FROM {local_profilecohort} WHERE {$matchvalue} = {$matchvalueplaceholder} AND 
            fieldid = :fieldid";
    $rulesparams = [
        'matchvalue' => $federation,
        'fieldid' => $federationfield->id
    ];

    if($rule = $DB->get_record_sql($rulessql, $rulesparams)){
        if($status == FEDERATION_INACTIVE) {
            $getnextrules = "SELECT * FROM {local_profilecohort} lcp
                            WHERE (lcp.sortorder = :sortone AND lcp.fieldid = :categoryid AND lcp.andnextrule =1) OR
                            (lcp.sortorder = :sorttwo AND lcp.fieldid = :approvedid AND lcp.andnextrule = 0)
                            ORDER BY lcp.sortorder";
            $params = [
                'sortone' => $rule->sortorder+1,
                'categoryid' => $categoryfield->id,
                'sorttwo' => $rule->sortorder+2,
                'approvedid' => $approvedfield->id,
            ];
            if($nextrules = $DB->get_records_sql($getnextrules, $params)){
                if(count($nextrules) == 2 && $status = FEDERATION_INACTIVE){
                    $ids = array_merge([$rule->id], array_keys($nextrules));
                    $DB->delete_records_list('local_profilecohort', 'id', $ids);
                }
            }
        }
    }else{
        if($status == FEDERATION_ACTIVE || $status == FEDERATION_LAPSED){
                
            $ruleone = new stdClass();
            $ruleone->fieldid = $federationfield->id;
            $ruleone->matchtype = NULL;
            $ruleone->matchvalue = $federation;
            $ruleone->value = $typeinfo['cohortid'];
            $ruleone->sortorder = $totalrules+1;    
            $ruleone->andnextrule = 1;

            $ruletwo = new stdClass();
            $ruletwo->fieldid = $categoryfield->id;
            $ruletwo->matchtype = NULL;
            $ruletwo->matchvalue = $typeinfo['category'];
            $ruletwo->value = $typeinfo['cohortid'];
            $ruletwo->sortorder = $totalrules+2;
            $ruletwo->andnextrule = 1;

            $rulethree = new stdClass();
            $rulethree->fieldid = $approvedfield->id;
            $rulethree->matchtype = NULL;
            $rulethree->matchvalue = 1;
            $rulethree->value = $typeinfo['cohortid'];
            $rulethree->sortorder = $totalrules+3;
            $rulethree->andnextrule = 0;
            $DB->insert_records('local_profilecohort', [$ruleone, $ruletwo, $rulethree]);
        }
    }

}

function auth_apoa_clear_apoa_notification_preferences($cutoff) {
    global $DB;

    $select = 'name = ? AND value < ?';

    foreach(auth_apoa_user_preferences() as $preference => $config){
        $DB->delete_records_select("user_preferences", $select, [$preference, $cutoff]);
    }
}

function auth_apoa_display_notification_before_main(){
    $preference = 'auth_apoa_user_notapproved';

    if(get_user_preferences($preference)){
        return;
    }

    $membershipfields = is_membership_category_approved();
    
    // Federation and affiliate federation members: banner depends on their organisation's status.
    $federationtype = null;
    foreach (auth_apoa_federation_types() as $typeinfo) {
        if ($membershipfields['membership_category'] == $typeinfo['category']) {
            $federationtype = $typeinfo;
        }
    }
    if($federationtype){
        $prefix = $federationtype['prefix'];
        $federation = auth_apoa_federation_key($membershipfields[$federationtype['profilefield']] ?? '');
        if($status = get_config('auth_apoa', "{$prefix}status$federation")){
            $notification = format_text(get_config('auth_apoa', "{$prefix}notification$federation"));
            switch ($status) {
                case FEDERATION_ACTIVE:
                    if($membershipfields['membership_category_approved']){
                        $message = get_string('federationpending', 'auth_apoa');
                        return [$message, $preference];
                    }
                    break;
                case FEDERATION_LAPSED:
                    if($membershipfields['membership_category_approved']){
                        $message = get_string('federationlapsed', 'auth_apoa', $notification);
                        return [$message, $preference];
                    }
                    break;
                case FEDERATION_INACTIVE:
                    $message = get_string('federationexpired', 'auth_apoa', $notification);
                    return [$message, $preference];
                default:
                    break;
            }
            
        }
    }

    if(!$membershipfields['membership_category_approved']){
        if($membershipfields['membership_category'] == "No Membership"){
            $message = get_string('nomembershippending', 'auth_apoa');
        }
        else{
            $message = get_string('membershipcategoryapprovalpending', 'auth_apoa', $membershipfields['membership_category']);
        }
    return [$message, $preference];
    }
    else{

    }
}

function auth_apoa_user_preferences(){
    return ['auth_apoa_user_notapproved'=> [
                'type' =>   PARAM_INT,
                'null' => NULL_ALLOWED,
                'default' => 0,
                'permissioncallback' => [core_user::class, 'is_current_user'],
        ],
        'auth_apoa_category_preference'=> [
                'type' =>   PARAM_TEXT,
                'null' => NULL_ALLOWED,
                'default' => null,
                'permissioncallback' => [core_user::class, 'is_current_user'],
        ]];
}

/**
 * Adds "Which best describes you?" to the user's Preferences page.
 *
 * @param navigation_node $navigation
 * @param stdClass $user
 * @param context_user $usercontext
 * @param stdClass $course
 * @param context_course $coursecontext
 */
function auth_apoa_extend_navigation_user_settings(navigation_node $navigation, $user, $usercontext, $course, $coursecontext) {
    global $USER;

    if (isguestuser($user)) {
        return;
    }
    $usernode = $navigation->find('useraccount', navigation_node::TYPE_CONTAINER);
    if (!$usernode) {
        return;
    }

    // Read-only view of the user's APOA preferences: their own, or another user's for those who can edit their profile.
    $isself = $user->id == $USER->id;
    if ($isself || has_capability('moodle/user:editprofile', $usercontext)) {
        $usernode->add(get_string('apoapreferences', 'auth_apoa'),
            new moodle_url('/auth/apoa/preferences.php', $isself ? [] : ['id' => $user->id]), navigation_node::TYPE_SETTING);
    }

    // The category preference can only be changed by the user themselves.
    if ($isself) {
        $usernode->add(get_string('categorypreference', 'auth_apoa'),
            new moodle_url('/auth/apoa/categorypreference.php'), navigation_node::TYPE_SETTING);
    }
}
