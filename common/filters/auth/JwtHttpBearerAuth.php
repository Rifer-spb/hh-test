<?php

namespace common\filters\auth;

use Lcobucci\JWT\Token\Parser;
use Lcobucci\JWT\Validation\Constraint\IssuedBy;
use Lcobucci\JWT\Validation\RequiredConstraintsViolated;
use Lcobucci\JWT\Validation\Validator;
use yii\filters\auth\AuthMethod;
use Lcobucci\JWT\Encoding\JoseEncoder;
use yii\web\UnauthorizedHttpException;

class JwtHttpBearerAuth extends AuthMethod
{
    public string $jwt = 'jwt';

    /**
     * @var string A "realm" attribute MAY be included to indicate the scope
     * of protection in the manner described in HTTP/1.1 [RFC2617].  The "realm"
     * attribute MUST NOT appear more than once.
     */
    public string $realm = 'api';

    /**
     * @var string Authorization header schema, default 'Bearer'
     */
    public string $schema = 'Bearer';

    /**
     * @var callable a PHP callable that will authenticate the user with the JWT payload information
     *
     * ```php
     * function ($token, $authMethod) {
     *    return \app\models\User::findOne($token->getClaim('id'));
     * }
     * ```
     *
     * If this property is not set, the username information will be considered as an access token
     * while the password information will be ignored. The [[\yii\web\User::loginByAccessToken()]]
     * method will be called to authenticate and login the user.
     */
    public $auth;

    public function authenticate($user, $request, $response)
    {
        $authHeader = $request->getHeaders()->get('Authorization');

        if ($authHeader == null && !empty($_SERVER['REDIRECT_HTTP_AUTHORIZATION'])) {
            $authHeader = $_SERVER['REDIRECT_HTTP_AUTHORIZATION'];
        }

        if ($authHeader !== null && preg_match('/^' . $this->schema . '\s+(.*?)$/', $authHeader, $matches)) {

            if (empty($matches[1]) || $matches[1] == 'null') {
                return null;
            }

            $parser = new Parser(new JoseEncoder());
            $token = $parser->parse($matches[1]);

            $this->validate($token);

            if ($this->auth) {
                $identity = call_user_func($this->auth, $token, get_class($this));
            } else {
                $identity = $user->loginByAccessToken($token, get_class($this));
            }

            return $identity;
        }

        return null;
    }

    public function challenge($response): void
    {
        $response->getHeaders()->set(
            'WWW-Authenticate',
            "{$this->schema} realm=\"{$this->realm}\", error=\"invalid_token\", error_description=\"The access token invalid or expired\""
        );
    }

    public function validate($token): void
    {
        $validator = new Validator();

        if($token->isExpired(new \DateTimeImmutable())) {
            throw new UnauthorizedHttpException('Token is expired.');
        }

        try {
            $validator->assert($token, new IssuedBy(\Yii::$app->params['jwt']['issuer'])); // doesn't throw an exception
        } catch (RequiredConstraintsViolated $e) {
            throw new UnauthorizedHttpException('Authorization failed.');
        }
    }
}
