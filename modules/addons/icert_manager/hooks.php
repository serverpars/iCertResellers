<?php
    
    use WHMCS\Database\Capsule;
    use WHMCS\Module\Widget\AbstractWidget;
    
    if (!defined("WHMCS")) {
        die("This file cannot be accessed directly");
    }
    
    add_hook('AdminHomeWidgets', 1, function() {
        return new class extends AbstractWidget {
            protected $title = 'iCert Reseller Balance';
            protected $description = 'Displays the current iCert API account balance.';
            protected $weight = 80;
            protected $columns = 1;
            protected $cache = false;
            protected $cacheExpiry = 120;
            protected $requiredPermission = '';
            
            public function getData()
            {
                $apiClientPath = ROOTDIR . '/modules/servers/icertreseller/lib/ApiClient.php';
                if (!file_exists($apiClientPath)) {
                    return ['error' => 'ApiClient file not found.'];
                }
                require_once $apiClientPath;
                
                $settings = Capsule::table('tbladdonmodules')
                    ->where('module', 'icert_manager')
                    ->pluck('value', 'setting')
                    ->all();
                
                if (empty($settings['api_key'])) {
                    return ['error' => 'API credentials not configured.'];
                }
                
                try {
                    $apiClient = new ApiClient(
                        $settings['api_hostname'],
                        $settings['api_key'],
                        $settings['auth_id_email'],
                        false
                    );
                    
                    $result = $apiClient->getBalance();
                    
                    if (isset($result['balance'])) {
                        return ['balance' => number_format((float) $result['balance'], 2, '.', ',')];
                    }
                    
                    return ['error' => 'Could not retrieve balance.'];
                    
                } catch (Exception $e) {
                    return ['error' => $e->getMessage()];
                }
            }
            
            public function generateOutput($data)
            {
                if (isset($data['error'])) {
                    return <<<EOF
<div class="widget-content-padded">
    <div class="alert alert-danger">
        {$data['error']}
    </div>
</div>
EOF;
                }
                
                return <<<EOF
<div class="widget-content-padded">
    <div style="font-size: 2em; font-weight: bold; text-align: center;">
        {$data['balance']}
    </div>
    <div style="text-align: center; font-size: 0.9em;">
        Current Account Balance
    </div>
</div>
EOF;
            }
        };
    });
    
    add_hook('ProductConfigSave', 1, function($vars) {
        $productId = $vars['pid'];
        $moduleName = $vars['servertype'];
    
        if ($moduleName !== 'icertreseller') {
            return;
        }
    
        // 1. Check/Create "Domain" Custom Field
        $domainField = Capsule::table('tblcustomfields')
            ->where('type', 'product')
            ->where('relid', $productId)
            ->where('fieldname', 'like', 'Domain%')
            ->first();
    
        if (!$domainField) {
            Capsule::table('tblcustomfields')->insert([
                'type' => 'product',
                'relid' => $productId,
                'fieldname' => 'Domain',
                'fieldtype' => 'text',
                'description' => 'Supports wildcards (e.g., *.icer.ir)',
                'required' => 'on',
                'showorder' => 'on',
                'showinvoice' => 'on',
                'adminonly' => '',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
        }
    
        // 2. Check/Create "Service ID" Custom Field (Hidden/Admin Only)
        $serviceIdField = Capsule::table('tblcustomfields')
            ->where('type', 'product')
            ->where('relid', $productId)
            ->where('fieldname', 'like', 'Service ID%')
            ->first();
    
        if (!$serviceIdField) {
            Capsule::table('tblcustomfields')->insert([
                'type' => 'product',
                'relid' => $productId,
                'fieldname' => 'Service ID',
                'fieldtype' => 'text',
                'description' => 'Internal iCert Service ID',
                'required' => '',
                'showorder' => '',
                'showinvoice' => '',
                'adminonly' => 'on', // Hidden from client area
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
        }
    });
