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
 * Plugin strings are defined here.
 *
 * @package     auth_apoa
 * @category    string
 * @copyright   2022 Matthew<you@example.com>
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();



$string['pluginname'] = 'APOA Authentication';
$string['auth_apoadescription'] = 'APOA authentication extends email authentication with support to authenticate pre-existing APOA users.';
$string['auth_emailnofederationemail'] = 'No email address for this federaion';
$string['pathnewtitle'] = 'New Account';
$string['passwordagain'] = 'Re-enter password';
$string['pathexistingtitle'] = 'Exisiting Member';
$string['pathnewdesc'] = 'Create a new account.';
$string['pathexistingdesc'] = 'Select if you have an existing APOA membership.';
$string['checkexistingemail'] = 'Check for exisiting membership';
$string['emailexists'] = 'Email exists';
$string['emaildoesnotexist'] = 'We have no record of that email address. Have another email? If not you can proceed to make a new account. Once created you can message support to get any active subscriptions updated.';
$string['exisitinguserheader'] = 'Sign Up Existing Member';
$string['makenewaccount'] = "Make new account";
$string['subscriptionmapping'] ='Subscription Mapping';
$string['subscriptionmapping_desc'] ='Determines the mapping from subscription information contained within the existing user table with actual subscription courses.';
$string['oldaccountexists'] = 'No APOA online account for this email, but we do have records of an APOA membership for this email. 
To proceed, create a new account below using this email. Once created, your existing APOA membership will be imported into your new account.';
$string['federationemailsheader'] = 'Federation Emails';
$string['federationemails'] = 'Email addresses for each federation. This address is where federation confirms are sent after a user signs up as a federation member.';
$string['alreadysubbed'] = 'You are already subscribed.';
$string['subscriptionexpired'] = 'Your APOA subscription has expired. Choose from the options below to reactivate your membership.';

$string['federationemailsent'] = "Your Federation has been notified of your registration.
\nFor now you only have a temporary and limited access.
\nOnce your federation confirms your membership you will be granted full access.";
$string['federationemailalreadysent'] = "Your federation has already been notified, 
please allow them time to confirm your membership.";
$string['federationconfirmed'] = '{$a} has been approved as a federation member of the APOA.';
$string['federationemailconfirm'] = 'Confirm your account';
$string['federationemailconfirmation'] = 'This is an automated message from the Asia Pacific Orthopaedic Association to the secretariat of:

{$a->federationname}

The following individual:

{$a->fullname}

has requested to join the APOA as a federation member by virtue of being a member of your organisation.

Can you please confirm whether this individual is a {$a->life} member of your organisation and, if they are, click the button below.

{$a->button}

This will confirm their membership of the Asia Pacific Orthopaedic Association as a Federation member.
{$a->rejectsection}
If you need help, please contact the site administrator,
{$a->admin}';
$string['federationemaillife'] = 'Life';
$string['federationemailconfirmationbutton'] = 'Confirm Federation Member';
$string['federationemailrejectbutton'] = 'Reject Request';
$string['federationemailrejectsection'] = '
If this individual is not a member of your organisation, please click the button below instead.

{$a->rejectbutton}

This will reject their request, and they will be told that your organisation did not confirm their membership.
';
$string['federationreject'] = 'Reject membership request';
$string['federationrejectconfirm'] = 'Are you sure {$a->fullname} is not a member of {$a->federationname}?

Rejecting will decline their request to join the APOA as a federation member, and they will be told that your organisation did not confirm their membership.';
$string['federationrejected'] = 'Thank you. The request from {$a} has been rejected and they have been notified.';
$string['federationrejectedcomment'] = 'Rejected by the national association';
$string['federationrejectedreason'] = 'Your national association did not confirm that you are a member of their organisation.';
$string['federationmemberapproved'] = 'Federation member approved';
$string['federationconfirmnotfoundtitle'] = 'Request not found';
$string['federationrejectnotfound'] = 'This request could not be found, or it has already been confirmed or rejected.';
$string['federationemailconfirmationresend'] = 'Resend federation confirmation email';
$string['federationemailconfirmationsubject'] = '{$a}: federation membership confirmation';
$string['federationemailconfirmsent'] = '<p>An email should have been sent to your federations email at <b>{$a}</b></p>
   <p>It contains easy instructions for them to confirm your federation membership.</p>
   <p>If you continue to have difficulty, contact the site administrator.</p>';
$string['federationemailconfirmsentfailure'] = 'Federation confirmation email failed to send';
$string['federationemailconfirmsentsuccess'] = 'Federation confirmation email sent successfully';
$string['passwordagain'] = "Reenter password.";

$string['emailconfirmationfederationtousersubject'] = 'Federation Membership Confirmation';
$string['emailconfirmationfederationtouser'] = 'Hi {$a->username}, 

your membership has been confirmed by your federation.

As a member you now have access to more features.

<a href="{$a->link}">Learn More</a>

Thanks,
{$a->admin}';
$string['emailconfirmation'] = 'Hi,

A new account has been requested at \'{$a->sitename}\'
using your email address.

To confirm your new account, please click the link below.

<a href="{$a->link}">Confirm Email</a>


If you need help, please contact the site administrator,
{$a->admin}';

$string['welcomemessage'] = 'Hi {$a->firstname}, welcome to APOA online. I\'m site support if you have any issues feel free to ask them here. Or fill in this <a href="{$a->supportlink}" style="text-decoration: underline;">support form</a>';
$string['membership_category_help'] =
   "
   <b>Honorary Fellow</b>, being a person of distinction approved by
   the Council in recognition of his
   <br>
   <b>Senior Fellow</b>, being a Fellow who has retired from active
   practice.
   <br>
   <b>Life Fellow</b>, being a fully trained orthopaedic surgeon in active
   practice for at least 5 years and who is a member of the
   Recognised Organisation of a country, territory or area and
   who has been nominated by two existing Life fellows and has
   paid the subscription set by the Executive Committee. Life
   Fellow will enjoy special recognition and may be granted
   special privileges set by the Executive Committee.
   <br>
   <b>Fellow</b>, being a fully trained orthopaedic surgeon in active
   practice, who is a member of an organisation recognised by the
   Council, and who has paid the subscription set by the
   Executive Committee.
   <br>
   <b>Associate Fellow</b>, being a doctor of a medical specialty other
   than orthopaedics and being a member of an organisation
   recognised by the Council, and who has paid the subscription
   set by the Executive Committee.
   <br>
   <b>Affiliate Fellow</b>, being a member of a paramedical profession,
   a scientist, or an organisation recognised by the Council, and
   who has paid the subscription set by the Executive Committee.
   <br>
   <b>Trainee Fellow</b>, being a medical practitioner undergoing
   structured training in orthopaedic surgery and who has paid the
   subscription set by the Executive Committee.
   <br>
   <b>Federation Member</b> being an organisation or a recognised
   National Orthopaedic Association of a country, territory, or
   area, within the Asia Pacific region, admitted by the Council as
   an Orthopaedic Association.
   <br>
   <b>Affiliate Federation Member</b>, being an organisation of a
   country, territory or area, outside the Asia Pacific region
   admitted by the Council as an Affiliate National Orthopaedic
   Association member. Affiliate NOA member has restricted
   rights as set by the Executive Committee.
   <br>
   ";
$string['noemailmode'] = "No Email Mode";
$string['noemailmode_desc'] = "Confirmation Emails will no longer be sent but their responses will be simulated. Used for development";
$string['usernamepolicy'] = "Usernames must be all lowercase with no special characters.";


$string['adduserheader'] = 'User Details';
$string['adduser'] = 'Add User';
$string['subscriptionend'] = 'Date of end of subscription';
$string['subscriptionend_help'] = 'Enter the date when the subscription is due to run out. Leave disabled if subscription is for lifetime';
$string['subsections'] = 'Subsection subscriptions';
$string['spinemembershipnumber'] = 'Membership Number to Spine Section, if applicable';
$string['membershipnumber'] = 'APOA Membership Number';
$string['maxspinemembershipnumber'] = 'Current Highest APSS Membership Number';
$string['maxmembershipnumber'] = 'Current Highest APOA Membership Number';


$string['footandankle'] = "Foot & Ankle";
$string['handandupperlimb'] = 'Hand & Upper Limb';
$string['hip'] = 'Hip';
$string['infection'] = 'Infection Section';
$string['knee'] = 'Knee';
$string['research'] = 'Orthopaedic Research';
$string['oncology'] = 'Musculo-Skeletal Oncology';
$string['osteoporosis'] = 'Osteoporosis';
$string['paediatrics'] = 'Paediatrics';
$string['spine'] = 'Spine';
$string['sports'] = 'Sports Injury';
$string['trauma'] = 'Trauma';
$string['waves'] = 'WAVES';
$string['apoa'] = 'APOA';


$string['membershipcategoryapproved'] = '<p>Your request to change your membership category to {$a->category} has been approved.</p>
<p><a href="{$a->profileurl}">View your profile</a></p>';
$string['membershipcategoryapprovedsubject'] = "Your membership category has been approved";

$string['membershipcategorydenied'] = 'Your request to change your membership category to {$a->category} has been denied. 
Your membership category has been restored to {$a->oldcategory}. 
The reason your membership category change was denied was: {$a->reason}';

$string['membershipcategorydeniedsubject'] = "Your membership category has been denied";

$string['membershipcategoryamended'] = 'Your request to change your membership category to {$a->category} requires the following amendments:
{$a->reason}. <a href="{$a->updateurl}">Click Here</a> to make your amendments.';
$string['membershipcategoryamendedsubject'] = "Your membership category request requires amendments";


$string['changemembershipcategory'] = "Change Membership Category";
$string['canonlychangeeverymonth'] = 'You can only change your membership category once every {$a->timebetweenchanges} days. {$a->daysremaining} days remaining.';
$string['nomembershipchanges'] = "No Membership Change Requests";
$string['activemembershipchanges'] = "Membership Change Requests";
$string['membershipcategory'] = "Membership Category";
$string['membershipchangeapproved'] = "Status";
$string['supportingdata'] = "Extra Data";
$string['options'] = "Options";
$string['updatemembershipcategory'] = "Change Membership Category";
$string['categoryextensionheading'] = "Category Specific Fields";
$string['selectfederation'] = "Select a Federation";
$string['noapprovalprocessyet'] = "No approval process currently exists for this membership category. Therefore you cannot change to this category.";
$string['automaticallyapproved'] = "Approval for this membership category is automatic.";
$string['federationapprovaldescription'] = "Federation members must be a member of a valid national federation. On submission of this
form the selected federation will be asked to verify your membership to it. If verified your membership category change will be approved.";

$string['messageprovider:membership_approved_notification'] = 'Notification of result of membership change request';
$string['membershipalreadyapproved'] = 'You have already been approved for this membership category.';
$string['cancelapprovalrequest'] = 'Cancel Request';
$string['membershipchangecomments'] = "Comments";

$string['deleteapprovalrequest'] = 'Cancel Membership Change';
$string['deleteapprovalrequestconfirm'] = 'Cancel';
$string['amendmentsubmitted'] = 'Amendment Submitted';

$string['changemembershipdescription'] = 'Your membership category enititles you to different benefits 
but they also have different prerequisites.
<br>
<br> . Fellow
<br> . Associate Fellow
<br> . Affiliate Fellow
<br> . Senior Fellow
<br> . Life Fellow
<br> . Federation Fellow
<br> . Affiliate Federation Fellow
<br> . Trainee Fellow
<br> . Honorary Fellow
<br>
<br>
As such when seeking approval for your membership category you may need to provide some extra information.
Selecting a specific category will prompt you to supply the relevant supporting information.
Sometimes your request might require amendments, you will be notified of this, and can amend your request below.';
$string['declineinvite'] = 'We are sorry to hear that you have declined your invite to join APOA online. Your account has been flagged for deletion.';
$string['inviteaccepted'] = "Thank you for accepting your invitation to the upcoming 2024 APOA Congress.";
$string['invitedeclined'] = "We are sorry to hear you won't be joining us at the upcoming 2024 APOA Congress. We look forward to our next meeting. Thank you.";
$string['inviteacceptedspecial'] = "Thank you for accepting your invitation to the upcoming 2024 APOA Congress. 
As an esteemed guest you will receive complimentary registration and accomodation. To allow us to arrange this, you will receive an email
with instructions on how to provide the details we require.";
$string['inviteacceptedspecialnoaccom'] = "Thank you for accepting your invitation to the upcoming 2024 APOA Congress. 
As an esteemed guest you will receive complimentary registration. To allow us to arrange this, you will receive an email
with instructions on how to provide the details we require.";
$string['membershipcategoryrefresh'] = "Time between membership changes";
$string['membershipcategoryrefresh_desc'] = "Minimum time users must wait between successful membership category change requests.";
$string['membershipcategoryapprovalsheader'] = 'Membership category approvals';
$string['membershipcategoryapprovals'] = 'Tick a membership category to skip approval for it: members who choose that category are approved automatically. Leave it unticked to require approval, so each request goes to the Membership Change Requests page (and, for federation and affiliate federation members, to their national association).';
$string['membershipcategoryapproval_desc'] = 'Skip approval: approve {$a} members automatically.';
$string['auth_apoarecaptcha_key'] = "Recaptcha enabled";
$string['auth_apoarecaptcha_key_desc'] = "Choose whter";

$string['choosemaintitle'] = 'Choose your APOA subscription';
$string['choosemaintitle_desc'] = "<h4>Thank you for signing up for APOAonline.com.</h4> <br> <h5>There's one final step before becoming a member of the APOA, you need to choose a subscription.</h5> 
<br><h5>Choose your preferred subscription from the options below.</h5>";

$string['choosesectionstitle'] = 'Choose from the APOA sections';
$string['choosesectionstitle_desc'] = "Members of the APOA can also join any of the APOA's 13 specialty sections. Below you can select which sections you wish to join.";

$string['dontjoinsection'] = "I don't wish to join this section";
$string['subscriptionoptionlabel'] = '<h4 class="px-5">{$a->name} <br> {$a->cost} {$a->currency}</h4>';
$string['signup'] = 'Join the APOA';
$string['forgottenpasswordemailexists'] = "We cannot reset your password, although we have a record of your membership, you are yet to create an account on APOAonline.com, please proceed below to create your account";
$string['continuetoaccountcreation'] =  'Create my account';

$string['syncfederationmembers'] = 'Synchronize federation members with apoaonline users';

$string['membershipchangednotapproved'] = 'Membership Category change to federation member denied, no record of user in federation members';
$string['membershipchangedapproved'] = 'Membership Category changed to federation fellow successfully';
$string['pendingapoaapproval'] = 'Membership Category change pending approval by APOA (no national association contact set)';
$string['pendingapoaapprovalnoconsent'] = 'Membership Category change pending approval by APOA (member has not consented to their name being shared with their national association)';
$string['messageprovider:new_approval_request'] = 'New membership approval request';
$string['membershipchangerequests'] = 'Membership change requests';
$string['newapprovalrequestsubject'] = 'New membership approval request: {$a->fullname} ({$a->category})';
$string['newapprovalrequestbody'] = '<p>{$a->fullname} ({$a->email}) has requested membership as <strong>{$a->category}</strong> {$a->extradata}.</p>
<p>Status: {$a->status}</p>
<p><a href="{$a->url}">View membership change requests</a></p>';
$string['pendingfederationapproval'] = 'Membership Category change pending approval by federation';
$string['federationmembershipexpired'] = 'The records we have from your federation indicate your membership to your federation has expired.';

$string['federationpending'] = 'Still waiting for your federation to confirm your membership. Your experience will be limited until they do.';
$string['dontshowmessageagain'] = '(Don\'t show this message again)';
$string['membershipcategoryapprovalpending'] = 'You haven\'t yet been approved as a {$a}. Your experience will be limited until you are.';
$string['nomembershippending'] = "You currently are not a confirmed member of APOA.";
$string['federationlapsed'] = 'Your national orthopaedic association has not paid its APOA subscription. You are at risk of losing your APOA membership. {$a}';
$string['federationexpired'] = 'Your national orthopaedic association is no longer a member of the APOA. {$a}';

$string['federationquota_desc'] = 'Number of members this association is allotted as federation members of the APOA, based on the subscription it has paid.';
$string['federationstatus_desc'] = 'Status of national associations APOA membership';
$string['federationnotification_desc'] = 'Message displayed to federation fellows of this national orthopaedic association if status has lapsed or is expired.';
$string['federationemailcopy'] = 'Copy all federation confirmation emails to';
$string['federationemailcopy_desc'] = 'If set, this address receives a copy of every federation confirmation email sent to a national association contact, for all federations. The copy includes the confirm link.';
$string['federationname_desc'] = 'Full name of the national association, e.g. "Australian Orthopaedic Association". Leave blank to use the country name. Available in the federation confirmation email as {$a->federationname}.';
$string['federationcode_desc'] = 'Added after the membership number prefix for this organisation\'s members, e.g. AU turns FM1234 into FMAU1234. Leave blank for no code.';
$string['federationemail_desc'] = 'Email address of national assocation, if present approval requests are sent to this email address.';

$string['authapoasettings'] = 'APOA Authentication Settings';
$string['generalsettings'] = 'General Settings';
$string['subscriptionmappings'] = 'Subscription Mappings';
$string['federationsettings'] = 'Federation Settings';
$string['affiliatefederationsettings'] = 'Affiliate Federation Settings';
$string['chaptersettings'] = 'Chapter Settings';
$string['chapters'] = 'APOA Chapters';
$string['chapters_desc'] = 'Select the countries that have APOA Chapters';
$string['chaptercohortdescription'] = '<p dir="ltr" style="text-align: left;">Members of the APOA National Chapter for {$a}</p>';
$string['chaptercohortrules'] = '<p dir="ltr" style="text-align: left;">
   Rules for membership to cohort $a Chaper Members:
   <ul>
      <li>
         Is Not Federation or Affiliate Federation Member.
      </li>
      <li>
         Has Active APOA subscription
      </li>
      <li>
         Membership category has been approved.
      </li>
      <li>
         They\'re profile country is set to $a
      </li>
   </ul>
   </p>';

$string['alternative_membership_options'] = '<b class="text-info">Other Membership Options</b>';
$string['alternative_membership_options_desc'] = '<h5>Additional ways to join the APOA include </h5>
   <ul class="py-3">
      <li>
         <b>Federation Membership</b> - If you are a member of a National Orthopaedic Association
         that is a Federation member of APOA.
      </li>
      <li>
         <b>Affiliate Federation Membership</b> - If you are a member of a National Orthopaedic Association
         outside the Asia Pacific region that is an Affiliate Federation member of APOA.
      </li>
   </ul>
   If you select one of these options, your membership to the respective orgnaistaion will have to be confirmed before 
   you are recognised as a member of APOA.';

$string['federationconsent'] = 'I consent to the APOA sharing my name with my national association so they can confirm my membership.';
$string['federationconsentrequired'] = 'You must consent to your name being shared with your national association to join as a Federation Member.';
$string['alternative_membership_options_enable'] = 'Choose Other Membership Option.';

$string['federationnotselected'] = 'Federation not selected.';
$string['associationnotselected'] = 'National Orthopaedic Association not selected.';
$string['noaltmembershipselected'] = 'No Alternative Membership Option Selected.';
$string['nosubscriptionselected'] = 'No Membership Option Selected. If you don\'t want to subscribe right 
this moment, you can choose skip below. You can always subscribe later if you wish. ';

$string['categorypreference'] = 'Which best describes you?';
$string['categorypreference_desc'] = 'This is used to establish your APOA membership category.';
$string['categorypreferenceoptionlabel'] = '<span class="h5 px-3">{$a}</span>';
$string['subscriptionheader'] = '<b class="text-primary">Your subscription</b>';
$string['categorypreference_fellow'] = 'Practising orthopaedic surgeon';
$string['categorypreference_seniorfellow'] = 'Orthopaedic surgeon retired from active practice';
$string['categorypreference_associatefellow'] = 'Doctor of a medical specialty other than orthopaedics';
$string['categorypreference_affiliatefellow'] = 'Paramedical professional or scientist';
$string['nocategorypreferenceselected'] = 'Please choose which best describes you.';
$string['categorypreferencesaved'] = 'Your answer has been saved.';
$string['apoapreferences'] = 'APOA membership preferences';
$string['apoapreferences_desc'] = 'Your answers recorded during APOA membership sign-up.';
$string['preferencenotset'] = 'Not answered';
$string['federationconsentpreference'] = 'Consent to share my name with my national association';
$string['federationconsentgiven'] = 'Given on {$a}';
$string['federationconsentnotgiven'] = 'Not given';
