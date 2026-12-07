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
 * Admin settings and defaults.
 *
 * @package auth_apoa
 * @copyright  2017 Stephen Bourget
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die;

require_once($CFG->dirroot .'/local/subscriptions/lib.php');
require_once($CFG->dirroot .'/auth/apoa/lib.php');


if ($ADMIN->fulltree) {


    $settings = new theme_boost_admin_settingspage_tabs('authsettingapoa', new lang_string('authapoasettings', 'auth_apoa'));

    //$ADMIN->add('user', new admin_settingpage('tool_apoausers', get_string('newusers', 'tool_apoausers'), "$CFG->wwwroot/$CFG->admin/tool/apoausers/users.php", 'tool/apoausers:view'));
    
    $page = new admin_settingpage('auth_apoa/generalsettings', get_string('generalsettings', 'auth_apoa'));

    // Introductory explanation.
    $page->add(new admin_setting_heading('auth_apoa/pluginname', '',
        new lang_string('auth_apoadescription', 'auth_apoa')));

    $options = array(
        new lang_string('no'),
        new lang_string('yes'),
    );

    $page->add(new admin_setting_configcheckbox('auth_apoa/noemailmode', new lang_string('noemailmode', 'auth_apoa'),
        new lang_string('noemailmode_desc', 'auth_apoa'), 0));

    $page->add(new admin_setting_configduration('auth_apoa/membershipcategoryrefresh', new lang_string('membershipcategoryrefresh', 'auth_apoa'),
        new lang_string('membershipcategoryrefresh_desc', 'auth_apoa'), 0));

    $authplugin = get_auth_plugin('apoa');
    
    display_auth_lock_options($page, $authplugin->authtype, $authplugin->userfields,
            get_string('auth_fieldlocks_help', 'auth'), false, false);

    $page->add(new admin_setting_heading('auth_apoa/subscriptionmapping',  new lang_string('subscriptionmapping', 'auth_apoa'),
            new lang_string('subscriptionmapping_desc', 'auth_apoa')));
    

    $settings->add($page);   
    


    //subscription mappings settings

    $page = new admin_settingpage('authapoasubscriptionmappings', get_string('subscriptionmappings', 'auth_apoa'), 'moodle/site:config');

    $columns = $authplugin->get_subscription_headers();
    $subscriptions = get_subscription_courses();
    $options = [];
    foreach($subscriptions as $subscription){
        $options[$subscription->id] = $subscription->shortname; 
    }
    $context = context_system::instance();
    $page->add(new admin_setting_configselect('auth_apoa/subscriptionapoa', 'APOA', "", "", $options));
    foreach($columns as $column){

        $page->add(new admin_setting_configselect('auth_apoa/subscription'. $column, $column, "", "", $options));

    }

    $settings->add($page);

    //federation settings

    $page = new admin_settingpage('authapoafederationsettings', get_string('federationsettings', 'auth_apoa'), 'moodle/site:config');

    $page->add(new admin_setting_configtext('auth_apoa/federationemailcopy',
        new lang_string('federationemailcopy', 'auth_apoa'),
        new lang_string('federationemailcopy_desc', 'auth_apoa'),
        '',
        PARAM_EMAIL));


    $federationfield = $DB->get_record('user_info_field', array('shortname' => 'federation'));
    $federations = explode("\n", $federationfield->param1);
    foreach($federations as $federation){
        if(!$federation) {
            continue;
        }
        $formattedsetting = strtolower(preg_replace('/[^A-Za-z]/', '', $federation));

        $page->add(new admin_setting_heading('auth_apoa/federationdiv' . $formattedsetting, $federation, $federation));

        $page->add(new admin_setting_configtext('auth_apoa/federationname' . $formattedsetting,
            $federation . " Federation Name",
            new lang_string('federationname_desc', 'auth_apoa'),
            '',
            PARAM_TEXT));

        $page->add(new admin_setting_configtext('auth_apoa/federationcode' . $formattedsetting,
            $federation . " Membership Number Code",
            new lang_string('federationcode_desc', 'auth_apoa'),
            auth_apoa_default_federation_codes()[$formattedsetting] ?? '',
            PARAM_ALPHANUM));

        $page->add(new admin_setting_configtext('auth_apoa/federationemail' . $formattedsetting,
            $federation . " Email Contact",
            new lang_string('federationemail_desc', 'auth_apoa'),
            '',
            PARAM_EMAIL));

        $statuses = [FEDERATION_ACTIVE => 'Active', 
                     FEDERATION_LAPSED => 'Lapsed', 
                     FEDERATION_INACTIVE => 'Inactive'];

        $setting =  new admin_setting_configselect('auth_apoa/federationstatus' . $formattedsetting, 
                $federation . ' Status',
                new lang_string('federationstatus_desc', 'auth_apoa'),
                2,
                $statuses
        );
        $setting->set_updatedcallback('auth_apoa_update_federation_statuses');          
        $page->add($setting);

        $page->add(new admin_setting_configtext('auth_apoa/federationquota' . $formattedsetting,
            $federation . " Membership Quota",
            new lang_string('federationquota_desc', 'auth_apoa'),
            '',
            PARAM_INT));

        $page->add(new admin_setting_confightmleditor('auth_apoa/federationnotification' . $formattedsetting,
            $federation . " Notification",
            new lang_string('federationnotification_desc', 'auth_apoa'),
            '',
            PARAM_RAW));
        
    }

    $settings->add($page); 

    // Membership category approvals. Ticked = members of that category are approved automatically.
    // Setting names are unchanged (auth_apoa/membershipcategoryapproval<category>).

    $page = new admin_settingpage('authapoamembershipcategoryapprovals',
        get_string('membershipcategoryapprovalsheader', 'auth_apoa'), 'moodle/site:config');

    $page->add(new admin_setting_heading('auth_apoa/membershipcategoryapprovals',  new lang_string('membershipcategoryapprovalsheader', 'auth_apoa'),
        new lang_string('membershipcategoryapprovals', 'auth_apoa')));

    $membershipcategoryfield = $DB->get_record('user_info_field', array('shortname' => 'membership_category'));
    $membershipcategories = explode("\n", $membershipcategoryfield->param1);
    
    foreach($membershipcategories as $category){
        if (trim($category) === '') {
            continue;
        }
        $formattedsetting = strtolower(preg_replace('/[^A-Za-z]/', '', $category));
        $page->add(new admin_setting_configcheckbox('auth_apoa/membershipcategoryapproval' . $formattedsetting,
            $category,
            new lang_string('membershipcategoryapproval_desc', 'auth_apoa', $category),
            1));
    }

    $settings->add($page); 

    // Affiliate federation settings: the same per-organisation settings as federations,
    // for the options of the association profile field. The copy address above applies to both.

    $page = new admin_settingpage('authapoaaffiliatefederationsettings',
        get_string('affiliatefederationsettings', 'auth_apoa'), 'moodle/site:config');

    foreach(auth_apoa_federation_options('affiliatefederation') as $formattedsetting => $federation){

        $page->add(new admin_setting_heading('auth_apoa/affiliatefederationdiv' . $formattedsetting, $federation, $federation));

        $page->add(new admin_setting_configtext('auth_apoa/affiliatefederationname' . $formattedsetting,
            $federation . " Affiliate Federation Name",
            new lang_string('federationname_desc', 'auth_apoa'),
            '',
            PARAM_TEXT));

        $page->add(new admin_setting_configtext('auth_apoa/affiliatefederationcode' . $formattedsetting,
            $federation . " Membership Number Code",
            new lang_string('federationcode_desc', 'auth_apoa'),
            '',
            PARAM_ALPHANUM));

        $page->add(new admin_setting_configtext('auth_apoa/affiliatefederationemail' . $formattedsetting,
            $federation . " Email Contact",
            new lang_string('federationemail_desc', 'auth_apoa'),
            '',
            PARAM_EMAIL));

        $statuses = [FEDERATION_ACTIVE => 'Active', 
                     FEDERATION_LAPSED => 'Lapsed', 
                     FEDERATION_INACTIVE => 'Inactive'];

        // Defaults to Active so existing affiliate federations stay on the signup form.
        $setting =  new admin_setting_configselect('auth_apoa/affiliatefederationstatus' . $formattedsetting, 
                $federation . ' Status',
                new lang_string('federationstatus_desc', 'auth_apoa'),
                FEDERATION_ACTIVE,
                $statuses
        );
        $setting->set_updatedcallback('auth_apoa_update_affiliate_federation_statuses');          
        $page->add($setting);

        $page->add(new admin_setting_configtext('auth_apoa/affiliatefederationquota' . $formattedsetting,
            $federation . " Membership Quota",
            new lang_string('federationquota_desc', 'auth_apoa'),
            '',
            PARAM_INT));

        $page->add(new admin_setting_confightmleditor('auth_apoa/affiliatefederationnotification' . $formattedsetting,
            $federation . " Notification",
            new lang_string('federationnotification_desc', 'auth_apoa'),
            '',
            PARAM_RAW));
    }

    $settings->add($page);


    //chapter settings

    $page = new admin_settingpage('authapoachaptersettings', get_string('chaptersettings', 'auth_apoa'), 'moodle/site:config');

    $page->add(new admin_setting_heading('auth_apoa/chaptersettings', get_string('chaptersettings', 'auth_apoa'),
        ''));

    $countries = array_merge(
                get_string_manager()->get_list_of_countries(true));

    $setting = new admin_setting_configmultiselect('auth_apoa/chapters', new lang_string('chapters', 'auth_apoa'),
        new lang_string('chapters_desc', 'auth_apoa'), null, $countries);
    $setting->set_updatedcallback('auth_apoa_update_chapter_statuses');  
    $page->add($setting); 

    $settings->add($page);
    //$ADMIN->add('authapoafolder', $settings);
}
