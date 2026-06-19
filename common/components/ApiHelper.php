<?php

namespace common\components;

use Yii;
use yii\base\Component;

class ApiHelper extends Component {

    public static function request($action, $data = []) {

        $curl = curl_init();
        
        $headers = ['Authorization: GlwAjaiSYlizdjdxVwVOryRJEI'];

        curl_setopt_array($curl, array(
            CURLOPT_URL => $action,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => $data,
            CURLOPT_HTTPHEADER => $headers
        ));

        $response = curl_exec($curl);

        curl_close($curl);
       return json_decode($response, true);
    }
}
