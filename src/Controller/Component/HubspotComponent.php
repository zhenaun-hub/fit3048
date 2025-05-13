<?php
declare(strict_types=1);

namespace App\Controller\Component;

use Cake\Controller\Component;
use Cake\Core\Configure;
use Cake\Http\Client;

class HubspotComponent extends Component
{
    public function sendQuoteToHubspot(array $contactData, array $dealData): void
    {
        $http = new Client();
        $token = Configure::read('Hubspot.accessToken');
        $headers = [
            'Authorization' => "Bearer {$token}",
            'Content-Type' => 'application/json'
        ];

        // Create or update contact
        $http->post(
            'https://api.hubapi.com/crm/v3/objects/contacts',
            json_encode(['properties' => $contactData]),
            ['headers' => $headers]
        );

        // Create deal
        $http->post(
            'https://api.hubapi.com/crm/v3/objects/deals',
            json_encode(['properties' => $dealData]),
            ['headers' => $headers]
        );
    }
}
