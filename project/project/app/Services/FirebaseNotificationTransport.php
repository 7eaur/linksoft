<?php

namespace App\Services;

use Google\Auth\CredentialsLoader;
use Google\Auth\Middleware\AuthTokenMiddleware;
use GuzzleHttp\Client;
use GuzzleHttp\HandlerStack;

class FirebaseNotificationTransport
{
    public function send(string $projectId, array $payloads): void
    {
        if ($payloads === []) {
            return;
        }

        $auth = CredentialsLoader::makeCredentials(
            ['https://www.googleapis.com/auth/cloud-platform'],
            json_decode(file_get_contents(base_path(getFirebaseFileName())), true, flags: JSON_THROW_ON_ERROR)
        );
        $stack = HandlerStack::create();
        $stack->push(new AuthTokenMiddleware($auth));
        $client = new Client(['handler' => $stack]);

        foreach ($payloads as $payload) {
            try {
                $client->post('https://fcm.googleapis.com/v1/projects/' . $projectId . '/messages:send', [
                    'headers' => [
                        'Authorization' => 'Bearer ' . $auth->fetchAuthToken()['access_token'],
                        'Content-Type' => 'application/json',
                    ],
                    'json' => $payload,
                ]);
            } catch (\Exception $exception) {
                // A rejected token must not prevent delivery attempts to the other intended recipients.
                continue;
            }
        }
    }
}
