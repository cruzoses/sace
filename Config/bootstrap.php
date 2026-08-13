<?php
/**
 * This file is loaded automatically by the app/webroot/index.php file after core.php
 *
 * This file should load/create any application wide configuration settings, such as
 * Caching, Logging, loading additional configuration files.
 *
 * You should also use this file to include any files that provide global functions/constants
 * that your application uses.
 *
 * CakePHP(tm) : Rapid Development Framework (https://cakephp.org)
 * Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 *
 * Licensed under The MIT License
 * For full copyright and license information, please see the LICENSE.txt
 * Redistributions of files must retain the above copyright notice.
 *
 * @copyright     Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 * @link          https://cakephp.org CakePHP(tm) Project
 * @package       app.Config
 * @since         CakePHP(tm) v 0.10.8.2117
 * @license       https://opensource.org/licenses/mit-license.php MIT License
*/

# Useful when putting a string together in PHP
define('LF', PHP_EOL);
define('NL', "\n"); // new line
define('CR', "\r"); // carriage return
define('TB', "\t"); // tabulator
define('BR', '<br />'); // line break

# Make the app and l10n play nice with Windows.
if (substr(PHP_OS, 0, 3) == 'WIN') {
    define('WINDOWS', true);
} else {
    define('WINDOWS', false);
}

define('FORMAT_DB_DATETIME','Y-m-d H:i:s');	// used in date(...)
define('FORMAT_DB_DATE','Y-m-d');
define('FORMAT_DB_TIME','H:i:s');

define('DEFAULT_DATETIME',  '0000-00-00 00:00:00');
define('DEFAULT_DATE',      '0000-00-00');
define('DEFAULT_TIME',      '00:00:00');

define('OUTSERVICE',false);
// Setup a 'default' cache configuration for use in the application.
Cache::config('default', array('engine' => 'File'));

/**
 * The settings below can be used to set additional paths to models, views and controllers.
 *
 * App::build(array(
 *     'Model'                     => array('/path/to/models/', '/next/path/to/models/'),
 *     'Model/Behavior'            => array('/path/to/behaviors/', '/next/path/to/behaviors/'),
 *     'Model/Datasource'          => array('/path/to/datasources/', '/next/path/to/datasources/'),
 *     'Model/Datasource/Database' => array('/path/to/databases/', '/next/path/to/database/'),
 *     'Model/Datasource/Session'  => array('/path/to/sessions/', '/next/path/to/sessions/'),
 *     'Controller'                => array('/path/to/controllers/', '/next/path/to/controllers/'),
 *     'Controller/Component'      => array('/path/to/components/', '/next/path/to/components/'),
 *     'Controller/Component/Auth' => array('/path/to/auths/', '/next/path/to/auths/'),
 *     'Controller/Component/Acl'  => array('/path/to/acls/', '/next/path/to/acls/'),
 *     'View'                      => array('/path/to/views/', '/next/path/to/views/'),
 *     'View/Helper'               => array('/path/to/helpers/', '/next/path/to/helpers/'),
 *     'Console'                   => array('/path/to/consoles/', '/next/path/to/consoles/'),
 *     'Console/Command'           => array('/path/to/commands/', '/next/path/to/commands/'),
 *     'Console/Command/Task'      => array('/path/to/tasks/', '/next/path/to/tasks/'),
 *     'Lib'                       => array('/path/to/libs/', '/next/path/to/libs/'),
 *     'Locale'                    => array('/path/to/locales/', '/next/path/to/locales/'),
 *     'Vendor'                    => array('/path/to/vendors/', '/next/path/to/vendors/'),
 *     'Plugin'                    => array('/path/to/plugins/', '/next/path/to/plugins/'),
 * ));
*/

/**
 * Custom Inflector rules can be set to correctly pluralize or singularize table, model, controller names or whatever other
 * string is passed to the inflection functions
 *
 * Inflector::rules('singular', array('rules' => array(), 'irregular' => array(), 'uninflected' => array()));
 * Inflector::rules('plural', array('rules' => array(), 'irregular' => array(), 'uninflected' => array()));
*/

/**
 * Plugins need to be loaded manually, you can either load them one by one or all of them in a single call
 * Uncomment one of the lines below, as you need. Make sure you read the documentation on CakePlugin to use more
 * advanced ways of loading plugins
 *
 * CakePlugin::loadAll(); // Loads all plugins at once
 * CakePlugin::load('DebugKit'); // Loads a single plugin named DebugKit
*/
CakePlugin::load('Search');
CakePlugin::load('DebugKit');
CakePlugin::load('BoostCake', array('bootstrap' => true));
/**
 * To prefer app translation over plugin translation, you can set
 *
 * Configure::write('I18n.preferApp', true);
 */

/**
 * You can attach event listeners to the request lifecycle as Dispatcher Filter. By default CakePHP bundles two filters:
 *
 * - AssetDispatcher filter will serve your asset files (css, images, js, etc) from your themes and plugins
 * - CacheDispatcher filter will read the Cache.check configure variable and try to serve cached content generated from controllers
 *
 * Feel free to remove or add filters as you see fit for your application. A few examples:
 *
 * Configure::write('Dispatcher.filters', array(
 *		'MyCacheFilter', //  will use MyCacheFilter class from the Routing/Filter package in your app.
 *		'MyCacheFilter' => array('prefix' => 'my_cache_'), //  will use MyCacheFilter class from the Routing/Filter package in your app with settings array.
 *		'MyPlugin.MyFilter', // will use MyFilter class from the Routing/Filter package in MyPlugin plugin.
 *		array('callable' => $aFunction, 'on' => 'before', 'priority' => 9), // A valid PHP callback type to be called on beforeDispatch
 *		array('callable' => $anotherMethod, 'on' => 'after'), // A valid PHP callback type to be called on afterDispatch
 *
 * ));
 */
Configure::write('Dispatcher.filters', array(
	'AssetDispatcher',
	'CacheDispatcher'
));

/**
 * Configures default file logging options
 */
App::uses('CakeLog', 'Log');
CakeLog::config('debug', array(
	'engine' => 'File',
	'types' => array('notice', 'info', 'debug'),
	'file' => 'debug',
));
CakeLog::config('error', array(
	'engine' => 'File',
	'types' => array('warning', 'error', 'critical', 'alert', 'emergency'),
	'file' => 'error',
));

/**
 * convenience function to check on "empty()"
 * does also work with methods
 * 2009-06-15 ms
*/
function isEmpty($var = null) {
    if (empty($var)) {
        return true;
    }
    return false;
}

/**
 * of what type is the specific value
 * useful for cake < 2 - since cake2.0 it is integrated in debug()
 * 
 * @return type: NULL, array, bool, float, int, string, unknown
 * 2009-03-03 ms
 */
function valtyoe($value) {
    if ($value === null) {
        return 'NULL';
    } elseif (is_array($value)) {
        return '(array)'.'<pre>'.print_r($value,true).'</pre>';
    } elseif ($value === true) {
        return '(bool)TRUE';
    } elseif ($value === false) {
        return '(bool)FALSE';
    } elseif (is_numeric($value) && is_float($value)) {
        return '(float)'.$value;
    } elseif (is_numeric($value) && is_int($value)) {
        return '(int)'.$value;
    } elseif (is_string($value)) {
        return '(string)'.$value;
    } elseif (is_object($value)) {
        return '(object)'.get_class($value);
    } else {
        return '(unknown)'.$value;
    }
}

/**
 * uses native PHP function to retrieve infos about a filename etc.
 * @param string type (extension/ext, filename/file, basename/base, dirname/dir)
 * @param string filename to check on
 * //TODO: switch parameters!!!
 * 2009-01-22 ms
 */
function extractPathInfo($type = null, $filename) {
    switch ($type) {
        case 'extension':
        case 'ext':
            $infoType = PATHINFO_EXTENSION; break;
        case 'filename':
        case 'file':
            $infoType = PATHINFO_FILENAME; break;
        case 'basename':
        case 'base':
            $infoType = PATHINFO_BASENAME; break;
        case 'dirname':
        case 'dir':
            $infoType = PATHINFO_DIRNAME; break;
        default:
            $infoType = null;
    }
    return pathinfo($filename, $infoType);
}

/**
 * Shows pr() messages, even with debug=0
 *
 * @param mixed $content
 * @param string $class (optional)
 * 2009-04-07 ms
 */
function pre($array, $class = null) {
    $pre_array='';
    $pre_class='';
    if (is_array($array)) {
        if (!empty($class)){ $pre_class=' class="'.$class.'"'; }
        $pre_array='<pre'.$pre_class.'>'.print_r($array,true).'</pre>';
    } else {
        $pre_array = '<pre'.$pre_class.'>'.$array.'</pre>';
    }
    return $pre_array;
}

/**
 * Checks if the string [$haystack] contains [$needle]
 * @param string $haystack  Input string.
 * @param string $needle Needed char or string.
 * @return boolean
 */
function contains($haystack, $needle, $caseSensitive = false) {
	return (!$caseSensitive ? stripos($haystack, $needle) : strpos($haystack, $needle)) !== false;
}
  
  /**
   * Checks if the string [$haystack] starts with [$needle]
   * @param string $haystack  Input string.
   * @param string $needle Needed char or string.
   * @return boolean
*/
  function startsWith($haystack, $needle, $caseSensitive = false) {
	  if ($caseSensitive) {
		  return (mb_strpos($haystack, $needle) === 0);
	  }
	  return (mb_stripos($haystack, $needle) === 0);
  }
  
  /**
 * Checks if the String [$haystack] ends with [$needle]
 * @param string $haystack  Input string.
 * @param string $needle Needed char or string
 * @return boolean
 */
function endsWith($haystack, $needle, $caseSensitive = false) {
    if ($caseSensitive) {
        return mb_strrpos($haystack, $needle) === mb_strlen($haystack)-mb_strlen($needle);
    }
    return mb_strripos($haystack, $needle) === mb_strlen($haystack)-mb_strlen($needle);
}

/*** < PHP5.3 ***/
if (function_exists('lcfirst') === false) {
  	function lcfirst($str) {
  		return (string)(mb_strtolower(mb_substr($str,0,1)).mb_substr($str,1));
    }
}

spl_autoload_register( function($class) {
	foreach(App::path('vendors') as $base) {
		$path = $base . str_replace('\\', DS, $class) . '.php';
		if ( file_exists($path) ) 
			return include $path;            
        }
}, true);

Configure::load('sistema');