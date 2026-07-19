<?php
namespace common\components;

use Yii;

trait SmsTrait
{
    public function sendSms(string $mobileNumber, string $otp)
    {
        $apiKey    = Yii::$app->params['sms.api_key'];
        $senderId  = Yii::$app->params['sms.sender_id'];
        $messageId = Yii::$app->params['sms.message_id'];
        $url       = "https://www.fast2sms.com/dev/bulkV2";

        $params = http_build_query([
            'authorization'    => $apiKey,
            'sender_id'        => $senderId,
            'message'          => $messageId,
            'variables_values' => $otp,
            'route'            => 'dlt',
            'numbers'          => $mobileNumber,
        ]);

        $ch = curl_init("$url?$params");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // skip SSL verify if needed

        $response = curl_exec($ch);
        $err = curl_error($ch);
        curl_close($ch);

        if ($err) {
            Yii::error("Failed to send OTP SMS: $err", __METHOD__);
            return null;
        }

        return json_decode($response, true);
    }
}
