<?php

/*
* @package   theme_ikbfu
* @copyright 2021 Gleb Lobanov
* @copyright 2022 Dmitry Kharchuk
* @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
*/

// This line protects the file from being accessed by a URL directly.                                                               
defined('MOODLE_INTERNAL') || die();                                                                                                
                                                                                                                                    
// This is used for performance, we don't need to know about these settings on every page in Moodle, only when                      
// we are looking at the admin settings pages.                                                                                      
if ($ADMIN->fulltree) {                                                                                                             
                                                                                                                                    
    // Boost provides a nice setting page which splits settings onto separate tabs. We want to use it here.                         
    $settings = new theme_boost_admin_settingspage_tabs('themesettingikbfu', get_string('configtitle', 'theme_ikbfu'));             
                                                                                                                                    
    // Each page is a tab - the first is the "General" tab.                                                                         
    $page = new admin_settingpage('theme_ikbfu_general', get_string('generalsettings', 'theme_ikbfu'));                             
                                                                                                                                    
    // Replicate the preset setting from boost.                                                                                     
    $name = 'theme_ikbfu/preset';                                                                                                   
    $title = get_string('preset', 'theme_ikbfu');                                                                                   
    $description = get_string('preset_desc', 'theme_ikbfu');                                                                        
    $default = 'default.scss';                                                                                                      
                                                                                                                                    
    // We list files in our own file area to add to the drop down. We will provide our own function to                              
    // load all the presets from the correct paths.                                                                                 
    $context = context_system::instance();                                                                                          
    $fs = get_file_storage();                                                                                                       
    $files = $fs->get_area_files($context->id, 'theme_ikbfu', 'preset', 0, 'itemid, filepath, filename', false);                    
                                                                                                                                    
    $choices = [];                                                                                                                  
    foreach ($files as $file) {                                                                                                     
        $choices[$file->get_filename()] = $file->get_filename();                                                                    
    }                                                                                                                               
    // These are the built in presets from Boost.                                                                                   
    $choices['default.scss'] = 'default.scss';                                                                                      
    $choices['plain.scss'] = 'plain.scss';                                                                                          
                                                                                                                                    
    $setting = new admin_setting_configselect($name, $title, $description, $default, $choices);                                     
    $setting->set_updatedcallback('theme_reset_all_caches');                                                                        
    $page->add($setting);                                                                                                           
                                             
    // Login Background image setting.
    $name = 'theme_ikbfu/loginbackgroundimage';
    $title = get_string('loginbackgroundimage', 'theme_ikbfu');
    $description = get_string('loginbackgroundimage_desc', 'theme_ikbfu');
    $setting = new admin_setting_configstoredfile($name, $title, $description, 'loginbackgroundimage');
    $setting->set_updatedcallback('theme_reset_all_caches');
    $page->add($setting);

    // Preset files setting.                                                                                                        
    $name = 'theme_ikbfu/presetfiles';                                                                                              
    $title = get_string('presetfiles','theme_ikbfu');                                                                               
    $description = get_string('presetfiles_desc', 'theme_ikbfu');                                                                   
                                                                                                                                    
    $setting = new admin_setting_configstoredfile($name, $title, $description, 'preset', 0,                                         
        array('maxfiles' => 20, 'accepted_types' => array('.scss')));                                                               
    $page->add($setting);     

    // Variable $brand-color.                                                                                                       
    // We use an empty default value because the default colour should come from the preset.                                        
    $name = 'theme_ikbfu/brandcolor';                                                                                               
    $title = get_string('brandcolor', 'theme_ikbfu');                                                                               
    $description = get_string('brandcolor_desc', 'theme_ikbfu');                                                                    
    $setting = new admin_setting_configcolourpicker($name, $title, $description, '');                                               
    $setting->set_updatedcallback('theme_reset_all_caches');                                                                        
    $page->add($setting);                                                                                                           
                                                                                                                                    
    // Must add the page after definiting all the settings!                                                                         
    $settings->add($page);                                                                                                          
                                                                                                                                    
    // Advanced settings.                                                                                                           
    $page = new admin_settingpage('theme_ikbfu_advanced', get_string('advancedsettings', 'theme_ikbfu'));                           
                                                                                                                                    
    // Raw SCSS to include before the content.                                                                                      
    $setting = new admin_setting_configtextarea('theme_ikbfu/scsspre',                                                              
        get_string('rawscsspre', 'theme_ikbfu'), get_string('rawscsspre_desc', 'theme_ikbfu'), '', PARAM_RAW);                      
    $setting->set_updatedcallback('theme_reset_all_caches');                                                                        
    $page->add($setting);                                                                                                           
                                                                                                                                    
    // Raw SCSS to include after the content.                                                                                       
    $setting = new admin_setting_configtextarea('theme_ikbfu/scss', get_string('rawscss', 'theme_ikbfu'),                           
        get_string('rawscss_desc', 'theme_ikbfu'), '', PARAM_RAW);                                                                  
    $setting->set_updatedcallback('theme_reset_all_caches');                                                                        
    $page->add($setting);                                                                                                           
                                                                                                                                    
    $settings->add($page); 
    // Experimental settings (ported from Boost 5.3: light/dark colour modes).
    // The settings themselves are stored in the theme_boost config namespace, because the colour mode
    // implementation (theme_boost\colour_mode, the SCSS in dark.scss and the switcher in the navbar)
    // lives in the parent Boost theme and reads exactly these config keys.
    $page = new admin_settingpage('theme_ikbfu_experimental', get_string('experimentalsettings', 'theme_boost'));

    // Colour modes. Off until a site opts in, because a plugin which has not been checked in dark mode can still
    // draw its pages in light colours.
    $name = 'theme_boost/enablecolourmodes';
    $title = get_string('enablecolourmodes', 'theme_boost');
    $description = get_string('enablecolourmodes_desc', 'theme_boost');
    $setting = new admin_setting_configcheckbox($name, $title, $description, 0);
    $page->add($setting);

    // Light while colour modes are experimental. Following the device would put everyone whose device asks for dark
    // into dark mode the moment a site ticks the setting above, including the guests and users who are not logged in
    // who never get the switcher to change it back. MDL-89379 restores the device default once the components have
    // all been converted.
    $name = 'theme_boost/defaultcolourmode';
    $title = get_string('defaultcolourmode', 'theme_boost');
    $description = get_string('defaultcolourmode_desc', 'theme_boost');
    $choices = [];
    foreach (\theme_boost\colour_mode::get_modes() as $mode) {
        $choices[$mode] = get_string('colourmode:' . $mode, 'theme_boost');
    }
    $setting = new admin_setting_configselect($name, $title, $description, \theme_boost\colour_mode::LIGHT, $choices);
    $page->add($setting);
    // The dependency goes on the tabs page rather than the tab: admin/settings.php reads the dependencies from the
    // top level page, and theme_boost_admin_settingspage_tabs::add_tab() copies a tab's settings up but not its
    // dependencies, so one recorded on the tab never reaches the JavaScript.
    $settings->hide_if('theme_boost/defaultcolourmode', 'theme_boost/enablecolourmodes', 'notchecked');

    $settings->add($page);                                                                                                         
}