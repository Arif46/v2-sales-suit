<?php

return [

    /*
     * Set trusted proxy IP addresses.
     *
     * Both IPv4 and IPv6 addresses are supported, along with CIDR notation.
     *
     * The "*" character is syntactic sugar to trust any proxy
     * that connects directly to your server.
     *
     * The "**" character is syntactic sugar to trust proxies in the chain,
     * not just those directly connecting to your server.
     */
    'proxies' => [
        '192.168.1.10', // Example static trusted proxy IP
        // Or use '*' to trust any proxy:
        // '*' => '*',  // Trust all proxies directly connected to the server
        // Or use '**' to trust all proxies in the chain:
        // '**' => '**', // Trust all proxies and the whole forwarding chain
    ],

    /*
     * Default Header Names
     *
     * Change these if the proxy does not send the default header names.
     * These are now plain string names instead of Symfony constants.
     */
    'headers' => [
        'forwarded'      => 'FORWARDED',
        'client_ip'      => 'X_FORWARDED_FOR',
        'client_host'    => 'X_FORWARDED_HOST',
        'client_proto'   => 'X_FORWARDED_PROTO',
        'client_port'    => 'X_FORWARDED_PORT',
    ],
];
