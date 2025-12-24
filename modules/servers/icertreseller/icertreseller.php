<?php
    
    use WHMCS\Database\Capsule;
    
    if (!defined("WHMCS")) {
        die("This file cannot be accessed directly");
    }
    
    function icertreseller_MetaData()
    {
        $author = 'iCert';
        if (isset($_SESSION['Language']) && strtolower($_SESSION['Language']) === 'english') {
            $author = 'my-SSL';
        }
        return [
            'DisplayName' => 'iCert Reseller Provisioning Module',
            'APIVersion' => '1.0',
            'RequiresServer' => false,
            'Author' => $author,
        ];
    }

    function icertreseller_AdminCustomButtonArray()
    {
        $_LANG = _icertreseller_loadLang();
        return [
            ($_LANG['icertreseller_admin_refresh_status'] ?? 'Refresh Status') => 'RefreshStatus',
            ($_LANG['icertreseller_admin_reissue'] ?? 'Reissue Certificate') => 'AdminReissueAccount',
            ($_LANG['icertreseller_admin_revoke'] ?? 'Revoke Certificate') => 'AdminRevokeAccount',
        ];
    }
    
    function icertreseller_ConfigOptions()
    {
        $_LANG = _icertreseller_loadLang();
        try {
            $api = _icertreseller_GetApiClient();
            $result = $api->getProducts();
            $options = [];
            if (isset($result['products']) && is_array($result['products'])) {
                foreach ($result['products'] as $product) {
                    $name = $product['name'];
                    if (isset($product['formatted_price_with_symbol'])) {
                         $name .= ' (' . $product['formatted_price_with_symbol'] . ')';
                    } elseif (isset($product['price'])) {
                        $name .= ' - ' . $product['price'];
                    } elseif (isset($product['cost'])) {
                        $name .= ' - ' . $product['cost'];
                    }
                    $options[$product['id']] = $name;
                }
            }
            if (empty($options)) {
                return [
                    'api_error' => [
                        'FriendlyName' => 'API Connection Error',
                        'Type' => 'na',
                        'Description' => '<div class="alert alert-danger">' . $_LANG['icertreseller_api_connection_error'] . '</div>',
                    ],
                ];
            }
            return [
                'product_id' => [
                    'FriendlyName' => $_LANG['icertreseller_ssl_product'],
                    'Type' => 'dropdown',
                    'Options' => $options,
                    'Description' => $_LANG['icertreseller_ssl_product_desc'],
                ],
                'ssl_domain_field' => [
                    'FriendlyName' => 'Domain Custom Field Name',
                    'Type' => 'text',
                    'Size' => '30',
                    'Default' => 'SSL Domain',
                    'Description' => 'Name of the custom field that stores the domain (Default: SSL Domain)',
                ],
                'service_id_field' => [
                    'FriendlyName' => 'Service ID',
                    'Type' => 'text',
                    'Size' => '30',
                    'Default' => 'Service ID',
                    'Description' => 'Custom field name to store iCert Service ID',
                ],
            ];
        } catch (Exception $e) {
            return [
                'api_error' => [
                    'FriendlyName' => $_LANG['icertreseller_module_config_error'],
                    'Type' => 'na',
                    'Description' => '<div class="alert alert-danger">' . $e->getMessage() . '</div>',
                ],
            ];
        }
    }
    
    function _icertreseller_loggingEnabled()
    {
        static $cache = null;
        if ($cache !== null) {
            return $cache;
        }
        try {
            $settings = Capsule::table('tbladdonmodules')->where('module', 'icert_manager')->pluck('value', 'setting')->all();
            $cache = !empty($settings['enable_logging']);
        } catch (Exception $e) {
            $cache = false;
        }
        return $cache;
    }

    function _icertreseller_GetApiClient()
    {
        $apiClientPath = __DIR__ . '/lib/ApiClient.php';
        if (!file_exists($apiClientPath)) {
            throw new Exception('ApiClient file not found.');
        }
        require_once $apiClientPath;
        $settings = Capsule::table('tbladdonmodules')->where('module', 'icert_manager')->pluck('value', 'setting')->all();
        if (empty($settings['api_key']) || empty($settings['auth_id_email']) || empty($settings['api_hostname'])) {
            throw new Exception('API credentials are not configured in the iCert Manager addon.');
        }
        $loggingEnabled = !empty($settings['enable_logging']);
        return new ApiClient($settings['api_hostname'], $settings['api_key'], $settings['auth_id_email'], $loggingEnabled);
    }

    function _icertreseller_forceLog($action, $request = null, $response = null, $meta = null)
    {
        if (!_icertreseller_loggingEnabled()) {
            return;
        }
        try {
            logModuleCall('icertreseller', $action, $request, $response, $meta, []);
        } catch (Exception $e) {
            // ignore
        }
        try {
            $now = date('Y-m-d H:i:s');
            Capsule::table('tblmodulelog')->insert([
                'module' => 'icertreseller',
                'action' => $action,
                'request' => is_string($request) ? $request : json_encode($request),
                'response' => is_string($response) ? $response : json_encode($response),
                'arrdata' => serialize($meta ?? []),
                'date' => $now,
            ]);
        } catch (Exception $e) {
            // ignore
        }
    }
    
    function _icertreseller_getServiceIdFromParams(array $params)
    {
        $tryValues = [];
        if (!empty($params['dedicatedip'])) {
            $tryValues[] = $params['dedicatedip'];
        }
        if (!empty($params['customfields']) && is_array($params['customfields'])) {
            foreach ($params['customfields'] as $key => $value) {
                $normalizedKey = strtolower(preg_replace('/[^a-z0-9]/', '', (string) $key)); // allow "Service ID", "service_id", etc.
                if (strpos($normalizedKey, 'serviceid') !== false && !empty($value)) {
                    $tryValues[] = $value;
                }
            }
        }
        try {
            $dbVal = Capsule::table('tblhosting')->where('id', $params['serviceid'])->value('dedicatedip') ?? '';
            if ($dbVal !== '') {
                $tryValues[] = $dbVal;
            }
            // Fallback: read Service ID custom field directly from DB when params lacked it
            $dbCf = Capsule::table('tblcustomfieldsvalues as v')
                ->join('tblcustomfields as f', 'f.id', '=', 'v.fieldid')
                ->where('v.relid', $params['serviceid'])
                ->where('f.type', 'product')
                ->where(function ($q) {
                    $q->where('f.fieldname', 'like', 'Service ID%')
                      ->orWhere('f.fieldname', 'like', '%service_id%')
                      ->orWhere('f.fieldname', 'like', '%service%');
                })
                ->value('v.value');
            if (!empty($dbCf)) {
                $tryValues[] = $dbCf;
            }
        } catch (Exception $e) {
            logModuleCall('icertreseller', __FUNCTION__, ['serviceid' => $params['serviceid'] ?? null], $e->getMessage(), []);
        }

        foreach ($tryValues as $val) {
            $id = (int) preg_replace('/[^0-9]/', '', (string) $val);
            if ($id > 0) {
                return $id;
            }
        }
        return 0;
    }

    function _icertreseller_saveServiceIdToCustomField($serviceId, $icertServiceId, $fieldName = 'Service ID')
    {
        try {
            $hosting = Capsule::table('tblhosting')->where('id', $serviceId)->first(['packageid']);
            if (!$hosting || empty($hosting->packageid)) {
                return;
            }
            $fieldId = Capsule::table('tblcustomfields')
                ->where('type', 'product')
                ->where('relid', $hosting->packageid)
                ->where('fieldname', $fieldName) // Exact match first
                ->value('id');
            
            // Fallback to loose match if exact not found
            if (!$fieldId) {
                 $fieldId = Capsule::table('tblcustomfields')
                    ->where('type', 'product')
                    ->where('relid', $hosting->packageid)
                    ->where('fieldname', 'like', $fieldName . '%')
                    ->value('id');
            }

            if (!$fieldId) {
                return;
            }
            $existing = Capsule::table('tblcustomfieldsvalues')
                ->where('fieldid', $fieldId)
                ->where('relid', $serviceId)
                ->first();
            if ($existing) {
                Capsule::table('tblcustomfieldsvalues')
                    ->where('fieldid', $fieldId)
                    ->where('relid', $serviceId)
                    ->update(['value' => $icertServiceId]);
            } else {
                Capsule::table('tblcustomfieldsvalues')->insert([
                    'fieldid' => $fieldId,
                    'relid' => $serviceId,
                    'value' => $icertServiceId,
                ]);
            }
        } catch (Exception $e) {
            logModuleCall('icertreseller', __FUNCTION__, ['serviceid' => $serviceId, 'icertServiceId' => $icertServiceId], $e->getMessage(), []);
        }
    }
    
    function _icertreseller_normalizeDomain(array $params)
    {
        $domain = trim($params['domain'] ?? '');
        $domainFromCustomField = false;
        if ($domain === '' && !empty($params['domainname'])) {
            $domain = trim($params['domainname']);
        }
        // Fallback to custom fields (e.g., when product type is "Other" and domain is collected as custom field)
        $targetField = strtolower(trim($params['ssl_domain_field'] ?? 'SSL Domain'));
        
        if ($domain === '' && !empty($params['customfields']) && is_array($params['customfields'])) {
            foreach ($params['customfields'] as $key => $value) {
                $normalizedKey = strtolower(preg_replace('/[^a-z0-9]/', '', (string) $key));
                $searchKey = strtolower(preg_replace('/[^a-z0-9]/', '', $targetField));
                
                // Check if key matches config or contains "domain" as generic fallback
                if (($normalizedKey === $searchKey || strpos($normalizedKey, 'domain') !== false) && !empty($value)) {
                    $domain = trim($value);
                    $domainFromCustomField = true;
                    // If exact match to config, break immediately
                    if ($normalizedKey === $searchKey) {
                        break;
                    }
                }
            }
        }
        // Fallback: read domain custom field directly from DB (when params array does not include customfields)
        if ($domain === '' && !empty($params['serviceid'])) {
            try {
                $targetField = $params['ssl_domain_field'] ?? 'SSL Domain';
                $dbDomainCf = Capsule::table('tblcustomfieldsvalues as v')
                    ->join('tblcustomfields as f', 'f.id', '=', 'v.fieldid')
                    ->where('v.relid', $params['serviceid'])
                    ->where('f.type', 'product')
                    ->where(function($q) use ($targetField) {
                         $q->where('f.fieldname', $targetField)
                           ->orWhere('f.fieldname', 'like', 'Domain%')
                           ->orWhere('f.fieldname', 'like', '%Review%'); // Just in case
                    })
                    ->orderByRaw("CASE WHEN f.fieldname = ? THEN 1 ELSE 2 END", [$targetField]) // Prioritize exact match
                    ->value('v.value');

                if (!empty($dbDomainCf)) {
                    $domain = trim($dbDomainCf);
                    $domainFromCustomField = true;
                }
            } catch (Exception $e) {
                logModuleCall('icertreseller', __FUNCTION__, ['serviceid' => $params['serviceid'] ?? null], $e->getMessage(), []);
            }
        }
        if ($domain === '' && !empty($params['serviceid'])) {
            try {
                $dbDomain = Capsule::table('tblhosting')->where('id', $params['serviceid'])->value('domain');
                if (!empty($dbDomain)) {
                    $domain = trim($dbDomain);
                }
            } catch (Exception $e) {
                logModuleCall('icertreseller', __FUNCTION__, ['serviceid' => $params['serviceid'] ?? null], $e->getMessage(), []);
            }
        }
        if (strpos($domain, '://') !== false) {
            $parsed = parse_url($domain, PHP_URL_HOST);
            if (!empty($parsed)) {
                $domain = $parsed;
            }
        }
        $domain = preg_replace('/\/.*/', '', $domain);
        
        // Check if product is Wildcard
        $isWildcardProduct = false;
        if (!empty($params['packageid'])) {
             try {
                $prodName = Capsule::table('tblproducts')->where('id', $params['packageid'])->value('name');
                if ($prodName && stripos($prodName, 'wildcard') !== false) {
                    $isWildcardProduct = true;
                }
             } catch (Exception $e) {}
        }
        
        $domain = _icertreseller_stripWildcard($domain, $isWildcardProduct);
        $domain = strtolower($domain);

        // اگر دامنه از کاستوم‌فیلد آمده باشد، در ستون domain سرویس هم ذخیره شود
        if ($domainFromCustomField && $domain !== '' && !empty($params['serviceid'])) {
            _icertreseller_updateServiceDomainIfEmptyOrWildcard($params['serviceid'], $domain, $isWildcardProduct);
        }

        return $domain;
    }

    function _icertreseller_stripWildcard($domain, $allowWildcard = false)
    {
        $domain = trim($domain);
        if ($allowWildcard) {
            // If wildcard is allowed, ensure it starts with *. if user typed *test.com or *.test.com
            // But usually we just want to NOT strip it.
            // Wait, if user types just 'test.com' for wildcard product, should we force add *. ?
            // User requirement: "should be able to put star". Implicitly: "if not wildcard, should NOT be able".
            // So we just refrain from stripping if allowWildcard is true.
            return $domain;
        }
        
        $clean = ltrim($domain, "*.");
        return $clean;
    }

    function _icertreseller_updateServiceDomainIfEmptyOrWildcard($serviceId, $newDomain, $isWildcard = false)
    {
        try {
            $current = Capsule::table('tblhosting')->where('id', $serviceId)->value('domain');
            $currentClean = _icertreseller_stripWildcard($current ?? '', $isWildcard);
            if ($currentClean === '' || strpos($current, '*') !== false) {
                Capsule::table('tblhosting')->where('id', $serviceId)->update(['domain' => $newDomain, 'updated_at' => date('Y-m-d H:i:s')]);
            }
        } catch (Exception $e) {
            logModuleCall('icertreseller', __FUNCTION__, ['serviceid' => $serviceId, 'newDomain' => $newDomain], $e->getMessage(), []);
        }
    }

    function _icertreseller_getCsrFromCustomField($serviceId)
    {
        try {
            return Capsule::table('tblcustomfieldsvalues as v')
                ->join('tblcustomfields as f', 'f.id', '=', 'v.fieldid')
                ->where('v.relid', $serviceId)
                ->where('f.type', 'product')
                ->where(function ($q) {
                    $q->where('f.fieldname', 'like', 'CSR%')
                      ->orWhere('f.fieldname', 'like', '%csr%');
                })
                ->value('v.value') ?? '';
        } catch (Exception $e) {
            logModuleCall('icertreseller', __FUNCTION__, ['serviceid' => $serviceId], $e->getMessage(), []);
            return '';
        }
    }
    
    function _icertreseller_normalizePem($content, $label = 'CERTIFICATE REQUEST')
    {
        $body = preg_replace('/-----BEGIN [^-]+-----/i', '', $content);
        $body = preg_replace('/-----END [^-]+-----/i', '', $body);
        $body = preg_replace('/\s+/', '', $body);
        $chunked = chunk_split($body, 64, "\n");
        return "-----BEGIN {$label}-----\n" . $chunked . "-----END {$label}-----";
    }

    function _icertreseller_encodeCsr($csr)
    {
        $normalized = trim((string) $csr);
        if ($normalized === '') {
            return '';
        }

        // اگر ورودی از قبل base64 PEM است و پس از decode شامل هدر صحیح است، همان را می‌فرستیم
        $decodedDirect = base64_decode($normalized, true);
        if ($decodedDirect !== false && stripos($decodedDirect, 'BEGIN CERTIFICATE REQUEST') !== false) {
            return $normalized;
        }

        // اگر ورودی PEM با هدر است، همان PEM را نرمال و سپس base64 می‌کنیم
        if (stripos($normalized, 'BEGIN CERTIFICATE REQUEST') !== false) {
            $pem = _icertreseller_normalizePem($normalized, 'CERTIFICATE REQUEST');
            return base64_encode($pem);
        }

        // اگر ورودی base64 بدون هدر است
        $compact = preg_replace('/\s+/', '', $normalized);
        $decodedCompact = base64_decode($compact, true);
        if ($decodedCompact !== false && $decodedCompact !== '') {
            if (stripos($decodedCompact, 'BEGIN CERTIFICATE REQUEST') !== false) {
                return $compact;
            }
            // محتوای DER را به PEM تبدیل و سپس base64 می‌کنیم
            $pem = "-----BEGIN CERTIFICATE REQUEST-----\n" . chunk_split(base64_encode($decodedCompact), 64, "\n") . "-----END CERTIFICATE REQUEST-----";
            return base64_encode($pem);
        }

        // در سایر حالت‌ها، متن را به PEM استاندارد تبدیل و سپس base64 می‌کنیم
        $pem = _icertreseller_normalizePem($normalized, 'CERTIFICATE REQUEST');
        return base64_encode($pem);
    }
    
    function _icertreseller_flattenErrors($errors)
    {
        if (empty($errors)) {
            return [];
        }
        if (is_string($errors)) {
            return [$errors];
        }
        $messages = [];
        $iterator = function ($items) use (&$messages, &$iterator) {
            if (is_array($items)) {
                foreach ($items as $value) {
                    if (is_array($value)) {
                        $iterator($value);
                    } elseif (!empty($value)) {
                        $messages[] = (string) $value;
                    }
                }
            } elseif (!empty($items)) {
                $messages[] = (string) $items;
            }
        };
        $iterator($errors);
        return array_values(array_unique(array_filter($messages)));
    }
    
    function _icertreseller_loadLang()
    {
        global $_LANG;
        $language = isset($_SESSION['Language']) ? $_SESSION['Language'] : 'english';
        
        // Map WHMCS language names to our file names if needed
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

    function _icertreseller_getApiMessage(array $response, $default = 'An unknown error occurred.')
    {
        $_LANG = _icertreseller_loadLang();
        
        $message = $default;
        
        if (isset($response['message']) && $response['message'] !== '') {
            $message = $response['message'];
        } elseif (isset($response['error']) && $response['error'] !== '') {
            $message = $response['error'];
        } elseif (isset($response['errors'])) {
            $flattened = _icertreseller_flattenErrors($response['errors']);
            if (!empty($flattened)) {
                $message = implode(', ', $flattened);
            }
        }
        
        // Map known API errors to translated strings
        $errorMap = [
            'The csr must be a valid CSR in PEM format after decoding.' => 'icertreseller_api_error_csr_invalid',
            'The service id field is required.' => 'icertreseller_api_error_service_id_required',
        ];
        
        if (isset($errorMap[$message]) && isset($_LANG[$errorMap[$message]])) {
            return $_LANG[$errorMap[$message]];
        }
        
        // Remove duplicated messages (e.g. API returning same item twice)
        $parts = array_values(array_unique(array_filter(array_map('trim', explode(',', $message)))));
        if (count($parts) >= 1) {
            $message = implode(', ', $parts);
        }

        if (strpos($message, 'Certificate configuration submitted successfully') !== false) {
             return $_LANG['icertreseller_config_submitted_success'] ?? 'پیکربندی با موفقیت انجام شد. لطفاً ایمیل تأیید را بررسی کنید.';
        }

        return $message;
    }
    
    function _icertreseller_apiCallSuccessful($response)
    {
        if (!is_array($response)) {
            return false;
        }
        if (isset($response['_http_code']) && ($response['_http_code'] >= 200 && $response['_http_code'] < 300) && empty($response['errors']) && !isset($response['error'])) {
            return true;
        }
        if (isset($response['status'])) {
            return strtolower($response['status']) === 'success';
        }
        return empty($response['errors']) && !isset($response['error']);
    }
    
    function icertreseller_CreateAccount($params)
    {
        $_LANG = _icertreseller_loadLang();
        $existingServiceId = _icertreseller_getServiceIdFromParams($params);
        if (!empty($existingServiceId)) {
            return $_LANG['icertreseller_service_already_exists'];
        }
        
        $domain = _icertreseller_normalizeDomain($params);
        if (empty($domain)) {
            return $_LANG['icertreseller_domain_required'];
        }
        
        try {
            $api = _icertreseller_GetApiClient();
            $productId = $params['configoption1'];
            $result = $api->createOrder($productId, $domain);
            if (isset($result['service_id'])) {
                // فقط در فیلد سفارشی ذخیره می‌کنیم تا Dedicated IP خالی بماند
                $serviceIdField = $params['service_id_field'] ?? 'Service ID';
                _icertreseller_saveServiceIdToCustomField($params['serviceid'], $result['service_id'], $serviceIdField);
                return 'success';
            } else {
                $error = _icertreseller_getApiMessage($result, $_LANG['icertreseller_order_create_fail']);
                logModuleCall('icertreseller', __FUNCTION__, $params, $result, [], []);
                return $error;
            }
        } catch (Exception $e) {
            logModuleCall('icertreseller', __FUNCTION__, $params, $e->getMessage(), $e->getTraceAsString());
            return $e->getMessage();
        }
    }
    
    function icertreseller_TerminateAccount($params)
    {
        $_LANG = _icertreseller_loadLang();
        try {
            $api = _icertreseller_GetApiClient();
            $icertServiceId = _icertreseller_getServiceIdFromParams($params);
            if (empty($icertServiceId)) {
                return $_LANG['icertreseller_service_id_not_found'];
            }
            $result = $api->revokeSsl($icertServiceId);
            if (_icertreseller_apiCallSuccessful($result)) {
                return 'success';
            }
            return _icertreseller_getApiMessage($result, $_LANG['icertreseller_revoke_unknown_error']);
        } catch (Exception $e) {
            logModuleCall('icertreseller', __FUNCTION__, $params, $e->getMessage(), $e->getTraceAsString());
            return $e->getMessage();
        }
    }

    function icertreseller_RefreshStatus($params)
    {
        $_LANG = _icertreseller_loadLang();
        try {
            $api = _icertreseller_GetApiClient();
            $icertServiceId = _icertreseller_getServiceIdFromParams($params);
            if (empty($icertServiceId) || (int) $icertServiceId <= 0) {
                return $_LANG['icertreseller_service_id_not_found'];
            }
            $statusResult = $api->getStatus($icertServiceId);
            if (_icertreseller_apiCallSuccessful($statusResult)) {
                return 'success'; // WHMCS expects "success" to avoid Module Command Error
            }
            return _icertreseller_getApiMessage($statusResult, $_LANG['icertreseller_status_fetch_error']);
        } catch (Exception $e) {
            logModuleCall('icertreseller', __FUNCTION__, $params, $e->getMessage(), $e->getTraceAsString());
            return $e->getMessage();
        }
    }

    function icertreseller_AdminReissueAccount($params)
    {
        $_LANG = _icertreseller_loadLang();
        try {
            $api = _icertreseller_GetApiClient();
            $icertServiceId = _icertreseller_getServiceIdFromParams($params);
            if (empty($icertServiceId) || (int) $icertServiceId <= 0) {
                return $_LANG['icertreseller_service_id_not_found'];
            }
            $csr = _icertreseller_getCsrFromCustomField($params['serviceid']);
            if (empty($csr)) {
                return $_LANG['icertreseller_api_error_csr_invalid'];
            }
            $encodedCsr = _icertreseller_encodeCsr($csr);
            $decodedCheck = base64_decode($encodedCsr, true);
            if ($decodedCheck === false || stripos($decodedCheck, 'BEGIN CERTIFICATE REQUEST') === false) {
                return $_LANG['icertreseller_api_error_csr_invalid'];
            }
            $result = $api->reissueSsl($icertServiceId, $encodedCsr, null);
            _icertreseller_forceLog('admin_reissue', ['service_id' => $icertServiceId], $result, []);
            if (_icertreseller_apiCallSuccessful($result)) {
                return 'success';
            }
            return _icertreseller_getApiMessage($result, $_LANG['icertreseller_action_failed']);
        } catch (Exception $e) {
            logModuleCall('icertreseller', __FUNCTION__, $params, $e->getMessage(), $e->getTraceAsString());
            return $e->getMessage();
        }
    }

    function icertreseller_AdminRevokeAccount($params)
    {
        $_LANG = _icertreseller_loadLang();
        try {
            $api = _icertreseller_GetApiClient();
            $icertServiceId = _icertreseller_getServiceIdFromParams($params);
            if (empty($icertServiceId) || (int) $icertServiceId <= 0) {
                return $_LANG['icertreseller_service_id_not_found'];
            }
            $result = $api->revokeSsl($icertServiceId);
            _icertreseller_forceLog('admin_revoke', ['service_id' => $icertServiceId], $result, []);
            if (_icertreseller_apiCallSuccessful($result)) {
                return 'success';
            }
            return _icertreseller_getApiMessage($result, $_LANG['icertreseller_action_failed']);
        } catch (Exception $e) {
            logModuleCall('icertreseller', __FUNCTION__, $params, $e->getMessage(), $e->getTraceAsString());
            return $e->getMessage();
        }
    }

    function icertreseller_AdminServicesTabFields($params)
    {
        $_LANG = _icertreseller_loadLang();
        $fields = [];
        try {
            $api = _icertreseller_GetApiClient();
            $icertServiceId = _icertreseller_getServiceIdFromParams($params);
            if (!empty($icertServiceId)) {
                $statusResult = $api->getStatus($icertServiceId);
                if (_icertreseller_apiCallSuccessful($statusResult) && !empty($statusResult['service_status'])) {
                    $statusInfo = $statusResult['service_status'];
                    $fields['iCert Service ID'] = $icertServiceId;
                    if (isset($statusInfo['status'])) {
                        $fields['iCert Status'] = $statusInfo['status'];
                    }
                    if (isset($statusInfo['expire_date'])) {
                        $fields['Expiry'] = $statusInfo['expire_date'];
                    } elseif (isset($statusInfo['expiry_date'])) {
                        $fields['Expiry'] = $statusInfo['expiry_date'];
                    }
                } else {
                    $fields['iCert Status'] = _icertreseller_getApiMessage($statusResult, $_LANG['icertreseller_status_fetch_error']);
                }
            } else {
                $fields['iCert Status'] = $_LANG['icertreseller_service_id_not_found'];
            }
        } catch (Exception $e) {
            $fields['iCert Status'] = $e->getMessage();
        }
        return $fields;
    }
    
    function icertreseller_ClientArea($params)
    {
        $_LANG = _icertreseller_loadLang();
        try {
            $api = _icertreseller_GetApiClient();
            $normalizedDomain = _icertreseller_normalizeDomain($params);
            $icertServiceId = _icertreseller_getServiceIdFromParams($params);
            $actionResult = [];
            $actionFeedback = ['type' => '', 'message' => ''];
            $lastAction = '';
            
            if (!empty($_POST['icert_action'])) {
                $lastAction = $_POST['icert_action'];
                if (empty($icertServiceId) || (int)$icertServiceId <= 0) {
                    $actionFeedback = ['type' => 'danger', 'message' => $_LANG['icertreseller_service_id_missing_contact']];
                } else {
                    if ($_POST['icert_action'] === 'configure') {
                        $csr = trim($_POST['csr'] ?? '');
                        if (empty($csr)) {
                            $actionFeedback = ['type' => 'danger', 'message' => $_LANG['icertreseller_csr_empty']];
                        } else {
                            $encodedCsr = _icertreseller_encodeCsr($csr);
                            $decodedCheck = base64_decode($encodedCsr, true);
                            if ($decodedCheck === false || stripos($decodedCheck, 'BEGIN CERTIFICATE REQUEST') === false) {
                                $actionFeedback = ['type' => 'danger', 'message' => $_LANG['icertreseller_api_error_csr_invalid']];
                                $encodedCsr = '';
                            }
                            $configParams = [
                                'service_id' => (int) $icertServiceId,
                                'csr' => $encodedCsr,
                                'verification_method' => $_POST['verification_method'] ?? 'ADMIN',
                            ];
                            if (($configParams['verification_method'] ?? '') === 'ADMIN') {
                                $configParams['approver_email_prefix'] = strtoupper(trim($_POST['approver_email_prefix'] ?? ''));
                            } else {
                                $configParams['approver_email'] = trim($_POST['approver_email'] ?? '');
                            }
                            if (!empty($_POST['www_san'])) {
                                $configParams['www_san'] = true;
                            }
                            if (($configParams['verification_method'] ?? '') !== 'ADMIN' && empty($configParams['approver_email'])) {
                                $actionFeedback = ['type' => 'danger', 'message' => $_LANG['icertreseller_approver_email_required']];
                            } else {
                                // Log what we send (بدون ذخیره متن کامل CSR)
                                if ($configParams['csr'] !== '') {
                                    $debugRequest = [
                                        'service_id' => $configParams['service_id'],
                                        'csr_length_raw' => strlen($csr),
                                        'csr_length_base64' => strlen($configParams['csr']),
                                        'csr_sample' => substr($configParams['csr'], 0, 40) . '...',
                                        'verification_method' => $configParams['verification_method'],
                                        'approver_email' => $configParams['approver_email'] ?? null,
                                        'approver_email_prefix' => $configParams['approver_email_prefix'] ?? null,
                                        'www_san' => $configParams['www_san'] ?? false,
                                    ];
                                    $actionResult = $api->configureSsl($configParams);
                                    _icertreseller_forceLog('clientarea_configure', $debugRequest, $actionResult, []);
                                }
                            }
                        }
                    } elseif ($_POST['icert_action'] === 'reissue') {
                        $csr = trim($_POST['csr'] ?? '');
                        if (empty($csr)) {
                            $actionFeedback = ['type' => 'danger', 'message' => $_LANG['icertreseller_csr_empty']];
                        } else {
                            $wwwSan = isset($_POST['www_san']) ? (bool) $_POST['www_san'] : null;
                            $encodedCsr = _icertreseller_encodeCsr($csr);
                            $debugRequest = [
                                'service_id' => (int) $icertServiceId,
                                'csr_length_raw' => strlen($csr),
                                'csr_length_base64' => strlen($encodedCsr),
                                'csr_sample' => substr($encodedCsr, 0, 40) . '...',
                                'www_san' => $wwwSan,
                            ];
                            $actionResult = $api->reissueSsl($icertServiceId, $encodedCsr, $wwwSan);
                            _icertreseller_forceLog('clientarea_reissue', $debugRequest, $actionResult, []);
                        }
                    } elseif ($_POST['icert_action'] === 'revoke' && isset($_POST['revoke_confirm'])) {
                        $actionResult = $api->revokeSsl($icertServiceId);
                    }
                }
                
                if (!empty($actionResult)) {
                    if (_icertreseller_apiCallSuccessful($actionResult)) {
                        $actionFeedback = ['type' => 'success', 'message' => _icertreseller_getApiMessage($actionResult, $_LANG['icertreseller_action_success'])];
                    } else {
                        $msg = _icertreseller_getApiMessage($actionResult, $_LANG['icertreseller_action_failed']);
                        
                        if (stripos($msg, 'state is not') !== false && stripos($msg, 'awaiting configuration') !== false) {
                             // This error usually happens on form resubmission (refresh) when already configured
                             $actionFeedback = ['type' => 'info', 'message' => $_LANG['icertreseller_already_configured'] ?? 'پیکربندی قبلاً ارسال شده است. در حال پردازش...'];
                        } elseif (stripos($msg, 'invalid json') === false) {
                            $actionFeedback = ['type' => 'danger', 'message' => $msg];
                        } else {
                            // پاسخ نامعتبر JSON را نمایش ندهیم تا مزاحم کاربر نشود
                            $actionFeedback = ['type' => '', 'message' => ''];
                        }
                    }
                } elseif (!empty($lastAction) && empty($actionFeedback['message'])) {
                    $actionFeedback = ['type' => 'danger', 'message' => $_LANG['icertreseller_no_api_response']];
                }
            }
            
            $statusResult = [];
            $statusInfo = [];
            $statusError = '';
            $certificateResult = [];
            $certificateError = '';
            
            if (!empty($icertServiceId)) {
                $statusResult = $api->getStatus($icertServiceId);
                _icertreseller_forceLog('clientarea_status', ['service_id' => $icertServiceId, 'domain' => $normalizedDomain], $statusResult, []);
                if (_icertreseller_apiCallSuccessful($statusResult) && !empty($statusResult['service_status'])) {
                    $statusInfo = $statusResult['service_status'];
                    if (isset($statusInfo['order_date']) && !isset($statusInfo['create_date'])) {
                        $statusInfo['create_date'] = $statusInfo['order_date'];
                    }
                    if (isset($statusInfo['expiry_date']) && !isset($statusInfo['expire_date'])) {
                        $statusInfo['expire_date'] = $statusInfo['expiry_date'];
                    }
                    if (isset($statusInfo['status']) && !isset($statusInfo['ssl_status'])) {
                        $statusInfo['ssl_status'] = $statusInfo['status'];
                    }
                    if (isset($statusInfo['_http_code'])) {
                        unset($statusInfo['_http_code']);
                    }

                    // Translate Status
                    // Using direct Persian strings to ensure consistency with the Persian template
                    $statusMap = [
                        'configuration submitted' => 'پیکربندی ارسال شده (منتظر تایید)',
                        'awaiting configuration' => 'در انتظار پیکربندی',
                        'pending' => 'در دست اقدام',
                        'active' => 'فعال',
                        'issued' => 'صادر شده',
                        'cancelled' => 'لغو شده',
                        'expired' => 'منقضی شده',
                        'incomplete' => 'ناقص / در انتظار تکمیل',
                    ];

                    if (!empty($statusInfo['ssl_status'])) {
                        $statusInfo['ssl_status_raw'] = $statusInfo['ssl_status']; // Keep raw status for template logic
                        $lowerStatus = trim(strtolower($statusInfo['ssl_status']));
                        if (isset($statusMap[$lowerStatus])) {
                            $statusInfo['ssl_status'] = $statusMap[$lowerStatus];
                        }
                    }
                     if (!empty($statusInfo['status'])) {
                        $statusInfo['status_raw'] = $statusInfo['status']; // Keep raw status
                        $lowerStatus = trim(strtolower($statusInfo['status']));
                        if (isset($statusMap[$lowerStatus])) {
                            $statusInfo['status'] = $statusMap[$lowerStatus];
                        }
                    }
                } else {
                    $statusError = _icertreseller_getApiMessage($statusResult, $_LANG['icertreseller_status_fetch_error']);
                    $statusInfo = [];
                    if (stripos($statusError, 'invalid json') !== false) {
                        // پاسخ نامعتبر JSON را در UI نشان ندهیم تا مزاحم کاربر نشود
                        $statusError = '';
                    }
                }
                
                $certificateResult = $api->getCertificate($icertServiceId);
                if (_icertreseller_apiCallSuccessful($certificateResult)) {
                    // keep full certificate payload for template usage
                    if (isset($certificateResult['_http_code'])) {
                        unset($certificateResult['_http_code']);
                    }
                } elseif (!empty($certificateResult)) {
                    // If certificate is not ready (e.g. pending), this might return 404 or error.
                    // We don't want to show an error if it's just pending or invalid JSON from non-API responses.
                    $errorMessage = _icertreseller_getApiMessage($certificateResult, $_LANG['icertreseller_cert_details_error']);
                    $invalidJson = stripos($errorMessage, 'invalid json') !== false;
                    
                    // Suppress error if status indicates configuration is needed or pending
                    $isPendingConfig = isset($statusInfo['ssl_status']) && in_array($statusInfo['ssl_status'], ['Awaiting Configuration', 'pending_configuration', 'incomplete']);
                    
                    $isCertificateNotFound = stripos($errorMessage, 'Certificate not found') !== false;
                    $apiStatus = strtolower($statusInfo['ssl_status'] ?? '');
                    
                    // Supress error if it is just "Not Found" and we are not in a state where it should be found
                    $shouldSuppress = $isPendingConfig 
                        || (($certificateResult['_http_code'] ?? 0) === 404)
                        || $invalidJson
                        || ($isCertificateNotFound && $apiStatus !== 'active' && $apiStatus !== 'issued');

                    if (!$shouldSuppress) {
                        $certificateError = $errorMessage;
                    }
                    $certificateResult = [];
                }
            } else {
                // If no service ID, it means it's not created yet.
                // But if WHMCS status is Active, it's a mismatch or manual activation.
            }

            // Avoid showing duplicate errors from status/certificate
            if ($statusError !== '' && $statusError === $certificateError) {
                $certificateError = '';
            }
            
            return [
                'templatefile' => 'templates/clientarea.tpl',
                'vars' => [
                    'serviceId' => $params['serviceid'],
                    'icertServiceId' => $icertServiceId,
                    'status' => $params['status'] ?? '',
                    'statusInfo' => $statusInfo,
                    'statusError' => $statusError,
                    'certInfo' => $certificateResult,
                    'certificateError' => $certificateError,
                    'actionResult' => $actionResult,
                    'actionFeedback' => $actionFeedback,
                    'lastAction' => $lastAction,
                    'domain' => $normalizedDomain,
                    'LANG' => $_LANG, // Pass LANG to template
                ],
            ];
        } catch (Exception $e) {
            return [
                'templatefile' => 'templates/error.tpl',
                'vars' => ['errorMessage' => $e->getMessage()],
            ];
        }
    }
