<?php
    
    namespace WHMCS\Module\Addon\iCertManager\Admin;
    
    use WHMCS\Database\Capsule;
    use Smarty;
    
    class Controller
    {
        public function dashboard($vars)
        {
            $data = ['balance' => 'N/A', 'connection_status' => '<span class="status-dot status-danger"></span> Error'];
            try {
                $apiClientPath = ROOTDIR . '/modules/servers/icertreseller/lib/ApiClient.php';
                if (!file_exists($apiClientPath)) {
                    throw new \Exception('ApiClient file not found.');
                }
                require_once $apiClientPath;
                $settings = Capsule::table('tbladdonmodules')->where('module', 'icert_manager')->pluck('value', 'setting')->all();
                if (empty($settings['api_key'])) {
                    throw new \Exception('API credentials are not configured.');
                }
                $apiClient = new \ApiClient($settings['api_hostname'], $settings['api_key'], $settings['auth_id_email']);
                $balanceResult = $apiClient->getBalance();
                if (isset($balanceResult['formatted_balance_with_symbol'])) {
                    $data['balance'] = $balanceResult['formatted_balance_with_symbol'];
                    $data['connection_status'] = '<span class="status-dot status-success"></span> Connected';
                } elseif (isset($balanceResult['balance'])) {
                    $data['balance'] = number_format((float) $balanceResult['balance'], 2, '.', ',');
                    $data['connection_status'] = '<span class="status-dot status-success"></span> Connected';
                } else {
                    $data['connection_status'] = '<span class="status-dot status-warning"></span> Auth Failed';
                    $data['error_message'] = implode(', ', $balanceResult['errors'] ?? ['Unknown Error']);
                }
            } catch (\Exception $e) {
                $data['error_message'] = $e->getMessage();
            }
            $this->display($data, $vars);
        }
        
        public function settings($vars)
        {
            $success = false;
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                Capsule::table('tbladdonmodules')->where('module', 'icert_manager')->where('setting', 'api_hostname')->update(['value' => trim($_POST['api_hostname'])]);
                Capsule::table('tbladdonmodules')->where('module', 'icert_manager')->where('setting', 'api_key')->update(['value' => trim($_POST['api_key'])]);
                Capsule::table('tbladdonmodules')->where('module', 'icert_manager')->where('setting', 'auth_id_email')->update(['value' => trim($_POST['auth_id_email'])]);
                Capsule::table('tbladdonmodules')->where('module', 'icert_manager')->where('setting', 'enable_logging')->update(['value' => isset($_POST['enable_logging']) ? 'on' : '']);
                $success = true;
                $refreshedVars = Capsule::table('tbladdonmodules')->where('module', 'icert_manager')->pluck('value', 'setting')->all();
                $vars = array_merge($vars, $refreshedVars);
            }
            $data = ['api_hostname' => $vars['api_hostname'], 'api_key' => $vars['api_key'], 'auth_id_email' => $vars['auth_id_email'], 'enable_logging' => $vars['enable_logging'], 'settings_saved' => $success];
            $this->display($data, $vars);
        }
        
        public function log($vars)
        {
            $page = isset($_REQUEST['page']) ? (int)$_REQUEST['page'] : 1;
            $perPage = 15;
            $startDate = isset($_REQUEST['start_date']) && $_REQUEST['start_date'] ? \Carbon\Carbon::parse($_REQUEST['start_date'])->startOfDay()->toDateTimeString() : null;
            $endDate = isset($_REQUEST['end_date']) && $_REQUEST['end_date'] ? \Carbon\Carbon::parse($_REQUEST['end_date'])->endOfDay()->toDateTimeString() : null;
            $query = Capsule::table('tblmodulelog')->where(function($q) {
                $q->where('module', 'icertreseller')->orWhere('module', 'icert_manager');
            });
            if ($startDate && $endDate) {
                $query->whereBetween('date', [$startDate, $endDate]);
            }
            $logs = $query->orderBy('id', 'desc')->skip(($page - 1) * $perPage)->take($perPage + 1)->get();
            $hasNextPage = (count($logs) > $perPage);
            $logs = $logs->slice(0, $perPage);
            
            foreach ($logs as $log) {
                $log->severity = 'INFO';
                if (!empty($log->arrdata)) {
                    $arrdata = @unserialize($log->arrdata);
                    if (is_array($arrdata) && isset($arrdata['severity'])) {
                        $log->severity = strtoupper($arrdata['severity']);
                    }
                }
            }
            $data = ['logs' => $logs, 'page' => $page, 'hasNextPage' => $hasNextPage, 'start_date' => $_REQUEST['start_date'] ?? '', 'end_date' => $_REQUEST['end_date'] ?? ''];
            $this->display($data, $vars);
        }

        public function import($vars)
        {
            $data = ['products' => [], 'import_success' => false, 'import_error' => '', 'margin_percent' => 0];
            
            try {
                $apiClientPath = ROOTDIR . '/modules/servers/icertreseller/lib/ApiClient.php';
                if (!file_exists($apiClientPath)) {
                    throw new \Exception('ApiClient file not found.');
                }
                require_once $apiClientPath;
                $settings = Capsule::table('tbladdonmodules')->where('module', 'icert_manager')->pluck('value', 'setting')->all();
                if (empty($settings['api_key'])) {
                    throw new \Exception('API credentials are not configured.');
                }
                $apiClient = new \ApiClient($settings['api_hostname'], $settings['api_key'], $settings['auth_id_email']);

                // Detect already-imported products (by API product id mapped to configoption1)
                $existingProducts = Capsule::table('tblproducts')
                    ->where('servertype', 'icertreseller')
                    ->pluck('id', 'configoption1')
                    ->all();

                $marginPercent = isset($_POST['margin_percent']) ? (float) $_POST['margin_percent'] : 0;
                $data['margin_percent'] = $marginPercent;
                
                // Handle Reset Custom Fields
                if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reset_custom_fields'])) {
                     $products = Capsule::table('tblproducts')->where('servertype', 'icertreseller')->get();
                     $updatedFields = 0;
                     foreach ($products as $product) {
                        // Update "Domain" fields to "SSL Domain"
                        $updatedFields += Capsule::table('tblcustomfields')
                            ->where('type', 'product')
                            ->where('relid', $product->id)
                            ->where('fieldname', 'like', 'Domain%')
                            ->update([
                                'fieldname' => 'SSL Domain',
                                'description' => 'Supports wildcards (e.g., *.test.com)',
                                'updated_at' => date('Y-m-d H:i:s')
                            ]);
                        
                        // Update "Service ID" fields
                        $updatedFields += Capsule::table('tblcustomfields')
                            ->where('type', 'product')
                            ->where('relid', $product->id)
                            ->where(function($q) {
                                $q->where('fieldname', 'like', 'Service ID%')
                                  ->orWhere('fieldname', 'like', 'iCert%'); 
                            })
                            ->update([
                                'fieldname' => 'Service ID',
                                'description' => 'Internal iCert Service ID',
                                'updated_at' => date('Y-m-d H:i:s')
                            ]);
                     }
                     $data['import_success'] = true;
                     $data['import_message'] = "Reset completed for " . count($products) . " products. Fields updated.";
                }

                // Handle Import POST
                if ($_SERVER['REQUEST_METHOD'] === 'POST' && (!empty($_POST['import_products']) || isset($_POST['update_prices']))) {
                    $selectedProducts = $_POST['import_products'] ?? []; // Array of API Product IDs
                    $importedCount = 0;
                    $updatedCount = 0;
                    
                    // Get or Create "SSL Certificates" Product Group
                    $group = Capsule::table('tblproductgroups')->where('name', 'SSL Certificates')->first();
                    if ($group) {
                        $groupId = $group->id;
                        if (empty($group->slug)) {
                            Capsule::table('tblproductgroups')->where('id', $groupId)->update([
                                'slug' => $this->uniqueGroupSlug('ssl-certificates'),
                                'updated_at' => date('Y-m-d H:i:s'),
                            ]);
                        }
                    } else {
                        $groupId = Capsule::table('tblproductgroups')->insertGetId([
                            'name' => 'SSL Certificates',
                            'slug' => $this->uniqueGroupSlug('ssl-certificates'), // Set URL Friendly Name
                            'headline' => 'Secure your website with our SSL Certificates',
                            'order' => 1,
                            'created_at' => date('Y-m-d H:i:s'),
                            'updated_at' => date('Y-m-d H:i:s'),
                        ]);
                    }
                    
                    // Get Welcome Email ID (Hosting Account Welcome Email)
                    $welcomeEmailId = Capsule::table('tblemailtemplates')
                        ->where('type', 'product')
                        ->where('name', 'Hosting Account Welcome Email')
                        ->value('id');
                    
                    if (!$welcomeEmailId) {
                        $welcomeEmailId = 0;
                    }
                    
                    $apiProducts = $apiClient->getProducts();
                    $apiProductsMap = [];
                    if (isset($apiProducts['products'])) {
                        foreach ($apiProducts['products'] as $p) {
                            $apiProductsMap[$p['id']] = $p;
                        }
                    }

                    if (isset($_POST['update_prices']) && empty($selectedProducts)) {
                        // اگر چیزی انتخاب نشده باشد، همه محصولات API را به‌روزرسانی کن
                        $selectedProducts = array_keys($apiProductsMap);
                    }
                    
                    foreach ($selectedProducts as $apiProdId) {
                        if (!isset($apiProductsMap[$apiProdId])) {
                            continue;
                        }
                        $prodData = $apiProductsMap[$apiProdId];
                        $apiPrice = $this->extractApiPrice($prodData);
                        $finalPrice = $this->applyMargin($apiPrice, $marginPercent);

                        if (isset($existingProducts[$apiProdId])) {
                            $productId = $existingProducts[$apiProdId];
                            $this->ensureRecurringPricing($productId, $finalPrice);
                            $updatedCount++;
                            continue;
                        }

                        $productSlugBase = $this->slugify($prodData['name'], 'ssl-product');
                        $productSlug = $this->uniqueProductSlug($productSlugBase);
                        
                        // Create Product (recurring annual only)
                        $newProductId = Capsule::table('tblproducts')->insertGetId([
                            'type' => 'other',
                            'gid' => $groupId,
                            'name' => $prodData['name'],
                            'slug' => $productSlug,
                            'paytype' => 'recurring',
                            'welcomeemail' => $welcomeEmailId,
                            'servertype' => 'icertreseller',
                            'configoption1' => $apiProdId,
                            'autosetup' => 'payment',
                            'showdomainoptions' => 0,
                            'created_at' => date('Y-m-d H:i:s'),
                            'updated_at' => date('Y-m-d H:i:s'),
                        ]);
                        
                        $this->ensureRecurringPricing($newProductId, $finalPrice, true);
                        
                        // Create Custom Fields (Reusing logic)
                        // 1. Domain
                        Capsule::table('tblcustomfields')->insert([
                            'type' => 'product',
                            'relid' => $newProductId,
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
                        
                        // 2. Service ID
                        Capsule::table('tblcustomfields')->insert([
                            'type' => 'product',
                            'relid' => $newProductId,
                            'fieldname' => 'Service ID',
                            'fieldtype' => 'text',
                            'description' => 'Internal iCert Service ID',
                            'required' => '',
                            'showorder' => '',
                            'showinvoice' => '',
                            'adminonly' => 'on',
                            'created_at' => date('Y-m-d H:i:s'),
                            'updated_at' => date('Y-m-d H:i:s'),
                        ]);
                        
                        $importedCount++;
                        $existingProducts[$apiProdId] = $newProductId; // so subsequent iterations know it's imported
                    }
                    
                    if ($importedCount > 0 || $updatedCount > 0) {
                        $data['import_success'] = true;
                        $data['import_message'] = "Imported: {$importedCount}, Updated: {$updatedCount}";
                    } else {
                        $data['import_error'] = 'No products were imported.';
                    }
                }
                
                // Fetch Products for Display
                $result = $apiClient->getProducts();
                if (isset($result['products'])) {
                    $data['products'] = [];
                    foreach ($result['products'] as $product) {
                        $product['already_imported'] = isset($existingProducts[$product['id']]);
                        $product['whmcs_product_id'] = $existingProducts[$product['id']] ?? null;
                        $data['products'][] = $product;
                    }
                } else {
                    $data['import_error'] = implode(', ', $result['errors'] ?? ['Could not fetch products']);
                }
                
            } catch (\Exception $e) {
                $data['import_error'] = $e->getMessage();
            }
            
            $this->display($data, $vars);
        }
        
        private function display($data, $vars)
        {
            $data['module_link'] = $vars['modulelink'];
            $data['active_action'] = isset($_REQUEST['action']) ? $_REQUEST['action'] : 'dashboard';
            
            // Load Language
            $lang = [];
            if (function_exists('_icert_manager_loadLang')) {
                $lang = _icert_manager_loadLang();
            } else {
                // Fallback if function not found (shouldn't happen if entry point is correct)
                include __DIR__ . '/../../lang/english.php';
                $lang = $_LANG;
            }
            
            $smarty = new Smarty();
            $smarty->assign('data', $data);
            $smarty->assign('LANG', $lang);
            $smarty->display(__DIR__ . '/../../templates/admin/layout.tpl');
        }

        private function slugify($string, $fallback = 'item')
        {
            $slug = strtolower(trim(preg_replace('/[^a-z0-9]+/i', '-', $string), '-'));
            return $slug !== '' ? $slug : $fallback;
        }

        private function uniqueProductSlug($baseSlug)
        {
            $slug = $baseSlug;
            $counter = 1;
            while (Capsule::table('tblproducts')->where('slug', $slug)->exists() && $counter < 50) {
                $slug = $baseSlug . '-' . $counter;
                $counter++;
            }
            return $slug;
        }

        private function uniqueGroupSlug($baseSlug)
        {
            $slug = $baseSlug;
            $counter = 1;
            while (Capsule::table('tblproductgroups')->where('slug', $slug)->exists() && $counter < 50) {
                $slug = $baseSlug . '-' . $counter;
                $counter++;
            }
            return $slug;
        }

        private function extractApiPrice($prodData)
        {
            $price = 0;
            if (isset($prodData['price'])) {
                $price = $prodData['price'];
            } elseif (isset($prodData['cost'])) {
                $price = $prodData['cost'];
            }
            $price = preg_replace('/[^0-9.]/', '', $price);
            if (!is_numeric($price)) {
                $price = 0;
            }
            return (float) $price;
        }

        private function applyMargin($price, $marginPercent)
        {
            $marginFactor = 1 + ((float) $marginPercent / 100);
            $final = (float) $price * $marginFactor;
            return round($final, 2);
        }

        private function ensureRecurringPricing($productId, $price, $creating = false)
        {
            // set product paytype to recurring and price only on annually, others disabled (-1)
            Capsule::table('tblproducts')->where('id', $productId)->update([
                'paytype' => 'recurring',
                'updated_at' => date('Y-m-d H:i:s'),
            ]);

            $defaultCurrencyId = Capsule::table('tblcurrencies')->where('default', 1)->value('id');
            if (!$defaultCurrencyId) {
                $defaultCurrencyId = 1;
            }

            $pricingData = [
                'msetupfee' => 0,
                'qsetupfee' => 0,
                'ssetupfee' => 0,
                'asetupfee' => 0,
                'bsetupfee' => 0,
                'tsetupfee' => 0,
                'monthly' => -1,
                'quarterly' => -1,
                'semiannually' => -1,
                'annually' => $price,
                'biennially' => -1,
                'triennially' => -1,
            ];

            $existingPriceRow = Capsule::table('tblpricing')
                ->where('type', 'product')
                ->where('currency', $defaultCurrencyId)
                ->where('relid', $productId)
                ->first();

            if ($existingPriceRow) {
                Capsule::table('tblpricing')
                    ->where('id', $existingPriceRow->id)
                    ->update($pricingData);
            } else {
                Capsule::table('tblpricing')->insert(array_merge($pricingData, [
                    'type' => 'product',
                    'currency' => $defaultCurrencyId,
                    'relid' => $productId,
                ]));
            }
        }
    }
