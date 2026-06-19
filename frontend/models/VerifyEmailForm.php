<?php

namespace frontend\models;

use Yii;
use common\models\User;
use yii\base\InvalidArgumentException;
use yii\base\Model;

class VerifyEmailForm extends Model {

    /**
     * @var string
     */
    public $token;

    /**
     * @var User
     */
    private $_user;

    /**
     * Creates a form model with given token.
     *
     * @param string $token
     * @param array $config name-value pairs that will be used to initialize the object properties
     * @throws InvalidArgumentException if token is empty or not valid
     */
    public function __construct($token, array $config = []) {
        if (empty($token) || !is_string($token)) {
            throw new InvalidArgumentException('Verify email token cannot be blank.');
        }
        $this->_user = User::findByVerificationToken($token);
        if (!$this->_user) {
            throw new InvalidArgumentException('Wrong verify email token.');
        }
        parent::__construct($config);
    }

    /**
     * Verify email
     *
     * @return User|null the saved model or null if saving fails
     */
    public function verifyEmail() {
        $user = $this->_user;
        $this->sendEmail($user);
        $user->status = User::STATUS_ACTIVE;
        return $user->save(false) ? $user : null;
    }

    protected function sendEmail($user) {
        return Yii::$app->mailer->compose(
                                ['html' => 'emailVerifiedAdmin-html', 'text' => 'emailVerifiedAdmin-text'],
                                ['user' => $user]
                        )
                        ->setFrom([Yii::$app->params['supportEmail'] => Yii::$app->name . ' robot'])
                        ->setTo(Yii::$app->params['adminEmail']) // e.g., set in params.php
                        ->setSubject('User email verified – Please review and approve')
                        ->send();
    }
}
