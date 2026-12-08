<?php

namespace Core\Infrastructure;

use Core\Entities\User\User;
use Lcobucci\JWT\Encoding\ChainedFormatter;
use Lcobucci\JWT\Encoding\JoseEncoder;
use Lcobucci\JWT\Signer\Hmac\Sha256;
use Lcobucci\JWT\Signer\Key\InMemory;
use Lcobucci\JWT\Token\Builder;

class Jwt
{
    public string $issuer;
    public string $audience;
    public string $id;
    public string $expire;

    public function __construct(string $issuer, string $audience, string $id, string $expire)
    {
        $this->issuer = $issuer;
        $this->audience = $audience;
        $this->id = $id;
        $this->expire = $expire;
    }

    public function generate(User $user): string
    {
        $tokenBuilder = (new Builder(new JoseEncoder(), ChainedFormatter::default()));
        $algorithm    = new Sha256();
        $signingKey   = InMemory::plainText(random_bytes(32));

        $token = $tokenBuilder
            ->issuedBy($this->issuer)
            ->permittedFor($this->audience)
            ->identifiedBy($this->id)
            ->issuedAt((new \DateTimeImmutable()))
            ->expiresAt((new \DateTimeImmutable())->modify($this->expire))
            ->withClaim('uid', $user->id)
            ->getToken($algorithm, $signingKey);

        return $token->toString();
    }
}
