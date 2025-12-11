<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');
/*
  | -------------------------------------------------------------------
  | DATABASE CONNECTIVITY SETTINGS
  | -------------------------------------------------------------------
  | This file will contain the settings needed to access your database.
  |
  | For complete instructions please consult the 'Database Connection'
  | page of the User Guide.
  |
  | -------------------------------------------------------------------
  | EXPLANATION OF VARIABLES
  | -------------------------------------------------------------------
  |
  |	['hostname'] The hostname of your database server.
  |	['username'] The username used to connect to the database
  |	['password'] The password used to connect to the database
  |	['database'] The name of the database you want to connect to
  |	['dbdriver'] The database type. ie: mysql.  Currently supported:
  mysql, mysqli, postgre, odbc, mssql, sqlite, oci8
  |	['dbprefix'] You can add an optional prefix, which will be added
  |				 to the table name when using the  Active Record class
  |	['pconnect'] TRUE/FALSE - Whether to use a persistent connection
  |	['db_debug'] TRUE/FALSE - Whether database errors should be displayed.
  |	['cache_on'] TRUE/FALSE - Enables/disables query caching
  |	['cachedir'] The path to the folder where cache files should be stored
  |	['char_set'] The character set used in communicating with the database
  |	['dbcollat'] The character collation used in communicating with the database
  |				 NOTE: For MySQL and MySQLi databases, this setting is only used
  | 				 as a backup if your server is running PHP < 5.2.3 or MySQL < 5.0.7.
  | 				 There is an incompatibility in PHP with mysql_real_escape_string() which
  | 				 can make your site vulnerable to SQL injection if you are using a
  | 				 multi-byte character set and are running versions lower than these.
  | 				 Sites using Latin-1 or UTF-8 database character set and collation are unaffected.
  |	['swap_pre'] A default table prefix that should be swapped with the dbprefix
  |	['autoinit'] Whether or not to automatically initialize the database.
  |	['stricton'] TRUE/FALSE - forces 'Strict Mode' connections
  |							- good for ensuring strict SQL while developing
  |
  | The $active_group variable lets you choose which connection group to
  | make active.  By default there is only one group (the 'default' group).
  |
  | The $active_record variables lets you determine whether or not to load
  | the active record class
 */

$active_group = ACTIVE_GROUP_DB;
$active_record = TRUE;


// $db['default']['username'] = 'postgres';
// $db['default']['password'] = 'magna';
// $db['default']['database'] = 'hrm_artdeco11';
// $db['default']['dbdriver'] = 'postgre';
// $db['default']['port']     = 5432;

 $db['default']['hostname'] = 'localhost';
 $db['default']['username'] = 'postgres';
 $db['default']['password'] = 'artdeco54';
 $db['default']['database'] = 'e-asset';
 $db['default']['dbdriver'] = 'postgre';
 $db['default']['port']     = 5432;

 $db['second']['hostname'] = 'localhost';
 $db['second']['username'] = 'postgres';
 $db['second']['password'] = 'artdeco54';
 $db['second']['database'] = 'e-master';
 $db['second']['dbdriver'] = 'postgre';
 $db['second']['port']     = 5432;

 $db['three']['hostname'] = 'localhost';
 $db['three']['username'] = 'postgres';
 $db['three']['password'] = 'artdeco54';
 $db['three']['database'] = 'e-master';
 $db['three']['dbdriver'] = 'postgre';
 $db['three']['port']     = 5432;
 
 
  $db['fourth']['hostname'] = 'localhost';
 $db['fourth']['username'] = 'postgres';
 $db['fourth']['password'] = 'artdeco54';
 $db['fourth']['database'] = 'hrm_artdecov2';
 $db['fourth']['dbdriver'] = 'postgre';
 $db['fourth']['port']     = 5432;

//
// $db['default']['dbprefix'] = '';
// $db['default']['pconnect'] = TRUE;
// $db['default']['db_debug'] = TRUE;
// $db['default']['cache_on'] = FALSE;
// $db['default']['cachedir'] = '';
// $db['default']['char_set'] = 'utf8';
// $db['default']['dbcollat'] = 'utf8_general_ci';
// $db['default']['swap_pre'] = '';
// $db['default']['autoinit'] = TRUE;
// $db['default']['stricton'] = FALSE;

//$db['default']['hostname'] = '212.121.11.50';
//$db['default']['username'] = 'postgres';
//$db['default']['password'] = 'solmit';
//$db['default']['database'] = 'hcis_bank_kaltim_mig_20150709';
//$db['default']['dbdriver'] = 'postgre';
//$db['default']['port']     = 5433;
//$db['default']['dbprefix'] = '';
//$db['default']['pconnect'] = TRUE;
//$db['default']['db_debug'] = FALSE;
//$db['default']['cache_on'] = FALSE;
//$db['default']['cachedir'] = '';
//$db['default']['char_set'] = 'utf8';
//$db['default']['dbcollat'] = 'utf8_general_ci';
//$db['default']['swap_pre'] = '';
//$db['default']['autoinit'] = TRUE;
//$db['default']['stricton'] = FALSE; 

//Konfigurasi database Moodle di Server
//$db['default_moodle']['hostname'] = '212.121.11.50';
//$db['default_moodle']['username'] = 'postgres';
//$db['default_moodle']['password'] = 'solmit';
//$db['default_moodle']['database'] = 'moodle';
//$db['default_moodle']['dbdriver'] = 'postgre';
//$db['default_moodle']['dbprefix'] = '';
//$db['default_moodle']['port']     = 5433;
//$db['default_moodle']['pconnect'] = TRUE;
//$db['default_moodle']['db_debug'] = TRUE;
//$db['default_moodle']['cache_on'] = FALSE;
//$db['default_moodle']['cachedir'] = '';
//$db['default_moodle']['char_set'] = 'utf8';
//$db['default_moodle']['dbcollat'] = 'utf8_general_ci';
//$db['default_moodle']['swap_pre'] = '';
//$db['default_moodle']['autoinit'] = TRUE;
//$db['default_moodle']['stricton'] = FALSE;
//
$db['attendance']['hostname'] = 'Driver={Microsoft Access Driver (*.mdb)};DBQ=D:\WARMAN\WEBSITE\kaltim\STNAPlus.MDB';
$db['attendance']['username'] = '';
$db['attendance']['password'] = '';
$db['attendance']['database'] = 'Driver={Microsoft Access Driver (*.mdb)};DBQ=D:\WARMAN\WEBSITE\kaltim\STNAPlus.MDB';
$db['attendance']['dbdriver'] = 'odbc';
$db['attendance']['dbprefix'] = '';
$db['attendance']['pconnect'] = TRUE;
$db['attendance']['db_debug'] = TRUE;
$db['attendance']['cache_on'] = FALSE;
$db['attendance']['cachedir'] = '';
$db['attendance']['char_set'] = 'utf8';
$db['attendance']['dbcollat'] = 'utf8_general_ci';
$db['attendance']['swap_pre'] = '';
$db['attendance']['autoinit'] = TRUE;
$db['attendance']['stricton'] = FALSE;


/* End of file database.php  uname = 'superadmin' password ='adminhrmis21'*/
/* Location: ./application/config/database.php */
