<?php
return ['default'=>'smtp','mailers'=>['smtp'=>['transport'=>'smtp','scheme'=>env('MAIL_SCHEME','smtp'),'host'=>env('MAIL_HOST','localhost'),'port'=>env('MAIL_PORT',587),'username'=>env('MAIL_USERNAME'),'password'=>env('MAIL_PASSWORD'),'timeout'=>20]],'from'=>['address'=>env('MAIL_FROM_ADDRESS',''),'name'=>env('MAIL_FROM_NAME','SO PHARMA OS')]];
