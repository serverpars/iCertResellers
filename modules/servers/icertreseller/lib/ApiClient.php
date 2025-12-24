<?php
    
    class ApiClient
    {
        protected $hostname;
        protected $apiKey;
        protected $authIdEmail;
        protected $enableLogging;
        
        public function __construct($hostname, $apiKey, $authIdEmail, $enableLogging = true)
        {
            $this->hostname = rtrim($hostname, '/');
            $this->apiKey = $apiKey;
            $this->authIdEmail = $authIdEmail;
            $this->enableLogging = $enableLogging;
        }
        
        public function getProducts()
        {
            return $this->callApi('/products', 'GET');
        }
        
        public function getBalance()
        {
            return $this->callApi('/balance', 'GET');
        }
        
        public function createOrder($productId, $domain)
        {
            $data = [
                'product_id' => (int)$productId,
                'domain' => $domain,
            ];
            return $this->callApi('/order', 'POST', $data);
        }
        
        public function getStatus($serviceId)
        {
            $serviceId = (int) $serviceId;
            // مطابق نمونه API: هم در مسیر و هم به‌صورت query
            $endpoint = '/status/' . $serviceId . '?service_id=' . $serviceId;
            return $this->callApi($endpoint, 'GET');
        }
        
        public function configureSsl($params)
        {
            return $this->callApi('/configure', 'POST', $params);
        }
        
        public function getCertificate($serviceId, $encoded = false)
        {
            $serviceId = (int) $serviceId;
            $endpoint = '/cert/' . $serviceId;
            if ($encoded) {
                $endpoint .= '/encoded';
            }
            // بر اساس داکیومنت، پارامتر service_id در query هم ارسال می‌شود
            $endpoint .= '?service_id=' . $serviceId;
            return $this->callApi($endpoint, 'GET');
        }
        
        public function getServices($perPage = null)
        {
            $endpoint = '/services';
            if (!is_null($perPage)) {
                $endpoint .= '/' . (int) $perPage;
            }
            return $this->callApi($endpoint, 'GET');
        }
        
        public function reissueSsl($serviceId, $csr, $wwwSan = null)
        {
            $data = [
                'service_id' => (int)$serviceId,
                'csr' => $csr,
            ];
            if (!is_null($wwwSan)) {
                $data['www_san'] = (bool)$wwwSan;
            }
            return $this->callApi('/reissue', 'POST', $data);
        }
        
        public function revokeSsl($serviceId)
        {
            $data = [
                'service_id' => (int)$serviceId,
            ];
            return $this->callApi('/revoke', 'POST', $data);
        }
        
        protected function callApi($endpoint, $method = 'POST', $data = [])
        {
            $url = 'https://' . $this->hostname . '/api' . $endpoint;
            
            $headers = [
                'Auth-ID: ' . $this->authIdEmail,
                'Authorization: Bearer ' . $this->apiKey,
                'Content-Type: application/json',
                'Accept: application/json'
            ];
            
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_TIMEOUT, 45);
            curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 2);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 1);
            
            if ($method === 'POST') {
                curl_setopt($ch, CURLOPT_POST, true);
                if (!empty($data)) {
                    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
                }
            } else {
                curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
            }
            
            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $error = curl_error($ch);
            curl_close($ch);
            
            $decodedResponse = json_decode($response, true);
            $hasJsonError = json_last_error() !== JSON_ERROR_NONE;
            if ($hasJsonError && trim((string) $response) === '') {
                $decodedResponse = [];
                $hasJsonError = false;
            }
            
            if ($this->enableLogging) {
                $severity = 'INFO';
                if (!empty($error)) {
                    $severity = 'ERROR';
                } elseif ($httpCode >= 500) {
                    $severity = 'ERROR';
                } elseif ($httpCode >= 400) {
                    $severity = 'WARNING';
                }
                
                $logRequest = [
                    'url' => $url,
                    'method' => $method,
                    'payload' => $data,
                ];
                
                $logResponse = $hasJsonError ? $response : $decodedResponse;
                $meta = [
                    'http_code' => $httpCode,
                    'severity' => $severity,
                ];
                
                logModuleCall('icertreseller', $endpoint, $logRequest, $logResponse, $meta, [$this->apiKey, $this->authIdEmail]);
            }
            
            if ($error) {
                return ['errors' => ['cURL Error: ' . $error], '_http_code' => $httpCode];
            }
            
            if ($hasJsonError) {
                return ['errors' => ['Invalid JSON response received.'], '_http_code' => $httpCode, '_raw' => $response];
            }
            
            if (is_array($decodedResponse)) {
                $decodedResponse['_http_code'] = $httpCode;
            }
            
            return $decodedResponse;
        }
    }
