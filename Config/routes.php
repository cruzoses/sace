<?php
/**
 * Routes configuration
 *
 * In this file, you set up routes to your controllers and their actions.
 * Routes are very important mechanism that allows you to freely connect
 * different URLs to chosen controllers and their actions (functions).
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
 * @since         CakePHP(tm) v 0.2.9
 * @license       https://opensource.org/licenses/mit-license.php MIT License
*/

Router::parseExtensions();
Router::setExtensions(array('json', 'xml', 'csv', 'rss', 'pdf','xls','xlsx'));

/**
 * Here, we are connecting '/' (base path) to controller called 'Pages',
 * its action called 'display', and we pass a param to select the view file
 * to use (in this case, /app/View/Pages/home.ctp)...
*/
if( OUTSERVICE ){
    Router::connect('/', array('controller' => 'pages', 'action' => 'display', 'mantenimiento'));
}else{
    Router::connect('/', array('controller' => 'pages', 'action' => 'display', 'index'));
    Router::connect('/pages/*', array('controller' => 'pages', 'action' => 'display'));
}
/**
 * ...and connect the rest of 'Pages' controller's URLs.
*/

Router::connect('/login/*', array('controller' => 'usuarios', 'action' => 'login'));
Router::connect('/logout/*', array('controller' => 'usuarios', 'action' => 'logout'));
Router::connect('/perfil/*', array('controller' => 'usuarios', 'action' => 'perfil'));
Router::connect('/profesor/*', array('controller' => 'usuarios', 'action' => 'profesor'));
Router::connect('/nuevaclave/*', array('controller' => 'usuarios', 'action' => 'nuevaclave'));
Router::connect('/cambiaclave/*', array('controller' => 'usuarios', 'action' => 'cambiaclave'));

Router::connect('/facilitadores/*', array('controller' => 'docentes', 'action' => 'buscar'));
Router::connect('/buscarestudiante/*', array('controller' => 'datos', 'action' => 'index'));
Router::connect('/consultaestudiante/*', array('controller' => 'estudiantes', 'action' => 'consulta'));
Router::connect('/inscripcion/*', array('controller' => 'estudiante_cursos', 'action' => 'index'));
Router::connect('/evaluaciones/*', array('controller' => 'contenido_cursos', 'action' => 'index'));
Router::connect('/evaluacion/add/*', array('controller' => 'contenido_cursos', 'action' => 'add','*'));
Router::connect('/evaluacion/edit/*', array('controller' => 'contenido_cursos', 'action' => 'edit','*'));
Router::connect('/evaluacion/delete/*', array('controller' => 'contenido_cursos', 'action' => 'delete','*'));
Router::connect('/borrarcontenido/*', array('controller' => 'contenido_cursos', 'action' => 'ajaxdelete'));
Router::connect('/indicadores/*', array('controller' => 'contenidos', 'action' => 'index'));
Router::connect('/students/*', array('controller' => 'alumnos', 'action' => 'buscar'));
Router::connect('/aspirante/*', array('controller' => 'aspirantes', 'action' => 'registro'));
Router::connect('/gestionacademica/*', array('controller' => 'cursos', 'action' => 'avances'));

/**
 * Load all plugin routes. See the CakePlugin documentation on
 * how to customize the loading of plugin routes.
*/
CakePlugin::routes();

/**
 * Load the CakePHP default routes. Only remove this if you do not want to use
 * the built-in default routes.
*/
require CAKE . 'Config' . DS . 'routes.php';
