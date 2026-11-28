<?php

$allow_mail = [
    "gmail.com",
    "yahoo.com",
    "rediffmail.com",
    "icloud.com",
    "hotmail.com",
    "outlook.com",
    "rocketmail.com",
];

/*
if ("local" == $_ENV["APP_ENV"]) {
    array_push($allow_mail, "yopmail.com");
} */

return [
    "is_active" => 1,
    "logo_path" => "assets/images/logo.png",
    "mail" => $_ENV["MAIL_FROM_ADDRESS"] ?? "support@flubbi.in",
    "phone" => "+91 97255 48209",
    "wapp_phone" => "+91 97255 48209",
    "location" => "SF 18, 3rd floor, Shrimad Bhawan, Opp. Kanta Stri Vikas Grouh, Debhar Road, Rajkot 360002",

    "footer_links" => [
        [
            "label" => "About us",
            "url" => "_aboutusPost",
        ],
        [
            "label" => "Privacy Policy",
            "url" => "_privacyPolicyPost",
        ],
        [
            "label" => "Terms & Conditions",
            "url" => "_termsAndConditionsPost",
        ],
        [
            "label" => "Contact us",
            "url" => "_contactusPost",
        ],
    ],
    "footer_contact_us" => [
        "text" => "If you have any questions, you can email us at",
        "mail" => $_ENV["MAIL_FROM_ADDRESS"] ?? "support@flubbi.in"
    ],
    "default_subject" => $_ENV["APP_NAME"],
    "default_body_text" => $_ENV["APP_NAME"],
    "footer_warm_regards_heading" => "Warm Regards",
    "footer_warm_regards_text" => "Team " . $_ENV["APP_NAME"],
    "copyright_text" => $_ENV["APP_NAME"] . " All rights reserved.",
    "copyright_payment_img" => $_ENV["APP_URL"] . "/assets/img/payment.png",
    "allow_mail" => $allow_mail
];
