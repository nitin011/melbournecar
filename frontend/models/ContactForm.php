<?php

namespace frontend\models;

use Yii;
use yii\base\Model;

/**
 * ContactForm is the model behind the contact form.
 */
class ContactForm extends Model
{
    public $first_name;
    public $last_name;
    public $phone;
    public $email;
    public $topic;
    public $subject;
    public $website;
    public $body;
    public $attachment;
    public $verifyCode;


    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['first_name', 'phone', 'email', 'subject', 'body'], 'required'],
            [['last_name', 'topic', 'subject', 'website', 'body'], 'string'],
            ['email', 'email'],
            ['attachment', 'file', 'skipOnEmpty' => true, 'maxSize' => 5 * 1024 * 1024],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'verifyCode' => 'Verification Code',
        ];
    }

    /**
     * Sends an email to the specified email address using the information collected by this model.
     *
     * @param string $email the target email address
     * @return bool whether the email was sent
     */
    public function sendEmail($email)
    {
        return Yii::$app->mailer->compose()
            ->setTo($email)
            ->setFrom([Yii::$app->params['senderEmail'] => Yii::$app->params['senderName']])
            ->setReplyTo([$this->email => $this->first_name])
            ->setSubject($this->subject)
            ->setTextBody(
                "Name: {$this->first_name} {$this->last_name}\n" .
                "Phone: {$this->phone}\n" .
                "Email: {$this->email}\n" .
                "Website: {$this->website}\n\n" .
                $this->body
            )
            ->send();
    }
}
