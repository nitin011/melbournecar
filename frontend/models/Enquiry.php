<?php

namespace frontend\models;

use Yii;

/**
 * This is the model class for table "page_about".
 *
 * @property int $id
 * @property string|null $name
 * @property string $mobile
 * @property string|null $email
 * @property int $car_id
 * @property string|null $message
 * @property int $status
 */
class Enquiry extends \yii\db\ActiveRecord {

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'enquiry';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
            [['name', 'mobile', 'email', 'car_id', 'message'], 'required'],
            [['name', 'mobile', 'email', 'message'], 'string'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'id' => 'ID',
            'name' => 'Name',
            'mobile' => 'Mobile',
            'email' => 'Email',
            'message' => 'Message',
            'car_id' => 'Car ID',
        ];
    }

    public function sendEmail($email, $data) {
        $logoUrl = 'http://13.60.3.169/images/logo/logo.png';
        $emailBody = '
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Car Enquiry | Melbourne Wholesale</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f9f9f9; padding: 20px;">
    <table width="100%" style="max-width: 600px; margin: 0 auto; background-color: #ffffff; border-collapse: collapse; border: 1px solid #e0e0e0;">
            <tr>
            <td style="text-align: center; padding: 20px;">
                <img src="' . $logoUrl . '" alt="Company Logo" style="max-width: 200px; height: auto;">
            </td>
        </tr>        
        <tr>
            <td style="padding: 20px;">
                <table width="100%" style="border-collapse: collapse;">
                    <tr>
                        <td style="padding: 10px; font-weight: bold; width: 150px;">Name:</td>
                        <td style="padding: 10px;">' . htmlspecialchars($data['name']) . '</td>
                    </tr>
                    <tr style="background-color: #f5f5f5;">
                        <td style="padding: 10px; font-weight: bold;">Email:</td>
                        <td style="padding: 10px;">' . htmlspecialchars($data['email']) . '</td>
                    </tr>
                    <tr>
                        <td style="padding: 10px; font-weight: bold;">Mobile:</td>
                        <td style="padding: 10px;">' . htmlspecialchars($data['mobile']) . '</td>
                    </tr>
                    <tr style="background-color: #f5f5f5;">
                        <td style="padding: 10px; font-weight: bold;">Car ID:</td>
                        <td style="padding: 10px;">' . nl2br(htmlspecialchars($data['car_id'])) . '</td>
                    </tr>
                    <tr>
                        <td style="padding: 10px; font-weight: bold;">Message:</td>
                        <td style="padding: 10px;">' . nl2br(htmlspecialchars($data['message'])) . '</td>
                    </tr>
                </table>
            </td>
        </tr>
        <tr>
            <td style="padding: 15px; background-color: #f1f1f1; text-align: center; font-size: 12px; color: #666;">
                &copy; ' . date('Y') . ' Melbourne Wholesale. All rights reserved.
            </td>
        </tr>
    </table>
</body>
</html>';
        return Yii::$app->mailer->compose()
                        ->setTo($email)
                        ->setFrom([Yii::$app->params['senderEmail'] => 'Melbourne Wholesale'])
                        ->setReplyTo([$this->email => $this->name])
                        ->setSubject('Car Enquiry')
                        ->setTextBody(strip_tags($emailBody)) // Fallback plain text version
                        ->setHtmlBody($emailBody)             // HTML version
                        ->send();
    }
}
