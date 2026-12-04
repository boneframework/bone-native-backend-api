<?php

use Bone\App\AppPackage;
use Bone\BoneDoctrine\BoneDoctrinePackage;
use Bone\BoneUserApi\BoneUserApiPackage;
use Bone\DeepLinks\DeepLinksPackage;
use Bone\Mail\MailPackage;
use Bone\Notification\PushToken\PushNotificationPackage;
use Bone\OAuth2\BoneOAuth2Package;
use Bone\OpenApi\OpenApiPackage;
use Bone\Paseto\PasetoPackage;
use Bone\Passport\PassportPackage as BonePassportPackage;
use Bone\Settings\SettingsPackage;
use Bone\User\BoneUserPackage;
use Bone\VendorDev\VendorDevPackage;
use Del\Generator\GeneratorPackage;
use Del\Passport\PassportPackage;
use Del\Person\PersonPackage;
use Del\UserPackage;

return [
    'packages' => [
        MailPackage::class,
        BoneDoctrinePackage::class,
        PasetoPackage::class,
        PersonPackage::class,
        UserPackage::class,
        BoneUserPackage::class,
        PassportPackage::class,
        BonePassportPackage::class,
        BoneOAuth2Package::class,
        OpenApiPackage::class,
        BoneUserApiPackage::class,
        PushNotificationPackage::class,
        DeepLinksPackage::class,
        SettingsPackage::class,
        AppPackage::class,
    ],
];
