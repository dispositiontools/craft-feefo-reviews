<?php

namespace dispositiontools\feeforeviews\services;

use Craft;
use yii\base\Component;
use dispositiontools\feeforeviews\FeefoReviews;
use craft\helpers\App;
use craft\helpers\Json;

use yii\base\Event;

use Throwable;

use GuzzleHttp\Client;

/**
 * Feefo Api Calls service
 */
class FeefoApiCalls extends Component
{

    public function FeefoApiCalls(){


        $client = new \GuzzleHttp\Client();

        $response = $client->request('POST', 'https://api.feefo.com/api/oauth/v2/token', [
            'body' => '{"grant_type":"client_credentials"}',
            'headers' => [
                'accept' => 'text/plain',
                'content-type' => 'application/json',
            ],
            ]);

        echo $response->getBody();

        $response = $client->request('POST', 'https://api.feefo.com/api/apiauthenticate', [
        'headers' => [
            'Key' => 'Authorization',
            'Value' => 'Token "API token"',
            'accept' => 'text/plain',
            'content-type' => 'application/json',
        ],0
        ]);

        $responseBody = $response->getBody();
        ray($responseBody);


    }

    //FeefoReviews::$plugin->feefoApiCalls->enterSaleRemotely($productSaleDetails);
    public function enterSaleRemotely($productSaleDetails)
    {

        $feefoAccessToken = $this->getFeefoAccessToken();
        if( !$feefoAccessToken ){
            return false;
        }
        $settings = FeefoReviews::$plugin->getSettings();

        // hydrate the product sale details with the feefo api token and the 

        $productSaleDetails['merchantidentifier'] = $settings->getFeefoMerchantIdentifier(true);
        $productSaleDetails['apikey'] =  $settings->getFeefoApikey(true);

        $client = new \GuzzleHttp\Client();
        $response = $client->request('POST', 'https://ww2.feefo.com/api/entersaleremotely', [
            'body' => json_encode($productSaleDetails),
            'headers' => [
                'accept' => 'text/plain',
                'content-type' => 'application/json',
                    'authorization' => 'Bearer '.$feefoAccessToken,
            ],
        ]);
        $statusCode = $response->getStatusCode();
          // Check if the request was successful
        if ($statusCode == 200) {
            try {
                // Parse the JSON response
                $data = $response->getBody();
                
                $jsonArray = json_decode($data, true);
                // Now $jsonArray contains the response data as an associative array.
                ray($jsonArray);

            } catch (\GuzzleHttp\Exception\GuzzleException $e) {
                // Handle the exception or error accordingly
                echo 'Error: ' . $e->getMessage();
            }
        } else {
            echo "Error: Request failed with status code $statusCode";
        }

    }

    // FeefoReviews::$plugin->feefoApiCalls->getFeefoReviews();
    public function getFeefoReviews(){


        $feefoAccessToken = $this->getFeefoAccessToken();
        if( !$feefoAccessToken ){
            return false;
        }

        $settings = FeefoReviews::$plugin->getSettings();
/*
        $bodyArray = array ( 
            'since_period' => 'year',
             'since_updated_period' => 'year',
             'moderation_status' => 'all', 
            'children' => 'Include', 
            'media' => 'include',
         'empty_product_comments' => 'include',
         'Unanswered_feedback' => 'include', 
         'full_thread' => 'exclude',
          'sort' => 'updated_date', 
         'page_size' => '20', 
         'page' => '1', 
         'enhanced_insight' => 'exclude', 
        );
*/
        $bodyArray = array ( 
             'children' => 'Include', 
               'moderation_status' => 'all', 
            'children' => 'Include', 
            'media' => 'include',
         'empty_product_comments' => 'include',
         'Unanswered_feedback' => 'include', 
         'full_thread' => 'include',
          'sort' => 'updated_date', 
         'page_size' => '20', 
         'page' => '1', 

        );

        $client = new \GuzzleHttp\Client();
        $apiUrl = "https://api.feefo.com/api/20/reviews/all/";
        $apiUrl .= "?merchant_identifier=".$settings->getFeefoMerchantIdentifier(true);
        $apiUrl .= "&id=".$settings->getFeefoId(true);
        
 
        $response = $client->request('GET',  $apiUrl, [
        'body' => urlencode(json_encode($bodyArray)),
        'headers' => [
            'Key' => 'Authorization',
            'Value' => 'Value: Token "API token"',
            'accept' => 'text/plain',
            'content-type' => 'application/json',
             'authorization' => 'Bearer '.$feefoAccessToken,
        ],
        ]);

        $responseJson = $response->getBody();
        $jsonArray = json_decode($responseJson, true);
        ray($jsonArray);

    }

    // FeefoReviews::$plugin->feefoApiCalls->getFeefoAccessToken();
    public function getFeefoAccessToken(){

         $cache = Craft::$app->getCache();

         $cacheKey = 'feefoAccessToken';
         $feefoAccessToken = $cache->get($cacheKey);

         if( $feefoAccessToken ){
            //ray("Feefo Access Token from cache: $feefoAccessToken");
            return $feefoAccessToken;
         }
         $settings = FeefoReviews::$plugin->getSettings();
         $oauthDetails = [
                "client_id" => $settings->getFeefoClientId(true),
                "client_secret" => $settings->getFeefoClientSecret(true),
                "grant_type" => "client_credentials"
            ];
        $client = Craft::createGuzzleClient([ 
            'headers' => [
                    'accept' => 'text/plain',
                    'content-type' => 'application/json',
                ],
        ]);
        $response = $client->request('POST', 'https://api.feefo.com/api/oauth/v2/token', [
            'body' => json_encode($oauthDetails),
        ]);
        $statusCode = $response->getStatusCode();

        // Check if the request was successful
        if ($statusCode == 200) {
            try {
                // Parse the JSON response
                $data = $response->getBody();
                $jsonArray = json_decode($data, true);

                // Now $jsonArray contains the response data as an associative array.
                //ray($jsonArray);
                if(isset($jsonArray['access_token']))
                {
                    $feefoAccessToken = $jsonArray['access_token'];
                    $cache->set($cacheKey, $feefoAccessToken, $jsonArray['expires_in'] - 2); // cache for 1 hour
                    
                    //ray("Feefo Access Token from oauth api: $feefoAccessToken");
                    return $feefoAccessToken;
                }
      
                

            } catch (\GuzzleHttp\Exception\GuzzleException $e) {
                // Handle the exception or error accordingly
                echo 'Error: ' . $e->getMessage();
            }
        } else {
            echo "Error: Request failed with status code $statusCode";
        }

      
    }
   

    
}
