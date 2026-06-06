<?php
namespace Tygh\Addons\MsSmartDescription\GeniusService;

use Tygh\Registry;

class Genius
{
    private $api_keys = []; // Теперь массив ключей
    private $proxy_host;
    private $proxy_auth;
    private $url = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-3.5-flash:generateContent';

    public function __construct()
    {
        // Получаем строку ключей и превращаем в массив
        $raw_keys = Registry::get('addons.ms_smart_description.api_key');
        // Разбиваем по запятой или новой строке
        $this->api_keys = preg_split('/[\r\n,]+/', $raw_keys, -1, PREG_SPLIT_NO_EMPTY);
        $this->api_keys = array_map('trim', $this->api_keys);
        
        $this->proxy_host = Registry::get('addons.ms_smart_description.proxy_host');
        $this->proxy_auth = Registry::get('addons.ms_smart_description.proxy_auth');
    }

    public function getData($prompt, $domain = '')
    {
        $system_message = "Ты профессиональный SEO-копирайтер. Верни ответ СТРОГО в формате JSON с ключами: full_description, title, description.";
        $user_message = json_encode($prompt, JSON_UNESCAPED_UNICODE);
        
        // Передаем весь массив ключей в отправку
        return $this->sendRequest($system_message, $user_message);
    }

    public function getAllData($prompts, $domain = '')
    {
        $results = [];
        foreach ($prompts as $id => $prompt) {
            $response = json_decode($this->getData($prompt), true);
            if (!empty($response['data'])) {
                $results[$id] = $response['data'];
            }
        }
        return json_encode(['success' => true, 'data' => $results]);
    }

    private function sendRequest($system_message, $user_message)
    {
        if (empty($this->api_keys)) {
            return json_encode(['success' => false, 'error' => 'API Keys are missing']);
        }

        $data = [
            'contents' => [['role' => 'user', 'parts' => [['text' => $system_message . "\n\n" . $user_message]]]],
            'generationConfig' => ['responseMimeType' => 'application/json']
        ];
        $json_data = json_encode($data, JSON_UNESCAPED_UNICODE);

        // Пытаемся пройтись по всем ключам, если ловим 429
        foreach ($this->api_keys as $key) {
            $headers = ['Content-Type: application/json', 'x-goog-api-key: ' . $key];
            
            $ch = curl_init($this->url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $json_data);
            curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
            curl_setopt($ch, CURLOPT_TIMEOUT, 60);

            if (!empty($this->proxy_host)) {
                curl_setopt($ch, CURLOPT_PROXY, trim($this->proxy_host));
                if (!empty($this->proxy_auth)) {
                    curl_setopt($ch, CURLOPT_PROXYUSERPWD, trim($this->proxy_auth));
                }
            }

            $response = curl_exec($ch);
            $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            // Если успех (200 OK)
            if ($http_code === 200) {
                $response_data = json_decode($response, true);
                if (isset($response_data['candidates'][0]['content']['parts'][0]['text'])) {
                    $raw = $response_data['candidates'][0]['content']['parts'][0]['text'];
                    $content = json_decode(preg_replace('/^```json\s*|```$/m', '', trim($raw)), true);
                    return json_encode(['success' => true, 'data' => $content]);
                }
            }

            // Если получили 429 (Too Many Requests), пробуем следующий ключ
            if ($http_code === 429) {
                continue; 
            }

            // Если ошибка другая (не лимит), возвращаем её сразу
            if ($http_code !== 200) {
                return json_encode(['success' => false, 'error' => 'API Error ' . $http_code . ': ' . substr($response, 0, 100)]);
            }
        }

        return json_encode(['success' => false, 'error' => 'All API keys exhausted or blocked']);
    }

    public function getBalanceRequests($domain){
        return json_encode(['success' => true, 'requests' => 'Активен (Ротация ' . count($this->api_keys) . ' ключей)']);
    }
}