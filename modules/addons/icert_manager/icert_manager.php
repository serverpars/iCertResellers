<?php
    
    if (!defined("WHMCS")) {
        die("This file cannot be accessed directly");
    }
    
    function _icert_manager_loadLang()
    {
        global $_LANG;
        $language = isset($_SESSION['Language']) ? $_SESSION['Language'] : 'english';
        
        $validLanguages = ['english', 'farsi', 'persian'];
        $langFile = 'english.php';
        
        if (in_array(strtolower($language), $validLanguages)) {
            if (strtolower($language) === 'persian') {
                $langFile = 'farsi.php';
            } else {
                $langFile = strtolower($language) . '.php';
            }
        }
        
        $langFilePath = __DIR__ . '/lang/' . $langFile;
        if (file_exists($langFilePath)) {
            include $langFilePath;
        } else {
            include __DIR__ . '/lang/english.php';
        }
        
        return $_LANG;
    }

    function icert_manager_config()
    {
        $_LANG = _icert_manager_loadLang();
        return [
            'name' => $_LANG['icert_manager_name'],
            'description' => $_LANG['icert_manager_description'],
            'version' => '1.0',
            'author' => (isset($_SESSION['Language']) && strtolower($_SESSION['Language']) === 'english') ? 'my-SSL' : 'iCert',
            'fields' => [
                'api_hostname' => [
                    'FriendlyName' => $_LANG['icert_manager_api_hostname'],
                    'Type' => 'text',
                    'Size' => '50',
                    'Default' => 'api.icert.ca',
                    'Description' => $_LANG['icert_manager_api_hostname_desc'],
                ],
                'api_key' => [
                    'FriendlyName' => $_LANG['icert_manager_api_key'],
                    'Type' => 'password',
                    'Size' => '100',
                    'Description' => $_LANG['icert_manager_api_key_desc'],
                ],
                'auth_id_email' => [
                    'FriendlyName' => $_LANG['icert_manager_auth_email'],
                    'Type' => 'text',
                    'Size' => '100',
                    'Description' => $_LANG['icert_manager_auth_email_desc'],
                ],
                'enable_logging' => [
                    'FriendlyName' => $_LANG['icert_manager_enable_logging'],
                    'Type' => 'yesno',
                    'Description' => $_LANG['icert_manager_enable_logging_desc'],
                ],
            ]
        ];
    }
    
    function icert_manager_activate()
    {
        $_LANG = _icert_manager_loadLang();
        return [
            'status' => 'success',
            'description' => $_LANG['icert_manager_activate_success'],
        ];
    }
    
    function icert_manager_deactivate()
    {
        $_LANG = _icert_manager_loadLang();
        return [
            'status' => 'success',
            'description' => $_LANG['icert_manager_deactivate_success'],
        ];
    }
    
    function icert_manager_output($vars)
    {
        $action = isset($_REQUEST['action']) ? $_REQUEST['action'] : 'dashboard';
        
        $controllerPath = __DIR__ . '/lib/Admin/Controller.php';
        
        if (file_exists($controllerPath)) {
            require_once $controllerPath;
            
            $controller = new \WHMCS\Module\Addon\iCertManager\Admin\Controller();
            
            if (is_callable([$controller, $action])) {
                $controller->$action($vars);
            } else {
                echo '<div class="alert alert-danger">Invalid action requested.</div>';
            }
        } else {
            echo '<div class="alert alert-danger">Admin controller file not found!</div>';
        }
    }