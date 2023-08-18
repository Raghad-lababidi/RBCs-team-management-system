<?php

namespace App\Http\Controllers\API\Recommendation;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use GuzzleHttp\Client;

class RecommendationController extends Controller
{
    public function get()
    {
        $client = new Client(['base_uri' => 'http://recommendation.rbcsteam.org']);

        $response = $client->request('POST', '/users/1');

        $data = json_decode($response->getBody());

        return $data;
    }
}
