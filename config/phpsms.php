<?php

return [
    /*
     * The scheme information
     */
    'scheme' => [
        'Aliyun' => '100'
    ],

    /*
     * The configuration
     * -------------------------------------------------------------------
     *
     * Expected the name of agent to be a string.
     *
     */
    'agents' => [
        /*
         * -----------------------------------
         * AliYun
         * 阿里云
         * -----------------------------------
         * website:https://www.aliyun.com/product/sms
         * support template sms.
         */
        'Aliyun' => [
                    'accessKeyId'       => 'LTAI5tM2Q3e9HEeaetEGaRXH',
                    'accessKeySecret'   => 'HzD5PlNr2EdJqAdHHyGrqzyikK6MLh',
                    'signName'          => '河南方策管理咨询',
                    'regionId'          => 'cn-shenzhen',
                    'templateCodeYzm'      => 'SMS_324395124',
        ],
    ],
];
