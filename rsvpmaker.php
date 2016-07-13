<?php

/*
Plugin Name: RSVPMaker
Plugin URI: http://www.rsvpmaker.com
Description: Schedule events and solicit RSVPs. Events are implemented as custom post types, so you get all your familiar post editing tools with extra options for setting dates and RSVP options. PayPal payments can be added with a little extra configuration. Recurring events can be tracked according to a schedule such as "First Monday" or "Every Friday" at a specified time, and the software will calculate future dates according to that schedule and let you track them together.RSVPMaker now also specifically supports organizing online events or webinars with Google's <a href="http://rsvpmaker.com/hangouts">Hangouts on Air</a> video broadcast service. <a href="options-general.php?page=rsvpmaker-admin.php">Options</a> / <a href="edit.php?post_type=rsvpmaker&page=rsvpmaker_doc">Shortcode documentation</a>. Note that if you delete RSVPMaker from the control panel, all associated data will be deleted automatically including contact info of RSVP respondents. To delete data more selectively, use the <a href="/wp-content/plugins/rsvpmaker/cleanup.php">cleanup utility</a> in the plugin directory.
Author: David F. Carr
Version: 4.0
Author URI: http://www.carrcommunications.com
Text Domain: rsvpmaker
Domain Path: /translations
*/

global $wp_version;

if (version_compare($wp_version,"3.0","<"))
	exit( __("RSVPmaker plugin requires WordPress 3.0 or greater",'rsvpmaker') );

$locale = get_locale();

$mofile = WP_PLUGIN_DIR . '/rsvpmaker/translations/rsvpmaker-' . $locale . '.mo';

load_textdomain('rsvpmaker',$mofile);

$rsvp_options = get_option('RSVPMAKER_Options');

function rsvp_options_defaults() {
global $rsvp_options;
//defaults
if(!isset($rsvp_options["menu_security"]))
	$rsvp_options["menu_security"] = 'manage_options'; // rsvp report
if(!isset($rsvp_options["rsvpmaker_template"]))
	$rsvp_options["rsvpmaker_template"] = 'publish_rsvpmakers';
if(!isset($rsvp_options["recurring_event"]))
	$rsvp_options["recurring_event"] = 'publish_rsvpmakers';
if(!isset($rsvp_options["multiple_events"]))
	$rsvp_options["multiple_events"] = 'publish_rsvpmakers';
if(!isset($rsvp_options["documentation"]))
	$rsvp_options["documentation"] = 'edit_rsvpmakers';
if(!isset($rsvp_options["calendar_icons"]))
	$rsvp_options["calendar_icons"] = 1;

if(!isset($rsvp_options["rsvp_to"]) || empty($rsvp_options["rsvp_to"]) )
	$rsvp_options["rsvp_to"] = get_bloginfo('admin_email');
if(!isset($rsvp_options["rsvp_confirm"]))
	$rsvp_options["rsvp_confirm"] = __('Thank you!','rsvpmaker');
if(!isset($rsvp_options["rsvp_count"]))
	$rsvp_options["rsvp_count"] = 1;
if(!isset($rsvp_options["rsvp_yesno"]))
	$rsvp_options["rsvp_yesno"] = 1;
if(!isset($rsvp_options['rsvplink']))
	$rsvp_options['rsvplink'] = '<p><a style="width: 8em; display: block; border: medium inset #FF0000; text-align: center; padding: 3px; background-color: #0000FF; color: #FFFFFF; font-weight: bolder; text-decoration: none;" class="rsvplink" href="%s?e=*|EMAIL|*#rsvpnow">'. __('RSVP Now!','rsvpmaker').'</a></p>';
if(!isset($rsvp_options['defaulthour']))
	{
	$rsvp_options['defaulthour'] = 19;
	$rsvp_options['defaultmin'] = 0;
	}
if(!isset($rsvp_options["long_date"]))
	$rsvp_options["long_date"] = 'l F jS, Y';
if(!isset($rsvp_options["short_date"]))
	$rsvp_options["short_date"] = 'F jS';
if(!isset($rsvp_options["time_format"]))
	$rsvp_options["time_format"] = 'g:i A';

if(!isset($rsvp_options["smtp"]) )
	$rsvp_options["smtp"] = '';

if(isset($rsvp_options["rsvp_to_current"]) && $rsvp_options["rsvp_to_current"] && is_user_logged_in() ) 
	{
	global $current_user;
	$rsvp_options["rsvp_to"] = $current_user->user_email;
	}
if(!isset($rsvp_options["paypal_currency"]))
	$rsvp_options["paypal_currency"] = 'USD';
if(!isset($rsvp_options["currency_decimal"]))
	$rsvp_options["currency_decimal"] = '.';
if(!isset($rsvp_options["currency_thousands"]))
	$rsvp_options["currency_thousands"] = ',';
if(!isset($rsvp_options["paypal_invoiceno"]))
	$rsvp_options["paypal_invoiceno"] = 1;
if(!isset($rsvp_options["show_screen_recurring"]))
	$rsvp_options["show_screen_recurring"] = 0;
if(!isset($rsvp_options["show_screen_multiple"]))
	$rsvp_options["show_screen_multiple"] = 0;

if(!isset($rsvp_options["rsvp_form"]) || isset($_GET["reset_form"]))
	$rsvp_options["rsvp_form"] = '<p><label>'.__('First Name','rsvpmaker').':</label> [rsvpfield textfield="first" required="1"]</p>
<p><label>'.__('Last Name','rsvpmaker').':</label> [rsvpfield textfield="last" required="1"]</p>
<p><label>'.__('Email','rsvpmaker').':</label> [rsvpfield textfield="email" required="1"]</p>
[rsvpprofiletable show_if_empty="phone"]
<p><label>'.__('Phone','rsvpmaker').':</label> [rsvpfield textfield="phone" size="20"]</p>
<p><label>'.__('Phone Type','rsvpmaker').':</label> [rsvpfield selectfield="phonetype" options="Work Phone,Mobile Phone,Home Phone"]</p>
[/rsvpprofiletable]
[rsvpguests]
<p>'.__('Note','rsvpmaker').':<br />
<textarea name="note" cols="60" rows="2" id="note">[rsvpnote]</textarea></p>';
if(isset($_GET["reset_form"]))
	update_option('RSVPMAKER_Options',$rsvp_options);
}

add_action('init','rsvp_options_defaults',1);

if(file_exists(WP_PLUGIN_DIR."/rsvpmaker-custom.php") )
	include_once WP_PLUGIN_DIR."/rsvpmaker-custom.php";

include WP_PLUGIN_DIR."/rsvpmaker/rsvpmaker-admin.php";
include WP_PLUGIN_DIR."/rsvpmaker/rsvpmaker-display.php";
include WP_PLUGIN_DIR."/rsvpmaker/rsvpmaker-plugabble.php";
include WP_PLUGIN_DIR."/rsvpmaker/rsvpmaker-email.php";

add_action( 'init', 'rsvpmaker_create_post_type' );

function rsvpmaker_create_post_type() {
global $rsvp_options;
$menu_label = (isset($rsvp_options["menu_label"])) ? $rsvp_options["menu_label"] : __("RSVP Events",'rsvpmaker');
$supports = array('title','editor','author','excerpt','custom-fields','thumbnail');

  register_post_type( 'rsvpmaker',
    array(
      'labels' => array(
        'name' => $menu_label,
        'add_new_item' => __( 'Add New Event','rsvpmaker' ),
        'edit_item' => __( 'Edit Event','rsvpmaker' ),
        'new_item' => __( 'Events','rsvpmaker' ),
        'singular_name' => __( 'Event','rsvpmaker' )
      ),
    'menu_icon' => plugins_url('/calendar.png',__FILE__),
	'public' => true,
    'publicly_queryable' => true,
    'show_ui' => true, 
    'query_var' => true,
    'rewrite' => array( 'slug' => 'rsvpmaker','with_front' => FALSE), 
    'capability_type' => 'rsvpmaker',
    'map_meta_cap' => true,
    'has_archive' => true,
    'hierarchical' => false,
    'menu_position' => 5,
    'supports' => $supports,
	'taxonomies' => array('rsvpmaker-type','post_tag')
    )
  );

  // Add new taxonomy, make it hierarchical (like categories)
  $labels = array(
    'name' => _x( 'Event Types', 'taxonomy general name', 'rsvpmaker' ),
    'singular_name' => _x( 'Event Type', 'taxonomy singular name', 'rsvpmaker' ),
    'search_items' =>  __( 'Search Event Types','rsvpmaker' ),
    'all_items' => __( 'All Event Types','rsvpmaker' ),
    'parent_item' => __( 'Parent Event Type','rsvpmaker' ),
    'parent_item_colon' => __( 'Parent Event Type:','rsvpmaker' ),
    'edit_item' => __( 'Edit Event Type','rsvpmaker' ), 
    'update_item' => __( 'Update Event Type','rsvpmaker' ),
    'add_new_item' => __( 'Add New Event Type','rsvpmaker' ),
    'new_item_name' => __( 'New Event Type','rsvpmaker' ),
    'menu_name' => __( 'Event Type','rsvpmaker' ),
  ); 	

  register_taxonomy('rsvpmaker-type',array('rsvpmaker'), array(
    'hierarchical' => true,
    'labels' => $labels,
    'show_ui' => true,
    'query_var' => true,
  ));

/*     'rewrite' => array( 'slug' => 'rsvpmaker-type' ), */

//tweak for users who report "page not found" errors - flush rules on every init
global $rsvp_options;
if(isset($rsvp_options["flush"]) && $rsvp_options["flush"])
	flush_rewrite_rules();

// if there is a logged in user, set editing roles
global $current_user;
if( isset($current_user) )
	rsvpmaker_roles();

}

//make sure new rules will be generated for custom post type - flush for admin but not for regular site visitors
if(!isset($rsvp_options["flush"]))
	add_action('admin_init','flush_rewrite_rules');

function cpevent_activate() {
global $wpdb;
global $rsvp_options;

require_once(ABSPATH . 'wp-admin/includes/upgrade.php');

$sql = "CREATE TABLE `".$wpdb->prefix."rsvpmaker` (
  `id` int(11) NOT NULL auto_increment,
  `email` varchar(255)   CHARACTER SET utf8 COLLATE utf8_general_ci  default NULL,
  `yesno` tinyint(4) NOT NULL default '0',
  `first` varchar(255)  CHARACTER SET utf8 COLLATE utf8_general_ci  NOT NULL default '',
  `last` varchar(255)  CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL default '',
  `details` text  CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `event` int(11) NOT NULL default '0',
  `owed` float(6,2) NOT NULL default '0.00',
  `amountpaid` float(6,2) NOT NULL default '0.00',
  `master_rsvp` int(11) NOT NULL default '0',
  `guestof` varchar(255)   CHARACTER SET utf8 COLLATE utf8_general_ci  default NULL,
  `note` text   CHARACTER SET  utf8 COLLATE utf8_general_ci NOT NULL,
  `participants` INT NOT NULL DEFAULT '0',
  `user_id` INT NOT NULL DEFAULT '0',
  `timestamp` timestamp NOT NULL default CURRENT_TIMESTAMP on update CURRENT_TIMESTAMP,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8;";
dbDelta($sql);

$sql = "CREATE TABLE `".$wpdb->prefix."rsvp_volunteer_time` (
  `id` int(11) NOT NULL auto_increment,
  `event` int(11) NOT NULL default '0',
  `rsvp` int(11) NOT NULL default '0',
  `time` int(11) default '0',
  `participants` int(11) NOT NULL default '0',
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8;";
dbDelta($sql);

$rsvp_options["dbversion"] = 6;
update_option('RSVPMAKER_Options',$rsvp_options);

$sql = "SELECT slug FROM ".$wpdb->prefix."terms JOIN `".$wpdb->prefix."term_taxonomy` on ".$wpdb->prefix."term_taxonomy.term_id= ".$wpdb->prefix."terms.term_id WHERE taxonomy='rsvpmaker-type' AND slug='featured'";

if(! $wpdb->get_var($sql) )
	{
	wp_insert_term(
  'Featured', // the term 
  'rsvpmaker-type', // the taxonomy
  array(
    'description'=> 'Featured event. Can be used to put selected events in a listing, for example on the home page',
    'slug' => 'featured'
  )
);
	}
}

register_activation_hook( __FILE__, 'cpevent_activate' );

//upgrade database if necessary
if($rsvp_options["dbversion"] < 4)
	{
	cpevent_activate();
	//correct character encoding error in early releases
	global $wpdb;
	$wpdb->query("ALTER TABLE `wp_rsvpmaker` CHANGE `first` `first` VARCHAR( 255 ) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT ''");
	$wpdb->query("ALTER TABLE `wp_rsvpmaker` CHANGE `last` `last` VARCHAR( 255 ) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT ''");
	$wpdb->query("ALTER TABLE `wp_rsvpmaker` CHANGE `email` `email` VARCHAR( 255 ) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT ''");	
	$wpdb->query("ALTER TABLE `wp_rsvpmaker` CHANGE `guestof` `guestof` VARCHAR( 255 ) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT ''");	
	$wpdb->query("ALTER TABLE `wp_rsvpmaker` CHANGE `details` `details` TEXT CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL ");	
	$wpdb->query("ALTER TABLE `wp_rsvpmaker` CHANGE `note` `note` TEXT CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL ");
	}
elseif($rsvp_options["dbversion"] < 5)
	cpevent_activate();
if(!empty($rsvp_options["dbversion"]) && ($rsvp_options["dbversion"] < 6))
	{
	convert_date_meta();
	$rsvp_options["dbversion"] = 6;
	update_option('RSVPMAKER_Options',$rsvp_options);
	}

function convert_date_meta() {

global $wpdb;
$date_table = $wpdb->prefix.rsvp_dates;
$sql = "SELECT * FROM $date_table";
$results = $wpdb->get_results($sql);
foreach($results as $row)
{
	add_post_meta($row->postID,'_rsvp_dates',$row->datetime);
	if($row->duration)
		add_post_meta($row->postID,'_'.$row->datetime,$row->duration);	
}
// fix for duplicate dates
rsvpmaker_duplicate_dates();
}

function rsvpmaker_template_order( $templates='' )
{
global $post;
if($post->post_type != 'rsvpmaker')
    return $templates;
global $rsvp_options;

if(!is_array($templates) && strpos($templates, 'rsvpmaker' ) )
   	 return $templates;	 

if(empty($rsvp_options['rsvp_template']))
	$choices = array("single-rsvpmaker.php");
else
	$choices = array("single-rsvpmaker.php",$rsvp_options['rsvp_template']);

if(!in_array('page.php',$choices))
	$choices[] = 'page.php';
$choices[] = 'single.php';
$choices[] = 'index.php';

$templates = locate_template($choices,false);
return $templates;
}
add_filter( 'single_template', 'rsvpmaker_template_order',99 );

//add_filter( 'template_include', 'var_template_include', 1000 );
function var_template_include( $t ){
	echo $t;
	exit();
}

function log_paypal($message) {
global $post;
$ts = date('r');
$invoice = $_SESSION["invoice"];
$message .= "\n<br /><br />Post ID: ".$post->ID;
$message .= "\n<br /><br />Invoice: ".$invoice;
$message .= "\n<br />Email: ".$_SESSION["payer_email"];
$message .= "\n<br />Time: ".$ts;
add_post_meta($post->ID, '_paypal_log', $message);
}

add_action('log_paypal','log_paypal');

if(!function_exists('rsvpmaker_permalink_query') )
{
function rsvpmaker_permalink_query ($id, $query = '') {

$key = "pquery_".$id;
$p = wp_cache_get($key);
if(!$p)
	{
		$p = get_post_permalink($id);
		$p .= strpos($p,'?') ? '&' : '?';
		wp_cache_set($key,$p);
	}

if(is_array($query) )
	{
		foreach($query as $name => $value)
			$qstring .= $name.'='.$value.'&';
	}
else
	{
		$qstring = $query;
	}
	
	return $p.$qstring;
	
}
} // end function exists

function fix_timezone() {
$timezone = get_option('timezone_string');
if(!empty($timezone) )
	date_default_timezone_set($timezone);
}

function get_rsvp_date($post_id)
{
global $wpdb;
$wpdb->show_errors();
$sql = "SELECT meta_value FROM ".$wpdb->postmeta." WHERE post_id=".$post_id." AND meta_key='_rsvp_dates' ORDER BY meta_value";
return $wpdb->get_var($sql);
}

function get_rsvp_dates($post_id, $obj = false)
{
global $wpdb;
$wpdb->show_errors();
$sql = "SELECT * FROM ".$wpdb->postmeta." WHERE post_id=".$post_id." AND meta_key='_rsvp_dates' ORDER BY meta_value";
$results = $wpdb->get_results($sql);
foreach($results as $row)
	{
	$drow = array();
	$datetime = $row->meta_value;
	$drow["meta_id"] = $row->meta_id;
	$drow["datetime"] = $datetime;
	$drow["duration"] = get_post_meta($post_id,'_'.$datetime, true);
	if($obj)
		$drow = (object) $drow;
	$dates[] = $drow;
	}
return $dates;
}

function get_rsvp_event($where, $output = OBJECT)
{
global $wpdb;
	$sql = "SELECT DISTINCT $wpdb->posts.ID as postID, $wpdb->posts.*, a1.meta_value as datetime
	 FROM ".$wpdb->posts."
	 JOIN ".$wpdb->postmeta." a1 ON ".$wpdb->posts.".ID =a1.post_id AND a1.meta_key='_rsvp_dates'
	 WHERE a1.meta_value > CURDATE() AND (post_status='publish' OR post_status='draft') ";
	 if( !empty($where) )
		$sql .= ' AND '.$where.' ';
	$sql .= ' ORDER BY a1.meta_value ';
return $wpdb->get_row($sql);
}

function get_events_by_template($template_id, $order = 'ASC', $output = OBJECT) {
global $wpdb;
	$sql = "SELECT DISTINCT $wpdb->posts.ID as postID, $wpdb->posts.*, a1.meta_value as datetime, a2.meta_value as template
	 FROM ".$wpdb->posts."
	 JOIN ".$wpdb->postmeta." a1 ON ".$wpdb->posts.".ID =a1.post_id AND a1.meta_key='_rsvp_dates'
	 JOIN ".$wpdb->postmeta." a2 ON ".$wpdb->posts.".ID =a2.post_id AND a2.meta_key='_meet_recur' AND a2.meta_value=".$template_id." 
	 WHERE a1.meta_value > CURDATE() AND post_status='publish'
	 ORDER BY a1.meta_value ".$order;
	$wpdb->show_errors();
	return $wpdb->get_results($sql, $output);
}

function get_future_events ($where = '', $limit='', $output = OBJECT) {
global $wpdb;
$wpdb->show_errors();
	$sql = "SELECT DISTINCT $wpdb->posts.ID as postID, $wpdb->posts.*, a1.meta_value as datetime, a1.meta_value as datetime, date_format(a1.meta_value,'%M %e, %Y') as date
	 FROM ".$wpdb->posts."
	 JOIN ".$wpdb->postmeta." a1 ON ".$wpdb->posts.".ID =a1.post_id AND a1.meta_key='_rsvp_dates'
	 WHERE a1.meta_value > CURDATE() AND post_status='publish' ";
	 if( !empty($where) )
		$sql .= ' AND '.$where.' ';
	$sql .= ' ORDER BY a1.meta_value ';
	 if( !empty($limit) )
		$sql .= ' LIMIT 0,'.$limit.' ';
	return $wpdb->get_results($sql, $output);
}

function get_past_events ($where = '', $limit='', $output = OBJECT) {
global $wpdb;
$wpdb->show_errors();
	$sql = "SELECT DISTINCT $wpdb->posts.ID as postID, $wpdb->posts.*, a1.meta_value as datetime,date_format(a1.meta_value,'%M %e, %Y') as date
	 FROM ".$wpdb->posts."
	 JOIN ".$wpdb->postmeta." a1 ON ".$wpdb->posts.".ID =a1.post_id AND a1.meta_key='_rsvp_dates'
	 WHERE a1.meta_value < NOW() AND (post_status='publish' OR post_status='draft') ";
	 if( !empty($where) )
		$sql .= ' AND '.$where.' ';
	$sql .= ' ORDER BY a1.meta_value DESC';
	 if( !empty($limit) )
		$sql .= ' LIMIT 0,'.$limit.' ';
	return $wpdb->get_results($sql);
}

function get_events_dropdown () {
$options = '<optgroup label="'.__('Future Events','rsvpmaker').'">'."\n";
$future = get_future_events();
foreach($future as $event)
	{
	if(get_post_meta($event->ID,'_rsvp_on',true))
	$options .= sprintf('<option value="%s">%s - %s</option>'."\n",$event->ID,$event->post_title,date('F j, Y',strtotime($event->datetime)));
	}
$options .= "<optiongroup>"."\n";

$options .= '<optgroup label="'.__('Recent Events','rsvpmaker').'">'."\n";
$past = get_past_events('',50);
foreach($past as $event)
	{
	if(get_post_meta($event->ID,'_rsvp_on',true))
	$options .= sprintf('<option value="%s">%s - %s</option>'."\n",$event->ID,$event->post_title,date('F j, Y',strtotime($event->datetime)));
	}
$options .= "<optiongroup>"."\n";
return $options;
}

function format_cddate($year,$month,$day,$hours,$minutes )
{
	$month = (int) $month;
	if($month < 10)
		$month = '0'.$month;
	$day = (int) $day;
	if($day < 10)
		$day = '0'.$day;
	return $year.'-'.$month.'-'.$day.' '.$hours.':'.$minutes.':00';	
}

function update_rsvpmaker_dates($postID, $dates_array,$durations_array) {
$current_dates = get_post_meta($postID,'_rsvp_dates',false);

foreach($dates_array as $index => $cddate)
	{
		$duration = $durations_array[$index];
		if(empty( $current_dates ) )
			 add_rsvpmaker_date($postID,$cddate,$duration);
		elseif( in_array($cddate,$current_dates) )
			 update_post_meta($postID,'_'.$cddate,$duration);
		else
			 add_rsvpmaker_date($postID,$cddate,$duration);
		$current_dates[] = $cddate;
	}

$missing = array_diff($current_dates,$dates_array);
if(!empty($missing) )
	{
	foreach($missing as $cddate)
		delete_rsvpmaker_date($postID,$cddate);
	}
}

function delete_rsvpmaker_date($postID,$cddate) {
delete_post_meta($postID,'_rsvp_dates',$cddate);
delete_post_meta($postID,'_'.$cddate);
}

function add_rsvpmaker_date($postID,$cddate,$duration='') {
add_post_meta($postID,'_rsvp_dates',$cddate);
add_post_meta($postID,'_'.$cddate,$duration);
}

function update_rsvpmaker_date($postID,$cddate,$duration='') {
update_post_meta($postID,'_rsvp_dates',$cddate);
update_post_meta($postID,'_'.$cddate,$duration);
}

function is_rsvpmaker_future($event_id) {
global $wpdb;
$sql = "SELECT meta_value FROM ".$wpdb->postmeta." WHERE meta_key='_rsvp_dates' AND meta_value > CURDATE() AND post_id=".$event_id;
$date = $wpdb->get_var($sql);
return (!empty($date));
}

function rsvpmaker_duplicate_dates() {
global $wpdb;
	$sql = "SELECT $wpdb->posts.ID as postID, $wpdb->posts.*, a1.meta_value as datetime, meta_id
	 FROM ".$wpdb->posts."
	 JOIN ".$wpdb->postmeta." a1 ON ".$wpdb->posts.".ID =a1.post_id AND a1.meta_key='_rsvp_dates'
	 ORDER BY postID, a1.meta_value";
$results = $wpdb->get_results($sql);
foreach($results as $row)
	{
	$slug = $row->datetime.$row->postID;
	$dup = (empty($count[$slug])) ? false : true;
	if($dup)
		{
		$wpdb->query("DELETE FROM $wpdb->postmeta WHERE meta_id=".$row->meta_id);
		echo 'DUPLICATE<br />';
		}
	if(isset($_GET["clean_duplicate_dates"]) && isset($_GET["debug"]))
		printf('<p>%s<br />%s %s</p>',$row->post_title,$row->datetime,$row->meta_id);
	$count[$slug]++;
	}
exit();
}
if(isset($_GET["clean_duplicate_dates"]))
	add_action('init','rsvpmaker_duplicate_dates');

function rsvpmaker_menu_order($menu_ord) {
    if (!$menu_ord) return true;
 
 	foreach($menu_ord as $menu_item)
		{
			if($menu_item == 'edit.php?post_type=page')
				{
				$neworder[] = 'edit.php?post_type=page';
				$neworder[] = 'edit.php?post_type=rsvpmaker';
				$neworder[] = 'edit.php?post_type=rsvpemail';
				}
			elseif(($menu_item == 'edit.php?post_type=rsvpmaker') || ($menu_item == 'edit.php?post_type=rsvpemail'))
				;
			else
				$neworder[] = $menu_item;			
		}
     
    return $neworder;
}
add_filter('custom_menu_order', 'rsvpmaker_menu_order'); // Activate custom_menu_order
add_filter('menu_order', 'rsvpmaker_menu_order');

?>