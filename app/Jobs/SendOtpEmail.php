<?php

namespace App\Jobs;

use CodeIgniter\Queue\BaseJob;
use CodeIgniter\Queue\Interfaces\JobInterface;
use Exception;


class SendOtpEmail extends BaseJob implements JobInterface
{
    /**
     * @throws Exception
     */
    public function process()
    {
        $view      = $this->data['view']      ?? null;
        $viewData  = $this->data['view_data'] ?? [];
        $body      = $view ? view($view, $viewData) : ($this->data['message'] ?? '');
        $email = service('email');
        $result = $email
            ->setTo($this->data['recipient_email'])
            ->setSubject($this->data['subject'] ?? 'OTP Email')
            ->setMessage($body)
            ->setMailType('html') // penting agar HTML template dirender
            ->send();


        if (! $result) {
            throw new Exception($email->printDebugger('headers'));
        }
        return $result;
    }
}
