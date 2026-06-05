<?php

namespace App\Lib\Traits;

/**
 * Trait LoginFtpTrait
 * @package App\Lib
 */
trait LoginFtpTrait
{

    private $ftpId = null;

    /**
     * @return false|resource|null
     */
    private function loginFtp()
    {
        if(is_null($this->ftpId)) {
            $ftp = config('filesystems.disks.ftp');

            $host = $ftp['host'];
            $username = $ftp['username'];
            $password = $ftp['password'];
            if(env('APP_DEBUG') == 'true') {
                $this->ftpId = ftp_connect($host);
            } else {
                $this->ftpId = ftp_ssl_connect($host);
            }
            ftp_login($this->ftpId, $username, $password);

            if($this->ftpId) {
                ftp_pasv($this->ftpId, true);
            }
        }

        return $this->ftpId;
    }

}
