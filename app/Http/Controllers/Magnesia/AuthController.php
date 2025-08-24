<?php

namespace App\Http\Controllers\Magnesia;

use App\Http\Controllers\Controller;
use App\Models\OrgClients;
use App\Models\Endpoint;
use App\Models\Organization;
use App\Models\Tokens;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;


class AuthController extends Controller
{
    private static array $authParams = [
        'auth_token', 'client_id', 'client_secret', 'api_key'
    ];

    public function handleAuthRequest(Request $request): \Illuminate\Http\JsonResponse
    {
        $request = Arr::only($request->all(), self::$authParams);

        if (env('MAGNESIA_API_KEY') != $request['api_key']) {
            return response()->json(['message' => 'Bad Request'], 400);
        }

        if (!in_array($request['auth_token'], Tokens::pluck('token')->toArray())) {
            return response()->json(['message' => 'Unauthorized Auth Token'], 401);
        }

        $client = OrgClients::where('client_id', $request['client_id'])->where('client_secret', $request['client_secret'])->first();

        if (!$client) {
            return response()->json(['message' => 'Invalid Client'], 401);
        }

        return response()->json([
            'success' => true,
            'message' => 'Authorization Successful',
            'config' => [
                'version'  => env('MAGNESIA_VERSION', '0.1.0'),
                'uuid'     => $uuid = $this->getUniqueId(),
                'server'   => config('app.url'),
                'interval' => "30",
                'channel'  => "mgn:$uuid",
                'client_id'=> $client->client_id,
            ]
        ]);

    }

    private function getUniqueId (): string
    {
        $uuid = Str::uuid()->toString();

        if (Endpoint::where('uuid', $uuid)->exists()) {
            return $this->getUniqueId();
        }

        return $uuid;
    }

    public function getCommand(Request $request)
    {
        $authToken = Tokens::create(['token' => Str::random(40)])->token;

        $organisation = Organization::firstOrCreate(['name' => 'Kodiac Labs'], [
            'email' => 'amdin@kodiaclabs.com',
            'phone' => '8082172145'
        ]);

        if (!($client = $organisation->clients()->first())) {
            $client = $organisation->clients()->create(['client_id' => Str::random(47), 'client_secret' => Str::random(40)]);
        }

        return sprintf(
            "./magnesia --client_id=%s --client_secret=%s -api_key=%s -auth_token=%s",
            $client->client_id, $client->client_secret, env('MAGNESIA_API_KEY'), $authToken
        );
    }
}
