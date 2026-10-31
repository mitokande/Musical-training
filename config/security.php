<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Blocked networks
    |--------------------------------------------------------------------------
    |
    | CIDR ranges answered with a bare 403 by BlockAbusiveNetworks, before the
    | session is started — so a blocked request never writes a `sessions` row
    | and never reaches a route. Matched against REMOTE_ADDR (the app trusts no
    | proxies, so X-Forwarded-For cannot move a client out of a listed range).
    |
    | 43.128.0.0/10 and 161.120.176.0/20 are Tencent Cloud's international
    | allocations (APNIC netnames ACEVILLEPTELTD-SG / ACE-SG / TENCENT-CN,
    | registered to 6 & 16 Collyer Quay, Singapore). Every hit seen from them
    | came from a different address with a different spoofed Chrome version and
    | no cookie reuse — a rotating datacentre scraper pool, not readers. No
    | legitimate learner browses from a Tencent datacentre.
    |
    | Set SECURITY_BLOCK_NETWORKS=false in .env to lift the whole block without
    | a deploy.
    |
    */

    'block_networks' => env('SECURITY_BLOCK_NETWORKS', true),

    'blocked_cidrs' => [
        '43.128.0.0/10',      // Tencent Cloud / Aceville Pte Ltd — Singapore
        '161.120.176.0/20',   // Tencent
    ],

];
